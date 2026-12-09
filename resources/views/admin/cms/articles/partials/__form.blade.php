
@php
    $article = $article ?? null;
@endphp

<div class="mb-3">
    <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
    <input type="text"
           name="title"
           id="title"
           value="{{ old('title', $article?->title) }}"
           class="form-control @error('title') is-invalid @enderror"
           required>
    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="slug" class="form-label">Slug</label>
    <input type="text"
           name="slug"
           id="slug"
           value="{{ old('slug', $article?->slug) }}"
           class="form-control @error('slug') is-invalid @enderror">
    @error('slug')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="excerpt" class="form-label">Excerpt</label>
    <textarea name="excerpt"
              id="excerpt"
              rows="3"
              class="form-control @error('excerpt') is-invalid @enderror">{{ old('excerpt', $article?->excerpt) }}</textarea>
    @error('excerpt')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="content-editor" class="form-label">
        Article Content <span class="text-danger">*</span>
    </label>

    <div class="border rounded">
        <div class="d-flex flex-wrap gap-1 p-2 border-bottom bg-light"
             role="toolbar" aria-label="Article formatting toolbar">
            <select class="form-select form-select-sm"
                    style="width: 130px"
                    id="editor-format"
                    aria-label="Text format">
                <option value="P">Paragraph</option>
                @foreach (range(1, 6) as $heading)
                    <option value="H{{ $heading }}">Heading {{ $heading }}</option>
                @endforeach
            </select>

            <button type="button" class="btn btn-sm btn-outline-secondary"
                    data-command="bold" title="Bold">
                <strong>B</strong>
            </button>

            <button type="button" class="btn btn-sm btn-outline-secondary"
                    data-command="italic" title="Italic">
                <em>I</em>
            </button>

            <button type="button" class="btn btn-sm btn-outline-secondary"
                    data-command="underline" title="Underline">
                <u>U</u>
            </button>

            <button type="button" class="btn btn-sm btn-outline-secondary"
                    data-command="insertUnorderedList" title="Bullet list">
                <i class="bi bi-list-ul"></i>
            </button>

            <button type="button" class="btn btn-sm btn-outline-secondary"
                    data-command="insertOrderedList" title="Numbered list">
                <i class="bi bi-list-ol"></i>
            </button>

            <button type="button" class="btn btn-sm btn-outline-secondary"
                    id="editor-link">
                <i class="bi bi-link-45deg"></i> Link
            </button>

            <button type="button" class="btn btn-sm btn-outline-secondary"
                    id="editor-image">
                <i class="bi bi-image"></i> Image URL
            </button>

            <button type="button" class="btn btn-sm btn-outline-secondary"
                    id="editor-hr">
                <i class="bi bi-dash-lg"></i> Divider
            </button>
        </div>

        <div id="content-editor"
             class="form-control border-0 rounded-0"
             contenteditable="true"
             role="textbox"
             aria-multiline="true"
             aria-label="Article content"
             style="min-height: 380px; overflow-y: auto;">{!! old('content', $article?->content) !!}</div>
    </div>

    <textarea name="content"
              id="content"
              class="d-none @error('content') is-invalid @enderror"
              required>{{ old('content', $article?->content) }}</textarea>

    @error('content')
        <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror

    <small class="text-muted">
        Use the toolbar to format text. Images can be inserted using an accessible image URL.
        The server sanitizes submitted HTML.
    </small>
</div>

<div class="mb-3">
    <label for="featured_image" class="form-label">Featured Image</label>
    <input type="file"
           name="featured_image"
           id="featured_image"
           class="form-control @error('featured_image') is-invalid @enderror"
           accept="image/jpeg,image/png,image/webp">
    @error('featured_image')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    @if ($article?->featured_image)
        <div class="mt-2">
            <img src="{{ asset('storage/' . $article->featured_image) }}"
                 alt="Current featured image"
                 style="max-width: 180px; height: auto;">
        </div>
    @endif
</div>

<div class="d-flex flex-wrap gap-4">
    <div class="form-check">
        <input type="hidden" name="allow_comments" value="0">
        <input type="checkbox"
               name="allow_comments"
               id="allow_comments"
               value="1"
               class="form-check-input"
               @checked(old('allow_comments', $article?->allow_comments ?? true))>
        <label for="allow_comments" class="form-check-label">
            Allow comments
        </label>
    </div>

    <div class="form-check">
        <input type="hidden" name="submit_for_review" value="0">
        <input type="checkbox"
               name="submit_for_review"
               id="submit_for_review"
               value="1"
               class="form-check-input"
               @checked(old('submit_for_review', false))>
        <label for="submit_for_review" class="form-check-label">
            Submit for review
        </label>
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const editor = document.getElementById('content-editor');
            const content = document.getElementById('content');
            const format = document.getElementById('editor-format');

            if (!editor || !content || !format) {
                return;
            }

            const syncContent = () => {
                content.value = editor.innerHTML;
            };

            editor.addEventListener('input', syncContent);

            document.querySelectorAll('[data-command]').forEach(button => {
                button.addEventListener('click', () => {
                    editor.focus();
                    document.execCommand(button.dataset.command, false, null);
                    syncContent();
                });
            });

            format.addEventListener('change', () => {
                editor.focus();
                document.execCommand('formatBlock', false, format.value);
                syncContent();
            });

            document.getElementById('editor-link')?.addEventListener('click', () => {
                const url = prompt('Enter the link URL:');

                if (!url) {
                    return;
                }

                editor.focus();
                document.execCommand('createLink', false, url);

                editor.querySelectorAll('a').forEach(link => {
                    link.target = '_blank';
                    link.rel = 'noopener noreferrer';
                });

                syncContent();
            });

            document.getElementById('editor-image')?.addEventListener('click', () => {
                const url = prompt('Enter the image URL:');

                if (!url) {
                    return;
                }

                try {
                    const parsed = new URL(url, window.location.origin);

                    if (!['http:', 'https:'].includes(parsed.protocol)) {
                        alert('Only HTTP and HTTPS image URLs are allowed.');
                        return;
                    }

                    const image = document.createElement('img');
                    image.src = parsed.href;
                    image.alt = prompt('Enter image alternative text:') || '';
                    image.style.maxWidth = '100%';

                    editor.focus();
                    const selection = window.getSelection();

                    if (selection && selection.rangeCount) {
                        selection.getRangeAt(0).insertNode(image);
                    } else {
                        editor.appendChild(image);
                    }

                    syncContent();
                } catch (error) {
                    alert('Please enter a valid image URL.');
                }
            });

            document.getElementById('editor-hr')?.addEventListener('click', () => {
                editor.focus();
                document.execCommand('insertHorizontalRule', false, null);
                syncContent();
            });

            editor.closest('form')?.addEventListener('submit', syncContent);
        });
    </script>
@endpush
