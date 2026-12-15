
@php
    $isEdit = $heroSlide->exists;

    $currentMedia = $heroSlide->background_image
        ? \Illuminate\Support\Facades\Storage::disk('public')->url($heroSlide->background_image)
        : null;

    $currentExtension = strtolower(
        pathinfo($heroSlide->background_image ?? '', PATHINFO_EXTENSION)
    );

    $currentIsVideo = in_array(
        $currentExtension,
        ['mp4', 'webm'],
        true
    );
@endphp

<div class="row">
    <div class="col-lg-8">

        {{-- Slide Information --}}
        <div class="card shadow-sm mb-3">
            <div class="card-header">
                <h6 class="mb-0">Slide Information</h6>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label for="title" class="form-label">
                        Slide Title <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="title"
                           id="title"
                           class="form-control @error('title') is-invalid @enderror"
                           value="{{ old('title', $heroSlide->title) }}"
                           maxlength="250"
                           required>

                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="subtitle" class="form-label">Subtitle</label>

                    <textarea name="subtitle"
                              id="subtitle"
                              rows="4"
                              maxlength="3000"
                              class="form-control @error('subtitle') is-invalid @enderror">{{ old('subtitle', $heroSlide->subtitle) }}</textarea>

                    @error('subtitle')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Background Media --}}
        <div class="card shadow-sm mb-3">
            <div class="card-header">
                <h6 class="mb-0">Background Media</h6>
            </div>

            <div class="card-body">

                <div class="row g-3 align-items-start">

                    {{-- File Input --}}
                    <div class="col-12 col-md-7">
                        <label for="background_image" class="form-label">
                            Background Image / Video

                            @unless($isEdit)
                                <span class="text-danger">*</span>
                            @endunless
                        </label>

                        <input type="file"
                               name="background_image"
                               id="background_image"
                               class="form-control @error('background_image') is-invalid @enderror"
                               accept=".jpg,.jpeg,.png,.webp,.mp4,.webm"
                               @required(!$isEdit)>

                        <div class="form-text mt-2">
                            Supported formats: JPG, JPEG, PNG, WEBP, MP4 and WEBM.
                            Image maximum: 15 MB. Video maximum: 50 MB.
                            Transparent WEBM videos are supported.
                        </div>

                        @error('background_image')
                            <div class="invalid-feedback d-block">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Square Media Preview --}}
                    <div class="col-12 col-md-5">
                        <label class="form-label">Media Preview</label>

                        <div id="heroMediaPreview"
                             class="border rounded overflow-hidden d-flex align-items-center justify-content-center bg-light"
                             style="width: 100%; max-width: 220px; aspect-ratio: 1 / 1;">

                            @if($currentMedia && $currentIsVideo)

                                <video id="heroPreviewVideo"
                                       autoplay
                                       muted
                                       loop
                                       playsinline
                                       webkit-playsinline
                                       preload="auto"
                                       controls
                                       style="width: 100%; height: 100%; object-fit: contain;">

                                    <source src="{{ $currentMedia }}"
                                            type="{{ $currentExtension === 'webm' ? 'video/webm' : 'video/mp4' }}">
                                </video>

                            @elseif($currentMedia)

                                <img id="heroPreviewImage"
                                     src="{{ $currentMedia }}"
                                     alt="Current hero media"
                                     style="width: 100%; height: 100%; object-fit: contain;">

                            @else

                                <div class="text-center text-muted"
                                     id="heroPreviewPlaceholder">
                                    <i class="bi bi-image fs-1"></i>
                                    <p class="mb-0 mt-2 small">No media selected</p>
                                </div>

                            @endif

                        </div>

                        <small class="text-muted d-block mt-2">
                            Square preview (220 × 220)
                        </small>
                    </div>

                </div>

                <small class="text-muted d-block mt-3">
                    Transparent video areas are displayed without conversion.
                </small>

            </div>
        </div>

        {{-- Primary Button --}}
        <div class="card shadow-sm mb-3">
            <div class="card-header">
                <h6 class="mb-0">Primary Button</h6>
            </div>

            <div class="card-body">

                <div class="row g-3">

                    <div class="col-md-6">
                        <label for="primary_button_text" class="form-label">
                            Button Text
                        </label>

                        <input type="text"
                               name="primary_button_text"
                               id="primary_button_text"
                               class="form-control @error('primary_button_text') is-invalid @enderror"
                               value="{{ old('primary_button_text', $heroSlide->primary_button_text) }}"
                               maxlength="100">

                        @error('primary_button_text')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="primary_button_url" class="form-label">
                            Button URL
                        </label>

                        <input type="text"
                               name="primary_button_url"
                               id="primary_button_url"
                               class="form-control @error('primary_button_url') is-invalid @enderror"
                               value="{{ old('primary_button_url', $heroSlide->primary_button_url) }}"
                               placeholder="https://example.com">

                        @error('primary_button_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <input type="hidden"
                               name="primary_button_new_tab"
                               value="0">

                        <div class="form-check">
                            <input type="checkbox"
                                   name="primary_button_new_tab"
                                   id="primary_button_new_tab"
                                   value="1"
                                   class="form-check-input"
                                   @checked(old('primary_button_new_tab', $heroSlide->primary_button_new_tab))>

                            <label for="primary_button_new_tab" class="form-check-label">
                                Open in new tab
                            </label>
                        </div>
                    </div>

                </div>

            </div>
        </div>

        {{-- Secondary Button --}}
        <div class="card shadow-sm mb-3">
            <div class="card-header">
                <h6 class="mb-0">Secondary Button</h6>
            </div>

            <div class="card-body">

                <div class="row g-3">

                    <div class="col-md-6">
                        <label for="secondary_button_text" class="form-label">
                            Button Text
                        </label>

                        <input type="text"
                               name="secondary_button_text"
                               id="secondary_button_text"
                               class="form-control @error('secondary_button_text') is-invalid @enderror"
                               value="{{ old('secondary_button_text', $heroSlide->secondary_button_text) }}"
                               maxlength="100">

                        @error('secondary_button_text')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="secondary_button_url" class="form-label">
                            Button URL
                        </label>

                        <input type="text"
                               name="secondary_button_url"
                               id="secondary_button_url"
                               class="form-control @error('secondary_button_url') is-invalid @enderror"
                               value="{{ old('secondary_button_url', $heroSlide->secondary_button_url) }}"
                               placeholder="https://example.com">

                        @error('secondary_button_url')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <input type="hidden"
                               name="secondary_button_new_tab"
                               value="0">

                        <div class="form-check">
                            <input type="checkbox"
                                   name="secondary_button_new_tab"
                                   id="secondary_button_new_tab"
                                   value="1"
                                   class="form-check-input"
                                   @checked(old('secondary_button_new_tab', $heroSlide->secondary_button_new_tab))>

                            <label for="secondary_button_new_tab" class="form-check-label">
                                Open in new tab
                            </label>
                        </div>
                    </div>

                </div>

            </div>
        </div>

    </div>

    {{-- Right Sidebar --}}
    <div class="col-lg-4">

        {{-- Display Settings --}}
        <div class="card shadow-sm mb-3">
            <div class="card-header">
                <h6 class="mb-0">Display Settings</h6>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label for="sort_order" class="form-label">
                        Sort Order
                    </label>

                    <input type="number"
                           name="sort_order"
                           id="sort_order"
                           min="0"
                           step="1"
                           class="form-control @error('sort_order') is-invalid @enderror"
                           value="{{ old('sort_order', $heroSlide->sort_order ?? 1) }}">

                    <div class="form-text">
                        Next order is assigned automatically. Enter 0 to use the next available order.
                    </div>

                    @error('sort_order')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- <div class="mb-3">
                    <label for="background_style" class="form-label">
                        Background Style
                    </label>

                    <input type="text"
                           name="background_style"
                           id="background_style"
                           class="form-control @error('background_style') is-invalid @enderror"
                           value="{{ old('background_style', $heroSlide->background_style) }}"
                           maxlength="100"
                           placeholder="Optional">

                    @error('background_style')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="background_color" class="form-label">
                        Background Color
                    </label>

                    <input type="text"
                           name="background_color"
                           id="background_color"
                           class="form-control @error('background_color') is-invalid @enderror"
                           value="{{ old('background_color', $heroSlide->background_color) }}"
                           maxlength="50"
                           placeholder="#10243A">

                    @error('background_color')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div> --}}

                <hr>

                <input type="hidden" name="is_active" value="0">

                <div class="form-check form-switch">
                    <input type="checkbox"
                           name="is_active"
                           id="is_active"
                           value="1"
                           class="form-check-input"
                           @checked(old('is_active', $heroSlide->is_active ?? true))>

                    <label for="is_active" class="form-check-label">
                        Active
                    </label>
                </div>

            </div>
        </div>

        {{-- Form Actions --}}
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="d-grid gap-2">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i>
                        {{ $submitLabel }}
                    </button>

                    <a href="{{ route('admin.cms.home.hero-slides.index') }}"
                       class="btn btn-outline-secondary">
                        Cancel
                    </a>

                </div>
            </div>
        </div>

    </div>
</div>

{{-- Media Preview Script --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('background_image');
    const preview = document.getElementById('heroMediaPreview');

    if (!input || !preview) {
        return;
    }

    let currentObjectUrl = null;

    input.addEventListener('change', function () {
        const file = this.files && this.files[0];

        if (!file) {
            return;
        }

        const extension = file.name.split('.').pop().toLowerCase();

        const imageExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        const videoExtensions = ['mp4', 'webm'];

        const isImage = imageExtensions.includes(extension);
        const isVideo = videoExtensions.includes(extension);

        if (!isImage && !isVideo) {
            this.value = '';
            alert('Please select a supported image or video file.');
            return;
        }

        const maxSize = isVideo
            ? 50 * 1024 * 1024
            : 15 * 1024 * 1024;

        if (file.size > maxSize) {
            this.value = '';

            alert(
                isVideo
                    ? 'Video size must not exceed 50 MB.'
                    : 'Image size must not exceed 15 MB.'
            );

            return;
        }

        if (currentObjectUrl) {
            URL.revokeObjectURL(currentObjectUrl);
        }

        currentObjectUrl = URL.createObjectURL(file);

        preview.replaceChildren();

        if (isVideo) {
            const video = document.createElement('video');

            video.autoplay = true;
            video.muted = true;
            video.loop = true;
            video.playsInline = true;
            video.controls = true;
            video.preload = 'auto';

            video.style.width = '100%';
            video.style.height = '100%';
            video.style.objectFit = 'contain';

            const source = document.createElement('source');

            source.src = currentObjectUrl;
            source.type = extension === 'webm'
                ? 'video/webm'
                : 'video/mp4';

            video.appendChild(source);
            preview.appendChild(video);

            video.load();

            video.play().catch(function () {
                // Browser may require manual playback.
            });

            return;
        }

        const image = document.createElement('img');

        image.src = currentObjectUrl;
        image.alt = 'Selected hero media';

        image.style.width = '100%';
        image.style.height = '100%';
        image.style.objectFit = 'contain';

        preview.appendChild(image);
    });

    window.addEventListener('beforeunload', function () {
        if (currentObjectUrl) {
            URL.revokeObjectURL(currentObjectUrl);
        }
    });
});
</script>
@endpush
