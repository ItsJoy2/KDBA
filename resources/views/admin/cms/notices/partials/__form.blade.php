
@csrf

<div class="row">
    <div class="col-12 col-lg-8 col-xl-7 mx-auto">

        <div class="card mb-3">

            <div class="card-header">
                <h5 class="card-title mb-0">
                    <i class="bi bi-megaphone me-2"></i>
                    Notice Information
                </h5>
            </div>

            <div class="card-body">

                {{-- Notice Title --}}
                <div class="mb-4">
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
                        placeholder="Enter notice title"
                        required
                    >

                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Automatically Generated Slug --}}
                <input
                    type="hidden"
                    name="slug"
                    id="slug"
                    value="{{ old('slug', $notice->slug ?? '') }}"
                >

                <hr>

                {{-- Notice Attachment --}}
                <div class="mb-4">

                    <label for="attachment_path" class="form-label">
                        Notice Attachment <span class="text-danger">*</span>
                    </label>

                    <input
                        type="file"
                        name="attachment_path"
                        id="attachment_path"
                        class="form-control @error('attachment_path') is-invalid @enderror"
                        accept=".pdf,.doc,.docx"
                        {{ isset($notice) && $notice->attachment_path ? '' : 'required' }}
                    >

                    @error('attachment_path')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="form-text">
                        Allowed formats: PDF.
                    </div>

                    {{-- Existing Attachment --}}
                    @if(isset($notice) && $notice->attachment_path)

                        <div class="alert alert-light border mt-3 mb-0">

                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                                <div>
                                    <i class="bi bi-paperclip me-1"></i>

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

                <hr>

                {{-- Publishing Settings --}}
                <h6 class="mb-3">
                    <i class="bi bi-calendar-check me-2"></i>
                    Publishing Settings
                </h6>

                {{-- Published Date & Expiration Date --}}
                <div class="row g-3 mb-4">

                    <div class="col-md-6">

                        <label for="published_at" class="form-label">
                            Published Date
                        </label>

                        <input
                            type="date"
                            name="published_at"
                            id="published_at"
                            class="form-control @error('published_at') is-invalid @enderror"
                            value="{{ old(
                                'published_at',
                                isset($notice) ? $notice->published_at?->format('Y-m-d') : ''
                            ) }}"
                        >

                        @error('published_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                    <div class="col-md-6">

                        <label for="expires_at" class="form-label">
                            Expiration Date
                        </label>

                        <input
                            type="date"
                            name="expires_at"
                            id="expires_at"
                            class="form-control @error('expires_at') is-invalid @enderror"
                            value="{{ old(
                                'expires_at',
                                isset($notice) ? $notice->expires_at?->format('Y-m-d') : ''
                            ) }}"
                        >

                        @error('expires_at')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                    </div>

                </div>

                <hr>

                {{-- Active & Pinned Settings --}}
                <div class="row g-3">

                    {{-- Active Notice --}}
                    <div class="col-md-6">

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
                                @checked(old('is_active', $notice->is_active ?? true))
                            >

                            <label for="is_active" class="form-check-label">
                                <strong>Active Notice</strong>
                            </label>

                        </div>

                        <small class="text-muted ms-4">
                            Display this notice on the website.
                        </small>

                    </div>

                    {{-- Pinned Notice --}}
                    <div class="col-md-6">

                        <div class="form-check form-switch">

                            <input
                                type="hidden"
                                name="is_pinned"
                                value="0"
                            >

                            <input
                                type="checkbox"
                                name="is_pinned"
                                id="is_pinned"
                                value="1"
                                class="form-check-input"
                                @checked(old('is_pinned', $notice->is_pinned ?? false))
                            >

                            <label for="is_pinned" class="form-check-label">
                                <strong>Pin This Notice</strong>
                            </label>

                        </div>

                        <small class="text-muted ms-4">
                            Show this notice before other notices.
                        </small>

                    </div>

                </div>

            </div>

            {{-- Form Actions --}}
            <div class="card-footer d-flex align-items-center">

                {{-- Left Button --}}
                <a
                    href="{{ route('admin.cms.notices.index') }}"
                    class="btn btn-outline-secondary"
                >
                    <i class="bi bi-arrow-left me-1"></i>
                    Back
                </a>

                {{-- Right Button --}}
                <button
                    type="submit"
                    class="btn btn-primary"
                    style="margin-left: auto !important;"
                >
                    <i class="bi bi-check-circle me-1"></i>
                    {{ isset($notice) ? 'Update Notice' : 'Create Notice' }}
                </button>

            </div>

        </div>

    </div>
</div>

{{-- Auto Generate Slug --}}
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const titleInput = document.getElementById('title');
    const slugInput = document.getElementById('slug');

    if (!titleInput || !slugInput) {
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

    function updateSlug() {
        slugInput.value = generateSlug(titleInput.value);
    }

    titleInput.addEventListener('input', updateSlug);

    if (!slugInput.value && titleInput.value) {
        updateSlug();
    }

});
</script>
@endpush
