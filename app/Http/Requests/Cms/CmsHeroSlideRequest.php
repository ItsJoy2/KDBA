<?php

namespace App\Http\Requests\Cms;

use Illuminate\Validation\Validator;

class CmsHeroSlideRequest extends CmsFormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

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

            'background_image' => [
                $this->isMethod('POST') ? 'required' : 'nullable',
                'file',
                'mimes:jpg,jpeg,png,webp,mp4,webm',
                'max:51200',
            ],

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

    /**
     * Apply separate file-size limits for images and videos.
     */
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $file = $this->file('background_image');

            if (!$file || !$file->isValid()) {
                return;
            }

            $extension = strtolower(
                $file->getClientOriginalExtension()
            );

            $isVideo = in_array(
                $extension,
                ['mp4', 'webm'],
                true
            );

            $maxSizeInBytes = $isVideo
                ? 50 * 1024 * 1024
                : 5 * 1024 * 1024;

            if ($file->getSize() > $maxSizeInBytes) {
                $validator->errors()->add(
                    'background_image',
                    $isVideo
                        ? 'Background video must not exceed 50MB.'
                        : 'Background image must not exceed 5MB.'
                );
            }
        });
    }

    public function attributes(): array
    {
        return [
            'title' => 'hero title',
            'subtitle' => 'hero subtitle',
            'background_image' => 'background image or video',
            'background_style' => 'background style',
            'background_color' => 'background color',
            'primary_button_text' => 'primary button text',
            'primary_button_url' => 'primary button URL',
            'secondary_button_text' => 'secondary button text',
            'secondary_button_url' => 'secondary button URL',
            'sort_order' => 'sort order',
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Please enter a hero title.',

            'background_image.required' =>
                'Please select a background image or video.',

            'background_image.uploaded' =>
                'The background image or video failed to upload. Check your server upload limits and try again.',

            'background_image.file' =>
                'Please upload a valid background file.',

            'background_image.mimes' =>
                'Only JPG, JPEG, PNG, WEBP, MP4 and WEBM files are allowed.',

            'background_image.max' =>
                'The background file must not exceed 50MB.',
        ];
    }
}
