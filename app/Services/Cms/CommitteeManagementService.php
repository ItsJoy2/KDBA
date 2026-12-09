<?php

namespace App\Services\Cms;

use App\Models\Cms\CommitteeDesignation;
use App\Models\Cms\CommitteeMember;
use App\Models\Cms\CommitteeTerm;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CommitteeManagementService
{
    /**
     * Get all committee terms.
     */
    public function terms(): LengthAwarePaginator
    {
        return CommitteeTerm::query()
            ->withCount('members')
            ->latestFirst()
            ->paginate(15)
            ->withQueryString();
    }

    /**
     * Get the current active committee.
     */
    public function currentTerm(): ?CommitteeTerm
    {
        $query = CommitteeTerm::query()
            ->where('is_active', true)
            ->with([
                'members.user',
                'members.designation',
            ]);

        return (clone $query)
            ->where('is_current', true)
            ->latestFirst()
            ->first()
            ?? $query->latestFirst()->first();
    }

    /**
     * Generate committee term label from years.
     *
     * Example: 2026-2027
     */
    protected function generateTermLabel(array $data): string
    {
        $startYear = (int) $data['start_year'];
        $endYear = (int) $data['end_year'];

        if ($startYear < 1900 || $startYear > 2200) {
            throw ValidationException::withMessages([
                'start_year' => 'Please provide a valid start year.',
            ]);
        }

        if ($endYear < $startYear || $endYear > 2200) {
            throw ValidationException::withMessages([
                'end_year' => 'End year must be greater than or equal to start year.',
            ]);
        }

        return sprintf('%d-%d', $startYear, $endYear);
    }

    /**
     * Create committee term.
     */
    public function createTerm(array $data): CommitteeTerm
    {
        return DB::transaction(function () use ($data) {
            $isCurrent = (bool) ($data['is_current'] ?? false);
            $isActive = (bool) ($data['is_active'] ?? true);

            if ($isCurrent && ! $isActive) {
                throw ValidationException::withMessages([
                    'is_current' => 'An inactive committee cannot be set as current.',
                ]);
            }

            $termLabel = $this->generateTermLabel($data);

            $exists = CommitteeTerm::query()
                ->where('term_label', $termLabel)
                ->exists();

            if ($exists) {
                throw ValidationException::withMessages([
                    'start_year' => 'This committee term already exists.',
                ]);
            }

            if ($isCurrent) {
                $this->lockCurrentTermSelection();

                CommitteeTerm::query()
                    ->where('is_current', true)
                    ->update([
                        'is_current' => false,
                    ]);
            }

            return CommitteeTerm::create([
                'start_year' => (int) $data['start_year'],
                'end_year' => (int) $data['end_year'],
                'term_label' => $termLabel,
                'description' => $data['description'] ?? null,
                'start_date' => $data['start_date'] ?? null,
                'end_date' => $data['end_date'] ?? null,
                'is_current' => $isCurrent,
                'is_active' => $isActive,
                'created_by' => auth()->id(),
            ]);
        });
    }

    /**
     * Update committee term.
     */
    public function updateTerm(
        CommitteeTerm $term,
        array $data
    ): CommitteeTerm {
        return DB::transaction(function () use ($term, $data) {
            $lockedTerm = CommitteeTerm::query()
                ->whereKey($term->id)
                ->lockForUpdate()
                ->firstOrFail();

            $isCurrent = (bool) ($data['is_current'] ?? false);
            $isActive = (bool) ($data['is_active'] ?? true);

            if ($isCurrent && ! $isActive) {
                throw ValidationException::withMessages([
                    'is_current' => 'An inactive committee cannot be set as current.',
                ]);
            }

            $termLabel = $this->generateTermLabel($data);

            $duplicate = CommitteeTerm::query()
                ->where('term_label', $termLabel)
                ->where('id', '!=', $lockedTerm->id)
                ->exists();

            if ($duplicate) {
                throw ValidationException::withMessages([
                    'start_year' => 'This committee term already exists.',
                ]);
            }

            if ($isCurrent) {
                $this->lockCurrentTermSelection();

                CommitteeTerm::query()
                    ->where('is_current', true)
                    ->where('id', '!=', $lockedTerm->id)
                    ->update([
                        'is_current' => false,
                    ]);
            }

            $lockedTerm->fill([
                'start_year' => (int) $data['start_year'],
                'end_year' => (int) $data['end_year'],
                'term_label' => $termLabel,
                'description' => $data['description'] ?? null,
                'start_date' => $data['start_date'] ?? null,
                'end_date' => $data['end_date'] ?? null,
                'is_current' => $isCurrent,
                'is_active' => $isActive,
            ]);

            $lockedTerm->save();

            return $lockedTerm->refresh();
        });
    }

    /**
     * Set a committee term as current.
     */
    public function setCurrentTerm(
        CommitteeTerm $term
    ): CommitteeTerm {
        return DB::transaction(function () use ($term) {
            $this->lockCurrentTermSelection();

            $lockedTerm = CommitteeTerm::query()
                ->whereKey($term->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $lockedTerm->is_active) {
                throw ValidationException::withMessages([
                    'term_label' => 'An inactive committee cannot be set as current.',
                ]);
            }

            CommitteeTerm::query()
                ->where('is_current', true)
                ->where('id', '!=', $lockedTerm->id)
                ->update([
                    'is_current' => false,
                ]);

            $lockedTerm->update([
                'is_current' => true,
            ]);

            return $lockedTerm->refresh();
        });
    }

    /**
     * Lock a stable database row to serialize current-term changes.
     *
     * The first user row is used as a shared lock target.
     */
    protected function lockCurrentTermSelection(): void
    {
        DB::table('users')
            ->orderBy('id')
            ->lockForUpdate()
            ->first();
    }

    /**
     * Delete committee term.
     */
    public function deleteTerm(CommitteeTerm $term): void
    {
        DB::transaction(function () use ($term) {
            $lockedTerm = CommitteeTerm::query()
                ->whereKey($term->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedTerm->is_current) {
                throw ValidationException::withMessages([
                    'term_label' => 'Set another committee as current before deleting this term.',
                ]);
            }

            $lockedTerm->delete();
        });
    }

    /**
     * Replace the complete committee board.
     */
    public function saveBoard(
        CommitteeTerm $term,
        array $members
    ): Collection {
        return DB::transaction(function () use ($term, $members) {
            $lockedTerm = CommitteeTerm::query()
                ->whereKey($term->id)
                ->lockForUpdate()
                ->firstOrFail();

            $members = collect($members)->values();

            $userIds = $members
                ->pluck('user_id')
                ->map(fn ($id) => (int) $id);

            if ($userIds->unique()->count() !== $userIds->count()) {
                throw ValidationException::withMessages([
                    'members' => 'A member cannot be assigned more than once in the same committee.',
                ]);
            }

            $designationIds = $members
                ->pluck('designation_id')
                ->map(fn ($id) => (int) $id)
                ->unique()
                ->values();

            $designations = CommitteeDesignation::query()
                ->whereIn('id', $designationIds)
                ->where('is_active', true)
                ->lockForUpdate()
                ->get();

            if ($designations->count() !== $designationIds->count()) {
                throw ValidationException::withMessages([
                    'members' => 'One or more designations are invalid or inactive.',
                ]);
            }

            $presidentDesignationIds = $designations
                ->where('is_president', true)
                ->pluck('id');

            $presidentCount = $members
                ->filter(fn ($member) => $presidentDesignationIds->contains(
                    (int) $member['designation_id']
                ))
                ->count();

            if ($presidentCount > 1) {
                throw ValidationException::withMessages([
                    'members' => 'Only one President is allowed in a committee term.',
                ]);
            }

            $users = User::query()
                ->whereIn('id', $userIds)
                ->lockForUpdate()
                ->get();

            if ($users->count() !== $userIds->count()) {
                throw ValidationException::withMessages([
                    'members' => 'One or more selected members do not exist.',
                ]);
            }

            $this->validateEligibleUsers($users);

            CommitteeMember::query()
                ->where('committee_term_id', $lockedTerm->id)
                ->delete();

            if ($members->isNotEmpty()) {
                $rows = $members
                    ->map(function (array $member, int $index) use ($lockedTerm) {
                        return [
                            'committee_term_id' => $lockedTerm->id,
                            'user_id' => (int) $member['user_id'],
                            'designation_id' => (int) $member['designation_id'],
                            'sort_order' => (int) (
                                $member['sort_order'] ?? ($index + 1)
                            ),
                            'remarks' => $member['remarks'] ?? null,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    })
                    ->all();

                CommitteeMember::insert($rows);
            }

            return CommitteeMember::query()
                ->where('committee_term_id', $lockedTerm->id)
                ->with([
                    'user',
                    'designation',
                ])
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();
        });
    }

    /**
     * Validate eligible association members.
     */
    protected function validateEligibleUsers(Collection $users): void
    {
        $invalidUsers = $users->filter(function (User $user) {
            return ! in_array(
                $user->member_status,
                ['member', 'life_member'],
                true
            );
        });

        if ($invalidUsers->isNotEmpty()) {
            throw ValidationException::withMessages([
                'members' => 'Only eligible association members can be assigned to a committee.',
            ]);
        }
    }

    /**
     * Get ordered active designations.
     */
    public function designations(): Collection
    {
        return CommitteeDesignation::query()
            ->where('is_active', true)
            ->ordered()
            ->get();
    }

    /**
     * Create designation.
     */
    public function createDesignation(array $data): CommitteeDesignation
    {
        return DB::transaction(function () use ($data) {
            return CommitteeDesignation::create($data);
        });
    }

    /**
     * Update designation.
     */
    public function updateDesignation(
        CommitteeDesignation $designation,
        array $data
    ): CommitteeDesignation {
        return DB::transaction(function () use ($designation, $data) {
            $lockedDesignation = CommitteeDesignation::query()
                ->whereKey($designation->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedDesignation->update($data);

            return $lockedDesignation->refresh();
        });
    }

    /**
     * Delete designation only when unused.
     */
    public function deleteDesignation(
        CommitteeDesignation $designation
    ): void {
        DB::transaction(function () use ($designation) {
            $lockedDesignation = CommitteeDesignation::query()
                ->whereKey($designation->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($lockedDesignation->members()->exists()) {
                throw ValidationException::withMessages([
                    'designation' => 'This designation is assigned to existing committee members and cannot be deleted.',
                ]);
            }

            $lockedDesignation->delete();
        });
    }

}
