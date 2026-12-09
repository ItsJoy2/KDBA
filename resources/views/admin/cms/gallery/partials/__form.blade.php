
@php
    $item = $item ?? null;
@endphp

<div class="row g-3">
    <div class="col-md-8">
        <label for="title" class="form-label">
            Album Title <span class="text-danger">*</span>
        </label>

        <input type="text"
               name="title"
               id="title"
               value="{{ old('title', $item?->title) }}"
               class="form-control @error('title') is-invalid @enderror"
               required>

        @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4">
        <label for="category_id" class="form-label">Category</label>

        <select name="category_id"
                id="category_id"
                class="form-select @error('category_id') is-invalid @enderror">
            <option value="">Uncategorized</option>

            @foreach ($categories as $category)
                <option value="{{ $category->id }}"
                    @selected((string) old('category_id', $item?->category_id) === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        @error('category_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="slug" class="form-label">Slug</label>

        <input type="text"
               name="slug"
               id="slug"
               value="{{ old('slug', $item?->slug) }}"
               class="form-control @error('slug') is-invalid @enderror">

        @error('slug')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="event_date" class="form-label">Event Date</label>

        <input type="date"
               name="event_date"
               id="event_date"
               value="{{ old('event_date', $item?->event_date?->format('Y-m-d')) }}"
               class="form-control @error('event_date') is-invalid @enderror">

        @error('event_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-3">
        <label for="sort_order" class="form-label">Display Order</label>

        <input type="number"
               name="sort_order"
               id="sort_order"
               min="0"
               value="{{ old('sort_order', $item?->sort_order ?? 0) }}"
               class="form-control @error('sort_order') is-invalid @enderror">

        @error('sort_order')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12">
        <label for="description" class="form-label">Description</label>

        <textarea name="description"
                  id="description"
                  rows="4"
                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $item?->description) }}</textarea>

        @error('description')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="cover_image" class="form-label">
            Cover Image
            @if (!$item)
                <span class="text-muted">(Optional)</span>
            @endif
        </label>

        <input type="file"
               name="cover_image"
               id="cover_image"
               accept="image/jpeg,image/png,image/webp"
               class="form-control @error('cover_image') is-invalid @enderror">

        @error('cover_image')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @if ($item?->cover_image)
            <div class="mt-2">
                <img src="{{ asset('storage/' . $item->cover_image) }}"
                     alt="{{ $item->title }}"
                     class="rounded"
                     style="max-width: 220px; max-height: 150px; object-fit: cover;">
                <div class="small text-muted mt-1">Current cover image</div>
            </div>
        @endif
    </div>

    <div class="col-md-6">
        <label for="photos" class="form-label">Additional Photos</label>

        <input type="file"
               name="photos[]"
               id="photos"
               accept="image/jpeg,image/png,image/webp"
               class="form-control @error('photos') is-invalid @enderror"
               multiple>

        @error('photos')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @error('photos.*')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror

        <small class="text-muted">
            You can select multiple images. Existing photos will remain when you update the album.
        </small>

        <div id="photo-preview" class="row g-2 mt-2"></div>
    </div>

    @if ($item && $item->photos->isNotEmpty())
        <div class="col-12">
            <hr>

            <h2 class="h6 mb-3">Existing Photos</h2>

            <div class="row g-3">
                @foreach ($item->photos as $photo)
                    <div class="col-6 col-md-3 col-lg-2">
                        <div class="border rounded p-2 h-100">
                            <img src="{{ asset('storage/' . $photo->image_path) }}"
                                 alt="{{ $photo->alt_text ?: $item->title }}"
                                 class="img-fluid rounded w-100"
                                 loading="lazy"
                                 style="height: 120px; object-fit: cover;">

                            <div class="small fw-semibold mt-2">
                                {{ \Illuminate\Support\Str::limit($photo->caption ?: 'Gallery photo', 35) }}
                            </div>

                            <div class="small text-muted">
                                Order: {{ $photo->sort_order }}
                            </div>

                            <span class="badge {{ $photo->is_active ? 'bg-success' : 'bg-secondary' }} mt-1">
                                {{ $photo->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="col-md-6">
        <div class="form-check">
            <input type="hidden" name="is_featured" value="0">

            <input type="checkbox"
                   name="is_featured"
                   id="is_featured"
                   value="1"
                   class="form-check-input"
                   @checked(old('is_featured', $item?->is_featured ?? false))>

            <label for="is_featured" class="form-check-label">
                Featured album
            </label>
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-check">
            <input type="hidden" name="is_active" value="0">

            <input type="checkbox"
                   name="is_active"
                   id="is_active"
                   value="1"
                   class="form-check-input"
                   @checked(old('is_active', $item?->is_active ?? true))>

            <label for="is_active" class="form-check-label">
                Active / Visible on website
            </label>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const title = document.getElementById('title');
    const slug = document.getElementById('slug');
    const photosInput = document.getElementById('photos');
    const preview = document.getElementById('photo-preview');

    if (title && slug) {
        let slugManuallyChanged = slug.value.trim() !== '';

        slug.addEventListener('input', () => {
            slugManuallyChanged = true;
        });

        title.addEventListener('input', () => {
            if (slugManuallyChanged) {
                return;
            }

            slug.value = title.value
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9]+/g, '-')
                .replace(/^-|-$/g, '');
        });
    }

    photosInput?.addEventListener('change', () => {
        preview.replaceChildren();

        Array.from(photosInput.files || []).forEach(file => {
            if (!file.type.startsWith('image/')) {
                return;
            }

            const column = document.createElement('div');
            column.className = 'col-4 col-md-3 col-lg-2';

            const image = document.createElement('img');
            image.className = 'img-fluid rounded border w-100';
            image.style.height = '100px';
            image.style.objectFit = 'cover';
            image.alt = file.name;
            image.src = URL.createObjectURL(file);

            const caption = document.createElement('div');
            caption.className = 'small text-muted text-truncate mt-1';
            caption.textContent = file.name;

            column.append(image, caption);
            preview.appendChild(column);
        });
    });
});
</script>
@endpush
