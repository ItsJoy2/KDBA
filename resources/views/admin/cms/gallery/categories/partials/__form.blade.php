
@php
    $editing = isset($category);
@endphp

<div class="card mb-4">

    <div class="card-header">
        <h3 class="card-title mb-0">
            <i class="bi bi-folder me-2"></i>
            Category Information
        </h3>
    </div>

    <form
        action="{{ $editing
            ? route('admin.cms.gallery.categories.update', $category)
            : route('admin.cms.gallery.categories.store') }}"
        method="POST"
    >
        @csrf

        @if ($editing)
            @method('PUT')
        @endif

        <div class="card-body">

            {{-- Category Name --}}
            <div class="mb-4">
                <label for="name" class="form-label">
                    Category Name <span class="text-danger">*</span>
                </label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    class="form-control @error('name') is-invalid @enderror"
                    value="{{ old('name', $category->name ?? '') }}"
                    placeholder="Enter category name"
                    maxlength="150"
                    required
                    autofocus
                >

                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Auto Generated Slug --}}
            <input
                type="hidden"
                name="slug"
                id="slug"
                value="{{ old('slug', $category->slug ?? '') }}"
            >

            <hr>

            {{-- Status --}}
            <div class="mb-2">

                <input type="hidden" name="is_active" value="0">

                <div class="form-check form-switch">
                    <input
                        type="checkbox"
                        name="is_active"
                        id="is_active"
                        value="1"
                        class="form-check-input"
                        @checked(old('is_active', $category->is_active ?? true))
                    >

                    <label for="is_active" class="form-check-label">
                        <strong>Active Category</strong>
                    </label>
                </div>

                <small class="text-muted ms-4">
                    Display this category on the website.
                </small>

                @error('is_active')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror

            </div>

        </div>

        {{-- Form Actions --}}
        <div
            class="card-footer"
            style="display: flex !important; justify-content: space-between !important; align-items: center !important; width: 100%;"
        >

            {{-- Back Button --}}
            <a
                href="{{ route('admin.cms.gallery.categories.index') }}"
                class="btn btn-outline-secondary"
            >
                <i class="bi bi-arrow-left me-1"></i>
                Back
            </a>

            {{-- Save / Update Button --}}
            <button
                type="submit"
                class="btn btn-primary"
                style="margin-left: auto !important;"
            >
                <i class="bi bi-check-circle me-1"></i>
                {{ $editing ? 'Update Category' : 'Save Category' }}
            </button>

        </div>

    </form>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const nameInput = document.getElementById('name');
    const slugInput = document.getElementById('slug');

    if (!nameInput || !slugInput) {
        return;
    }

    function generateSlug(value) {
        return value
            .toString()
            .trim()
            .toLowerCase()
            .normalize('NFKD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');
    }

    nameInput.addEventListener('input', function () {
        slugInput.value = generateSlug(this.value);
    });

    if (!slugInput.value && nameInput.value) {
        slugInput.value = generateSlug(nameInput.value);
    }

});
</script>
@endpush
