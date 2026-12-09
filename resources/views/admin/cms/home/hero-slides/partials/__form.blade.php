
@csrf

@if(isset($heroSlide))
    @method('PUT')
@endif

<div class="row">
    <div class="col-lg-8">

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Slide Content</h5>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label for="title" class="form-label">
                        Title <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="title"
                           id="title"
                           class="form-control @error('title') is-invalid @enderror"
                           value="{{ old('title', $heroSlide->title ?? '') }}"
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
                              class="form-control @error('subtitle') is-invalid @enderror">{{ old('subtitle', $heroSlide->subtitle ?? '') }}</textarea>

                    @error('subtitle')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Background Settings</h5>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label for="background_image" class="form-label">
                        Background Image
                    </label>

                    <input type="file"
                           name="background_image"
                           id="background_image"
                           class="form-control @error('background_image') is-invalid @enderror"
                           accept="image/*">

                    @error('background_image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    @if(isset($heroSlide) && $heroSlide->background_image)
                        <div class="mt-3">
                            <p class="mb-2 text-muted small">Current Image</p>

                            <img
                                src="{{ Storage::disk('public')->url($heroSlide->background_image) }}"
                                alt="{{ $heroSlide->title }}"
                                class="img-thumbnail"
                                style="max-width: 300px; max-height: 150px; object-fit: cover;">
                        </div>
                    @endif

                    <small class="text-muted">
                        Leave empty to keep the current image when editing.
                    </small>
                </div>

                <div class="mb-3">
                    <label for="background_style" class="form-label">
                        Background Style
                    </label>

                    <input type="text"
                           name="background_style"
                           id="background_style"
                           class="form-control @error('background_style') is-invalid @enderror"
                           value="{{ old('background_style', $heroSlide->background_style ?? '') }}"
                           maxlength="100"
                           placeholder="e.g. cover, center center">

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
                           value="{{ old('background_color', $heroSlide->background_color ?? '') }}"
                           maxlength="50"
                           placeholder="e.g. #1d3557">

                    @error('background_color')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Primary Button</h5>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label for="primary_button_text" class="form-label">
                        Button Text
                    </label>

                    <input type="text"
                           name="primary_button_text"
                           id="primary_button_text"
                           class="form-control"
                           value="{{ old('primary_button_text', $heroSlide->primary_button_text ?? '') }}"
                           maxlength="100">
                </div>

                <div class="mb-3">
                    <label for="primary_button_url" class="form-label">
                        Button URL
                    </label>

                    <input type="text"
                           name="primary_button_url"
                           id="primary_button_url"
                           class="form-control @error('primary_button_url') is-invalid @enderror"
                           value="{{ old('primary_button_url', $heroSlide->primary_button_url ?? '') }}"
                           placeholder="https://example.com">

                    @error('primary_button_url')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check form-switch">
                    <input type="hidden" name="primary_button_new_tab" value="0">

                    <input type="checkbox"
                           name="primary_button_new_tab"
                           id="primary_button_new_tab"
                           value="1"
                           class="form-check-input"
                           @checked(old('primary_button_new_tab', $heroSlide->primary_button_new_tab ?? false))>

                    <label for="primary_button_new_tab" class="form-check-label">
                        Open in New Tab
                    </label>
                </div>

            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Secondary Button</h5>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label for="secondary_button_text" class="form-label">
                        Button Text
                    </label>

                    <input type="text"
                           name="secondary_button_text"
                           id="secondary_button_text"
                           class="form-control"
                           value="{{ old('secondary_button_text', $heroSlide->secondary_button_text ?? '') }}"
                           maxlength="100">
                </div>

                <div class="mb-3">
                    <label for="secondary_button_url" class="form-label">
                        Button URL
                    </label>

                    <input type="text"
                           name="secondary_button_url"
                           id="secondary_button_url"
                           class="form-control @error('secondary_button_url') is-invalid @enderror"
                           value="{{ old('secondary_button_url', $heroSlide->secondary_button_url ?? '') }}"
                           placeholder="https://example.com">

                    @error('secondary_button_url')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check form-switch">
                    <input type="hidden" name="secondary_button_new_tab" value="0">

                    <input type="checkbox"
                           name="secondary_button_new_tab"
                           id="secondary_button_new_tab"
                           value="1"
                           class="form-check-input"
                           @checked(old('secondary_button_new_tab', $heroSlide->secondary_button_new_tab ?? false))>

                    <label for="secondary_button_new_tab" class="form-check-label">
                        Open in New Tab
                    </label>
                </div>

            </div>
        </div>

    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Display Settings</h5>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label for="sort_order" class="form-label">
                        Sort Order
                    </label>

                    <input type="number"
                           name="sort_order"
                           id="sort_order"
                           class="form-control @error('sort_order') is-invalid @enderror"
                           value="{{ old('sort_order', $heroSlide->sort_order ?? 0) }}"
                           min="0">

                    @error('sort_order')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-check form-switch">
                    <input type="hidden" name="is_active" value="0">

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
    </div>
</div>

<div class="d-flex gap-2 mt-3 mb-3">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg"></i>
        {{ isset($heroSlide) ? 'Update Hero Slide' : 'Create Hero Slide' }}
    </button>

    <a href="{{ route('admin.cms.home.hero-slides.index') }}"
       class="btn btn-secondary">
        Cancel
    </a>
</div>
