<?php

namespace App\Http\Requests\Cms;

class CmsFooterSettingRequest extends CmsFormRequest
{
    public function rules(): array
    {
        return [
            'association_name' => ['nullable', 'string', 'max:200'],

            'description' => ['nullable', 'string', 'max:10000'],

            'logo' => ['nullable', 'string', 'max:500'],

            'address' => ['nullable', 'string', 'max:500'],

            'phone' => ['nullable', 'string', 'max:50'],

            'email' => ['nullable', 'email', 'max:150'],

            'copyright_text' => ['nullable', 'string', 'max:500'],

            'map_embed_url' => [
                'nullable',
                'url:http,https',
                'max:1000',
            ],

            'show_social_links' => ['sometimes', 'boolean'],

            'show_quick_links' => ['sometimes', 'boolean'],

            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
