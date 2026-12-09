<?php

namespace App\Http\Requests\Cms;

use Illuminate\Validation\Rule;

class CmsGalleryCategoryRequest extends CmsFormRequest
{
    public function rules(): array
    {
        $categoryId = $this->routeId('category');

        return [
            'name' => ['required', 'string', 'max:150'],

            'slug' => [
                'required',
                'string',
                'max:180',
                'alpha_dash',
                Rule::unique('cms_gallery_categories', 'slug')
                    ->ignore($categoryId),
            ],

            'description' => ['nullable', 'string', 'max:3000'],

            'sort_order' => ['nullable', 'integer', 'min:0'],

            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
