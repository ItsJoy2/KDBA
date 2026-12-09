<?php

namespace App\Http\Requests\Cms;

class CmsEmergencyContactRequest extends CmsFormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'],

            'contact_number' => [
                'required',
                'string',
                'max:50',
            ],

            'alternative_number' => [
                'nullable',
                'string',
                'max:50',
            ],

            'description' => ['nullable', 'string', 'max:500'],

            'icon' => ['nullable', 'string', 'max:100'],

            'sort_order' => ['nullable', 'integer', 'min:0'],

            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
