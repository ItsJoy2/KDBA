
@php
    $editing = isset($article) && $article !== null;
    $user = auth()->user();

    $currentStatus = old(
        'status',
        $editing && in_array($article->status, ['published', 'draft'], true)
            ? $article->status
            : 'published'
    );
@endphp

<form
    action="{{ $action }}"
    method="POST"
    enctype="multipart/form-data"
    id="article-form"
>
    @csrf

    @if(strtoupper($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="row g-4">

        {{-- LEFT COLUMN --}}
        <div class="col-lg-8">

            {{-- ARTICLE INFORMATION --}}
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden mb-4">
                <div class="card-body">

                    {{-- TITLE --}}
                    <div class="mb-3">
                        <label for="title" class="form-label">
                            Article Title <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="title"
                            id="title"
                            class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title', $article->title ?? '') }}"
                            maxlength="250"
                            required
                            placeholder="Enter article title"
                        >

                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- SLUG --}}
                    <div class="mb-3">
                        <label for="slug" class="form-label">
                            Slug <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="slug"
                            id="slug"
                            class="form-control @error('slug') is-invalid @enderror"
                            value="{{ old('slug', $article->slug ?? '') }}"
                            maxlength="280"
                            required
                            placeholder="article-url-slug"
                        >

                        @error('slug')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div class="form-text">
                            Automatically generated from the title.
                            You can also edit it manually.
                        </div>
                    </div>

                    {{-- EXCERPT --}}
                    <div class="mb-0">
                        <label for="excerpt" class="form-label">
                            Excerpt
                        </label>

                        <textarea
                            name="excerpt"
                            id="excerpt"
                            rows="3"
                            maxlength="1000"
                            class="form-control @error('excerpt') is-invalid @enderror"
                            placeholder="Write a short description of this article..."
                        >{{ old('excerpt', $article->excerpt ?? '') }}</textarea>

                        @error('excerpt')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div class="form-text">
                            Maximum 1000 characters.
                        </div>
                    </div>

                </div>
            </div>

            {{-- ARTICLE CONTENT --}}
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden mb-4">

                <div class="card-header border-0 py-3">
                    <h5 class="mb-0">
                        Article Content
                        <span class="text-danger">*</span>
                    </h5>
                </div>

                <div class="card-body">

                    {{--
                        Do not add HTML required here.
                        CKEditor hides the original textarea.
                        Native browser validation cannot validate the hidden field.
                    --}}
                    <textarea
                        name="content"
                        id="article-content"
                        class="form-control @error('content') is-invalid @enderror"
                    >{{ old('content', $article->content ?? '') }}</textarea>

                    @error('content')
                        <div class="text-danger small mt-2">
                            {{ $message }}
                        </div>
                    @enderror

                </div>
            </div>

        </div>

        {{-- RIGHT COLUMN --}}
        <div class="col-lg-4">

            {{-- ARTICLE SETTINGS --}}
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden mb-4">

                <div class="card-header border-0 py-3">
                    <h5 class="mb-0">
                        Article Settings
                    </h5>
                </div>

                <div class="card-body">

                    {{-- PUBLICATION STATUS --}}
                    @if($user->hasPermission('cms.articles.publish'))

                        <hr class="my-3">

                        <label for="status" class="form-label fw-semibold">
                            Publication Status
                        </label>

                        <select
                            name="status"
                            id="status"
                            class="form-select @error('status') is-invalid @enderror"
                        >
                            <option
                                value="published"
                                @selected($currentStatus === 'published')
                            >
                                Publish
                            </option>

                            <option
                                value="draft"
                                @selected($currentStatus === 'draft')
                            >
                                Draft
                            </option>
                        </select>

                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <div class="form-text">
                            Publish makes the article visible on the public website.
                            Draft saves it without publishing.
                        </div>

                    @else

                        <hr class="my-3">

                        <input
                            type="hidden"
                            name="submit_for_review"
                            value="0"
                        >

                        <div class="form-check mb-2">
                            <input
                                type="checkbox"
                                name="submit_for_review"
                                id="submit_for_review"
                                value="1"
                                class="form-check-input"
                                @checked((bool) old('submit_for_review', true))
                            >

                            <label
                                for="submit_for_review"
                                class="form-check-label fw-semibold"
                            >
                                Submit for Review
                            </label>
                        </div>

                        <div class="form-text">
                            Your article will be sent to an authorized reviewer.
                            Member submissions remain pending until reviewed.
                        </div>

                    @endif

                </div>
            </div>

            {{-- FEATURED IMAGE --}}
            <div class="card border-0 shadow-sm rounded-3 overflow-hidden mb-4">

                <div class="card-header border-0 py-3">
                    <h5 class="mb-0">Featured Image</h5>
                </div>

                <div class="card-body">

                    @if($editing && $article->featured_image)

                        <img
                            src="{{ asset('storage/' . $article->featured_image) }}"
                            alt="Featured image"
                            class="img-fluid rounded border mb-3 w-100"
                            id="featured-image-preview"
                            style="max-height: 230px; object-fit: cover;"
                        >

                    @else

                        <img
                            src=""
                            alt="Image preview"
                            class="img-fluid rounded border mb-3 w-100 d-none"
                            id="featured-image-preview"
                            style="max-height: 230px; object-fit: cover;"
                        >

                    @endif

                    <label for="featured_image" class="form-label">
                        Choose Image <span class="text-danger">*</span>
                    </label>

                    <input
                        type="file"
                        name="featured_image"
                        id="featured_image"
                        class="form-control @error('featured_image') is-invalid @enderror"
                        accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        @required(!$editing || !$article->featured_image)
                    >

                    @error('featured_image')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                    <div class="form-text">
                        Recommended: 1200 × 630 pixels.
                        JPG, PNG or WEBP.
                    </div>

                </div>
            </div>

            {{-- ARTICLE DETAILS --}}
            @if($editing)

                <div class="card border-0 shadow-sm rounded-3 overflow-hidden mb-4">

                    <div class="card-header bg-light border-0 py-3">
                        <h5 class="mb-0">
                            <i class="bi bi-info-circle me-2"></i>
                            Article Details
                        </h5>
                    </div>

                    <div class="card-body">

                        <div class="mb-3">
                            <small class="text-muted d-block">Author</small>
                            <strong>
                                {{ $article->author?->full_name ?? 'Unknown' }}
                            </strong>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted d-block">Created</small>
                            <strong>
                                {{ $article->created_at?->format('d M Y, h:i A') ?? '—' }}
                            </strong>
                        </div>

                        @if($article->reviewed_at)
                            <div class="mb-3">
                                <small class="text-muted d-block">Reviewed By</small>
                                <strong>
                                    {{ $article->reviewer?->full_name ?? '—' }}
                                </strong>
                            </div>
                        @endif

                        @if($article->published_at)
                            <div>
                                <small class="text-muted d-block">Published</small>
                                <strong>
                                    {{ $article->published_at->format('d M Y, h:i A') }}
                                </strong>
                            </div>
                        @endif

                    </div>
                </div>

            @endif

        </div>

    </div>

    {{-- FORM ACTIONS --}}
    <div class="d-flex justify-content-end flex-wrap gap-2 mt-3">

        <a
            href="{{ route('admin.cms.articles.index') }}"
            class="btn btn-outline-secondary"
        >
            <i class="bi bi-x-lg me-1"></i>
            Cancel
        </a>

        <button
            type="submit"
            class="btn btn-primary"
            id="article-submit-button"
        >
            <i class="bi bi-save me-1"></i>
            {{ $submitLabel ?? ($editing ? 'Update Article' : 'Create Article') }}
        </button>

    </div>

</form>


{{-- CKEDITOR --}}
@once

    <link
        rel="stylesheet"
        href="https://cdn.ckeditor.com/ckeditor5/43.3.1/ckeditor5.css"
    >

    <style>
        #article-form .card {
            border-radius: .85rem !important;
        }

        #article-form .card-header {
            border-bottom: 1px solid #edf0f4 !important;
        }

        #article-form .card-header h5 {
            font-size: 1rem;
            font-weight: 700;
        }

        #article-form .form-label {
            font-weight: 600;
        }

        #article-form .form-control,
        #article-form .form-select {
            min-height: 42px;
            border-color: #dce2ea;
            border-radius: .55rem;
        }

        #article-form textarea.form-control {
            min-height: auto;
        }

        #article-form .form-control:focus,
        #article-form .form-select:focus {
            border-color: #86a9e8;
            box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .10);
        }

        #article-form .form-text {
            color: #778397;
            line-height: 1.55;
        }

        #article-form .btn {
            border-radius: .55rem;
            padding: .6rem 1.1rem;
            font-weight: 600;
        }

        .ck.ck-editor {
            width: 100%;
            max-width: 100%;
        }

        .ck.ck-toolbar {
            border: 1px solid #dee2e6 !important;
            border-radius: 6px 6px 0 0 !important;
            background: #f8f9fa !important;
            padding: 6px !important;
        }

        .ck.ck-toolbar .ck-toolbar__items {
            flex-wrap: wrap !important;
        }

        .ck.ck-editor__main > .ck-editor__editable {
            min-height: 450px;
            max-height: 750px;
            overflow-y: auto;
            padding: 20px 25px !important;
            border: 1px solid #dee2e6 !important;
            border-top: 0 !important;
            border-radius: 0 0 6px 6px !important;
            background: #fff !important;
            color: #212529 !important;
            font-family: Arial, sans-serif;
            font-size: 16px;
            line-height: 1.7;
        }

        .ck.ck-editor__editable.ck-focused {
            border-color: #86b7fe !important;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, .12) !important;
        }

        .ck-content h1 {
            font-size: 2rem;
            margin-bottom: 1rem;
        }

        .ck-content h2 {
            font-size: 1.7rem;
            margin-bottom: .9rem;
        }

        .ck-content h3 {
            font-size: 1.4rem;
            margin-bottom: .8rem;
        }

        .ck-content h4 {
            font-size: 1.2rem;
        }

        .ck-content p {
            margin-bottom: 1rem;
        }

        .ck-content img {
            max-width: 100%;
            height: auto;
            display: block;
        }

        .ck-content figure.image {
            max-width: 100%;
            height: auto;
            margin: 1rem auto;
        }

        .ck-content figure.image.image_resized {
            max-width: 100%;
        }

        .ck-content figure.image img {
            display: block;
            max-width: 100%;
            height: auto;
        }

        .ck-content table {
            width: 100%;
            border-collapse: collapse;
        }

        .ck-content table td,
        .ck-content table th {
            border: 1px solid #dee2e6;
            padding: 8px;
        }

        .ck-powered-by,
        .ck.ck-powered-by,
        a.ck-powered-by,
        .ck.ck-balloon-panel .ck-powered-by,
        .ck-powered-by-balloon,
        .ck.ck-powered-by-balloon {
            display: none !important;
            visibility: hidden !important;
            opacity: 0 !important;
            pointer-events: none !important;
            width: 0 !important;
            height: 0 !important;
            overflow: hidden !important;
        }

        @media (max-width: 767.98px) {
            .ck.ck-editor__main > .ck-editor__editable {
                min-height: 350px;
                padding: 12px !important;
            }

            .ck.ck-toolbar {
                padding: 4px !important;
            }
        }
    </style>

    <script src="https://cdn.ckeditor.com/ckeditor5/43.3.1/ckeditor5.umd.js"></script>

    <script>
        /**
         * Article image upload adapter.
         */
        class ArticleImageUploadAdapter {

            constructor(loader) {
                this.loader = loader;
            }

            upload() {
                return this.loader.file.then(file => {

                    const data = new FormData();

                    data.append('upload', file);

                    const csrfToken = document.querySelector(
                        'meta[name="csrf-token"]'
                    )?.content;

                    if (!csrfToken) {
                        throw new Error('CSRF token not found.');
                    }

                    return fetch(
                        "{{ route('admin.cms.articles.upload-image') }}",
                        {
                            method: 'POST',

                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Accept': 'application/json'
                            },

                            body: data,
                            credentials: 'same-origin'

                        }
                    ).then(async response => {

                        const result = await response.json();

                        if (!response.ok) {
                            throw new Error(
                                result.message ||
                                result.error?.message ||
                                'Unable to upload image.'
                            );
                        }

                        if (!result.url) {
                            throw new Error(
                                'Invalid image upload response.'
                            );
                        }

                        return {
                            default: result.url
                        };
                    });
                });
            }

            abort() {
                // Upload cancellation is not implemented.
            }
        }


        /**
         * Initialize article form.
         */
        (function () {

            function initializeArticleForm() {

                const form = document.getElementById('article-form');

                if (!form || form.dataset.initialized === 'true') {
                    return;
                }

                form.dataset.initialized = 'true';

                /*
                |--------------------------------------------------------------------------
                | AUTO SLUG
                |--------------------------------------------------------------------------
                */

                const titleInput = document.getElementById('title');
                const slugInput = document.getElementById('slug');

                if (titleInput && slugInput) {

                    // Existing slug should remain unchanged while editing.
                    let slugManuallyEdited = slugInput.value.trim() !== '';

                    function generateSlug(value) {

                        return value
                            .toLowerCase()
                            .trim()
                            .normalize('NFKC')
                            .replace(/[^\p{L}\p{M}\p{N}]+/gu, '-')
                            .replace(/^-+|-+$/g, '');
                    }

                    slugInput.addEventListener('input', function () {

                        slugManuallyEdited = this.value.trim() !== '';

                    });

                    titleInput.addEventListener('input', function () {

                        if (slugManuallyEdited) {
                            return;
                        }

                        slugInput.value = generateSlug(this.value);

                    });
                }


                /*
                |--------------------------------------------------------------------------
                | FEATURED IMAGE PREVIEW
                |--------------------------------------------------------------------------
                */

                const imageInput = document.getElementById('featured_image');

                const imagePreview = document.getElementById(
                    'featured-image-preview'
                );

                if (imageInput && imagePreview) {

                    imageInput.addEventListener('change', function () {

                        const file = this.files[0];

                        if (!file) {
                            return;
                        }

                        if (![
                            'image/jpeg',
                            'image/png',
                            'image/webp'
                        ].includes(file.type)) {

                            this.value = '';

                            alert('Please select a JPG, PNG or WEBP image.');

                            return;
                        }

                        imagePreview.src = URL.createObjectURL(file);

                        imagePreview.classList.remove('d-none');

                    });
                }


                /*
                |--------------------------------------------------------------------------
                | CKEDITOR LIBRARY CHECK
                |--------------------------------------------------------------------------
                */

                const editorElement = document.getElementById('article-content');

                const submitButton = document.getElementById(
                    'article-submit-button'
                );

                if (!editorElement) {
                    return;
                }

                if (!window.CKEDITOR) {

                    console.error('CKEditor library could not be loaded.');

                    alert('CKEditor could not be loaded. Please refresh the page.');

                    return;
                }


                /*
                |--------------------------------------------------------------------------
                | FORM SUBMISSION
                |--------------------------------------------------------------------------
                |
                | Register this before editor initialization.
                | The hidden textarea does not use native required validation.
                |
                */

                let articleEditor = null;
                let isSubmitting = false;

                form.addEventListener('submit', function (event) {

                    if (!articleEditor) {

                        event.preventDefault();

                        alert('Editor is still loading. Please try again.');

                        return;
                    }

                    if (isSubmitting) {

                        event.preventDefault();

                        return;
                    }

                    // Get current CKEditor content.
                    const content = articleEditor.getData();

                    // Sync editor content to original textarea.
                    editorElement.value = content;

                    // Remove HTML tags and decode basic whitespace entities.
                    const plainText = content
                        .replace(/<[^>]*>/g, '')
                        .replace(/&nbsp;/gi, ' ')
                        .replace(/&#160;/gi, ' ')
                        .trim();

                    // Image-only content is also valid.
                    const hasImage = /<img\b[^>]*>/i.test(content);

                    if (!plainText && !hasImage) {

                        event.preventDefault();

                        alert('Please write article content before submitting.');

                        articleEditor.editing.view.focus();

                        return;
                    }

                    isSubmitting = true;

                    if (submitButton) {

                        submitButton.disabled = true;

                        submitButton.innerHTML = `
                            <span class="spinner-border spinner-border-sm me-1"></span>
                            Saving...
                        `;
                    }

                });


                /*
                |--------------------------------------------------------------------------
                | CKEDITOR PLUGINS
                |--------------------------------------------------------------------------
                */

                const {
                    ClassicEditor,
                    Essentials,
                    Paragraph,
                    Heading,
                    Bold,
                    Italic,
                    Underline,
                    Strikethrough,
                    Link,
                    List,
                    BlockQuote,
                    Image,
                    ImageUpload,
                    ImageToolbar,
                    ImageCaption,
                    ImageStyle,
                    ImageResize,
                    Table,
                    TableToolbar,
                    Alignment,
                    HorizontalLine,
                    Font
                } = window.CKEDITOR;


                const requiredPlugins = [
                    ClassicEditor,
                    Essentials,
                    Paragraph,
                    Heading,
                    Bold,
                    Italic,
                    Underline,
                    Strikethrough,
                    Link,
                    List,
                    BlockQuote,
                    Image,
                    ImageUpload,
                    ImageToolbar,
                    ImageCaption,
                    ImageStyle,
                    ImageResize,
                    Table,
                    TableToolbar,
                    Alignment,
                    HorizontalLine,
                    Font
                ];

                if (requiredPlugins.some(plugin => !plugin)) {

                    console.error(
                        'One or more CKEditor plugins are unavailable. Check the CDN build.'
                    );

                    alert('Some editor features could not be loaded.');

                    return;
                }


                /*
                |--------------------------------------------------------------------------
                | REMOVE POWERED BY BRANDING
                |--------------------------------------------------------------------------
                */

                function removeEditorBranding() {

                    document.querySelectorAll(
                        '.ck-powered-by, a.ck-powered-by, ' +
                        '.ck-powered-by-balloon, .ck.ck-powered-by-balloon'
                    ).forEach(element => {

                        element.remove();

                    });
                }

                removeEditorBranding();

                const brandingObserver = new MutationObserver(() => {

                    removeEditorBranding();

                });

                brandingObserver.observe(document.body, {
                    childList: true,
                    subtree: true
                });


                /*
                |--------------------------------------------------------------------------
                | CREATE EDITOR
                |--------------------------------------------------------------------------
                */

                ClassicEditor.create(editorElement, {

                    licenseKey: 'GPL',

                    plugins: [
                        Essentials,
                        Paragraph,
                        Heading,
                        Bold,
                        Italic,
                        Underline,
                        Strikethrough,
                        Link,
                        List,
                        BlockQuote,
                        Image,
                        ImageUpload,
                        ImageToolbar,
                        ImageCaption,
                        ImageStyle,
                        ImageResize,
                        Table,
                        TableToolbar,
                        Alignment,
                        HorizontalLine,
                        Font
                    ],

                    removePlugins: [
                        'PoweredBy'
                    ],

                    toolbar: {

                        items: [
                            'undo',
                            'redo',
                            '|',
                            'heading',
                            '|',
                            'fontSize',
                            'fontFamily',
                            'fontColor',
                            'fontBackgroundColor',
                            '|',
                            'bold',
                            'italic',
                            'underline',
                            'strikethrough',
                            '|',
                            'alignment',
                            '|',
                            'bulletedList',
                            'numberedList',
                            '|',
                            'link',
                            'uploadImage',
                            'insertTable',
                            'blockQuote',
                            'horizontalLine'
                        ],

                        shouldNotGroupWhenFull: true

                    },

                    heading: {

                        options: [

                            {
                                model: 'paragraph',
                                title: 'Paragraph',
                                class: 'ck-heading_paragraph'
                            },

                            {
                                model: 'heading1',
                                view: 'h1',
                                title: 'Heading 1',
                                class: 'ck-heading_heading1'
                            },

                            {
                                model: 'heading2',
                                view: 'h2',
                                title: 'Heading 2',
                                class: 'ck-heading_heading2'
                            },

                            {
                                model: 'heading3',
                                view: 'h3',
                                title: 'Heading 3',
                                class: 'ck-heading_heading3'
                            },

                            {
                                model: 'heading4',
                                view: 'h4',
                                title: 'Heading 4',
                                class: 'ck-heading_heading4'
                            },

                            {
                                model: 'heading5',
                                view: 'h5',
                                title: 'Heading 5',
                                class: 'ck-heading_heading5'
                            },

                            {
                                model: 'heading6',
                                view: 'h6',
                                title: 'Heading 6',
                                class: 'ck-heading_heading6'
                            }

                        ]
                    },

                    image: {

                        resizeUnit: '%',

                        resizeOptions: [

                            {
                                name: 'resizeImage:original',
                                label: 'Original',
                                value: null
                            },

                            {
                                name: 'resizeImage:25',
                                label: '25%',
                                value: '25'
                            },

                            {
                                name: 'resizeImage:50',
                                label: '50%',
                                value: '50'
                            },

                            {
                                name: 'resizeImage:75',
                                label: '75%',
                                value: '75'
                            },

                            {
                                name: 'resizeImage:100',
                                label: '100%',
                                value: '100'
                            }

                        ],

                        toolbar: [

                            'imageTextAlternative',
                            'toggleImageCaption',
                            '|',
                            'imageStyle:inline',
                            'imageStyle:block',
                            'imageStyle:side',
                            '|',
                            'resizeImage'

                        ]
                    },

                    table: {

                        contentToolbar: [
                            'tableColumn',
                            'tableRow',
                            'mergeTableCells'
                        ]

                    },

                    alignment: {

                        options: [
                            'left',
                            'center',
                            'right',
                            'justify'
                        ]

                    },

                    extraPlugins: [

                        function(editor) {

                            editor.plugins.get('FileRepository')
                                .createUploadAdapter = loader => {

                                    return new ArticleImageUploadAdapter(loader);

                                };
                        }

                    ]

                }).then(editor => {

                    articleEditor = editor;

                    window.articleEditor = editor;

                    /*
                    |--------------------------------------------------------------------------
                    | EDITOR ACCESSIBILITY
                    |--------------------------------------------------------------------------
                    */

                    const editableElement = editor.ui.view.editable.element;

                    if (editableElement) {

                        editableElement.setAttribute('aria-hidden', 'false');

                    }

                    /*
                    |--------------------------------------------------------------------------
                    | REMOVE BRANDING AFTER INITIALIZATION
                    |--------------------------------------------------------------------------
                    */

                    removeEditorBranding();

                    editor.editing.view.document.on('focus', () => {

                        removeEditorBranding();

                        if (editableElement) {

                            editableElement.setAttribute('aria-hidden', 'false');

                        }

                    });

                    editor.editing.view.document.on('blur', () => {

                        if (editableElement) {

                            editableElement.setAttribute('aria-hidden', 'false');

                        }

                    });

                }).catch(error => {

                    console.error(
                        'CKEditor initialization failed:',
                        error
                    );

                    alert(
                        'Unable to initialize the article editor. Please refresh the page.'
                    );

                });

            }


            // Support both normal page load and deferred script execution.
            if (document.readyState === 'loading') {

                document.addEventListener(
                    'DOMContentLoaded',
                    initializeArticleForm,
                    { once: true }
                );

            } else {

                initializeArticleForm();

            }

        })();
    </script>

@endonce
