
@extends('layouts.app')

@section('title', 'Gallery Management')

@section('content')
    @php
        $routePrefix = 'admin.cms.gallery';
    @endphp

    <div class="container-fluid py-3">

        {{-- Page Header --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h1 class="h3 mb-1">Gallery Management</h1>
                <p class="text-muted mb-0">
                    Manage gallery albums and their photos.
                </p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route($routePrefix . '.categories.index') }}"
                   class="btn btn-outline-secondary">
                    <i class="bi bi-tags me-1"></i>
                    Categories
                </a>

                <a href="{{ route($routePrefix . '.create') }}"
                   class="btn btn-primary">
                    <i class="bi bi-plus-lg me-1"></i>
                    Add Gallery Album
                </a>
            </div>
        </div>

        {{-- Flash Messages --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-1"></i>
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-1"></i>
                {{ session('error') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Please check the following errors:</strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close"></button>
            </div>
        @endif

        {{-- Gallery Table --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-images me-1"></i>
                        Gallery Albums
                    </h5>

                    <span class="badge bg-light text-dark">
                        Total: {{ $items->total() }}
                    </span>
                </div>
            </div>

            <div class="card-body">

                {{-- Filters --}}
                <form method="GET"
                      action="{{ route($routePrefix . '.index') }}"
                      class="row g-2 mb-4">

                    <div class="col-lg-4 col-md-6">
                        <input
                            type="search"
                            name="search"
                            value="{{ request('search') }}"
                            class="form-control"
                            placeholder="Search gallery albums..."
                            aria-label="Search gallery albums">
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <select name="category_id" class="form-select">
                            <option value="">All Categories</option>

                            @foreach ($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    @selected((string) request('category_id') === (string) $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <select name="status" class="form-select">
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

                    <div class="col-lg-3 col-md-6 d-flex gap-2">
                        <button type="submit"
                                class="btn btn-outline-primary flex-fill">
                            <i class="bi bi-funnel me-1"></i>
                            Filter
                        </button>

                        <a href="{{ route($routePrefix . '.index') }}"
                           class="btn btn-outline-secondary flex-fill">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Reset
                        </a>
                    </div>
                </form>

                {{-- Table --}}
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th style="width: 90px;">Cover</th>
                                <th>Album</th>
                                <th>Category</th>
                                <th>Event Date</th>
                                <th>Photos</th>
                                <th>Status</th>
                                <th class="text-end" style="width: 120px;">
                                    Actions
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($items as $item)
                                <tr>
                                    {{-- Cover Image --}}
                                    <td>
                                        @if ($item->cover_image)
                                            <img
                                                src="{{ asset('storage/' . $item->cover_image) }}"
                                                alt="{{ $item->title }}"
                                                class="rounded border"
                                                loading="lazy"
                                                style="width: 70px; height: 55px; object-fit: cover;">
                                        @else
                                            <div
                                                class="bg-light border rounded d-flex align-items-center justify-content-center"
                                                style="width: 70px; height: 55px;">
                                                <i class="bi bi-image text-muted fs-4"></i>
                                            </div>
                                        @endif
                                    </td>

                                    {{-- Album Information --}}
                                    <td>
                                        <div class="fw-semibold">
                                            {{ $item->title }}
                                        </div>

                                        <small class="text-muted">
                                            {{ $item->slug }}
                                        </small>

                                        @if ($item->is_featured)
                                            <div>
                                                <span class="badge bg-info text-dark mt-1">
                                                    <i class="bi bi-star-fill me-1"></i>
                                                    Featured
                                                </span>
                                            </div>
                                        @endif
                                    </td>

                                    {{-- Category --}}
                                    <td>
                                        {{ $item->category?->name ?? 'Uncategorized' }}
                                    </td>

                                    {{-- Event Date --}}
                                    <td>
                                        {{ $item->event_date?->format('d M Y') ?? '—' }}
                                    </td>

                                    {{-- Photos Count --}}
                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            <i class="bi bi-images me-1"></i>
                                            {{ $item->photos_count ?? $item->photos->count() }}
                                        </span>
                                    </td>

                                    {{-- Status --}}
                                    <td>
                                        @if ($item->is_active)
                                            <span class="badge bg-success">
                                                Active
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                Inactive
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Actions --}}
                                    <td class="text-end text-nowrap">

                                        {{-- Edit --}}
                                        <a
                                            href="{{ route($routePrefix . '.edit', ['item' => $item->getKey()]) }}"
                                            class="btn btn-sm btn-outline-primary"
                                            title="Edit Gallery Album"
                                            aria-label="Edit gallery album">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        {{-- Delete --}}
                                        <form
                                            action="{{ route($routePrefix . '.destroy', ['item' => $item->getKey()]) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Are you sure you want to delete this album and its photos?')">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Delete Gallery Album"
                                                aria-label="Delete gallery album">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="bi bi-images fs-1 d-block mb-2"></i>

                                            <h6 class="mb-1">
                                                No Gallery Albums Found
                                            </h6>

                                            <p class="mb-3">
                                                There are no gallery albums matching your search.
                                            </p>

                                            <a
                                                href="{{ route($routePrefix . '.create') }}"
                                                class="btn btn-sm btn-primary">
                                                <i class="bi bi-plus-lg me-1"></i>
                                                Add Gallery Album
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                {{-- Pagination --}}
                @if ($items->hasPages())
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mt-3">
                        <div class="text-muted small">
                            Showing {{ $items->firstItem() ?? 0 }}
                            to {{ $items->lastItem() ?? 0 }}
                            of {{ $items->total() }} results
                        </div>

                        <div>
                            {{ $items->withQueryString()->links() }}
                        </div>
                    </div>
                @endif

            </div>
        </div>

    </div>
@endsection
