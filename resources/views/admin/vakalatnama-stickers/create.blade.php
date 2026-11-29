
@extends('layouts.app')

@section('title', 'Create Vakalatnama Sticker Order')

@section('content')

<div class="app-content-header">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h3 class="mb-1">
                    <i class="bi bi-receipt-cutoff me-2"></i>
                    Create Sticker Order
                </h3>
                <p class="text-muted mb-0">
                    Select a member and create a new sticker order.
                </p>
            </div>

            <a href="{{ route('admin.vakalatnama.index') }}"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Back
            </a>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        @include('components.global-feedback')

        @if ($errors->any())
            <div class="alert alert-danger">
                <div class="fw-semibold mb-1">
                    Please correct the following errors:
                </div>

                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST"
              action="{{ route('admin.vakalatnama.store') }}"
              id="stickerOrderForm">

            @csrf

            <div class="row g-4">

                {{-- Member Selection --}}
                <div class="col-lg-8">

                    <div class="card shadow-sm h-100">

                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="bi bi-person-check me-2"></i>
                                Member Information
                            </h5>
                        </div>

                        <div class="card-body">

                            <label for="member_search" class="form-label fw-semibold">
                                Search Member <span class="text-danger">*</span>
                            </label>

                            <div class="position-relative">

                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-search"></i>
                                    </span>

                                    <input
                                        type="text"
                                        id="member_search"
                                        class="form-control"
                                        placeholder="Search by name, email or membership number..."
                                        autocomplete="off"
                                        value="{{ old('member_search') }}"
                                    >

                                    <button
                                        type="button"
                                        class="btn btn-outline-secondary d-none"
                                        id="clearMember"
                                        title="Clear selection"
                                    >
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>

                                <input
                                    type="hidden"
                                    name="user_id"
                                    id="user_id"
                                    value="{{ old('user_id') }}"
                                >

                                {{-- Autocomplete Suggestions --}}
                                <div
                                    id="memberSuggestions"
                                    class="list-group position-absolute w-100 shadow d-none"
                                    style="z-index: 1050; max-height: 300px; overflow-y: auto;"
                                ></div>

                            </div>

                            <div class="form-text">
                                Search using member name, email address or membership number.
                            </div>

                            @error('user_id')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                            {{-- Selected Member Details --}}
                            <div id="selectedMemberCard"
                                 class="border rounded p-3 mt-4 d-none">

                                <div class="d-flex align-items-center justify-content-between mb-3">
                                    <h6 class="mb-0 text-success">
                                        <i class="bi bi-check-circle-fill me-1"></i>
                                        Selected Member
                                    </h6>

                                    <span class="badge bg-success">
                                        Selected
                                    </span>
                                </div>

                                <div class="row g-3">

                                    <div class="col-md-6">
                                        <small class="text-muted d-block">
                                            Member Name
                                        </small>
                                        <strong id="selectedName">-</strong>
                                    </div>

                                    <div class="col-md-6">
                                        <small class="text-muted d-block">
                                            Membership Number
                                        </small>
                                        <strong id="selectedMembership">-</strong>
                                    </div>

                                    <div class="col-md-6">
                                        <small class="text-muted d-block">
                                            Email Address
                                        </small>
                                        <strong id="selectedEmail">-</strong>
                                    </div>

                                    <div class="col-md-6">
                                        <small class="text-muted d-block">
                                            Mobile Number
                                        </small>
                                        <strong id="selectedMobile">-</strong>
                                    </div>

                                </div>
                            </div>

                            <hr class="my-4">

                            {{-- Quantity --}}
                            <div class="row align-items-center">

                                <div class="col-md-6">
                                    <label for="quantity" class="form-label fw-semibold">
                                        Sticker Quantity
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="number"
                                        name="quantity"
                                        id="quantity"
                                        class="form-control @error('quantity') is-invalid @enderror"
                                        min="1"
                                        max="500"
                                        value="{{ old('quantity', 1) }}"
                                        required
                                    >

                                    @error('quantity')
                                        <div class="invalid-feedback">
                                            {{ $message }}
                                        </div>
                                    @enderror

                                    <div class="form-text">
                                        Minimum 1 and maximum 500 stickers per order.
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="bg-light rounded p-3 mt-3 mt-md-0">
                                        <small class="text-muted d-block">
                                            Price Per Sticker
                                        </small>

                                        <h5 class="mb-0">
                                            ৳{{ number_format((float) $unitPrice, 2) }}
                                        </h5>
                                    </div>
                                </div>

                            </div>

                        </div>

                        <div class="card-footer d-flex justify-content-end gap-2">

                            <a href="{{ route('admin.vakalatnama.index') }}"
                               class="btn btn-outline-secondary">
                                Cancel
                            </a>

                            <button type="submit"
                                    class="btn btn-primary"
                                    id="submitOrder">
                                <i class="bi bi-check-circle me-1"></i>
                                Create Sticker Order
                            </button>

                        </div>

                    </div>

                </div>

                {{-- Order Summary --}}
                <div class="col-lg-4">

                    <div class="card shadow-sm">

                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="bi bi-calculator me-2"></i>
                                Order Summary
                            </h5>
                        </div>

                        <div class="card-body">

                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Unit Price</span>
                                <strong>
                                    ৳{{ number_format((float) $unitPrice, 2) }}
                                </strong>
                            </div>

                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Quantity</span>
                                <strong id="summaryQuantity">1</strong>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-semibold">Total Amount</span>

                                <h4 class="text-primary mb-0"
                                    id="totalAmount">
                                    ৳{{ number_format((float) $unitPrice, 2) }}
                                </h4>
                            </div>

                        </div>

                    </div>

                    <div class="card border-0 bg-light mt-3">
                        <div class="card-body">

                            <h6>
                                <i class="bi bi-info-circle me-1"></i>
                                Important Information
                            </h6>

                            <ul class="small text-muted mb-0 ps-3">
                                <li class="mb-2">
                                    Select an approved member before creating an order.
                                </li>

                                <li class="mb-2">
                                    Each sticker will have a unique identification number.
                                </li>

                                <li>
                                    Sticker printing will follow the payment approval process.
                                </li>
                            </ul>

                        </div>
                    </div>

                </div>

            </div>

        </form>

    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const members = {{ Illuminate\Support\Js::from(
        $members->map(fn ($member) => [
            'id' => $member->id,
            'name' => $member->full_name,
            'email' => $member->email,
            'membership_number' => $member->membership_number,
            'mobile' => $member->mobile,
        ])->values()
    ) }};

    const unitPrice = {{ (float) $unitPrice }};

    const searchInput = document.getElementById('member_search');
    const userIdInput = document.getElementById('user_id');
    const suggestions = document.getElementById('memberSuggestions');

    const selectedCard = document.getElementById('selectedMemberCard');
    const clearButton = document.getElementById('clearMember');

    const quantityInput = document.getElementById('quantity');
    const form = document.getElementById('stickerOrderForm');

    let selectedMember = null;

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    function hideSuggestions() {
        suggestions.innerHTML = '';
        suggestions.classList.add('d-none');
    }

    function showSelectedMember(member) {
        selectedMember = member;

        userIdInput.value = member.id;

        searchInput.value = member.name;

        document.getElementById('selectedName').textContent =
            member.name || '-';

        document.getElementById('selectedMembership').textContent =
            member.membership_number || '-';

        document.getElementById('selectedEmail').textContent =
            member.email || '-';

        document.getElementById('selectedMobile').textContent =
            member.mobile || '-';

        selectedCard.classList.remove('d-none');
        clearButton.classList.remove('d-none');

        hideSuggestions();
    }

    function clearSelectedMember() {
        selectedMember = null;

        userIdInput.value = '';
        searchInput.value = '';

        selectedCard.classList.add('d-none');
        clearButton.classList.add('d-none');

        hideSuggestions();

        searchInput.focus();
    }

    function renderSuggestions(query) {

        const keyword = query.trim().toLowerCase();

        hideSuggestions();

        if (keyword.length < 1) {
            return;
        }

        const results = members.filter(member => {

            return [
                member.name,
                member.email,
                member.membership_number
            ].some(value =>
                String(value ?? '').toLowerCase().includes(keyword)
            );

        }).slice(0, 10);

        if (results.length === 0) {

            suggestions.innerHTML = `
                <div class="list-group-item text-center text-muted py-3">
                    <i class="bi bi-search me-1"></i>
                    No matching member found.
                </div>
            `;

            suggestions.classList.remove('d-none');

            return;
        }

        results.forEach(member => {

            const button = document.createElement('button');

            button.type = 'button';

            button.className =
                'list-group-item list-group-item-action';

            button.innerHTML = `
                <div class="d-flex justify-content-between align-items-center">

                    <div>
                        <div class="fw-semibold">
                            ${escapeHtml(member.name)}
                        </div>

                        <small class="text-muted d-block">
                            ${escapeHtml(member.email || 'No email')}
                        </small>

                        <small class="text-muted">
                            Membership No:
                            ${escapeHtml(member.membership_number || 'N/A')}
                        </small>
                    </div>

                    <i class="bi bi-arrow-right-circle text-primary"></i>

                </div>
            `;

            button.addEventListener('click', function () {
                showSelectedMember(member);
            });

            suggestions.appendChild(button);
        });

        suggestions.classList.remove('d-none');
    }

    // Live member autocomplete.
    searchInput.addEventListener('input', function () {

        // Changing the search term invalidates the previous selection.
        selectedMember = null;
        userIdInput.value = '';

        selectedCard.classList.add('d-none');
        clearButton.classList.add('d-none');

        renderSuggestions(this.value);
    });

    // Clear selected member.
    clearButton.addEventListener('click', clearSelectedMember);

    // Close suggestions when clicking outside.
    document.addEventListener('click', function (event) {

        if (
            !searchInput.contains(event.target) &&
            !suggestions.contains(event.target)
        ) {
            hideSuggestions();
        }

    });

    // Quantity and total calculation.
    function updateSummary() {

        let quantity = parseInt(quantityInput.value, 10);

        if (isNaN(quantity) || quantity < 1) {
            quantity = 1;
        }

        document.getElementById('summaryQuantity').textContent = quantity;

        document.getElementById('totalAmount').textContent =
            '৳' + (quantity * unitPrice).toLocaleString('en-BD', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
    }

    quantityInput.addEventListener('input', updateSummary);

    updateSummary();

    // Restore selected member after validation failure.
    const oldUserId = userIdInput.value;

    if (oldUserId) {

        const member = members.find(
            item => String(item.id) === String(oldUserId)
        );

        if (member) {
            showSelectedMember(member);
        }
    }

    // Prevent order submission without a valid member selection.
    form.addEventListener('submit', function (event) {

        if (!selectedMember || !userIdInput.value) {

            event.preventDefault();

            searchInput.focus();

            searchInput.classList.add('is-invalid');

            let error = document.getElementById('memberSelectionError');

            if (!error) {
                error = document.createElement('div');

                error.id = 'memberSelectionError';
                error.className = 'text-danger small mt-1';
                error.textContent = 'Please search and select a member from the suggestions.';

                searchInput.closest('.position-relative').appendChild(error);
            }

            return;
        }

        searchInput.classList.remove('is-invalid');
    });

});
</script>
@endpush
