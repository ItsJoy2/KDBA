<?php

namespace App\Http\Requests\Cms;

use Illuminate\Validation\Rule;

class CommitteeDesignationRequest extends CmsFormRequest
{
    public function rules(): array
    {
        $designationId = $this->routeId('designation');

        return [
            'title' => [
                'required',
                'string',
                'max:150',
            ],

            'slug' => [
                'required',
                'string',
                'max:180',
                'alpha_dash',
                Rule::unique(
                    'committee_designations',
                    'slug'
                )->ignore($designationId),
            ],

            'sort_order' => [
                'required',
                'integer',
                'min:0',
            ],

            'is_president' => [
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
