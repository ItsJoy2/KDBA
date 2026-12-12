<?php

namespace App\Http\Requests\Cms;

use Illuminate\Validation\Rule;

class CmsLeadershipMessageRequest extends CmsFormRequest
{
    public function rules(): array
    {
        return [
            'user_id' => [
                'nullable',
                'integer',
                'exists:users,id',
            ],
            'position' => [
                'required',
                'string',
                Rule::in([
                    'president',
                    'general_secretary',
                ]),
            ],
            'person_name' => [
                'required',
                'string',
                'max:200',
            ],
            'designation' => [
                'required',
                'in:President,General Secretary',
            ],
            'photo' => $this->imageRules(),
            'title' => [
                'nullable',
                'string',
                'max:250',
            ],
            'message' => [
                'required',
                'string',
                'max:100000',
            ],
            'effective_from' => [
                'nullable',
                'date',
            ],
            'effective_until' => [
                'nullable',
                'date',
                'after_or_equal:effective_from',
            ],
            'is_active' => [
                'sometimes',
                'boolean',
            ],
        ];
    }
}
