<?php

namespace App\Http\Requests\Cms;

use Illuminate\Validation\Rule;

class CmsCoreValueRequest extends CmsFormRequest
{
    public function rules(): array
    {
        $valueId = $this->routeId('value');

        return [
            'title' => ['required', 'string', 'max:150'],

            'slug' => [
                'required',
                'string',
                'max:180',
                'alpha_dash',
                Rule::unique('cms_core_values', 'slug')
                    ->ignore($valueId),
            ],

            'description' => ['nullable', 'string', 'max:3000'],

            'icon' => ['nullable', 'string', 'max:100'],

            'image' => $this->imageRules(),

            'sort_order' => ['nullable', 'integer', 'min:0'],

            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
