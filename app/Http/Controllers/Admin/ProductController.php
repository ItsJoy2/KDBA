<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display products.
     */
    public function index(Request $request): View
    {
        abort_unless(
            $request->user()->hasPermission('products.view'),
            403
        );

        $products = Product::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = trim($request->input('search'));

                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('status'), function ($query) use ($request) {
                $query->where('status', $request->input('status'));
            })
            ->when($request->filled('stock_type'), function ($query) use ($request) {
                $query->where('stock_type', $request->input('stock_type'));
            })
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('products.index', compact('products'));
    }

    /**
     * Show product creation form.
     */
    public function create(Request $request): View
    {
        abort_unless(
            $request->user()->hasPermission('products.create'),
            403
        );

        return view('products.create');
    }

    /**
     * Store a new product.
     */
    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();

        DB::transaction(function () use ($data, $request): void {

            $data = $this->prepareProductData($data);

            $data['created_by'] = $request->user()->id;
            $data['updated_by'] = $request->user()->id;

            Product::create($data);
        });

        return redirect()
            ->route('products.index')
            ->with('success', 'Product created successfully.');
    }

    /**
     * Show product edit form.
     */
    public function edit(Request $request, Product $product): View
    {
        abort_unless(
            $request->user()->hasPermission('products.edit'),
            403
        );

        return view('products.edit', compact('product'));
    }

    /**
     * Update existing product.
     */
    public function update(
        UpdateProductRequest $request,
        Product $product
    ): RedirectResponse {

        DB::transaction(function () use (
            $request,
            $product
        ): void {

            // Lock product row to prevent concurrent modifications.
            $product = Product::query()
                ->lockForUpdate()
                ->findOrFail($product->id);

            $data = $request->validated();

            /*
            |--------------------------------------------------------------------------
            | Serial History Protection
            |--------------------------------------------------------------------------
            */

            if (
                ! ($data['track_serials'] ?? false)
                && $product->orderSerials()->exists()
            ) {
                throw ValidationException::withMessages([
                    'track_serials' =>
                        'Serial tracking cannot be disabled because serials have already been allocated.',
                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | Book / Page Configuration Protection
            |--------------------------------------------------------------------------
            |
            | Existing orders retain their original pricing snapshots.
            | Do not change the pricing configuration after Book/Page sales.
            |
            */

            $hasExistingPageOrders = $product->orderItems()
                ->whereIn('sale_unit', ['book', 'page'])
                ->exists();

            if ($hasExistingPageOrders) {

                $configurationChanged =
                    (bool) $product->has_pages !== (bool) $data['has_pages']
                    || (
                        (int) $product->pages_per_book
                        !== (int) ($data['pages_per_book'] ?? 0)
                    );

                if ($configurationChanged) {
                    throw ValidationException::withMessages([
                        'has_pages' =>
                            'Book/Page configuration cannot be changed because this product already has Book/Page order history.',
                    ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | Prepare Product Data
            |--------------------------------------------------------------------------
            */

            $data = $this->prepareProductData($data);

            $data['updated_by'] = $request->user()->id;

            $product->update($data);
        });

        return redirect()
            ->route('products.index')
            ->with('success', 'Product updated successfully.');
    }

    /**
     * Show product details.
     */
    public function show(Request $request, Product $product): View
    {
        abort_unless(
            $request->user()->hasPermission('products.view'),
            403
        );

        $product->load([
            'orderItems' => function ($query) {
                $query->latest()->limit(10);
            },
            'orderSerials' => function ($query) {
                $query->latest()->limit(20);
            },
        ]);

        return view('products.show', compact('product'));
    }

    /**
     * Delete product.
     */
    public function destroy(
        Request $request,
        Product $product
    ): RedirectResponse {

        abort_unless(
            $request->user()->hasPermission('products.delete'),
            403
        );

        if (
            $product->orderItems()->exists()
            || $product->orderSerials()->exists()
        ) {
            return back()->with(
                'error',
                'This product has order history. Deactivate it instead.'
            );
        }

        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Product deleted successfully.');
    }

    /**
     * Normalize and prepare product data.
     */
    private function prepareProductData(array $data): array
    {
        /*
        |--------------------------------------------------------------------------
        | Book / Page Pricing
        |--------------------------------------------------------------------------
        */

        $hasPages = (bool) ($data['has_pages'] ?? false);

        if ($hasPages) {

            $pagesPerBook = (int) ($data['pages_per_book'] ?? 0);

            if ($pagesPerBook < 1) {
                throw ValidationException::withMessages([
                    'pages_per_book' =>
                        'Pages per book must be at least 1.',
                ]);
            }

            // selling_price represents the price of one page.
            // Book price is calculated dynamically by Product::bookPrice().
            $data['has_pages'] = true;
            $data['pages_per_book'] = $pagesPerBook;

        } else {

            $data['has_pages'] = false;
            $data['pages_per_book'] = null;
        }

        /*
        |--------------------------------------------------------------------------
        | Stock Management
        |--------------------------------------------------------------------------
        */

        if ($data['stock_type'] === 'unlimited') {
            $data['stock_quantity'] = 0;
        } else {
            $data['stock_quantity'] = (int) (
                $data['stock_quantity'] ?? 0
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Serial Management
        |--------------------------------------------------------------------------
        */

        $trackSerials = (bool) ($data['track_serials'] ?? false);

        $data['track_serials'] = $trackSerials;

        if (! $trackSerials) {

            $data['serial_start'] = null;
            $data['serial_end'] = null;
            $data['current_serial'] = null;

        } else {

            $serialStart = isset($data['serial_start'])
                ? (int) $data['serial_start']
                : null;

            $serialEnd = isset($data['serial_end'])
                ? (int) $data['serial_end']
                : null;

            $currentSerial = isset($data['current_serial'])
                ? (int) $data['current_serial']
                : $serialStart;

            if (
                $serialStart !== null
                && $serialEnd !== null
                && $serialEnd < $serialStart
            ) {
                throw ValidationException::withMessages([
                    'serial_end' =>
                        'Serial end must be greater than or equal to serial start.',
                ]);
            }

            if (
                $currentSerial !== null
                && (
                    ($serialStart !== null && $currentSerial < $serialStart)
                    || ($serialEnd !== null && $currentSerial > $serialEnd)
                )
            ) {
                throw ValidationException::withMessages([
                    'current_serial' =>
                        'Current serial must be within the allowed serial range.',
                ]);
            }

            $data['serial_start'] = $serialStart;
            $data['serial_end'] = $serialEnd;
            $data['current_serial'] = $currentSerial;
        }

        return $data;
    }
}
