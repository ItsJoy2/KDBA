<?php

namespace App\Http\Controllers\Admin\Cms;

use App\Http\Controllers\Controller;
use App\Http\Requests\Cms\CommitteeBoardRequest;
use App\Http\Requests\Cms\CommitteeDesignationRequest;
use App\Http\Requests\Cms\CommitteeTermRequest;
use App\Models\Cms\CommitteeDesignation;
use App\Models\Cms\CommitteeTerm;
use App\Models\User;
use App\Services\Cms\CommitteeManagementService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CommitteeController extends Controller
{
    public function __construct(
        protected CommitteeManagementService $committeeService
    ) {
    }

    /**
     * Committee administration dashboard.
     */
    public function index(): View
    {
        return view('admin.cms.committee.index', [
            'terms' => $this->committeeService->terms(),
            'currentTerm' => $this->committeeService->currentTerm(),
            'designations' => $this->committeeService->designations(),
        ]);
    }

    /**
     * Display create committee term form.
     */
    public function createTerm(): View
    {
        return view('admin.cms.committee.terms.create');
    }

    /**
     * Store a new committee term.
     */
    public function storeTerm(
        CommitteeTermRequest $request
    ): RedirectResponse {
        $term = $this->committeeService->createTerm(
            $request->validated()
        );

        return redirect()
            ->route('admin.cms.committee.edit', $term)
            ->with('success', 'Committee term created successfully.');
    }

    /**
     * Display committee term edit form.
     */
    public function editTerm(CommitteeTerm $term): View
    {
        return view('admin.cms.committee.terms.edit', [
            'term' => $term,
        ]);
    }

    /**
     * Update committee term.
     */
    public function updateTerm(
        CommitteeTermRequest $request,
        CommitteeTerm $term
    ): RedirectResponse {
        $this->committeeService->updateTerm(
            $term,
            $request->validated()
        );

        return redirect()
            ->route('admin.cms.committee.terms.edit', $term)
            ->with('success', 'Committee term updated successfully.');
    }

    /**
     * Mark a committee term as current.
     */
    public function setCurrent(
        CommitteeTerm $term
    ): RedirectResponse {
        $this->committeeService->setCurrentTerm($term);

        return back()->with(
            'success',
            'Current committee updated successfully.'
        );
    }

    /**
     * Delete a committee term.
     */
    public function destroyTerm(
        CommitteeTerm $term
    ): RedirectResponse {
        $this->committeeService->deleteTerm($term);

        return redirect()
            ->route('admin.cms.committee.index')
            ->with('success', 'Committee term deleted successfully.');
    }

    /**
     * Display committee board builder.
     */
    public function edit(CommitteeTerm $term): View
    {
        $term->load([
            'members.user',
            'members.designation',
        ]);

        $eligibleMembers = User::query()
            ->whereIn('member_status', [
                'member',
                'life_member',
            ])
            ->where('approval_status', 'approved')
            ->select([
                'id',
                'full_name',
                'email',
                'membership_number',
            ])
            ->orderBy('full_name')
            ->get();

        return view('admin.cms.committee.board', [
            'term' => $term,
            'designations' => $this->committeeService->designations(),
            'members' => $term->members,
            'eligibleMembers' => $eligibleMembers,
        ]);
    }

    /**
     * Save committee board assignments.
     */

    public function updateBoard(
        CommitteeBoardRequest $request,
        CommitteeTerm $term
    ): RedirectResponse {
        $data = $request->validated();

        abort_unless(
            (int) $data['committee_term_id'] === (int) $term->id,
            422,
            'Invalid committee term.'
        );

        // Map request field to the actual database foreign key.
        $members = collect($data['members'])
            ->map(function (array $member): array {
                $member['designation_id'] = $member['committee_designation_id'];

                unset($member['committee_designation_id']);

                return $member;
            })
            ->values()
            ->all();

        $this->committeeService->saveBoard(
            $term,
            $members
        );

        return redirect()
            ->route('admin.cms.committee.edit', $term)
            ->with('success', 'Committee board saved successfully.');
    }


    /**
     * Display committee designations.
     */
    public function designations(): View
    {
        return view('admin.cms.committee.designations.index', [
            'designations' => CommitteeDesignation::query()
                ->withCount('members')
                ->ordered()
                ->get(),
        ]);
    }

    /**
     * Store a designation.
     */
    public function storeDesignation(
        CommitteeDesignationRequest $request
    ): RedirectResponse {
        $this->committeeService->createDesignation(
            $request->validated()
        );

        return back()->with(
            'success',
            'Designation created successfully.'
        );
    }

    /**
     * Update a designation.
     */
    public function updateDesignation(
        CommitteeDesignationRequest $request,
        CommitteeDesignation $designation
    ): RedirectResponse {
        $this->committeeService->updateDesignation(
            $designation,
            $request->validated()
        );

        return back()->with(
            'success',
            'Designation updated successfully.'
        );
    }

    /**
     * Delete a designation.
     */
    public function destroyDesignation(
        CommitteeDesignation $designation
    ): RedirectResponse {
        $this->committeeService->deleteDesignation($designation);

        return back()->with(
            'success',
            'Designation deleted successfully.'
        );
    }
}
