<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use App\Models\Cms\CmsAboutContent;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AboutController extends Controller
{
    public function index(): View
    {

        $sections = CmsAboutContent::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get()
            ->keyBy('section_key');

        $coreValues = $sections
            ->filter(fn ($section, $key) => str_starts_with($key, 'core-value-'))
            ->values();

        $statistics = $sections
            ->filter(fn ($section, $key) => str_starts_with($key, 'statistic-'))
            ->values();

        $missionVision = $sections->get('mission-vision');


        $currentCommitteeTerm = DB::table('committee_terms')
            ->where('is_active', true)
            ->orderByDesc('is_current')
            ->orderByDesc('start_year')
            ->orderByDesc('id')
            ->first();


        $currentCommitteeGroups = collect();

        if ($currentCommitteeTerm) {
            $members = DB::table('committee_members')
                ->join(
                    'users',
                    'users.id',
                    '=',
                    'committee_members.user_id'
                )
                ->join(
                    'committee_designations',
                    'committee_designations.id',
                    '=',
                    'committee_members.designation_id'
                )
                ->where(
                    'committee_members.committee_term_id',
                    $currentCommitteeTerm->id
                )
                ->select([
                    'committee_members.id',
                    'committee_members.user_id',
                    'committee_members.designation_id',
                    'committee_members.sort_order as member_sort_order',

                    'users.full_name',
                    'users.photo',

                    'committee_designations.name as designation_name',
                    'committee_designations.slug as designation_slug',
                    'committee_designations.sort_order as designation_sort_order',
                    'committee_designations.is_president',
                ])
                ->orderBy('committee_designations.sort_order')
                ->orderBy('committee_members.sort_order')
                ->orderBy('committee_members.id')
                ->get();

            $members = $members->map(function ($member) {
                return (object) [
                    'id' => $member->id,
                    'user_id' => $member->user_id,
                    'designation_id' => $member->designation_id,
                    'sort_order' => $member->member_sort_order,

                    'user' => (object) [
                        'full_name' => $member->full_name,
                        'photo' => $member->photo,
                    ],

                    'designation' => (object) [
                        'name' => $member->designation_name,
                        'slug' => $member->designation_slug,
                        'sort_order' => $member->designation_sort_order,
                        'is_president' => (bool) $member->is_president,
                    ],
                ];
            });

            $currentCommitteeGroups = $members
                ->groupBy('designation_id')
                ->map(function (Collection $group) {
                    return (object) [
                        'designation' => $group->first()->designation,
                        'members' => $group->values(),
                    ];
                })
                ->values();
        }

        return view('cms.pages.about', compact(
            'sections',
            'coreValues',
            'statistics',
            'missionVision',
            'currentCommitteeTerm',
            'currentCommitteeGroups'
        ));
    }
}
