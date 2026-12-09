<?php

namespace App\Http\Requests\Cms;

use Illuminate\Validation\Rule;

class CmsNoticeRequest extends CmsFormRequest
{
    public function rules(): array
    {
        $noticeId = $this->routeId('notice');

        return [
            'title' => [
                'required',
                'string',
                'max:250',
            ],

            'slug' => [
                'required',
                'string',
                'max:280',
                'alpha_dash',
                Rule::unique('cms_notices', 'slug')
                    ->ignore($noticeId),
            ],

            'content' => [
                'nullable',
                'string',
                'max:100000',
            ],

            'attachment_path' => [
                ...$this->pdfRules(),
            ],

            'published_at' => [
                'nullable',
                'date',
            ],

            'expires_at' => [
                'nullable',
                'date',
                'after_or_equal:published_at',
            ],

            'is_pinned' => [
                'sometimes',
                'boolean',
            ],

            'is_active' => [
                'sometimes',
                'boolean',
            ],
        ];
    }
}
