
@csrf

<div class="row">
    {{-- Notice Information --}}
    <div class="col-lg-8">
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Notice Information</h5>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <label for="title" class="form-label">
                        Notice Title <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="title"
                        id="title"
                        class="form-control @error('title') is-invalid @enderror"
                        value="{{ old('title', $notice->title ?? '') }}"
                        maxlength="250"
                        required
                    >

                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="slug" class="form-label">
                        Slug <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        name="slug"
                        id="slug"
                        class="form-control @error('slug') is-invalid @enderror"
                        value="{{ old('slug', $notice->slug ?? '') }}"
                        maxlength="280"
                        required
                    >

                    @error('slug')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <small class="text-muted">
                        Use letters, numbers and hyphens only.
                    </small>
                </div>

                <div class="mb-3">
                    <label for="content" class="form-label">
                        Notice Content
                    </label>

                    <textarea
                        name="content"
                        id="content"
                        rows="8"
                        class="form-control @error('content') is-invalid @enderror"
                        placeholder="Write notice details..."
                    >{{ old('content', $notice->content ?? '') }}</textarea>

                    @error('content')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        {{-- Attachment --}}
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Notice Attachment</h5>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <label for="attachment_path" class="form-label">
                        Upload Document
                    </label>

                    <input
                        type="file"
                        name="attachment_path"
                        id="attachment_path"
                        class="form-control @error('attachment_path') is-invalid @enderror"
                        accept=".pdf,.doc,.docx"
                    >

                    @error('attachment_path')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <small class="text-muted">
                        Allowed formats: PDF, DOC, DOCX.
                    </small>
                </div>

                @if(isset($notice) && $notice->attachment_path)
                    <div class="alert alert-light border mb-0">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <i class="bi bi-file-earmark-text me-1"></i>

                                <strong>Current Attachment:</strong>

                                {{ $notice->attachment_name ?? basename($notice->attachment_path) }}
                            </div>

                            <a
                                href="{{ Storage::disk('public')->url($notice->attachment_path) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn btn-sm btn-outline-primary"
                            >
                                <i class="bi bi-download me-1"></i>
                                View / Download
                            </a>
                        </div>

                        <small class="text-muted d-block mt-2">
                            Upload a new document to replace the existing attachment.
                        </small>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Publishing Settings --}}
    <div class="col-lg-4">
        <div class="card mb-3">
            <div class="card-header">
                <h5 class="card-title mb-0">Publishing Settings</h5>
            </div>

            <div class="card-body">
                <div class="mb-3">
                    <label for="published_at" class="form-label">
                        Published Date
                    </label>

                    <input
                        type="date"
                        name="published_at"
                        id="published_at"
                        class="form-control @error('published_at') is-invalid @enderror"
                        value="{{ old('published_at', isset($notice) ? $notice->published_at?->format('Y-m-d') : '') }}"
                    >

                    @error('published_at')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="expires_at" class="form-label">
                        Expiration Date
                    </label>

                    <input
                        type="date"
                        name="expires_at"
                        id="expires_at"
                        class="form-control @error('expires_at') is-invalid @enderror"
                        value="{{ old('expires_at', isset($notice) ? $notice->expires_at?->format('Y-m-d') : '') }}"
                    >

                    @error('expires_at')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <hr>

                <div class="form-check form-switch mb-3">
                    <input
                        type="checkbox"
                        name="is_active"
                        id="is_active"
                        value="1"
                        class="form-check-input"
                        @checked(old('is_active', $notice->is_active ?? true))
                    >

                    <label for="is_active" class="form-check-label">
                        Active Notice
                    </label>
                </div>

                <div class="form-check form-switch mb-3">
                    <input
                        type="checkbox"
                        name="is_pinned"
                        id="is_pinned"
                        value="1"
                        class="form-check-input"
                        @checked(old('is_pinned', $notice->is_pinned ?? false))
                    >

                    <label for="is_pinned" class="form-check-label">
                        Pin This Notice
                    </label>
                </div>

                <div class="alert alert-info small mb-0">
                    <i class="bi bi-info-circle me-1"></i>
                    Pinned notices will appear before other notices.
                </div>
            </div>
        </div>
    </div>
</div>

<div class="d-flex justify-content-between align-items-center gap-2">
    <a href="{{ route('admin.cms.notices.index') }}"
       class="btn btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i>
        Back
    </a>

    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-circle me-1"></i>
        {{ isset($notice) ? 'Update Notice' : 'Create Notice' }}
    </button>
</div>
