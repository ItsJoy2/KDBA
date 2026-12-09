<?php

namespace App\Http\Requests\Cms;

use Illuminate\Validation\Rule;

class CmsGalleryItemRequest extends CmsFormRequest
{
    public function rules(): array
    {
        $itemId = $this->routeId('item');

        return [
            'category_id' => [
                'nullable',
                'integer',
                'exists:cms_gallery_categories,id',
            ],

            'title' => ['required', 'string', 'max:250'],

            'slug' => [
                'required',
                'string',
                'max:280',
                'alpha_dash',
                Rule::unique('cms_gallery_items', 'slug')
                    ->ignore($itemId),
            ],

            'description' => ['nullable', 'string', 'max:10000'],

            'event_date' => ['nullable', 'date'],

            'cover_image' => $this->imageRules(),

            'sort_order' => ['nullable', 'integer', 'min:0'],

            'is_featured' => ['sometimes', 'boolean'],

            'is_active' => ['sometimes', 'boolean'],

            'photos' => [
                'nullable',
                'array',
                'max:100',
            ],

            'photos.*.image' => [
                'required',
                ...$this->imageRules(),
            ],

            'photos.*.alt_text' => [
                'nullable',
                'string',
                'max:250',
            ],

            'photos.*.caption' => [
                'nullable',
                'string',
                'max:500',
            ],

            'photos.*.sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],
        ];
    }
}
