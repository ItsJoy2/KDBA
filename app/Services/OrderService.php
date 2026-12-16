<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderSerial;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function create(
        User $actor,
        array $items,
        ?int $targetUserId = null
    ): Order {
        try {
            return $this->createOrder($actor, $items, $targetUserId);
        } catch (QueryException $exception) {
            $message = strtolower($exception->getMessage());

            if (
                (string) $exception->getCode() === '23000'
                && str_contains($message, 'order_serials')
                && str_contains($message, 'serial_number')
            ) {
                throw ValidationException::withMessages([
                    'items' => 'One or more serial numbers were just sold. Please refresh and try again.',
                ]);
            }

            throw $exception;
        }
    }

    private function createOrder(
        User $actor,
        array $items,
        ?int $targetUserId
    ): Order {
        return DB::transaction(function () use ($actor, $items, $targetUserId) {
            $target = $actor->hasPermission('products.buy_for_others')
                ? (
                    $targetUserId
                        ? User::query()->findOrFail($targetUserId)
                        : $this->superAdmin()
                )
                : $actor;

            /*
             * Normalize submitted order lines.
             */
            $lines = [];

            foreach ($items as $key => $item) {
                if (! is_array($item)) {
                    continue;
                }

                $quantity = filter_var(
                    $item['quantity'] ?? null,
                    FILTER_VALIDATE_INT
                );

                if ($quantity === false || $quantity < 0) {
                    throw ValidationException::withMessages([
                        "items.{$key}.quantity" => 'Quantity must be a valid non-negative integer.',
                    ]);
                }

                if ($quantity === 0) {
                    continue;
                }

                $productId = filter_var(
                    $item['product_id'] ?? null,
                    FILTER_VALIDATE_INT
                );

                if ($productId === false || $productId < 1) {
                    throw ValidationException::withMessages([
                        "items.{$key}.product_id" => 'Invalid product.',
                    ]);
                }

                if (isset($lines[$productId])) {
                    throw ValidationException::withMessages([
                        'items' => 'Do not submit the same product more than once.',
                    ]);
                }

                $lines[$productId] = [
                    'key' => $key,
                    'quantity' => $quantity,
                    'serial_input' => $item['serial_input'] ?? null,
                ];
            }

            if ($lines === []) {
                throw ValidationException::withMessages([
                    'items' => 'Select at least one product with quantity greater than zero.',
                ]);
            }

            ksort($lines);

            /*
             * Lock products to prevent concurrent stock/serial allocation.
             */
            $products = Product::query()
                ->whereIn('id', array_keys($lines))
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            if ($products->count() !== count($lines)) {
                throw ValidationException::withMessages([
                    'items' => 'One or more products are no longer available.',
                ]);
            }

            $orderLines = [];
            $totalCents = 0;

            foreach ($lines as $productId => $line) {
                /** @var Product $product */
                $product = $products->get($productId);

                $key = $line['key'];
                $quantity = $line['quantity'];

                if ($product->status !== 'active') {
                    throw ValidationException::withMessages([
                        "items.{$key}.product_id" => "{$product->name} is inactive.",
                    ]);
                }

                /*
                 * Sale unit is decided by the database product.
                 * Page-enabled product quantity always means total pages.
                 */
                $hasPages = (bool) $product->has_pages;
                $saleUnit = $hasPages ? 'page' : 'unit';

                $pagesPerBook = $hasPages
                    ? (int) $product->pages_per_book
                    : null;

                if ($hasPages && $pagesPerBook < 1) {
                    throw ValidationException::withMessages([
                        "items.{$key}.product_id" => "{$product->name}: pages per book is not configured.",
                    ]);
                }

                /*
                 * Stock quantity for page-enabled products is stored in pages.
                 */
                $stockToDeduct = $quantity;

                if (
                    $product->stock_type === 'limited'
                    && (int) $product->stock_quantity < $stockToDeduct
                ) {
                    throw ValidationException::withMessages([
                        "items.{$key}.quantity" => "Insufficient stock for {$product->name}. Available: {$product->stock_quantity}.",
                    ]);
                }

                /*
                 * selling_price is per page for page-enabled products.
                 * Therefore price = selling_price * total pages.
                 */
                $unitPriceCents = $this->toCents($product->selling_price);
                $unitBuyPriceCents = $this->toCents($product->buy_price);

                /*
                 * Expand serial input.
                 */
                $serials = $this->expandSerialInput(
                    $line['serial_input'],
                    $key
                );

                if ($product->track_serials) {
                    if (count($serials) !== $quantity) {
                        throw ValidationException::withMessages([
                            "items.{$key}.serial_input" =>
                                "{$product->name}: exactly {$quantity} serial number(s) are required. "
                                . count($serials) . ' serial number(s) were entered.',
                        ]);
                    }

                    if (
                        $product->serial_start === null
                        || $product->serial_end === null
                    ) {
                        throw ValidationException::withMessages([
                            "items.{$key}.serial_input" =>
                                "{$product->name}: serial range is not configured.",
                        ]);
                    }

                    $serialStart = (int) $product->serial_start;
                    $serialEnd = (int) $product->serial_end;

                    foreach ($serials as $serial) {
                        $number = (int) $serial;

                        if ($number < $serialStart || $number > $serialEnd) {
                            throw ValidationException::withMessages([
                                "items.{$key}.serial_input" =>
                                    "Serial {$serial} is outside the allowed range "
                                    . "{$serialStart}-{$serialEnd}.",
                            ]);
                        }
                    }

                    $taken = OrderSerial::query()
                        ->where('product_id', $product->id)
                        ->whereIn('serial_number', $serials)
                        ->pluck('serial_number')
                        ->map(fn ($serial) => (string) $serial)
                        ->all();

                    if ($taken !== []) {
                        throw ValidationException::withMessages([
                            "items.{$key}.serial_input" =>
                                'Already sold serial number(s): ' . implode(', ', $taken),
                        ]);
                    }

                    $lastSoldSerial = OrderSerial::query()
                        ->where('product_id', $product->id)
                        ->max('serial_number');

                    $expectedSerial = $lastSoldSerial !== null
                        ? (int) $lastSoldSerial + 1
                        : $serialStart;

                    foreach ($serials as $index => $serial) {
                        $expected = $expectedSerial + $index;

                        if ((int) $serial !== $expected) {
                            throw ValidationException::withMessages([
                                "items.{$key}.serial_input" =>
                                    "{$product->name}: serials must be consecutive. "
                                    . "Serial {$expected} is expected.",
                            ]);
                        }
                    }

                    $lastRequiredSerial = $expectedSerial + $quantity - 1;

                    if ($lastRequiredSerial > $serialEnd) {
                        throw ValidationException::withMessages([
                            "items.{$key}.serial_input" =>
                                "{$product->name}: not enough serial numbers remain.",
                        ]);
                    }
                } elseif ($serials !== []) {
                    throw ValidationException::withMessages([
                        "items.{$key}.serial_input" =>
                            "{$product->name} does not require serial numbers.",
                    ]);
                }

                $lineTotalCents = $unitPriceCents * $quantity;
                $totalCents += $lineTotalCents;

                $orderLines[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'sale_unit' => $saleUnit,
                    'pages_per_book' => $pagesPerBook,
                    'stock_to_deduct' => $stockToDeduct,
                    'unit_price_cents' => $unitPriceCents,
                    'unit_buy_price_cents' => $unitBuyPriceCents,
                    'serials' => $serials,
                ];
            }

            /*
             * Create order.
             */
            $order = Order::query()->create([
                'order_number' => 'ORD-' . Str::upper((string) Str::ulid()),
                'user_id' => $target->id,
                'purchased_by' => $actor->id,
                'total_amount' => $totalCents / 100,
                'order_status' => 'pending',
                'payment_status' => 'pending',
            ]);

            /*
             * Create order items, serial allocations and stock deductions.
             */
            foreach ($orderLines as $line) {
                /** @var Product $product */
                $product = $line['product'];

                $order->items()->create([
                    'product_id' => $product->id,
                    'quantity' => $line['quantity'],
                    'sale_unit' => $line['sale_unit'],
                    'pages_per_book' => $line['pages_per_book'],
                    'price' => $line['unit_price_cents'] / 100,
                    'buy_price' => $line['unit_buy_price_cents'] / 100,
                ]);

                foreach ($line['serials'] as $serial) {
                    $order->serials()->create([
                        'product_id' => $product->id,
                        'serial_number' => $serial,
                    ]);
                }

                if ($product->track_serials && $line['serials'] !== []) {
                    $product->current_serial = (int) end($line['serials']) + 1;
                }

                if ($product->stock_type === 'limited') {
                    $product->stock_quantity -= $line['stock_to_deduct'];
                }

                $product->save();
            }

            return $order->load([
                'user',
                'purchaser',
                'items.product',
                'serials.product',
            ]);
        }, attempts: 3);
    }

    /**
     * Expand comma-separated serial numbers and numeric ranges.
     */
    private function expandSerialInput(
        mixed $input,
        string|int $itemKey
    ): array {
        if ($input === null || trim((string) $input) === '') {
            return [];
        }

        if (! is_string($input)) {
            throw ValidationException::withMessages([
                "items.{$itemKey}.serial_input" => 'Serial numbers must be entered as text.',
            ]);
        }

        $input = trim($input);

        if (strlen($input) > 5000) {
            throw ValidationException::withMessages([
                "items.{$itemKey}.serial_input" => 'Serial input is too long.',
            ]);
        }

        $serials = [];

        foreach (explode(',', $input) as $part) {
            $part = trim($part);

            if ($part === '') {
                throw ValidationException::withMessages([
                    "items.{$itemKey}.serial_input" => 'Empty serial value found. Check the commas.',
                ]);
            }

            if (preg_match('/^(\d+)-(\d+)$/', $part, $matches)) {
                $start = (int) $matches[1];
                $end = (int) $matches[2];

                if ($end < $start) {
                    throw ValidationException::withMessages([
                        "items.{$itemKey}.serial_input" =>
                            "Invalid serial range: {$part}. End must not be smaller than start.",
                    ]);
                }

                $rangeCount = $end - $start + 1;

                if ($rangeCount > 500 || count($serials) + $rangeCount > 500) {
                    throw ValidationException::withMessages([
                        "items.{$itemKey}.serial_input" =>
                            'A maximum of 500 serial numbers can be entered per product.',
                    ]);
                }

                for ($number = $start; $number <= $end; $number++) {
                    $serials[] = (string) $number;
                }

                continue;
            }

            if (! preg_match('/^\d+$/', $part)) {
                throw ValidationException::withMessages([
                    "items.{$itemKey}.serial_input" =>
                        "Invalid serial value: {$part}. Use 101,102 or 101-103.",
                ]);
            }

            $serials[] = $part;

            if (count($serials) > 500) {
                throw ValidationException::withMessages([
                    "items.{$itemKey}.serial_input" =>
                        'A maximum of 500 serial numbers can be entered per product.',
                ]);
            }
        }

        if (count($serials) !== count(array_unique($serials))) {
            throw ValidationException::withMessages([
                "items.{$itemKey}.serial_input" =>
                    'Duplicate serial numbers are not allowed.',
            ]);
        }

        return $serials;
    }

    public function updateStatus(
        int $orderId,
        string $newStatus
    ): Order {
        return DB::transaction(function () use ($orderId, $newStatus) {
            $order = Order::query()
                ->lockForUpdate()
                ->findOrFail($orderId);

            if ($order->order_status === 'cancelled') {
                return $order->load([
                    'user',
                    'purchaser',
                    'items.product',
                    'serials.product',
                ]);
            }

            if (
                $newStatus === 'cancelled'
                && $order->payment_status === 'paid'
            ) {
                throw ValidationException::withMessages([
                    'order_status' =>
                        'A paid order requires refund processing before cancellation.',
                ]);
            }

            if ($newStatus === 'cancelled') {
                $order->load(['items', 'serials']);

                $productIds = $order->items
                    ->pluck('product_id')
                    ->filter()
                    ->unique()
                    ->sort()
                    ->values();

                $products = Product::query()
                    ->whereIn('id', $productIds)
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                foreach ($order->items as $item) {
                    $product = $products->get($item->product_id);

                    if (! $product || $product->stock_type !== 'limited') {
                        continue;
                    }

                    /*
                     * Page quantity is already stored as total pages.
                     */
                    $stockToRestore = (int) $item->quantity;

                    $product->stock_quantity += $stockToRestore;
                    $product->save();
                }

                OrderSerial::query()
                    ->where('order_id', $order->id)
                    ->delete();

                foreach ($products as $product) {
                    if (! $product->track_serials) {
                        continue;
                    }

                    $lastSoldSerial = OrderSerial::query()
                        ->where('product_id', $product->id)
                        ->max('serial_number');

                    $product->current_serial = $lastSoldSerial !== null
                        ? (int) $lastSoldSerial + 1
                        : $product->serial_start;

                    $product->save();
                }
            }

            $order->order_status = $newStatus;
            $order->save();

            return $order->load([
                'user',
                'purchaser',
                'items.product',
                'serials.product',
            ]);
        }, attempts: 3);
    }

    private function toCents(mixed $amount): int
    {
        return (int) round((float) $amount * 100);
    }

    private function superAdmin(): User
    {
        $user = User::query()
            ->whereHas('roles', function ($query) {
                $query->where('slug', 'super-admin');
            })
            ->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'user_id' => 'No Super Admin account is configured.',
            ]);
        }

        return $user;
    }
}
