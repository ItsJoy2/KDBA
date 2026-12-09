<?php

namespace App\Http\Requests\Cms;

class CmsSocialLinkRequest extends CmsFormRequest
{
    public function rules(): array
    {
        return [
            'platform' => ['required', 'string', 'max:50'],

            'label' => ['nullable', 'string', 'max:100'],

            'url' => ['required', 'url:http,https', 'max:500'],

            'icon' => ['nullable', 'string', 'max:100'],

            'sort_order' => ['nullable', 'integer', 'min:0'],

            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
