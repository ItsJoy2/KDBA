<?php

namespace App\Http\Controllers\Cms;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class CommitteePageController extends Controller
{
    public function index(): View
    {
        return $this->renderCommittee();
    }

    public function term(int $term): View
    {
        return $this->renderCommittee($term);
    }

    private function renderCommittee(?int $selectedTermId = null): View
    {
        // Get all active committee terms.
        $terms = DB::table('committee_terms')
            ->where('is_active', 1)
            ->orderByDesc('start_year')
            ->orderByDesc('id')
            ->get();

        if ($terms->isEmpty()) {
            return view('cms.pages.committees', [
                'currentTerm' => null,
                'selectedTerm' => null,
                'tabTerms' => collect(),
                'archiveTerms' => collect(),
                'designationGroups' => collect(),
            ]);
        }

        // Resolve current committee.
        $currentTerm = $terms->first(
            fn ($item) => (bool) $item->is_current
        ) ?? $terms->first();

        // Default to current committee.
        $selectedTermId ??= (int) $currentTerm->id;

        // Fetch selected term directly from database.
        $selectedTerm = DB::table('committee_terms')
            ->where('id', $selectedTermId)
            ->where('is_active', 1)
            ->first();

        if (! $selectedTerm) {
            throw new NotFoundHttpException(
                'Committee term not found.'
            );
        }

        // Load all members assigned to the selected term.
        $members = DB::table('committee_members')
            ->join(
                'users',
                'committee_members.user_id',
                '=',
                'users.id'
            )
            ->join(
                'committee_designations',
                'committee_members.designation_id',
                '=',
                'committee_designations.id'
            )
            ->where(
                'committee_members.committee_term_id',
                $selectedTermId
            )
            ->select([
                'committee_members.id',
                'committee_members.committee_term_id',
                'committee_members.user_id',
                'committee_members.designation_id',
                'committee_members.sort_order',
                'committee_members.remarks',

                'users.full_name as user_full_name',
                'users.photo as user_photo',

                'committee_designations.name as designation_name',
                'committee_designations.slug as designation_slug',
                'committee_designations.sort_order as designation_sort_order',
                'committee_designations.is_president',
            ])
            ->orderBy('committee_designations.sort_order')
            ->orderBy('committee_members.sort_order')
            ->orderBy('committee_members.id')
            ->get()
            ->map(function ($member) {
                $photoUrl = $this->getMemberPhotoUrl(
                    $member->user_photo
                );

                return (object) [
                    'id' => $member->id,
                    'committee_term_id' => $member->committee_term_id,
                    'user_id' => $member->user_id,
                    'designation_id' => $member->designation_id,
                    'sort_order' => $member->sort_order,
                    'remarks' => $member->remarks,

                    'user' => (object) [
                        'id' => $member->user_id,
                        'full_name' => $member->user_full_name,
                        'photo' => $member->user_photo,
                        'photo_url' => $photoUrl,
                    ],

                    'designation' => (object) [
                        'id' => $member->designation_id,
                        'name' => $member->designation_name,
                        'slug' => $member->designation_slug,
                        'sort_order' => $member->designation_sort_order,
                        'is_president' => (bool) $member->is_president,
                    ],
                ];
            });

        // Group members by designation.
        $designationGroups = $members
            ->groupBy('designation_id')
            ->map(function (Collection $group) {
                return (object) [
                    'designation' => $group->first()->designation,
                    'members' => $group->values(),
                ];
            })
            ->values();

        // Attach members to selected term.
        $selectedTerm->members = $members;
        $selectedTerm->members_count = $members->count();

        return view('cms.pages.committees', [
            'currentTerm' => $currentTerm,
            'selectedTerm' => $selectedTerm,
            'tabTerms' => $terms->take(5)->values(),
            'archiveTerms' => $terms->values(),
            'designationGroups' => $designationGroups,
        ]);
    }

    /**
     * Convert private member photo into a Base64 data URI.
     */
    private function getMemberPhotoUrl(?string $photo): ?string
    {
        if (blank($photo)) {
            return null;
        }

        $storedPath = str_replace(
            '\\',
            '/',
            trim($photo)
        );

        $filename = basename($storedPath);

        if (
            $filename === ''
            || in_array($filename, ['.', '..'], true)
        ) {
            return null;
        }

        $photoPath = 'members/photos/' . $filename;

        $disk = Storage::disk('local');

        if (! $disk->exists($photoPath)) {
            return null;
        }

        $mimeType = $disk->mimeType($photoPath);

        $allowedMimeTypes = [
            'image/jpeg',
            'image/png',
            'image/webp',
            'image/gif',
        ];

        if (! in_array($mimeType, $allowedMimeTypes, true)) {
            return null;
        }

        $contents = $disk->get($photoPath);

        return 'data:' . $mimeType . ';base64,'
            . base64_encode($contents);
    }
}
