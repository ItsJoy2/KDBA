
@extends('layouts.app')

@section('title', 'Manage Committee Board')

@push('styles')
<style>
    /* ==========================================
       Committee Board
    ========================================== */

    #committeeMembersTable {
        margin-bottom: 0;
    }

    #committeeMembersTable .member-picker {
        position: relative;
        width: 100%;
    }

    #committeeMembersTable .member-search {
        min-width: 250px;
    }

    /* Autocomplete dropdown */
    .committee-member-dropdown {
        position: fixed !important;
        display: none;
        z-index: 99999 !important;

        width: 300px;
        max-height: 260px;

        overflow-y: auto;
        overflow-x: hidden;

        margin: 0 !important;
        padding: 5px 0;

        background: #fff;
        color: #212529;

        border: 1px solid #dee2e6;
        border-radius: 6px;

        box-shadow: 0 5px 20px rgba(0, 0, 0, .18);
    }

    .committee-member-dropdown.show {
        display: block;
    }

    .committee-member-dropdown .dropdown-item {
        padding: 9px 12px;
        white-space: normal;
        cursor: pointer;
    }

    .committee-member-dropdown .dropdown-item:hover,
    .committee-member-dropdown .dropdown-item:focus {
        background: #f1f5f9;
        color: #212529;
    }

    .committee-member-dropdown .dropdown-item-text {
        display: block;
        padding: 10px 12px;
    }

    #committeeMembersTable .designation-select {
        min-width: 150px;
    }

    #committeeMembersTable .remove-member {
        white-space: nowrap;
    }

    #committeeMembersTable .member-search.is-invalid {
        border-color: #dc3545;
    }
</style>
@endpush

@section('content')

<div class="app-content-header">
    <div class="container-fluid">
        <div class="row align-items-center">

            <div class="col-sm-6">
                <h3 class="mb-0">Manage Committee Board</h3>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end mb-0">

                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                    </li>

                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.cms.committee.index') }}">
                            Committee
                        </a>
                    </li>

                    <li class="breadcrumb-item active">
                        Manage Board
                    </li>

                </ol>
            </div>

        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        @include('components.global-feedback')

        <div class="card">

            <div class="card-header">
                <h5 class="card-title mb-1">
                    Committee Board
                </h5>

                <small class="text-muted">
                    Committee Term:
                    <strong>{{ $term->term_label }}</strong>
                </small>
            </div>

            <form
                action="{{ route('admin.cms.committee.board.update', $term) }}"
                method="POST"
                id="committeeBoardForm"
            >
                @csrf
                @method('PUT')

                <input
                    type="hidden"
                    name="committee_term_id"
                    value="{{ $term->id }}"
                >

                <div class="card-body">

                    <div class="alert alert-info">
                        <i class="bi bi-info-circle me-1"></i>

                        Search and select a committee member.
                        The selected member's name and membership
                        number will appear in the search box.
                    </div>

                    <div class="table-responsive">

                        <table
                            class="table table-bordered table-hover align-middle"
                            id="committeeMembersTable"
                        >

                            <thead>
                                <tr>
                                    <th style="width: 45px;">#</th>

                                    <th style="min-width: 300px;">
                                        Committee Member
                                    </th>

                                    <th style="min-width: 180px;">
                                        Designation
                                    </th>

                                    <th style="width: 110px;">
                                        Sort Order
                                    </th>

                                    <th
                                        style="width: 80px;"
                                        class="text-center"
                                    >
                                        Action
                                    </th>
                                </tr>
                            </thead>

                            <tbody id="committeeMembersBody">

                                @forelse ($members as $index => $assignedMember)

                                    <tr class="committee-row">

                                        <td class="row-number">
                                            {{ $loop->iteration }}
                                        </td>

                                        <td>

                                            <input
                                                type="hidden"
                                                name="members[{{ $index }}][id]"
                                                value="{{ $assignedMember->id }}"
                                            >

                                            <div class="member-picker">

                                                <input
                                                    type="hidden"
                                                    class="selected-member-id"
                                                    name="members[{{ $index }}][user_id]"
                                                    value="{{ $assignedMember->user_id }}"
                                                    required
                                                >

                                                <input
                                                    type="text"
                                                    class="form-control member-search"
                                                    value="{{ $assignedMember->user?->full_name }}{{ $assignedMember->user?->membership_number ? ' (Membership: ' . $assignedMember->user->membership_number . ')' : '' }}"
                                                    placeholder="Search member..."
                                                    autocomplete="off"
                                                    required
                                                >

                                                <div class="member-results"></div>

                                            </div>

                                        </td>

                                        <td>

                                            <select
                                                name="members[{{ $index }}][committee_designation_id]"
                                                class="form-select designation-select"
                                                required
                                            >

                                                <option value="">
                                                    Select Designation
                                                </option>

                                                @foreach ($designations as $designation)

                                                    <option
                                                        value="{{ $designation->id }}"
                                                        @selected(
                                                            (int) $assignedMember->designation_id ===
                                                            (int) $designation->id
                                                        )
                                                    >
                                                        {{ $designation->name }}
                                                    </option>

                                                @endforeach

                                            </select>

                                        </td>

                                        <td>

                                            <input
                                                type="number"
                                                name="members[{{ $index }}][sort_order]"
                                                class="form-control sort-order-input"
                                                min="0"
                                                value="{{ $assignedMember->sort_order ?? ($index + 1) }}"
                                                required
                                            >

                                        </td>

                                        <td class="text-center">

                                            <button
                                                type="button"
                                                class="btn btn-outline-danger btn-sm remove-member"
                                                title="Remove Member"
                                            >
                                                <i class="bi bi-trash"></i>
                                            </button>

                                        </td>

                                    </tr>

                                @empty

                                    <tr class="empty-row">
                                        <td
                                            colspan="5"
                                            class="text-center text-muted py-4"
                                        >
                                            No committee members assigned yet.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>

                    <div class="mt-3">

                        <button
                            type="button"
                            class="btn btn-outline-primary"
                            id="addMemberBtn"
                        >
                            <i class="bi bi-plus-circle me-1"></i>
                            Add Committee Member
                        </button>

                    </div>

                </div>

                <div class="card-footer d-flex justify-content-end gap-2">

                    <a
                        href="{{ route('admin.cms.committee.index') }}"
                        class="btn btn-secondary"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        <i class="bi bi-save me-1"></i>
                        Save Committee Board
                    </button>

                </div>

            </form>

        </div>

    </div>
</div>


{{-- New Committee Member Row Template --}}
<template id="committeeMemberTemplate">

    <tr class="committee-row">

        <td class="row-number"></td>

        <td>

            <div class="member-picker">

                <input
                    type="hidden"
                    class="selected-member-id"
                    required
                >

                <input
                    type="text"
                    class="form-control member-search"
                    placeholder="Search member..."
                    autocomplete="off"
                    required
                >

                <div class="member-results"></div>

            </div>

        </td>

        <td>

            <select
                class="form-select designation-select"
                required
            >

                <option value="">
                    Select Designation
                </option>

                @foreach ($designations as $designation)

                    <option value="{{ $designation->id }}">
                        {{ $designation->name }}
                    </option>

                @endforeach

            </select>

        </td>

        <td>

            <input
                type="number"
                class="form-control sort-order-input"
                min="0"
                required
            >

        </td>

        <td class="text-center">

            <button
                type="button"
                class="btn btn-outline-danger btn-sm remove-member"
                title="Remove Member"
            >
                <i class="bi bi-trash"></i>
            </button>

        </td>

    </tr>

</template>

@endsection

@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    'use strict';


    /* ==========================================
       1. DATA
    ========================================== */

    const members = {{ Illuminate\Support\Js::from(
        $eligibleMembers->map(function ($member) {
            return [
                'id' => $member->id,
                'name' => $member->full_name,
                'email' => $member->email,
                'membership_number' => $member->membership_number,
            ];
        })->values()->all()
    ) }};

    const tbody = document.getElementById('committeeMembersBody');

    const addButton = document.getElementById('addMemberBtn');

    const template = document.getElementById('committeeMemberTemplate');

    const form = document.getElementById('committeeBoardForm');

    let rowIndex = {{ $members->count() }};

    let activePicker = null;


    /* ==========================================
       2. HELPERS
    ========================================== */

    function escapeHtml(value) {

        return String(value ?? '').replace(/[&<>"']/g, function (character) {

            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[character];

        });

    }


    function getMemberLabel(member) {

        const membership = member.membership_number
            ? ` (Membership: ${member.membership_number})`
            : '';

        return member.name + membership;

    }


    function getSearchableText(member) {

        return [
            member.name,
            member.email,
            member.membership_number
        ]
            .filter(Boolean)
            .join(' ')
            .toLowerCase();

    }


    function getSelectedMemberIds(currentPicker = null) {

        return Array.from(
            tbody.querySelectorAll('.selected-member-id')
        )
            .filter(function (input) {

                return input.closest('.member-picker') !== currentPicker;

            })
            .map(function (input) {

                return String(input.value);

            })
            .filter(Boolean);

    }


    function updateRowNumbers() {

        tbody.querySelectorAll('.committee-row').forEach(function (row, index) {

            const cell = row.querySelector('.row-number');

            if (cell) {
                cell.textContent = index + 1;
            }

        });

    }


    /* ==========================================
       3. DROPDOWN MANAGEMENT

       Each dropdown has a permanent reference.
       Moving it to body will not break search.
    ========================================== */

    function getDropdown(picker) {

        return picker ? picker._committeeDropdown : null;

    }


    function closeDropdown(picker) {

        if (!picker) {
            return;
        }

        const dropdown = getDropdown(picker);

        if (dropdown) {

            dropdown.classList.remove('show');

            picker.appendChild(dropdown);

        }

        if (activePicker === picker) {
            activePicker = null;
        }

    }


    function closeAllDropdowns() {

        if (activePicker) {
            closeDropdown(activePicker);
        }

    }


    function positionDropdown(picker) {

        if (!picker || !picker.isConnected) {
            return;
        }

        const dropdown = getDropdown(picker);

        const input = picker.querySelector('.member-search');

        if (!dropdown || !input || !dropdown.classList.contains('show')) {
            return;
        }

        const rect = input.getBoundingClientRect();

        const dropdownHeight = Math.min(
            dropdown.scrollHeight || 260,
            260
        );

        const gap = 5;

        dropdown.style.width = rect.width + 'px';

        dropdown.style.left = Math.max(4, rect.left) + 'px';

        // Always above the search field.
        dropdown.style.top = Math.max(
            4,
            rect.top - dropdownHeight - gap
        ) + 'px';

    }


    function openDropdown(picker) {

        closeAllDropdowns();

        const dropdown = getDropdown(picker);

        if (!dropdown) {
            return;
        }

        document.body.appendChild(dropdown);

        dropdown.classList.add('show');

        activePicker = picker;

        positionDropdown(picker);

    }


    /* ==========================================
       4. REGISTER DROPDOWNS

       Register before moving to body.
    ========================================== */

    function registerPicker(picker) {

        if (picker._committeeDropdown) {
            return;
        }

        const dropdown = picker.querySelector('.member-results');

        if (!dropdown) {
            return;
        }

        dropdown.classList.add('committee-member-dropdown');

        picker._committeeDropdown = dropdown;

    }


    function registerAllPickers() {

        tbody.querySelectorAll('.member-picker').forEach(function (picker) {

            registerPicker(picker);

        });

    }


    /* ==========================================
       5. MEMBER SEARCH RESULTS
    ========================================== */

    function showMemberResults(picker, searchValue = '') {

        const dropdown = getDropdown(picker);

        if (!dropdown) {
            return;
        }

        const keyword = searchValue.trim().toLowerCase();

        const selectedIds = getSelectedMemberIds(picker);

        const filteredMembers = members
            .filter(function (member) {

                return !selectedIds.includes(String(member.id)) &&
                    getSearchableText(member).includes(keyword);

            })
            .slice(0, 30);


        if (filteredMembers.length === 0) {

            dropdown.innerHTML = `
                <span class="dropdown-item-text text-muted">
                    No matching members found.
                </span>
            `;

        } else {

            dropdown.innerHTML = filteredMembers.map(function (member) {

                const membership = member.membership_number
                    ? ` (Membership: ${escapeHtml(member.membership_number)})`
                    : '';

                return `
                    <button
                        type="button"
                        class="dropdown-item member-option"
                        data-member-id="${escapeHtml(member.id)}"
                    >

                        <span class="fw-semibold">
                            ${escapeHtml(member.name)}
                        </span>

                        <span class="text-muted">
                            ${membership}
                        </span>

                        ${member.email ? `
                            <small class="d-block text-muted">
                                ${escapeHtml(member.email)}
                            </small>
                        ` : ''}

                    </button>
                `;

            }).join('');

        }

        openDropdown(picker);

    }


    /* ==========================================
       6. SELECT MEMBER
    ========================================== */

    function selectMember(picker, memberId) {

        const member = members.find(function (item) {

            return String(item.id) === String(memberId);

        });

        if (!member) {
            return;
        }

        const selectedInput = picker.querySelector('.selected-member-id');

        const searchInput = picker.querySelector('.member-search');

        const duplicate = getSelectedMemberIds(picker).includes(
            String(member.id)
        );

        if (duplicate) {

            searchInput.classList.add('is-invalid');

            closeDropdown(picker);

            alert('This member is already assigned to the committee.');

            return;
        }

        selectedInput.value = member.id;

        searchInput.value = getMemberLabel(member);

        searchInput.classList.remove('is-invalid');

        closeDropdown(picker);

    }


    /* ==========================================
       7. INITIALIZE EXISTING ROWS
    ========================================== */

    registerAllPickers();

    tbody.querySelectorAll('.member-picker').forEach(function (picker) {

        const selectedInput = picker.querySelector('.selected-member-id');

        if (!selectedInput.value) {
            return;
        }

        const selectedMember = members.find(function (member) {

            return String(member.id) === String(selectedInput.value);

        });

        if (selectedMember) {

            picker.querySelector('.member-search').value =
                getMemberLabel(selectedMember);

        }

    });


    /* ==========================================
       8. ADD MEMBER ROW
    ========================================== */

    addButton.addEventListener('click', function () {

        closeAllDropdowns();

        tbody.querySelector('.empty-row')?.remove();

        const fragment = template.content.cloneNode(true);

        const row = fragment.querySelector('.committee-row');

        const memberInput = row.querySelector('.selected-member-id');

        const designationSelect = row.querySelector('.designation-select');

        const sortOrderInput = row.querySelector('.sort-order-input');

        memberInput.name = `members[${rowIndex}][user_id]`;

        designationSelect.name =
            `members[${rowIndex}][committee_designation_id]`;

        sortOrderInput.name =
            `members[${rowIndex}][sort_order]`;

        sortOrderInput.value =
            tbody.querySelectorAll('.committee-row').length + 1;

        rowIndex++;

        tbody.appendChild(fragment);

        const newPicker = row.querySelector('.member-picker');

        registerPicker(newPicker);

        updateRowNumbers();

        row.querySelector('.member-search').focus();

    });


    /* ==========================================
       9. SEARCH INPUT
    ========================================== */

    tbody.addEventListener('input', function (event) {

        if (!event.target.classList.contains('member-search')) {
            return;
        }

        const picker = event.target.closest('.member-picker');

        const selectedInput = picker.querySelector('.selected-member-id');

        // Clear old selection when user changes search text.
        selectedInput.value = '';

        event.target.classList.remove('is-invalid');

        showMemberResults(picker, event.target.value);

    });


    /* ==========================================
       10. FOCUS SEARCH INPUT
    ========================================== */

    tbody.addEventListener('focusin', function (event) {

        if (!event.target.classList.contains('member-search')) {
            return;
        }

        const picker = event.target.closest('.member-picker');

        const selectedInput = picker.querySelector('.selected-member-id');

        const searchValue = selectedInput.value
            ? ''
            : event.target.value;

        showMemberResults(picker, searchValue);

    });


    /* ==========================================
       11. DOCUMENT CLICK

       Handle dropdown clicks outside tbody too,
       because dropdown is temporarily inside body.
    ========================================== */

    document.addEventListener('click', function (event) {

        const option = event.target.closest('.member-option');

        if (option) {

            event.preventDefault();

            if (activePicker) {

                selectMember(
                    activePicker,
                    option.dataset.memberId
                );

            }

            return;
        }

        const removeButton = event.target.closest('.remove-member');

        if (removeButton && tbody.contains(removeButton)) {

            closeAllDropdowns();

            removeButton.closest('.committee-row').remove();

            if (!tbody.querySelector('.committee-row')) {

                tbody.innerHTML = `
                    <tr class="empty-row">
                        <td colspan="5" class="text-center text-muted py-4">
                            No committee members assigned yet.
                        </td>
                    </tr>
                `;

            }

            updateRowNumbers();

            return;
        }

        // Keep designation select completely independent.
        if (
            event.target.closest('.designation-select') ||
            event.target.closest('.member-picker') ||
            event.target.closest('.committee-member-dropdown')
        ) {
            return;
        }

        closeAllDropdowns();

    });


    /* ==========================================
       12. SCROLL AND RESIZE
    ========================================== */

    window.addEventListener('scroll', function () {

        if (activePicker) {
            positionDropdown(activePicker);
        }

    }, true);


    window.addEventListener('resize', function () {

        if (activePicker) {
            positionDropdown(activePicker);
        }

    });


    /* ==========================================
       13. FORM VALIDATION
    ========================================== */

    form.addEventListener('submit', function (event) {

        closeAllDropdowns();

        let isValid = true;

        const selectedIds = [];

        tbody.querySelectorAll('.committee-row').forEach(function (row) {

            const picker = row.querySelector('.member-picker');

            const selectedInput = picker.querySelector('.selected-member-id');

            const searchInput = picker.querySelector('.member-search');

            const designationSelect = row.querySelector('.designation-select');

            const selectedId = String(selectedInput.value);

            if (!selectedId || selectedIds.includes(selectedId)) {

                isValid = false;

                searchInput.classList.add('is-invalid');

            } else {

                selectedIds.push(selectedId);

                searchInput.classList.remove('is-invalid');

            }

            if (!designationSelect.value) {

                isValid = false;

                designationSelect.classList.add('is-invalid');

            } else {

                designationSelect.classList.remove('is-invalid');

            }

        });


        if (!isValid) {

            event.preventDefault();

            alert(
                'Please select a valid, unique member and designation for every committee row.'
            );

        }

    });


    /* ==========================================
       14. INITIALIZE
    ========================================== */

    updateRowNumbers();

});
</script>

@endpush
