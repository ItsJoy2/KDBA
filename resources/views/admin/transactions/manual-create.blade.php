
@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">
            <i class="bi bi-cash-stack me-1"></i> Record Income / Expense
        </h4>

        <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    @include('components.global-feedback')

    <div class="row justify-content-center">
        <div class="col-xl-7 col-lg-9 col-md-11">
            <div class="card shadow-sm">
                <div class="card-header">
                    <strong>
                        <i class="bi bi-journal-plus me-1"></i>
                        Financial Entry Details
                    </strong>
                </div>

                <form method="POST" action="{{ route('admin.transactions.manual.store') }}">
                    @csrf

                    <div class="card-body">
                        {{-- Transaction Type --}}
                        <div class="mb-3">
                            <label for="transaction_type" class="form-label">
                                Transaction Type <span class="text-danger">*</span>
                            </label>

                            <select
                                id="transaction_type"
                                name="type"
                                class="form-select @error('type') is-invalid @enderror"
                                required
                            >
                                <option value="">Select Income or Expense</option>
                                <option value="income" @selected(old('type') === 'income')>
                                    Income
                                </option>
                                <option value="expense" @selected(old('type') === 'expense')>
                                    Expense
                                </option>
                            </select>

                            @error('type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Searchable Category --}}
                        <div class="mb-3">
                            <label for="category_search" class="form-label">
                                Category <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                id="category_search"
                                class="form-control"
                                placeholder="Select transaction type first..."
                                autocomplete="off"
                                disabled
                            >

                            <input
                                type="hidden"
                                name="category_id"
                                id="category_id"
                                value="{{ old('category_id') }}"
                            >

                            <div
                                id="category_results"
                                class="list-group mt-1"
                                style="max-height: 220px; overflow-y: auto; display: none;"
                            ></div>

                            <div id="selected_category" class="form-text">
                                Select a transaction type to load categories.
                            </div>

                            @error('category_id')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Amount --}}
                        <div class="mb-3">
                            <label for="amount" class="form-label">
                                Amount <span class="text-danger">*</span>
                            </label>

                            <div class="input-group">
                                <span class="input-group-text">৳</span>
                                <input
                                    type="number"
                                    name="amount"
                                    id="amount"
                                    step="0.01"
                                    min="0.01"
                                    value="{{ old('amount') }}"
                                    class="form-control @error('amount') is-invalid @enderror"
                                    placeholder="0.00"
                                    required
                                >
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Payment Gateway --}}
                        <div class="mb-3">
                            <label for="payment_gateway_id" class="form-label">
                                Payment Method / Gateway
                            </label>

                            <select
                                name="payment_gateway_id"
                                id="payment_gateway_id"
                                class="form-select @error('payment_gateway_id') is-invalid @enderror"
                            >
                                <option value="">Cash / Other</option>

                                @foreach($paymentGateways as $gateway)
                                    <option
                                        value="{{ $gateway->id }}"
                                        @selected(old('payment_gateway_id') == $gateway->id)
                                    >
                                        {{ $gateway->name }}
                                        {{ $gateway->account_number ? '- '.$gateway->account_number : '' }}
                                    </option>
                                @endforeach
                            </select>

                            @error('payment_gateway_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Note --}}
                        <div class="mb-3">
                            <label for="note" class="form-label">
                                Note <span class="text-muted">(Optional)</span>
                            </label>

                            <textarea
                                name="note"
                                id="note"
                                rows="3"
                                maxlength="5000"
                                class="form-control @error('note') is-invalid @enderror"
                                placeholder="Write any additional information..."
                            >{{ old('note') }}</textarea>

                            @error('note')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="card-footer d-flex justify-content-between align-items-center">

                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-1"></i>
                            Save Transaction
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    'use strict';

    // --------------------------------------------------
    // Elements
    // --------------------------------------------------
    const categories = {{ Illuminate\Support\Js::from($categories->toArray()) }};

    const typeInput = document.getElementById('transaction_type');
    const searchInput = document.getElementById('category_search');
    const categoryIdInput = document.getElementById('category_id');
    const results = document.getElementById('category_results');
    const selectedCategory = document.getElementById('selected_category');

    if (
        !typeInput ||
        !searchInput ||
        !categoryIdInput ||
        !results ||
        !selectedCategory
    ) {
        return;
    }

    // --------------------------------------------------
    // Helpers
    // --------------------------------------------------
    function normalize(value) {
        return String(value ?? '')
            .toLowerCase()
            .trim()
            .replace(/\s+/g, ' ');
    }

    function clearCategory() {
        categoryIdInput.value = '';
        searchInput.value = '';
        results.innerHTML = '';
        results.style.display = 'none';

        selectedCategory.textContent =
            'Choose a category from the list.';
    }

    function hideResults() {
        results.style.display = 'none';
    }

    function showResults() {
        results.style.display = 'block';
    }

    // --------------------------------------------------
    // Filter and render categories
    // --------------------------------------------------
    function renderCategories() {
        const selectedType = typeInput.value;

        const searchTerms = normalize(searchInput.value)
            .split(' ')
            .filter(Boolean);

        results.innerHTML = '';

        if (!selectedType) {
            hideResults();
            return;
        }

        const filteredCategories = categories.filter(function (category) {
            if (category.type !== selectedType) {
                return false;
            }

            const categoryName = normalize(category.name);

            // Every search word must match the category name.
            return searchTerms.every(function (term) {
                return categoryName.includes(term);
            });
        });

        if (filteredCategories.length === 0) {
            const emptyMessage = document.createElement('div');

            emptyMessage.className =
                'list-group-item text-muted small';

            emptyMessage.textContent =
                'No matching category found.';

            results.appendChild(emptyMessage);
            showResults();

            return;
        }

        filteredCategories.forEach(function (category) {
            const button = document.createElement('button');

            button.type = 'button';
            button.className =
                'list-group-item list-group-item-action';

            button.textContent = category.name;

            button.addEventListener('click', function () {
                selectCategory(category);
            });

            results.appendChild(button);
        });

        showResults();
    }

    // --------------------------------------------------
    // Select category
    // --------------------------------------------------
    function selectCategory(category) {
        categoryIdInput.value = category.id;
        searchInput.value = category.name;

        selectedCategory.textContent =
            'Selected: ' + category.name;

        hideResults();
    }

    // --------------------------------------------------
    // Transaction type change
    // --------------------------------------------------
    typeInput.addEventListener('change', function () {
        clearCategory();

        const hasType = Boolean(this.value);

        searchInput.disabled = !hasType;

        searchInput.placeholder = hasType
            ? 'Search category by name...'
            : 'Select transaction type first...';

        if (hasType) {
            renderCategories();
            searchInput.focus();
        }
    });

    // --------------------------------------------------
    // Search categories
    // --------------------------------------------------
    searchInput.addEventListener('input', function () {
        // Clear previously selected category when search changes.
        categoryIdInput.value = '';

        selectedCategory.textContent =
            'Select a category from the results.';

        renderCategories();
    });

    // --------------------------------------------------
    // Show results on focus
    // --------------------------------------------------
    searchInput.addEventListener('focus', function () {
        if (typeInput.value) {
            renderCategories();
        }
    });

    // --------------------------------------------------
    // Close dropdown when clicking outside
    // --------------------------------------------------
    document.addEventListener('click', function (event) {
        const clickedInsideSearch = searchInput.contains(event.target);
        const clickedInsideResults = results.contains(event.target);

        if (!clickedInsideSearch && !clickedInsideResults) {
            hideResults();
        }
    });

    // --------------------------------------------------
    // Restore old values after validation failure
    // --------------------------------------------------
    const oldType = {{ Illuminate\Support\Js::from(old('type')) }};
    const oldCategoryId = {{ Illuminate\Support\Js::from(old('category_id')) }};

    if (oldType === 'income' || oldType === 'expense') {
        typeInput.value = oldType;

        searchInput.disabled = false;
        searchInput.placeholder = 'Search category by name...';

        const oldCategory = categories.find(function (category) {
            return (
                String(category.id) === String(oldCategoryId) &&
                category.type === oldType
            );
        });

        if (oldCategory) {
            selectCategory(oldCategory);
        }
    }
});
</script>
@endpush
