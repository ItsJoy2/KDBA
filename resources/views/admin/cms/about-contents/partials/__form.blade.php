
@csrf

@if(isset($about))
    @method('PUT')
@endif

<div class="row">
    <div class="col-lg-8">

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Section Information</h5>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <label for="section_key" class="form-label">
                        Section Key <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="section_key"
                           id="section_key"
                           class="form-control @error('section_key') is-invalid @enderror"
                           value="{{ old('section_key', $about->section_key ?? '') }}"
                           maxlength="100"
                           pattern="[a-z0-9_-]+"
                           placeholder="e.g. history"
                           required>

                    @error('section_key')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <small class="text-muted">
                        Lowercase letters, numbers, hyphens and underscores only.
                        Example: history, mission-vision, page-header.
                    </small>
                </div>

                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>

                    <input type="text"
                           name="title"
                           id="title"
                           class="form-control @error('title') is-invalid @enderror"
                           value="{{ old('title', $about->title ?? '') }}"
                           maxlength="250">

                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="subtitle" class="form-label">Subtitle</label>

                    <input type="text"
                           name="subtitle"
                           id="subtitle"
                           class="form-control @error('subtitle') is-invalid @enderror"
                           value="{{ old('subtitle', $about->subtitle ?? '') }}"
                           maxlength="500">

                    @error('subtitle')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="short_description" class="form-label">
                        Short Description
                    </label>

                    <textarea name="short_description"
                              id="short_description"
                              rows="4"
                              class="form-control @error('short_description') is-invalid @enderror">{{ old('short_description', $about->short_description ?? '') }}</textarea>

                    @error('short_description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                
                <div class="mb-3">
                    <label for="content" class="form-label">
                        {{ str_starts_with(old('section_key', $about->section_key ?? ''), 'core-value-')
                            ? 'Bootstrap Icon Class'
                            : 'Main Content' }}
                    </label>

                    <textarea name="content"
                            id="content"
                            rows="10"
                            class="form-control @error('content') is-invalid @enderror">{{ old('content', $about->content ?? '') }}</textarea>

                    @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>
        </div>

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Mission & Vision</h5>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <label for="mission" class="form-label">Mission</label>

                    <textarea name="mission"
                              id="mission"
                              rows="6"
                              class="form-control @error('mission') is-invalid @enderror">{{ old('mission', $about->mission ?? '') }}</textarea>

                    @error('mission')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="vision" class="form-label">Vision</label>

                    <textarea name="vision"
                              id="vision"
                              rows="6"
                              class="form-control @error('vision') is-invalid @enderror">{{ old('vision', $about->vision ?? '') }}</textarea>

                    @error('vision')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

    </div>

    <div class="col-lg-4">

        {{-- <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Section Images</h5>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <label for="image" class="form-label">Image</label>

                    <input type="file"
                           name="image"
                           id="image"
                           accept="image/*"
                           class="form-control @error('image') is-invalid @enderror">

                    @error('image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    @if(isset($about) && $about->image)
                        <div class="mt-2">
                            <img src="{{ Storage::disk('public')->url($about->image) }}"
                                 alt="{{ $about->title }}"
                                 class="img-thumbnail"
                                 style="max-width: 100%; max-height: 150px; object-fit: cover;">
                        </div>
                    @endif
                </div>

                <hr>

                <div class="mb-3">
                    <label for="cover_image" class="form-label">
                        Cover Image
                    </label>

                    <input type="file"
                           name="cover_image"
                           id="cover_image"
                           accept="image/*"
                           class="form-control @error('cover_image') is-invalid @enderror">

                    @error('cover_image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    @if(isset($about) && $about->cover_image)
                        <div class="mt-2">
                            <img src="{{ Storage::disk('public')->url($about->cover_image) }}"
                                 alt="{{ $about->title }}"
                                 class="img-thumbnail"
                                 style="max-width: 100%; max-height: 150px; object-fit: cover;">
                        </div>
                    @endif
                </div>

                <small class="text-muted">
                    Leave image fields empty during editing to keep existing images.
                </small>
            </div>
        </div> --}}

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Display Settings</h5>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <label for="excerpt_length" class="form-label">
                        Excerpt Length
                    </label>

                    <input type="number"
                           name="excerpt_length"
                           id="excerpt_length"
                           min="50"
                           max="2000"
                           required
                           class="form-control @error('excerpt_length') is-invalid @enderror"
                           value="{{ old('excerpt_length', $about->excerpt_length ?? 250) }}">

                    @error('excerpt_length')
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
                           @checked(old('is_active', $about->is_active ?? true))>

                    <label for="is_active" class="form-check-label">
                        Active
                    </label>
                </div>
            </div>
        </div>

    </div>
</div>

<div class="d-flex gap-2 mb-3">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg"></i>
        {{ isset($about) ? 'Update Section' : 'Create Section' }}
    </button>

    <a href="{{ route('admin.cms.about-contents.index') }}"
       class="btn btn-secondary">
        Cancel
    </a>
</div>
