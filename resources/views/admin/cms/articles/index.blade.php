
@extends('layouts.app')

@section('title', 'CMS Articles')

@section('content')
    <div class="container-fluid py-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="h3 mb-1">Articles</h1>
                <p class="text-muted mb-0">Manage website articles and publication status.</p>
            </div>

            @if (auth()->user()->hasPermission('cms.articles.create'))
                <a href="{{ route('admin.cms.articles.create') }}"
                   class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i> Create Article
                </a>
            @endif
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.cms.articles.index') }}"
                      class="row g-2 mb-3">
                    <div class="col-md-5">
                        <input type="search"
                               name="search"
                               value="{{ request('search') }}"
                               class="form-control"
                               placeholder="Search articles...">
                    </div>

                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">All statuses</option>
                            @foreach (['draft', 'pending_review', 'published', 'rejected'] as $status)
                                <option value="{{ $status }}"
                                    @selected(request('status') === $status)>
                                    {{ \Illuminate\Support\Str::headline($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <button class="btn btn-outline-primary w-100" type="submit">
                            Filter
                        </button>
                    </div>

                    <div class="col-md-2">
                        <a href="{{ route('admin.cms.articles.index') }}"
                           class="btn btn-outline-secondary w-100">
                            Reset
                        </a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Article</th>
                                <th>Status</th>
                                <th>Updated</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($articles as $article)
                                <tr>
                                    <td>
                                        <strong>{{ $article->title }}</strong>
                                        <div class="small text-muted">
                                            {{ $article->slug }}
                                        </div>
                                    </td>

                                    <td>
                                        @php
                                            $statusClass = match ($article->status) {
                                                'published' => 'bg-success',
                                                'pending_review' => 'bg-warning text-dark',
                                                'rejected' => 'bg-danger',
                                                default => 'bg-secondary',
                                            };
                                        @endphp

                                        <span class="badge {{ $statusClass }}">
                                            {{ \Illuminate\Support\Str::headline($article->status) }}
                                        </span>
                                    </td>

                                    <td>{{ $article->updated_at?->format('d M Y, h:i A') }}</td>

                                    <td class="text-end text-nowrap">
                                        @if (
                                            auth()->user()->hasPermission('cms.articles.edit_own')
                                            || auth()->user()->hasPermission('cms.articles.view_all')
                                            || auth()->user()->hasPermission('cms.articles.publish')
                                        )
                                            <a href="{{ route('admin.cms.articles.edit', $article) }}"
                                               class="btn btn-sm btn-outline-primary"
                                               aria-label="Edit article">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endif

                                        @if (
                                            $article->status !== 'published'
                                            && auth()->user()->hasPermission('cms.articles.publish')
                                        )
                                            <form action="{{ route('admin.cms.articles.publish', $article) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Publish this article?')">
                                                @csrf

                                                <button class="btn btn-sm btn-outline-success"
                                                        type="submit">
                                                    Publish
                                                </button>
                                            </form>
                                        @endif

                                        @if (
                                            $article->status !== 'published'
                                            && auth()->user()->hasPermission('cms.articles.reject')
                                        )
                                            <form action="{{ route('admin.cms.articles.reject', $article) }}"
                                                  method="POST"
                                                  class="d-inline">
                                                @csrf

                                                <input type="hidden" name="rejection_note"
                                                       value="Please review and revise this article.">

                                                <button class="btn btn-sm btn-outline-warning"
                                                        type="submit"
                                                        onclick="return confirm('Reject this article?')">
                                                    Reject
                                                </button>
                                            </form>
                                        @endif

                                        @if (auth()->user()->hasPermission('cms.articles.delete'))
                                            <form action="{{ route('admin.cms.articles.destroy', $article) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Delete this article permanently?')">
                                                @csrf
                                                @method('DELETE')

                                                <button class="btn btn-sm btn-outline-danger"
                                                        type="submit"
                                                        aria-label="Delete article">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        No articles found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $articles->withQueryString()->links() }}
            </div>
        </div>
    </div>
@endsection
