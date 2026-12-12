
@php
    $isEditing = isset($about) && $about;

    $sectionKey = old('section_key', $about->section_key ?? '');

    $hasSubtitle = $isEditing && filled($about->subtitle);
    $hasShortDescription = $isEditing && filled($about->short_description);
    $hasContent = $isEditing && filled($about->content);
    $hasMission = $isEditing && filled($about->mission);
    $hasVision = $isEditing && filled($about->vision);

    $showMissionVision = !$isEditing || $hasMission || $hasVision;
@endphp

@csrf

@if($isEditing)
    @method('PUT')
@endif

<div class="row">

    {{-- ===== MAIN INFORMATION ===== --}}
    <div class="col-lg-8">

        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Section Information</h5>
            </div>

            <div class="card-body">

                {{-- SECTION KEY --}}
                <div class="mb-3">
                    <label for="section_key" class="form-label">
                        Section Key <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="section_key"
                        id="section_key"
                        class="form-control @error('section_key') is-invalid @enderror"
                        value="{{ old('section_key', $about->section_key ?? '') }}"
                        maxlength="100"
                        pattern="[a-z0-9_-]+"
                        placeholder="e.g. history"
                        required
                    >

                    @error('section_key')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <small class="text-muted">
                        Lowercase letters, numbers, hyphens and underscores only.
                        Example: history, mission-vision, page-header.
                    </small>
                </div>

                {{-- TITLE --}}
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>

                    <input
                        type="text"
                        name="title"
                        id="title"
                        class="form-control @error('title') is-invalid @enderror"
                        value="{{ old('title', $about->title ?? '') }}"
                        maxlength="250"
                    >

                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- SUBTITLE --}}
                @if(!$isEditing || $hasSubtitle)
                    <div class="mb-3">
                        <label for="subtitle" class="form-label">
                            Subtitle
                        </label>

                        <input
                            type="text"
                            name="subtitle"
                            id="subtitle"
                            class="form-control @error('subtitle') is-invalid @enderror"
                            value="{{ old('subtitle', $about->subtitle ?? '') }}"
                            maxlength="500"
                        >

                        @error('subtitle')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                @endif

                {{-- SHORT DESCRIPTION --}}
                @if(!$isEditing || $hasShortDescription)
                    <div class="mb-3">
                        <label for="short_description" class="form-label">
                            Short Description
                        </label>

                        <textarea
                            name="short_description"
                            id="short_description"
                            rows="4"
                            class="form-control @error('short_description') is-invalid @enderror"
                        >{{ old('short_description', $about->short_description ?? '') }}</textarea>

                        @error('short_description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                @endif

                {{-- MAIN CONTENT --}}
                @if(!$isEditing || $hasContent)
                    <div class="mb-3">
                        <label for="content" class="form-label">
                            {{ str_starts_with($sectionKey, 'core-value-')
                                ? 'Bootstrap Icon Class'
                                : 'Main Content' }}
                        </label>

                        <textarea
                            name="content"
                            id="content"
                            rows="10"
                            class="form-control @error('content') is-invalid @enderror"
                        >{{ old('content', $about->content ?? '') }}</textarea>

                        @error('content')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                @endif

            </div>
        </div>

        {{-- ===== MISSION & VISION ===== --}}
        @if($showMissionVision)

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Mission & Vision</h5>
                </div>

                <div class="card-body">

                    {{-- MISSION --}}
                    @if(!$isEditing || $hasMission)
                        <div class="mb-3">
                            <label for="mission" class="form-label">
                                Mission
                            </label>

                            <textarea
                                name="mission"
                                id="mission"
                                rows="6"
                                class="form-control @error('mission') is-invalid @enderror"
                            >{{ old('mission', $about->mission ?? '') }}</textarea>

                            @error('mission')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif

                    {{-- VISION --}}
                    @if(!$isEditing || $hasVision)
                        <div class="mb-3">
                            <label for="vision" class="form-label">
                                Vision
                            </label>

                            <textarea
                                name="vision"
                                id="vision"
                                rows="6"
                                class="form-control @error('vision') is-invalid @enderror"
                            >{{ old('vision', $about->vision ?? '') }}</textarea>

                            @error('vision')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    @endif

                </div>
            </div>

        @endif

    </div>

    {{-- ===== SIDEBAR SETTINGS ===== --}}
    <div class="col-lg-4">

        {{-- DISPLAY SETTINGS --}}
        <div class="card">

            <div class="card-header">
                <h5 class="mb-0">Display Settings</h5>
            </div>

            <div class="card-body">

                {{-- EXCERPT LENGTH --}}
                <div class="mb-3">
                    <label for="excerpt_length" class="form-label">
                        Excerpt Length
                    </label>

                    <input
                        type="number"
                        name="excerpt_length"
                        id="excerpt_length"
                        min="50"
                        max="2000"
                        required
                        class="form-control @error('excerpt_length') is-invalid @enderror"
                        value="{{ old('excerpt_length', $about->excerpt_length ?? 250) }}"
                    >

                    @error('excerpt_length')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- ACTIVE STATUS --}}
                <div class="form-check form-switch">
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
                        @checked(old('is_active', $about->is_active ?? true))
                    >

                    <label for="is_active" class="form-check-label">
                        Active
                    </label>
                </div>

            </div>
        </div>

    </div>

</div>

{{-- ===== FORM ACTIONS ===== --}}
<div class="d-flex gap-2 mb-3">

    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg"></i>
        {{ $isEditing ? 'Update Section' : 'Create Section' }}
    </button>

    <a href="{{ route('admin.cms.about-contents.index') }}"
       class="btn btn-secondary">
        Cancel
    </a>

</div>
