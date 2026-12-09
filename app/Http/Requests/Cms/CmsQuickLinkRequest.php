<?php

namespace App\Http\Requests\Cms;

class CmsQuickLinkRequest extends CmsFormRequest
{
    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:100'],

            'route_name' => ['nullable', 'string', 'max:150'],

            'url' => [
                'nullable',
                'string',
                'max:500',
                'required_without:route_name',
            ],

            'open_in_new_tab' => ['sometimes', 'boolean'],

            'sort_order' => ['nullable', 'integer', 'min:0'],

            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
