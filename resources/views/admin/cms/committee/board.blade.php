
@extends('layouts.app')

@section('title', 'Manage Committee Board')

@section('content')
    <div class="container-fluid py-3">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h1 class="h3 mb-1">Committee Board</h1>
                <p class="text-muted mb-0">
                    Term: <strong>{{ $term->term }}</strong>
                </p>
            </div>

            <a href="{{ route('admin.cms.committee.index') }}"
               class="btn btn-outline-secondary">
                Back to Terms
            </a>
        </div>

        @include('components.global-feedback')

        <div class="card border-0 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center py-3">
                <h2 class="h5 mb-0">Assigned Members</h2>

                <button type="button" class="btn btn-sm btn-outline-primary"
                        id="add-member-row">
                    <i class="bi bi-plus-lg me-1"></i> Add Member
                </button>
            </div>

            <div class="card-body">
                <form method="POST"
                      action="{{ route('admin.cms.committee.board.update', $term) }}"
                      id="committee-board-form">
                    @csrf
                    @method('PUT')

                    <input type="hidden" name="committee_term_id"
                           value="{{ $term->id }}">

                    <div id="committee-members">
                        @forelse ($term->members as $index => $assignedMember)
                            <div class="committee-member-row border rounded p-3 mb-3">
                                <div class="row g-3 align-items-end">
                                    <div class="col-lg-5">
                                        <label class="form-label">Search Member</label>

                                        <input type="search"
                                               class="form-control member-search"
                                               placeholder="Search by name, email or phone"
                                               autocomplete="off">

                                        <select name="members[{{ $index }}][user_id]"
                                                class="form-select member-select mt-2"
                                                required>
                                            @if ($assignedMember->user)
                                                <option value="{{ $assignedMember->user->id }}" selected>
                                                    {{ $assignedMember->user->name }}
                                                    @if ($assignedMember->user->phone)
                                                        — {{ $assignedMember->user->phone }}
                                                    @endif
                                                </option>
                                            @endif
                                        </select>

                                        <div class="member-search-results small mt-1"
                                             aria-live="polite"></div>
                                    </div>

                                    <div class="col-lg-4">
                                        <label class="form-label">Designation</label>

                                        <select name="members[{{ $index }}][committee_designation_id]"
                                                class="form-select"
                                                required>
                                            <option value="">Select designation</option>

                                            @foreach ($designations as $designation)
                                                @if ($designation->is_active)
                                                    <option value="{{ $designation->id }}"
                                                        @selected($assignedMember->committee_designation_id == $designation->id)>
                                                        {{ $designation->title }}
                                                        @if ($designation->is_president)
                                                            (President)
                                                        @endif
                                                    </option>
                                                @endif
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-lg-2">
                                        <label class="form-label">Display Order</label>

                                        <input type="number"
                                               name="members[{{ $index }}][sort_order]"
                                               class="form-control"
                                               min="0"
                                               value="{{ $assignedMember->sort_order }}"
                                               required>
                                    </div>

                                    <div class="col-lg-1">
                                        <button type="button"
                                                class="btn btn-outline-danger remove-member-row w-100"
                                                aria-label="Remove member">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-muted" id="empty-members-message">
                                No members assigned yet. Use Add Member to build the committee.
                            </p>
                        @endforelse
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Save Committee Board
                        </button>

                        <a href="{{ route('admin.cms.committee.index') }}"
                           class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <template id="committee-member-template">
        <div class="committee-member-row border rounded p-3 mb-3">
            <div class="row g-3 align-items-end">
                <div class="col-lg-5">
                    <label class="form-label">Search Member</label>

                    <input type="search"
                           class="form-control member-search"
                           placeholder="Search by name, email or phone"
                           autocomplete="off">

                    <select class="form-select member-select mt-2" required>
                        <option value="">Select a member</option>
                    </select>

                    <div class="member-search-results small mt-1"
                         aria-live="polite"></div>
                </div>

                <div class="col-lg-4">
                    <label class="form-label">Designation</label>

                    <select class="form-select designation-select" required>
                        <option value="">Select designation</option>

                        @foreach ($designations as $designation)
                            @if ($designation->is_active)
                                <option value="{{ $designation->id }}">
                                    {{ $designation->title }}
                                    @if ($designation->is_president)
                                        (President)
                                    @endif
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2">
                    <label class="form-label">Display Order</label>
                    <input type="number" class="form-control order-input"
                           min="0" value="0" required>
                </div>

                <div class="col-lg-1">
                    <button type="button"
                            class="btn btn-outline-danger remove-member-row w-100"
                            aria-label="Remove member">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    </template>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const container = document.getElementById('committee-members');
    const template = document.getElementById('committee-member-template');
    const addButton = document.getElementById('add-member-row');
    const searchUrl = @json(route('admin.cms.committee.members.search'));

    let nextIndex = {{ $term->members->count() }};

    function assignNames(row, index) {
        row.querySelector('.member-select')
            .name = `members[${index}][user_id]`;

        row.querySelector('.designation-select')
            .name = `members[${index}][committee_designation_id]`;

        row.querySelector('.order-input')
            .name = `members[${index}][sort_order]`;
    }

    function addMemberRow() {
        document.getElementById('empty-members-message')?.remove();

        const row = template.content.firstElementChild.cloneNode(true);
        assignNames(row, nextIndex++);

        container.appendChild(row);
        row.querySelector('.member-search')?.focus();
    }

    addButton.addEventListener('click', addMemberRow);

    container.addEventListener('click', event => {
        const button = event.target.closest('.remove-member-row');

        if (!button) {
            return;
        }

        button.closest('.committee-member-row')?.remove();

        if (!container.querySelector('.committee-member-row')) {
            const message = document.createElement('p');
            message.id = 'empty-members-message';
            message.className = 'text-muted';
            message.textContent = 'No members assigned yet. Use Add Member to build the committee.';
            container.appendChild(message);
        }
    });

    let searchController;

    container.addEventListener('input', async event => {
        const input = event.target.closest('.member-search');

        if (!input) {
            return;
        }

        const row = input.closest('.committee-member-row');
        const select = row.querySelector('.member-select');
        const resultMessage = row.querySelector('.member-search-results');
        const query = input.value.trim();

        if (query.length < 2) {
            resultMessage.textContent = 'Enter at least 2 characters to search.';
            return;
        }

        searchController?.abort();
        searchController = new AbortController();

        resultMessage.textContent = 'Searching...';

        try {
            const url = new URL(searchUrl, window.location.origin);
            url.searchParams.set('q', query);

            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                signal: searchController.signal
            });

            if (!response.ok) {
                throw new Error('Member search failed.');
            }

            const payload = await response.json();
            const users = Array.isArray(payload.data) ? payload.data : [];

            select.replaceChildren(new Option('Select a member', ''));

            users.forEach(user => {
                const details = [
                    user.name,
                    user.phone,
                    user.email
                ].filter(Boolean).join(' — ');

                select.add(new Option(details, user.id));
            });

            resultMessage.textContent = users.length
                ? `${users.length} member(s) found. Select one from the list.`
                : 'No eligible members found.';
        } catch (error) {
            if (error.name !== 'AbortError') {
                resultMessage.textContent = 'Unable to search members. Please try again.';
            }
        }
    });
});
</script>
@endpush
