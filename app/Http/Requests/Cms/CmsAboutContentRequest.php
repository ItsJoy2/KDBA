<?php

namespace App\Http\Requests\Cms;

use Illuminate\Validation\Rule;

class CmsAboutContentRequest extends CmsFormRequest
{
    public function rules(): array
    {
        $aboutId = $this->routeId('about');

        return [
            'section_key' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-z0-9_-]+$/',
                Rule::unique('cms_about_contents', 'section_key')
                    ->ignore($aboutId),
            ],

            'title' => ['nullable', 'string', 'max:250'],
            'subtitle' => ['nullable', 'string', 'max:500'],
            'content' => ['nullable', 'string', 'max:1000000'],

            'short_description' => [
                'nullable',
                'string',
                'max:10000',
            ],

            'image' => $this->imageRules(),
            'cover_image' => $this->imageRules(),

            'mission' => ['nullable', 'string', 'max:50000'],
            'vision' => ['nullable', 'string', 'max:50000'],

            'excerpt_length' => [
                'required',
                'integer',
                'min:50',
                'max:2000',
            ],

            'is_active' => ['sometimes', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'section_key' => 'section key',
            'short_description' => 'short description',
            'cover_image' => 'cover image',
            'excerpt_length' => 'excerpt length',
        ];
    }
}
