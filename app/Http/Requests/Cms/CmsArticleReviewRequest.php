<?php

namespace App\Http\Requests\Cms;

use Illuminate\Validation\Rule;

class CmsArticleReviewRequest extends CmsFormRequest
{
    public function rules(): array
    {
        return [
            'action' => [
                'required',
                Rule::in([
                    'publish',
                    'reject',
                ]),
            ],

            'rejection_note' => [
                'nullable',
                'required_if:action,reject',
                'string',
                'max:5000',
            ],
        ];
    }
}
