<?php

namespace App\Http\Requests\Cms;

class CmsHeroSlideRequest extends CmsFormRequest
{
    public function rules(): array
    {
        return [
            'title' => [
                'required',
                'string',
                'max:250',
            ],

            'subtitle' => [
                'nullable',
                'string',
                'max:3000',
            ],

            'background_image' => $this->imageRules(),

            'background_style' => [
                'nullable',
                'string',
                'max:100',
            ],

            'background_color' => [
                'nullable',
                'string',
                'max:50',
            ],

            'primary_button_text' => [
                'nullable',
                'string',
                'max:100',
            ],

            'primary_button_url' => $this->safeUrlRules(),

            'primary_button_new_tab' => [
                'sometimes',
                'boolean',
            ],

            'secondary_button_text' => [
                'nullable',
                'string',
                'max:100',
            ],

            'secondary_button_url' => $this->safeUrlRules(),

            'secondary_button_new_tab' => [
                'sometimes',
                'boolean',
            ],

            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'is_active' => [
                'sometimes',
                'boolean',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'hero title',
            'subtitle' => 'hero subtitle',
            'background_image' => 'background image',
            'background_style' => 'background style',
            'background_color' => 'background color',
            'primary_button_text' => 'primary button text',
            'primary_button_url' => 'primary button URL',
            'secondary_button_text' => 'secondary button text',
            'secondary_button_url' => 'secondary button URL',
            'sort_order' => 'sort order',
        ];
    }
}
