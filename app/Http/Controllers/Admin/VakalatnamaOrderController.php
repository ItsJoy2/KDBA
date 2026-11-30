<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Vakalatnama\StoreVakalatnamaStickerOrderRequest;
use App\Http\Requests\Vakalatnama\StoreVakalatnamaStickerPaymentRequest;
use App\Models\PaymentGateway;
use App\Models\User;
use App\Models\VakalatnamaSticker;
use App\Models\VakalatnamaStickerOrder;
use App\Models\VakalatnamaStickerPrintLog;
use App\Services\VakalatnamaStickerService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class VakalatnamaOrderController extends Controller
{
    public function __construct(
        protected VakalatnamaStickerService $stickerService
    ) {
    }

    /* ---------------------------------------------------------
     | ADMIN
     --------------------------------------------------------- */

    public function adminIndex(Request $request): View
    {
        abort_unless(
            $request->user()->hasPermission('vakalatnama.view'),
            403
        );

        $query = VakalatnamaStickerOrder::query()
            ->with([
                'user:id,full_name,membership_number,mobile',
                'creator:id,full_name',
                'approver:id,full_name',
                'transaction',
                'stickers:id,order_id,user_id,status,print_count,printed_at',
            ])
            ->withCount('stickers')
            ->latest();

        if (! $request->user()->hasPermission('vakalatnama.view_all')) {
            $query->where('created_by', $request->user()->id);
        }

        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());

            $query->where(function ($builder) use ($search) {
                $builder->where('order_number', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('full_name', 'like', "%{$search}%")
                            ->orWhere('membership_number', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->input('payment_status'));
        }

        $orders = $query->paginate(20)->withQueryString();

        $paymentGateways = $this->paymentGateways();

        return view(
            'admin.vakalatnama-stickers.index',
            compact('orders', 'paymentGateways')
        );
    }

    public function adminCreate(Request $request): View
    {
        abort_unless(
            $request->user()->hasPermission('vakalatnama.create'),
            403
        );

        $members = User::query()
            ->where('approval_status', 'approved')
            ->where('member_status', 'member')
            ->orderBy('full_name')
            ->get([
                'id',
                'full_name',
                'email',
                'membership_number',
                'mobile',
            ]);

        $unitPrice = $this->stickerService->getUnitPrice();

        return view('admin.vakalatnama-stickers.create', compact(
            'members',
            'unitPrice'
        ));
    }

    public function adminStore(
        StoreVakalatnamaStickerOrderRequest $request
    ): RedirectResponse {
        abort_unless(
            $request->user()->hasPermission('vakalatnama.create'),
            403
        );

        $this->stickerService->createOrder(
            actor: $request->user(),
            memberId: (int) $request->validated('user_id'),
            quantity: (int) $request->validated('quantity')
        );

        return redirect()
            ->route('admin.vakalatnama.index')
            ->with('success', 'Vakalatnama sticker order created successfully.');
    }

    public function adminShow(
        Request $request,
        VakalatnamaStickerOrder $order
    ): View {
        $user = $request->user();

        abort_unless(
            $user->hasPermission('vakalatnama.view'),
            403
        );

        if (! $user->hasPermission('vakalatnama.view_all')) {
            abort_unless(
                (int) $order->created_by === (int) $user->id,
                403
            );
        }

        $order->load([
            'user',
            'creator',
            'approver',
            'transaction.paymentGateway',
            'stickers' => function ($query) {
                $query->with([
                    'printLogs' => function ($logQuery) {
                        $logQuery->with('printer:id,full_name')
                            ->latest('printed_at');
                    },
                ])->orderBy('id');
            },
        ]);

        return view(
            'admin.vakalatnama-stickers.show',
            compact('order')
        );
    }

    /**
     * Admin: Record payment on behalf of a member.
     *
     * The payment is approved immediately: the order is marked as
     * paid and the sticker numbers are issued in the same step,
     * with no separate payment verification.
     */
    public function adminPay(
        StoreVakalatnamaStickerPaymentRequest $request,
        VakalatnamaStickerOrder $order
    ): RedirectResponse {
        abort_unless(
            $request->user()->hasPermission('vakalatnama.pay'),
            403
        );

        abort_if(
            $order->payment_status === 'paid',
            422,
            'This order has already been paid.'
        );

        $receiptPath = null;

        try {
            if ($request->hasFile('receipt')) {
                $receiptPath = $request->file('receipt')
                    ->store('vakalatnama/receipts', 'local');
            }

            $this->stickerService->recordAdminPayment(
                actor: $request->user(),
                orderId: $order->id,
                gatewayId: (int) $request->validated('payment_gateway_id'),
                trxId: $request->validated('trx_id'),
                senderMobile: $request->validated('sender_mobile'),
                receiptPath: $receiptPath,
                remarks: $request->validated('remarks')
            );
        } catch (Throwable $exception) {
            if ($receiptPath) {
                Storage::disk('local')->delete($receiptPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('admin.vakalatnama.index')
            ->with('success', 'Payment recorded and approved. Stickers have been issued.');
    }

    /**
     * Admin: print ALL stickers of an order (first print only).
     */
    public function adminPrint(
        Request $request,
        VakalatnamaStickerOrder $order
    ): View {
        $user = $request->user();

        abort_unless($user->hasPermission('vakalatnama.print'), 403);

        if (! $user->hasPermission('vakalatnama.view_all')) {
            abort_unless((int) $order->created_by === (int) $user->id, 403);
        }

        $stickers = $this->printOrderStickers($order, $user);

        $photoDataUri = $this->memberPhotoDataUri(
            $stickers->first()?->user ?? $order->user
        );

        return view(
            'admin.vakalatnama-stickers.print',
            compact('order', 'stickers', 'photoDataUri')
        );
    }

    /* ---------------------------------------------------------
     | MEMBER
     --------------------------------------------------------- */

    public function memberIndex(Request $request): View
    {
        $user = $request->user();

        $orders = VakalatnamaStickerOrder::query()
            ->where('user_id', $user->id)
            ->with([
                'transaction',
                'stickers:id,order_id,user_id,status,print_count,printed_at',
            ])
            ->withCount('stickers')
            ->latest()
            ->paginate(15);

        $paymentGateways = $this->paymentGateways();

        return view(
            'member.vakalatnama-stickers.index',
            compact('orders', 'paymentGateways')
        );
    }

    public function memberCreate(Request $request): View
    {
        abort_unless(
            $this->stickerService->isEnabled(),
            403,
            'Vakalatnama sticker ordering is currently disabled.'
        );

        $unitPrice = $this->stickerService->getUnitPrice();

        return view('member.vakalatnama-stickers.create', compact('unitPrice'));
    }

    public function memberStore(
        StoreVakalatnamaStickerOrderRequest $request
    ): RedirectResponse {
        $order = $this->stickerService->createOrder(
            actor: $request->user(),
            memberId: $request->user()->id,
            quantity: (int) $request->validated('quantity')
        );

        return redirect()
            ->route('member.vakalatnama.show', $order)
            ->with('success', 'Your Vakalatnama sticker order was created successfully.');
    }

    public function memberShow(
        Request $request,
        VakalatnamaStickerOrder $order
    ): View {
        abort_unless(
            (int) $order->user_id === (int) $request->user()->id,
            403
        );

        // Printing needs status/print_count, so they stay in the select list.
        $order->load([
            'stickers:id,order_id,user_id,record_number,status,print_count,printed_at',
            'transaction.paymentGateway',
        ]);

        return view('member.vakalatnama-stickers.show', compact('order'));
    }

    /**
     * Member: Submit payment.
     *
     * The payment goes to payment verification.
     * The receipt is stored on a private disk so that it
     * cannot be accessed through a public URL.
     */
    public function memberPay(
        StoreVakalatnamaStickerPaymentRequest $request,
        VakalatnamaStickerOrder $order
    ): RedirectResponse {
        abort_unless(
            (int) $order->user_id === (int) $request->user()->id,
            403
        );

        $receiptPath = null;

        try {
            if ($request->hasFile('receipt')) {
                $receiptPath = $request->file('receipt')
                    ->store('vakalatnama/receipts', 'local');
            }

            $this->stickerService->recordPayment(
                actor: $request->user(),
                orderId: $order->id,
                gatewayId: (int) $request->validated('payment_gateway_id'),
                trxId: $request->validated('trx_id'),
                senderMobile: $request->validated('sender_mobile'),
                receiptPath: $receiptPath,
                remarks: $request->validated('remarks')
            );
        } catch (Throwable $exception) {
            if ($receiptPath) {
                Storage::disk('local')->delete($receiptPath);
            }

            throw $exception;
        }

        return redirect()
            ->route('member.vakalatnama.show', $order)
            ->with('success', 'Payment submitted successfully. Please wait for verification.');
    }

    /**
     * Member: print ALL stickers of their OWN order (first print only).
     */
    public function memberPrint(
        Request $request,
        VakalatnamaStickerOrder $order
    ): View {
        $user = $request->user();

        abort_unless($user->hasPermission('vakalatnama.print_own'), 403);

        abort_unless((int) $order->user_id === (int) $user->id, 403);

        $stickers = $this->printOrderStickers($order, $user);

        $photoDataUri = $this->memberPhotoDataUri(
            $stickers->first()?->user ?? $order->user
        );

        return view(
            'admin.vakalatnama-stickers.print',
            compact('order', 'stickers', 'photoDataUri')
        );
    }

    /* ---------------------------------------------------------
     | SHARED
     --------------------------------------------------------- */

    public function paymentGateways(): Collection
    {
        return PaymentGateway::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->get(['id', 'name', 'type', 'account_number', 'instruction']);
    }

    /**
     * Read the member photo from storage and return it as a
     * base64 data URI, so it can be embedded in the print view.
     *
     * The photo path is saved like "members/photos/xxxx.jpg".
     * Private (local) storage is checked first, then public storage.
     */
    protected function memberPhotoDataUri(?User $member): ?string
    {
        $path = ltrim((string) ($member?->photo ?? ''), '/');

        if ($path === '') {
            return null;
        }

        foreach (['local', 'public'] as $diskName) {
            $disk = Storage::disk($diskName);

            if ($disk->exists($path)) {
                $mime = $disk->mimeType($path) ?: 'image/jpeg';

                return 'data:' . $mime . ';base64,'
                    . base64_encode($disk->get($path));
            }
        }

        // Fallback: file inside the public directory.
        foreach ([public_path($path), public_path('storage/' . $path)] as $file) {
            if (is_file($file)) {
                $mime = mime_content_type($file) ?: 'image/jpeg';

                return 'data:' . $mime . ';base64,'
                    . base64_encode(file_get_contents($file));
            }
        }

        return null;
    }

    protected function printOrderStickers(
        VakalatnamaStickerOrder $order,
        User $user
    ): Collection {
        return DB::transaction(function () use ($order, $user) {

            $lockedOrder = VakalatnamaStickerOrder::query()
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedOrder->payment_status !== 'paid') {
                throw ValidationException::withMessages([
                    'payment' => 'Only paid orders can be printed.',
                ]);
            }

            $stickers = VakalatnamaSticker::query()
                ->where('order_id', $lockedOrder->id)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            if (
                $stickers->isEmpty()
                || $stickers->count() !== (int) $lockedOrder->quantity
            ) {
                throw ValidationException::withMessages([
                    'stickers' => 'All stickers have not been issued yet.',
                ]);
            }

            $invalidStickerExists = $stickers->contains(
                fn (VakalatnamaSticker $sticker) =>
                    ! $sticker->canPrint()
            );

            if ($invalidStickerExists) {
                throw ValidationException::withMessages([
                    'print' => 'One or more stickers have already been printed or are not ready.',
                ]);
            }

            $printedAt = now();

            foreach ($stickers as $sticker) {
                $sticker->update([
                    'status'          => 'printed',
                    'print_count'     => 1,
                    'printed_at'      => $printedAt,
                    'printed_by'      => $user->id,
                    'last_printed_at' => $printedAt,
                    'last_printed_by' => $user->id,
                ]);

                VakalatnamaStickerPrintLog::create([
                    'sticker_id' => $sticker->id,
                    'printed_by' => $user->id,
                    'print_type' => 'first_print',
                    'printed_at' => $printedAt,
                ]);
            }

            return $stickers->load(['user', 'order']);
        }, 3);
    }
}