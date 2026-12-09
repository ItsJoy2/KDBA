<?php

namespace App\Http\Requests\Cms;

use App\Models\Cms\CommitteeDesignation;
use Illuminate\Validation\Validator;

class CommitteeBoardRequest extends CmsFormRequest
{
    public function rules(): array
    {
        return [
            'committee_term_id' => [
                'required',
                'integer',
                'exists:committee_terms,id',
            ],

            'members' => [
                'required',
                'array',
                'min:1',
            ],

            'members.*.user_id' => [
                'required',
                'integer',
                'distinct',
                'exists:users,id',
            ],

            'members.*.committee_designation_id' => [
                'required',
                'integer',
                'exists:committee_designations,id',
            ],

            'members.*.sort_order' => [
                'required',
                'integer',
                'min:0',
            ],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $members = collect($this->input('members', []));

                $designationIds = $members
                    ->pluck('committee_designation_id')
                    ->unique()
                    ->values();

                $presidentIds = CommitteeDesignation::query()
                    ->whereIn('id', $designationIds)
                    ->where('is_active', true)
                    ->where('is_president', true)
                    ->pluck('id');

                $presidentCount = $members
                    ->whereIn(
                        'committee_designation_id',
                        $presidentIds->all()
                    )
                    ->count();

                if ($presidentCount > 1) {
                    $validator->errors()->add(
                        'members',
                        'Only one President is allowed in a committee term.'
                    );
                }

                $activeCount = CommitteeDesignation::query()
                    ->whereIn('id', $designationIds)
                    ->where('is_active', true)
                    ->count();

                if ($activeCount !== $designationIds->count()) {
                    $validator->errors()->add(
                        'members',
                        'One or more selected designations are inactive.'
                    );
                }
            },
        ];
    }
}
