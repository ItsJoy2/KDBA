<?php

namespace App\Http\Requests\Cms;

class CmsStatisticRequest extends CmsFormRequest
{
    public function rules(): array
    {
        return [
            'label' => ['required', 'string', 'max:150'],

            'value' => ['required', 'string', 'max:100'],

            'suffix' => ['nullable', 'string', 'max:30'],

            'icon' => ['nullable', 'string', 'max:100'],

            'sort_order' => ['nullable', 'integer', 'min:0'],

            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
