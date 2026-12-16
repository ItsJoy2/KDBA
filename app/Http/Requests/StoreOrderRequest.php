<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();

        if (! $user?->hasPermission('products.buy')) {
            return false;
        }

        if ($this->filled('user_id')) {
            return $user->hasPermission('products.buy_for_others');
        }

        return true;
    }

    /**
     * Always determine sale_unit from the actual product.
     *
     * Page-enabled products are always sold by page.
     * Other products are always sold by unit.
     */
    protected function prepareForValidation(): void
    {
        $items = $this->input('items', []);

        if (! is_array($items) || $items === []) {
            return;
        }

        $productIds = collect($items)
            ->filter(fn ($item) => is_array($item))
            ->pluck('product_id')
            ->filter(fn ($id) => filter_var($id, FILTER_VALIDATE_INT) !== false)
            ->map(fn ($id) => (int) $id)
            ->unique()
            ->values();

        if ($productIds->isEmpty()) {
            return;
        }

        $products = Product::query()
            ->whereIn('id', $productIds)
            ->get(['id', 'has_pages'])
            ->keyBy('id');

        foreach ($items as $key => $item) {
            if (! is_array($item)) {
                continue;
            }

            $product = $products->get((int) ($item['product_id'] ?? 0));

            if (! $product) {
                continue;
            }

            // Never trust the sale_unit sent by the browser.
            $items[$key]['sale_unit'] = (bool) $product->has_pages
                ? 'page'
                : 'unit';
        }

        $this->merge([
            'items' => $items,
        ]);
    }

    public function rules(): array
    {
        return [
            'user_id' => [
                'nullable',
                'integer',
                'exists:users,id',
            ],

            'items' => [
                'required',
                'array',
                'min:1',
            ],

            'items.*' => [
                'required',
                'array',
            ],

            'items.*.product_id' => [
                'required',
                'integer',
                'distinct',
                'exists:products,id',
            ],

            'items.*.quantity' => [
                'required',
                'integer',
                'min:0',
                'max:100000',
            ],

            // This is normalized in prepareForValidation().
            'items.*.sale_unit' => [
                'required',
                'in:unit,page',
            ],

            'items.*.serial_input' => [
                'nullable',
                'string',
                'max:5000',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'items.required' => 'Please select at least one product.',
            'items.min' => 'Please select at least one product.',

            'items.*.product_id.required' => 'Please select a product.',
            'items.*.product_id.exists' => 'A selected product is unavailable.',
            'items.*.product_id.distinct' => 'Do not submit the same product more than once.',

            'items.*.quantity.required' => 'Please enter quantity.',
            'items.*.quantity.integer' => 'Quantity must be a whole number.',
            'items.*.quantity.min' => 'Quantity cannot be negative.',
            'items.*.quantity.max' => 'Quantity is too large.',

            'items.*.sale_unit.required' => 'Unable to determine product sale unit.',
            'items.*.sale_unit.in' => 'Invalid product sale unit.',

            'items.*.serial_input.string' => 'Serial numbers must be entered as text.',
            'items.*.serial_input.max' => 'Serial input cannot exceed 5000 characters.',
        ];
    }
}
