
@extends('layouts.app')

@section('title', 'Gallery Albums')

@section('content')

    {{-- App Content Header --}}
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Gallery Albums</h1>
                </div>

                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">
                                Gallery Albums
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
                                    Gallery Album Directory
                                </h3>

                                <div class="d-flex flex-wrap gap-2">

                                    <a href="{{ route('admin.cms.gallery.categories.index') }}"
                                       class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-tags me-1"></i>
                                        Categories
                                    </a>

                                    <a href="{{ route('admin.cms.gallery.items.create') }}"
                                       class="btn btn-sm btn-success">
                                        <i class="bi bi-plus-circle me-1"></i>
                                        New Album
                                    </a>

                                </div>
                            </div>

                            {{-- Filters --}}
                            <form method="GET"
                                  action="{{ route('admin.cms.gallery.items.index') }}"
                                  id="galleryFilterForm">

                                <div class="d-flex flex-wrap justify-content-end align-items-end gap-2">

                                    {{-- Search --}}
                                    <div>
                                        <label for="gallerySearch" class="form-label small mb-1">
                                            Search
                                        </label>

                                        <input type="search"
                                               name="search"
                                               id="gallerySearch"
                                               value="{{ request('search') }}"
                                               class="form-control form-control-sm"
                                               placeholder="Album title, slug..."
                                               style="width: 190px">
                                    </div>

                                    {{-- Category --}}
                                    <div>
                                        <label for="galleryCategory" class="form-label small mb-1">
                                            Category
                                        </label>

                                        <select name="category_id"
                                                id="galleryCategory"
                                                class="form-select form-select-sm"
                                                style="width: 170px">

                                            <option value="">All Categories</option>

                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}"
                                                    @selected((string) request('category_id') === (string) $category->id)>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach

                                        </select>
                                    </div>

                                    {{-- Status --}}
                                    <div>
                                        <label for="galleryStatus" class="form-label small mb-1">
                                            Status
                                        </label>

                                        <select name="status"
                                                id="galleryStatus"
                                                class="form-select form-select-sm"
                                                style="width: 130px">

                                            <option value="">All Statuses</option>

                                            <option value="1"
                                                @selected(request('status') === '1')>
                                                Active
                                            </option>

                                            <option value="0"
                                                @selected(request('status') === '0')>
                                                Inactive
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
                                    @if (request()->hasAny(['search', 'category_id', 'status']))
                                        <div>
                                            <a href="{{ route('admin.cms.gallery.items.index') }}"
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
                                            <th class="ps-3">Album</th>
                                            <th>Category</th>
                                            <th>Event Date</th>
                                            <th>Photos</th>
                                            <th>Status</th>
                                            <th class="text-end pe-3">Actions</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse ($items as $item)
                                            <tr>

                                                {{-- Album --}}
                                                <td class="ps-3">
                                                    <div class="d-flex align-items-center">

                                                        @if ($item->cover_image)
                                                            <img
                                                                src="{{ asset('storage/' . $item->cover_image) }}"
                                                                alt="{{ $item->title }}"
                                                                class="rounded me-2"
                                                                width="48"
                                                                height="40"
                                                                loading="lazy"
                                                                style="object-fit: cover;">
                                                        @else
                                                            <span class="rounded bg-secondary-subtle text-secondary d-inline-flex align-items-center justify-content-center me-2"
                                                                  style="width: 48px; height: 40px;">
                                                                <i class="bi bi-image fs-5"></i>
                                                            </span>
                                                        @endif

                                                        <div>
                                                            <div class="fw-medium">
                                                                {{ $item->title }}
                                                            </div>

                                                            <small class="text-body-secondary">
                                                                {{ $item->slug }}
                                                            </small>

                                                            @if ($item->is_featured)
                                                                <div>
                                                                    <span class="badge text-bg-info mt-1">
                                                                        <i class="bi bi-star-fill me-1"></i>
                                                                        Featured
                                                                    </span>
                                                                </div>
                                                            @endif
                                                        </div>

                                                    </div>
                                                </td>

                                                {{-- Category --}}
                                                <td>
                                                    {{ $item->category?->name ?? 'Uncategorized' }}
                                                </td>

                                                {{-- Event Date --}}
                                                <td>
                                                    {{ $item->event_date?->format('d M Y') ?? '—' }}
                                                </td>

                                                {{-- Photos --}}
                                                <td>
                                                    <span class="badge text-bg-info">
                                                        <i class="bi bi-images me-1"></i>
                                                        {{ $item->photos_count }}
                                                    </span>
                                                </td>

                                                {{-- Status --}}
                                                <td>
                                                    @if ($item->is_active)
                                                        <span class="badge text-bg-success">
                                                            Active
                                                        </span>
                                                    @else
                                                        <span class="badge text-bg-secondary">
                                                            Inactive
                                                        </span>
                                                    @endif
                                                </td>

                                                {{-- Actions --}}
                                                <td class="text-end pe-3 align-middle">
                                                    <div class="d-flex align-items-center justify-content-end gap-2 flex-nowrap"
                                                         role="group"
                                                         aria-label="Gallery album actions">

                                                        {{-- Edit --}}
                                                        <a href="{{ route('admin.cms.gallery.items.edit', $item) }}"
                                                           class="btn btn-sm btn-outline-secondary"
                                                           title="Edit"
                                                           aria-label="Edit {{ $item->title }}">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>

                                                        {{-- Delete --}}
                                                        <form method="POST"
                                                              action="{{ route('admin.cms.gallery.items.destroy', $item) }}"
                                                              class="d-inline-flex m-0 js-delete-confirm"
                                                              data-delete-message="Are you sure you want to delete {{ $item->title }} and all its photos?">

                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit"
                                                                    class="btn btn-sm btn-outline-danger"
                                                                    title="Delete"
                                                                    aria-label="Delete {{ $item->title }}">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </form>

                                                    </div>
                                                </td>

                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-5">
                                                    <i class="bi bi-images fs-2 d-block mb-2 text-body-secondary"></i>

                                                    <div class="fw-medium">
                                                        No gallery albums found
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

                        {{-- Pagination --}}
                        @include('layouts.partials.__pagination', [
                            'items' => $items,
                            'label' => 'gallery albums',
                        ])

                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
