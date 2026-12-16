<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->hasPermission('products.create') ?? false;
    }

    protected function prepareForValidation(): void
    {
        if (blank($this->input('slug')) && filled($this->input('name'))) {
            $this->merge([
                'slug' => Str::slug($this->input('name')),
            ]);
        }

        $this->merge([
            'has_pages' => $this->boolean('has_pages'),
            'track_serials' => $this->boolean('track_serials'),
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:150',
            ],

            'slug' => [
                'required',
                'string',
                'max:180',
                'alpha_dash',
                'unique:products,slug',
            ],

            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'selling_price' => [
                'required',
                'numeric',
                'min:0',
                'decimal:0,2',
            ],

            'buy_price' => [
                'nullable',
                'numeric',
                'min:0',
                'decimal:0,2',
            ],

            'has_pages' => [
                'required',
                'boolean',
            ],

            'pages_per_book' => [
                'required_if:has_pages,1',
                'nullable',
                'integer',
                'min:1',
                'max:100000',
            ],

            'stock_type' => [
                'required',
                Rule::in(['limited', 'unlimited']),
            ],

            'stock_quantity' => [
                'required_if:stock_type,limited',
                'nullable',
                'integer',
                'min:0',
            ],

            'track_serials' => [
                'required',
                'boolean',
            ],

            'serial_start' => [
                'nullable',
                'integer',
                'min:0',
                'required_if:track_serials,1',
            ],

            'serial_end' => [
                'nullable',
                'integer',
                'gte:serial_start',
                'required_if:track_serials,1',
            ],

            'current_serial' => [
                'nullable',
                'integer',
                'gte:serial_start',
                'lte:serial_end',
            ],

            'status' => [
                'required',
                Rule::in(['active', 'inactive']),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'pages_per_book.required_if' =>
                'Please enter the number of pages in one book.',

            'pages_per_book.min' =>
                'A book must contain at least one page.',
        ];
    }
}
