<?php

namespace App\Http\Requests\Cms;

use Illuminate\Foundation\Http\FormRequest;

class CommitteeTermRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'start_year' => [
                'required',
                'integer',
                'min:1900',
                'max:2200',
            ],

            'end_year' => [
                'required',
                'integer',
                'gte:start_year',
                'max:2200',
            ],

            'description' => [
                'nullable',
                'string',
                'max:5000',
            ],

            'start_date' => [
                'nullable',
                'date',
            ],

            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
            ],

            'is_current' => [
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
