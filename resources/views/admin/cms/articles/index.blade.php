
@extends('layouts.app')

@section('title', 'Manage Articles')

@section('content')

    {{-- App Content Header --}}
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Articles</h1>
                </div>

                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">
                                Articles
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    {{-- App Content --}}
    <div class="app-content">
        <div class="container-fluid">

            {{-- Global Feedback --}}
            @include('components.global-feedback')

            <div class="row">
                <div class="col-12">

                    <div class="card mb-4">

                        {{-- Card Header --}}
                        <div class="card-header">

                            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">

                                <h3 class="card-title mb-0">
                                    Article Directory
                                </h3>

                                @if(auth()->user()->hasPermission('cms.articles.create'))
                                    <a href="{{ route('admin.cms.articles.create') }}"
                                       class="btn btn-sm btn-success">

                                        <i class="bi bi-plus-lg me-1"></i>
                                        Create Article
                                    </a>
                                @endif

                            </div>

                            {{-- Filters --}}
                            <form method="GET"
                                  action="{{ route('admin.cms.articles.index') }}"
                                  id="articleFilterForm">

                                <div class="d-flex flex-wrap justify-content-end align-items-end gap-2">

                                    {{-- Search --}}
                                    <div>
                                        <label for="articleSearch" class="form-label small mb-1">
                                            Search
                                        </label>

                                        <input type="search"
                                               name="search"
                                               id="articleSearch"
                                               value="{{ request('search') }}"
                                               class="form-control form-control-sm"
                                               placeholder="Title or slug..."
                                               style="width: 210px">
                                    </div>

                                    {{-- Status --}}
                                    <div>
                                        <label for="articleStatus" class="form-label small mb-1">
                                            Article Status
                                        </label>

                                        <select name="status"
                                                id="articleStatus"
                                                class="form-select form-select-sm"
                                                style="width: 165px">

                                            <option value="">All Statuses</option>

                                            <option value="draft"
                                                @selected(request('status') === 'draft')>
                                                Draft
                                            </option>

                                            <option value="pending_review"
                                                @selected(request('status') === 'pending_review')>
                                                Pending Review
                                            </option>

                                            <option value="published"
                                                @selected(request('status') === 'published')>
                                                Published
                                            </option>

                                            <option value="rejected"
                                                @selected(request('status') === 'rejected')>
                                                Rejected
                                            </option>

                                        </select>
                                    </div>

                                    {{-- Filter --}}
                                    <div>
                                        <button type="submit" class="btn btn-sm btn-primary">
                                            <i class="bi bi-funnel me-1"></i>
                                            Filter
                                        </button>
                                    </div>

                                    {{-- Clear --}}
                                    @if(request()->hasAny(['search', 'status']))
                                        <div>
                                            <a href="{{ route('admin.cms.articles.index') }}"
                                               class="btn btn-sm btn-outline-secondary"
                                               title="Clear filters">

                                                <i class="bi bi-arrow-counterclockwise"></i>
                                                Clear
                                            </a>
                                        </div>
                                    @endif

                                </div>
                            </form>

                        </div>

                        {{-- Card Body --}}
                        <div class="card-body p-0">

                            <div class="table-responsive">

                                <table class="table table-hover align-middle m-0">

                                    <thead>
                                        <tr>
                                            <th class="ps-3">Article</th>
                                            <th>Author</th>
                                            <th>Status</th>
                                            <th>Submitted</th>
                                            <th>Published</th>
                                            <th class="text-end pe-3">Actions</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        @forelse($articles as $article)

                                            <tr>

                                                {{-- Article Information --}}
                                                <td class="ps-3">
                                                    <div class="d-flex align-items-center">

                                                        @if($article->featured_image)
                                                            <img
                                                                src="{{ asset('storage/' . $article->featured_image) }}"
                                                                alt="{{ $article->title }}"
                                                                class="rounded me-2"
                                                                width="42"
                                                                height="42"
                                                                style="object-fit: cover;"
                                                            >
                                                        @else
                                                            <span class="rounded bg-secondary-subtle text-secondary d-inline-flex align-items-center justify-content-center me-2"
                                                                  style="width:42px;height:42px;">

                                                                <i class="bi bi-journal-text fs-5"></i>
                                                            </span>
                                                        @endif

                                                        <div>
                                                            <div class="fw-medium">
                                                                {{ $article->title }}
                                                            </div>

                                                            <small class="text-body-secondary">
                                                                {{ $article->slug }}
                                                            </small>

                                                            @if($article->is_featured)
                                                                <div class="mt-1">
                                                                    <span class="badge text-bg-warning">
                                                                        <i class="bi bi-star-fill me-1"></i>
                                                                        Featured
                                                                    </span>
                                                                </div>
                                                            @endif
                                                        </div>

                                                    </div>
                                                </td>

                                                {{-- Author --}}
                                                <td>
                                                    <div class="fw-medium">
                                                        {{ $article->author?->full_name ?? 'Unknown Author' }}
                                                    </div>

                                                    <small class="text-body-secondary">
                                                        {{ $article->author?->email ?? 'No email' }}
                                                    </small>
                                                </td>

                                                {{-- Status --}}
                                                <td>
                                                    @switch($article->status)

                                                        @case('published')
                                                            <span class="badge text-bg-success">
                                                                Published
                                                            </span>
                                                            @break

                                                        @case('pending_review')
                                                            <span class="badge text-bg-warning">
                                                                Pending Review
                                                            </span>
                                                            @break

                                                        @case('rejected')
                                                            <span class="badge text-bg-danger">
                                                                Rejected
                                                            </span>
                                                            @break

                                                        @default
                                                            <span class="badge text-bg-secondary">
                                                                Draft
                                                            </span>

                                                    @endswitch
                                                </td>

                                                {{-- Submitted --}}
                                                <td>
                                                    <small class="text-body-secondary">
                                                        {{ $article->submitted_at?->format('d M Y') ?? '—' }}
                                                    </small>
                                                </td>

                                                {{-- Published --}}
                                                <td>
                                                    <small class="text-body-secondary">
                                                        {{ $article->published_at?->format('d M Y') ?? '—' }}
                                                    </small>
                                                </td>

                                                {{-- Actions --}}
                                                <td class="text-end pe-3 align-middle">

                                                    <div class="d-flex align-items-center justify-content-end gap-2 flex-nowrap"
                                                         role="group"
                                                         aria-label="Article actions">

                                                        {{-- Edit --}}
                                                        @if(
                                                            auth()->user()->hasPermission('cms.articles.edit_own') ||
                                                            auth()->user()->hasPermission('cms.articles.view_all') ||
                                                            auth()->user()->hasPermission('cms.articles.publish')
                                                        )
                                                            <a href="{{ route('admin.cms.articles.edit', $article) }}"
                                                               class="btn btn-sm btn-outline-secondary"
                                                               title="Edit Article"
                                                               aria-label="Edit {{ $article->title }}">

                                                                <i class="bi bi-pencil"></i>
                                                            </a>
                                                        @endif

                                                        {{-- Publish --}}
                                                        @if(
                                                            $article->status === 'pending_review' &&
                                                            auth()->user()->hasPermission('cms.articles.publish')
                                                        )
                                                            <form method="POST"
                                                                  action="{{ route('admin.cms.articles.publish', $article) }}"
                                                                  class="d-inline-flex m-0 js-publish-confirm">

                                                                @csrf

                                                                <button type="submit"
                                                                        class="btn btn-sm btn-outline-success"
                                                                        title="Publish Article"
                                                                        aria-label="Publish {{ $article->title }}">

                                                                    <i class="bi bi-check-lg"></i>
                                                                </button>

                                                            </form>
                                                        @endif

                                                        {{-- Reject --}}
                                                        @if(
                                                            $article->status === 'pending_review' &&
                                                            auth()->user()->hasPermission('cms.articles.reject')
                                                        )
                                                            <form method="POST"
                                                                  action="{{ route('admin.cms.articles.reject', $article) }}"
                                                                  class="d-inline-flex m-0 js-reject-article">

                                                                @csrf

                                                                <input type="hidden"
                                                                       name="action"
                                                                       value="reject">

                                                                <input type="hidden"
                                                                       name="rejection_note"
                                                                       value="">

                                                                <button type="submit"
                                                                        class="btn btn-sm btn-outline-warning"
                                                                        title="Reject Article"
                                                                        aria-label="Reject {{ $article->title }}">

                                                                    <i class="bi bi-x-lg"></i>
                                                                </button>

                                                            </form>
                                                        @endif

                                                        {{-- Delete --}}
                                                        @if(auth()->user()->hasPermission('cms.articles.delete'))
                                                            <form method="POST"
                                                                  action="{{ route('admin.cms.articles.destroy', $article) }}"
                                                                  class="d-inline-flex m-0 js-delete-confirm"
                                                                  data-delete-message="Are you sure you want to delete this article? This action cannot be undone.">

                                                                @csrf
                                                                @method('DELETE')

                                                                <button type="submit"
                                                                        class="btn btn-sm btn-outline-danger"
                                                                        title="Delete Article"
                                                                        aria-label="Delete {{ $article->title }}">

                                                                    <i class="bi bi-trash"></i>
                                                                </button>

                                                            </form>
                                                        @endif

                                                    </div>
                                                </td>

                                            </tr>

                                        @empty

                                            <tr>
                                                <td colspan="6" class="text-center py-5">

                                                    <i class="bi bi-journal-text fs-2 d-block mb-2 text-body-secondary"></i>

                                                    <div class="fw-medium">
                                                        No articles found
                                                    </div>

                                                    <small class="text-body-secondary">
                                                        Try changing your search or filters.
                                                    </small>

                                                </td>
                                            </tr>

                                        @endforelse

                                    </tbody>

                                </table>

                            </div>
                        </div>

                        {{-- Reusable Pagination --}}
                        @include('layouts.partials.__pagination', [
                            'items' => $articles,
                            'label' => 'articles',
                        ])

                    </div>

                </div>
            </div>

        </div>
    </div>

@endsection

{{-- Article Actions --}}
@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // Publish confirmation
            document.querySelectorAll('.js-publish-confirm').forEach(form => {
                form.addEventListener('submit', function (event) {
                    if (!confirm('Are you sure you want to publish this article?')) {
                        event.preventDefault();
                    }
                });
            });

            // Reject article with required rejection note
            document.querySelectorAll('.js-reject-article').forEach(form => {
                form.addEventListener('submit', function (event) {
                    const note = prompt('Please enter a rejection reason:');

                    if (note === null || !note.trim()) {
                        event.preventDefault();

                        if (note !== null) {
                            alert('A rejection reason is required.');
                        }

                        return;
                    }

                    form.querySelector('[name="rejection_note"]').value = note.trim();

                    if (!confirm('Are you sure you want to reject this article?')) {
                        event.preventDefault();
                    }
                });
            });

        });
    </script>
@endpush
