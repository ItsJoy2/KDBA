
@php
    $item = $item ?? null;
@endphp

<div class="row g-3">

    {{-- Album Title --}}
    <div class="col-12">
        <label for="title" class="form-label">
            Album Title <span class="text-danger">*</span>
        </label>

        <input
            type="text"
            name="title"
            id="title"
            value="{{ old('title', $item?->title) }}"
            class="form-control @error('title') is-invalid @enderror"
            placeholder="Enter album title"
            maxlength="180"
            required
        >

        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{--  Slug (Auto Generated) --}}
            <input
            type="text"
            name="slug"
            id="slug"
            value="{{ old('slug', $item?->slug) }}"
            class="form-control @error('slug') is-invalid @enderror"
            placeholder="album-slug" hidden
        >


    {{-- Category --}}
    <div class="col-md-6">
        <label for="category_id" class="form-label">
            Category
        </label>

        <select
            name="category_id"
            id="category_id"
            class="form-select @error('category_id') is-invalid @enderror"
        >
            <option value="">Uncategorized</option>

            @foreach ($categories as $category)
                <option
                    value="{{ $category->id }}"
                    @selected((string) old('category_id', $item?->category_id) === (string) $category->id)
                >
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        @error('category_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    {{-- Event Date --}}
    <div class="col-md-6">
        <label for="event_date" class="form-label">
            Event Date
        </label>

        <input
            type="date"
            name="event_date"
            id="event_date"
            value="{{ old('event_date', $item?->event_date?->format('Y-m-d')) }}"
            class="form-control @error('event_date') is-invalid @enderror"
        >

        @error('event_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <hr class="my-1">
    </div>

    {{-- Cover Image --}}
    <div class="col-12">
        <label for="cover_image" class="form-label">
            Cover Image
            <span class="text-muted">(Optional)</span>
        </label>

        <div class="row g-3 align-items-start">

            {{-- Cover Input --}}
            <div class="col-md-8">
                <input
                    type="file"
                    name="cover_image"
                    id="cover_image"
                    accept="image/jpeg,image/png,image/webp"
                    class="form-control @error('cover_image') is-invalid @enderror"
                >

                @error('cover_image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <div class="form-text mt-1">
                    <div>
                        <strong>Recommended size:</strong> 1200 × 800 px(2 MB)
                    </div>
                </div>
            </div>

            {{-- Cover Preview --}}
            <div class="col-md-4">
                <div
                    id="cover-preview-wrapper"
                    class="{{ $item?->cover_image ? '' : 'd-none' }}"
                >
                    <img
                        id="cover-preview"
                        src="{{ $item?->cover_image ? asset('storage/' . $item->cover_image) : '' }}"
                        alt="Cover preview"
                        class="img-thumbnail rounded"
                        style="width: 130px; height: 95px; object-fit: cover;"
                    >

                    <div class="small text-muted mt-1">
                        <span id="cover-preview-label">
                            {{ $item?->cover_image ? 'Current cover image' : 'New cover preview' }}
                        </span>
                    </div>
                </div>

                @if (!$item?->cover_image)
                    <div
                        id="cover-preview-placeholder"
                        class="border rounded d-flex align-items-center justify-content-center text-muted"
                        style="width: 130px; height: 95px;"
                    >
                        <div class="text-center">
                            <i class="bi bi-image fs-3"></i>
                            <div class="small">Preview</div>
                        </div>
                    </div>
                @endif
            </div>

        </div>
    </div>

    {{-- Additional Photos --}}
    <div class="col-12">
        <label for="photos" class="form-label">
            Additional Photos
        </label>

        <input
            type="file"
            name="photos[]"
            id="photos"
            accept="image/jpeg,image/png,image/webp"
            class="form-control @error('photos') is-invalid @enderror"
            multiple
        >

        @error('photos')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @error('photos.*')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror

        <div class="form-text mt-2">
            <div>
                <strong>Recommended size:</strong> 1200 × 800 px (2 MB per image)
            </div>
        </div>

        {{-- Selected Photos Preview --}}
        <div id="photo-preview-section" class="mt-3 d-none">
            <div class="d-flex align-items-center justify-content-between mb-2">
                <h2 class="h6 mb-0">Selected Photos</h2>

                <span class="badge text-bg-info" id="photo-count">
                    0 Photos
                </span>
            </div>

            <div id="photo-preview" class="row g-3"></div>
        </div>

        {{-- Existing Photos --}}
        @if ($item && $item->photos->isNotEmpty())
            <div class="mt-4">

                <h2 class="h6 mb-3">
                    Existing Photos

                    <span class="badge text-bg-secondary">
                        {{ $item->photos->count() }}
                    </span>
                </h2>

                <div class="row g-3">

                    @foreach ($item->photos as $photo)
                        <div class="col-6 col-md-3 col-lg-2">
                            <div class="border rounded p-2 h-100">

                                <img
                                    src="{{ asset('storage/' . $photo->image_path) }}"
                                    alt="{{ $photo->alt_text ?: $item->title }}"
                                    class="img-fluid rounded w-100"
                                    loading="lazy"
                                    style="height: 110px; object-fit: cover;"
                                >

                                <div class="small fw-semibold mt-2">
                                    {{ \Illuminate\Support\Str::limit($photo->caption ?: 'Gallery photo', 30) }}
                                </div>

                                <div class="small text-muted">
                                    Order: {{ $photo->sort_order }}
                                </div>

                                <span class="badge {{ $photo->is_active ? 'text-bg-success' : 'text-bg-secondary' }} mt-1">
                                    {{ $photo->is_active ? 'Active' : 'Inactive' }}
                                </span>

                            </div>
                        </div>
                    @endforeach

                </div>
            </div>
        @endif
    </div>

    <div class="col-12">
        <hr class="my-1">
    </div>

    {{-- Active and Featured --}}
    <div class="col-12">

        <div class="d-flex flex-wrap align-items-center gap-4">

            {{-- Active --}}
            <div class="form-check">
                <input
                    type="hidden"
                    name="is_active"
                    value="0"
                >

                <input
                    type="checkbox"
                    name="is_active"
                    id="is_active"
                    value="1"
                    class="form-check-input"
                    @checked(old('is_active', $item?->is_active ?? true))
                >

                <label for="is_active" class="form-check-label">
                    Active / Visible on website
                </label>
            </div>

            {{-- Featured --}}
            <div class="form-check">
                <input
                    type="hidden"
                    name="is_featured"
                    value="0"
                >

                <input
                    type="checkbox"
                    name="is_featured"
                    id="is_featured"
                    value="1"
                    class="form-check-input"
                    @checked(old('is_featured', $item?->is_featured ?? false))
                >

                <label for="is_featured" class="form-check-label">
                    Featured album
                </label>
            </div>

        </div>
    </div>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const titleInput = document.getElementById('title');
    const slugInput = document.getElementById('slug');

    const coverInput = document.getElementById('cover_image');
    const coverPreview = document.getElementById('cover-preview');
    const coverPreviewWrapper = document.getElementById('cover-preview-wrapper');
    const coverPreviewLabel = document.getElementById('cover-preview-label');
    const coverPreviewPlaceholder = document.getElementById('cover-preview-placeholder');

    const photosInput = document.getElementById('photos');
    const photoPreview = document.getElementById('photo-preview');
    const photoPreviewSection = document.getElementById('photo-preview-section');
    const photoCount = document.getElementById('photo-count');

    const MAX_FILE_SIZE = 2 * 1024 * 1024;

    let slugManuallyChanged = false;
    let coverObjectUrl = null;
    let photoObjectUrls = [];

    // Generate URL-friendly slug.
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

    // Slug generation.
    if (titleInput && slugInput) {

        titleInput.addEventListener('input', function () {
            if (!slugManuallyChanged) {
                slugInput.value = generateSlug(this.value);
            }
        });

        slugInput.addEventListener('input', function () {
            slugManuallyChanged = this.value.trim() !== '';
        });

        if (!slugInput.value.trim() && titleInput.value.trim()) {
            slugInput.value = generateSlug(titleInput.value);
        }
    }

    // Cover image preview.
    coverInput?.addEventListener('change', function () {

        if (coverObjectUrl) {
            URL.revokeObjectURL(coverObjectUrl);
            coverObjectUrl = null;
        }

        const file = this.files?.[0];

        if (!file) {
            return;
        }

        if (!file.type.startsWith('image/')) {
            this.value = '';
            alert('Please select a valid image file.');
            return;
        }

        if (file.size > MAX_FILE_SIZE) {
            this.value = '';
            alert('Cover image must not exceed 2 MB.');
            return;
        }

        coverObjectUrl = URL.createObjectURL(file);

        coverPreview.src = coverObjectUrl;
        coverPreviewWrapper.classList.remove('d-none');

        coverPreviewPlaceholder?.classList.add('d-none');

        coverPreviewLabel.textContent = 'New cover image';

    });

    // Additional photos preview.
    photosInput?.addEventListener('change', function () {

        photoObjectUrls.forEach(url => URL.revokeObjectURL(url));
        photoObjectUrls = [];

        photoPreview.replaceChildren();

        const files = Array.from(this.files || []);

        if (files.length > 100) {
            this.value = '';
            alert('You can upload a maximum of 100 additional photos at once.');
            photoPreviewSection.classList.add('d-none');
            return;
        }

        const invalidFiles = files.filter(file =>
            !file.type.startsWith('image/') || file.size > MAX_FILE_SIZE
        );

        if (invalidFiles.length > 0) {
            this.value = '';
            photoPreviewSection.classList.add('d-none');

            alert('Each photo must be a valid image and must not exceed 2 MB.');
            return;
        }

        if (!files.length) {
            photoPreviewSection.classList.add('d-none');
            return;
        }

        photoPreviewSection.classList.remove('d-none');

        photoCount.textContent = files.length + ' Photos';

        files.forEach(file => {

            const column = document.createElement('div');
            column.className = 'col-6 col-md-3 col-lg-2';

            const wrapper = document.createElement('div');
            wrapper.className = 'border rounded p-2 h-100';

            const image = document.createElement('img');
            image.className = 'img-fluid rounded w-100';
            image.style.height = '110px';
            image.style.objectFit = 'cover';
            image.alt = file.name;

            const objectUrl = URL.createObjectURL(file);
            photoObjectUrls.push(objectUrl);

            image.src = objectUrl;

            const caption = document.createElement('div');
            caption.className = 'small text-muted text-truncate mt-2';
            caption.textContent = file.name;
            caption.title = file.name;

            const fileSize = document.createElement('div');
            fileSize.className = 'small text-muted';
            fileSize.textContent = (file.size / (1024 * 1024)).toFixed(2) + ' MB';

            wrapper.append(image, caption, fileSize);
            column.appendChild(wrapper);

            photoPreview.appendChild(column);
        });

    });

    // Release temporary image URLs.
    window.addEventListener('beforeunload', function () {

        if (coverObjectUrl) {
            URL.revokeObjectURL(coverObjectUrl);
        }

        photoObjectUrls.forEach(url => URL.revokeObjectURL(url));

    });

});
</script>
@endpush
