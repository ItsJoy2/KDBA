
@php
    $product = $product ?? null;

    $hasPages = (bool) old('has_pages', $product->has_pages ?? false);
    $trackSerials = (bool) old('track_serials', $product->track_serials ?? false);

    $stockTypeValue = old('stock_type', $product->stock_type ?? 'limited');
    $pagesPerBookValue = old('pages_per_book', $product->pages_per_book ?? '');
    $sellingPriceValue = old('selling_price', $product->selling_price ?? '0.00');
@endphp

@csrf

{{-- Basic Information --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-header py-2">
        <h6 class="mb-0 fw-semibold">
            Basic Information
        </h6>
    </div>

    <div class="card-body p-3">
        <div class="row g-3">
            <div class="col-12">
                <label for="name" class="form-label small fw-semibold">
                    Product Name <span class="text-danger">*</span>
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    class="form-control form-control-sm @error('name') is-invalid @enderror"
                    required
                    maxlength="150"
                    placeholder="e.g. Vakalatnama, Stamp, Book..."
                    value="{{ old('name', $product->name ?? '') }}">

                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="slug" class="form-label small fw-semibold">Slug</label>

                <div class="input-group input-group-sm">
                    <span class="input-group-text">/</span>
                    <input
                        type="text"
                        id="slug"
                        name="slug"
                        class="form-control @error('slug') is-invalid @enderror"
                        maxlength="180"
                        value="{{ old('slug', $product->slug ?? '') }}">
                </div>

                @error('slug')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror

                <small class="text-body-secondary">Leave blank to generate automatically.</small>
            </div>

            <div class="col-md-6">
                <label for="status" class="form-label small fw-semibold">
                    Status <span class="text-danger">*</span>
                </label>

                <select
                    id="status"
                    name="status"
                    class="form-select form-select-sm @error('status') is-invalid @enderror"
                    required>
                    <option value="active" @selected(old('status', $product->status ?? 'active') === 'active')>
                        Active
                    </option>
                    <option value="inactive" @selected(old('status', $product->status ?? '') === 'inactive')>
                        Inactive
                    </option>
                </select>

                @error('status')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="description" class="form-label small fw-semibold">Description</label>

                <textarea
                    id="description"
                    name="description"
                    rows="2"
                    class="form-control form-control-sm @error('description') is-invalid @enderror"
                    placeholder="Enter product description...">{{ old('description', $product->description ?? '') }}</textarea>

                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>
</div>



{{-- Pricing & Stock --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-header py-2">
        <h6 class="mb-0 fw-semibold">Pricing & Stock</h6>
    </div>

    <div class="card-body p-3">
        <div class="row g-3">

            {{-- Selling Price --}}
            <div class="col-12 col-md-6 col-lg-4">
                <label for="selling_price" class="form-label small fw-semibold">
                    Selling Price <span class="text-danger">*</span>
                </label>

                <div class="input-group input-group-sm">
                    <span class="input-group-text">৳</span>
                    <input
                        type="number"
                        id="selling_price"
                        name="selling_price"
                        step="0.01"
                        min="0"
                        class="form-control @error('selling_price') is-invalid @enderror"
                        required
                        value="{{ $sellingPriceValue }}">
                </div>

                @error('selling_price')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror

                <small class="text-body-secondary" id="sellingPriceHelp">
                    Selling price per unit.
                </small>
            </div>

            {{-- Stock Type --}}
            <div class="col-12 col-md-6 col-lg-4">
                <label for="stock_type" class="form-label small fw-semibold">
                    Stock Type <span class="text-danger">*</span>
                </label>

                <select
                    id="stock_type"
                    name="stock_type"
                    class="form-select form-select-sm @error('stock_type') is-invalid @enderror"
                    required>
                    <option value="limited" @selected($stockTypeValue === 'limited')>
                        Limited Stock
                    </option>
                    <option value="unlimited" @selected($stockTypeValue === 'unlimited')>
                        Unlimited Stock
                    </option>
                </select>

                @error('stock_type')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Stock Quantity --}}
            <div class="col-12 col-md-6 col-lg-4" id="stockQuantityWrapper">
                <label for="stock_quantity" class="form-label small fw-semibold">
                    Stock Quantity <span class="text-danger">*</span>
                </label>

                <input
                    type="number"
                    id="stock_quantity"
                    name="stock_quantity"
                    min="0"
                    step="1"
                    class="form-control form-control-sm @error('stock_quantity') is-invalid @enderror"
                    value="{{ old('stock_quantity', $product->stock_quantity ?? 0) }}">

                @error('stock_quantity')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <small class="text-body-secondary" id="stockHelp">
                    Available product quantity.
                </small>
            </div>

            {{-- Unlimited Stock Information --}}
            <div class="col-12 col-md-6 col-lg-4 d-none" id="unlimitedStockInfo">
                <label class="form-label small fw-semibold">Stock Availability</label>

                <div class="form-control form-control-sm text-success fw-semibold">
                    <i class="bi bi-infinity me-1"></i>
                    Unlimited Stock
                </div>

                <small class="text-body-secondary">
                    No stock quantity limit will be applied.
                </small>
            </div>

        </div>
    </div>
</div>

{{-- Book / Page Configuration --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-header py-2 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-semibold">
            Book / Page Configuration
        </h6>

        <div class="form-check form-switch mb-0">
            <input type="hidden" name="has_pages" value="0">

            <input
                type="checkbox"
                class="form-check-input"
                id="has_pages"
                name="has_pages"
                value="1"
                role="switch"
                @checked($hasPages)>

            <label class="form-check-label small" for="has_pages">
                Enable Book / Page Sales
            </label>
        </div>
    </div>

    <div class="card-body p-3">
        <div class="alert alert-info py-2 small mb-3" id="pagePricingInfo">
            <i class="bi bi-info-circle me-1"></i>
            Enable this option if the product can be sold as a complete book or individual pages.
            Selling price will be calculated per page.
        </div>

        <div class="row g-3" id="pageFields">
            <div class="col-md-6">
                <label for="pages_per_book" class="form-label small fw-semibold">
                    Pages Per Book <span class="text-danger">*</span>
                </label>

                <input
                    type="number"
                    id="pages_per_book"
                    name="pages_per_book"
                    min="1"
                    step="1"
                    class="form-control form-control-sm @error('pages_per_book') is-invalid @enderror"
                    value="{{ $pagesPerBookValue }}"
                    placeholder="e.g. 200">

                @error('pages_per_book')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label small fw-semibold">Book Price Preview</label>

                <div class="form-control form-control-sm bg-body-tertiary fw-semibold"
                     id="bookPricePreview">
                    ৳0.00
                </div>

                <small class="text-body-secondary">Selling price per page × pages per book.</small>
            </div>
        </div>
    </div>
</div>

{{-- Serial Tracking --}}
<div class="card border-0 shadow-sm mb-3">
    <div class="card-header py-2 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-semibold">
            Serial Tracking
        </h6>

        <div class="form-check form-switch mb-0">
            <input type="hidden" name="track_serials" value="0">

            <input
                type="checkbox"
                class="form-check-input"
                id="track_serials"
                name="track_serials"
                value="1"
                role="switch"
                @checked($trackSerials)>

            <label class="form-check-label small" for="track_serials">Enable</label>
        </div>
    </div>

    <div class="card-body p-3" id="serialFields">
        {{-- <div class="alert alert-warning py-2 small mb-3">
            <i class="bi bi-info-circle me-1"></i>
            Serial numbers must be sequential. The next available serial is automatically
            determined from previously sold serials.
        </div> --}}

        <div class="row g-3">
            <div class="col-md-4">
                <label for="serial_start" class="form-label small fw-semibold">
                    Serial Start <span class="text-danger">*</span>
                </label>

                <input
                    type="number"
                    id="serial_start"
                    name="serial_start"
                    min="0"
                    step="1"
                    class="form-control form-control-sm @error('serial_start') is-invalid @enderror"
                    value="{{ old('serial_start', $product->serial_start ?? '') }}">

                @error('serial_start')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="serial_end" class="form-label small fw-semibold">
                    Serial End <span class="text-danger">*</span>
                </label>

                <input
                    type="number"
                    id="serial_end"
                    name="serial_end"
                    min="0"
                    step="1"
                    class="form-control form-control-sm @error('serial_end') is-invalid @enderror"
                    value="{{ old('serial_end', $product->serial_end ?? '') }}">

                @error('serial_end')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="current_serial" class="form-label small fw-semibold">Next Serial</label>

                <input
                    type="number"
                    id="current_serial"
                    name="current_serial"
                    min="0"
                    step="1"
                    class="form-control form-control-sm @error('current_serial') is-invalid @enderror"
                    value="{{ old('current_serial', $product->current_serial ?? '') }}">

                @error('current_serial')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                {{-- <small class="text-body-secondary">Automatically maintained during order processing.</small> --}}
            </div>
        </div>
    </div>
</div>

{{-- Actions --}}
<div class="d-flex justify-content-end flex-wrap gap-2 mb-4">
    <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-secondary px-3">
        <i class="bi bi-x-circle me-1"></i>
        Cancel
    </a>

    <button class="btn btn-sm btn-primary px-4" type="submit">
        <i class="bi bi-check2-circle me-1"></i>
        {{ $product ? 'Update Product' : 'Save Product' }}
    </button>
</div>

@push('scripts')
<script>
(function () {
    'use strict';

    const nameInput = document.getElementById('name');
    const slugInput = document.getElementById('slug');

    const hasPagesToggle = document.getElementById('has_pages');
    const pageFields = document.getElementById('pageFields');
    const pagesPerBook = document.getElementById('pages_per_book');
    const pagePricingInfo = document.getElementById('pagePricingInfo');

    const sellingPrice = document.getElementById('selling_price');
    const bookPricePreview = document.getElementById('bookPricePreview');
    const sellingPriceHelp = document.getElementById('sellingPriceHelp');

    const stockType = document.getElementById('stock_type');
    const stockQuantity = document.getElementById('stock_quantity');
    const stockQuantityWrapper = document.getElementById('stockQuantityWrapper');
    const unlimitedStockInfo = document.getElementById('unlimitedStockInfo');
    const stockHelp = document.getElementById('stockHelp');

    const serialToggle = document.getElementById('track_serials');
    const serialWrap = document.getElementById('serialFields');
    const serialInputs = serialWrap.querySelectorAll('input');

    // Slug generation.
    let slugTouched = slugInput.value.trim() !== '';

    function makeSlug(text) {
        return text
            .normalize('NFC')
            .trim()
            .toLowerCase()
            .replace(/[^\p{L}\p{M}\p{N}\s\-\u200C\u200D]/gu, '')
            .replace(/[\s_-]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }

    nameInput.addEventListener('input', function () {
        if (!slugTouched) {
            slugInput.value = makeSlug(nameInput.value);
        }
    });

    slugInput.addEventListener('input', function () {
        slugTouched = slugInput.value.trim() !== '';
    });

    slugInput.addEventListener('blur', function () {
        slugInput.value = makeSlug(
            slugTouched ? slugInput.value : nameInput.value
        );
    });

    // Book / Page configuration.
    function updateBookPricePreview() {
        const price = Number(sellingPrice.value || 0);
        const pages = Number(pagesPerBook.value || 0);

        bookPricePreview.textContent = '৳' + (price * pages).toLocaleString('en-BD', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function syncPageConfiguration() {
        const enabled = hasPagesToggle.checked;

        pageFields.classList.toggle('d-none', !enabled);
        pagePricingInfo.classList.toggle('d-none', !enabled);

        pagesPerBook.disabled = !enabled;
        pagesPerBook.required = enabled;

        sellingPriceHelp.textContent = enabled
            ? 'Selling price per page.'
            : 'Selling price per unit.';

        stockHelp.textContent = enabled
            ? 'Available page quantity.'
            : 'Available product quantity.';

        updateBookPricePreview();
    }

    hasPagesToggle.addEventListener('change', syncPageConfiguration);
    sellingPrice.addEventListener('input', updateBookPricePreview);
    pagesPerBook.addEventListener('input', updateBookPricePreview);

    // Stock type.
    function syncStockType() {
        const isUnlimited = stockType.value === 'unlimited';

        stockQuantityWrapper.classList.toggle('d-none', isUnlimited);
        unlimitedStockInfo.classList.toggle('d-none', !isUnlimited);

        stockQuantity.disabled = isUnlimited;
        stockQuantity.required = !isUnlimited;

        if (isUnlimited) {
            stockQuantity.value = 0;
        }
    }

    stockType.addEventListener('change', syncStockType);

    // Serial tracking.
    function syncSerial() {
        const enabled = serialToggle.checked;

        serialWrap.classList.toggle('opacity-50', !enabled);

        serialInputs.forEach(function (input) {
            input.disabled = !enabled;
            input.required = enabled && input.id !== 'current_serial';
        });
    }

    serialToggle.addEventListener('change', syncSerial);

    // Initial state.
    syncPageConfiguration();
    syncStockType();
    syncSerial();
})();
</script>
@endpush
