<?php

namespace App\Http\Requests\Cms;

use Illuminate\Validation\Rule;

class CmsPageHeaderRequest extends CmsFormRequest
{
    public function rules(): array
    {
        $headerId = $this->routeId('header');

        return [
            'page_key' => [
                'required',
                'string',
                'max:50',
                'regex:/^[a-z0-9_-]+$/',
                Rule::unique('cms_page_headers', 'page_key')
                    ->ignore($headerId),
            ],

            'breadcrumb' => ['nullable', 'string', 'max:150'],

            'title' => ['nullable', 'string', 'max:200'],

            'subtitle' => ['nullable', 'string', 'max:2000'],

            'background_image' => ['nullable', 'string', 'max:500'],

            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
