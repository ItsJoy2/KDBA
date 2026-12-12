
@extends('layouts.app')

@section('title', 'About Contents')

@section('content')

    {{-- App Content Header --}}
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">About Contents</h1>
                </div>

                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">
                                About Contents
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

            {{-- Global Feedback Messages --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    {{ session('error') }}
                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="row">
                <div class="col-12">

                    <div class="card mb-4">

                        {{-- Card Header --}}
                        <div class="card-header">

                            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">

                                {{-- Left Side: Title --}}
                                {{-- <h3 class="card-title mb-0">
                                    About Content Sections
                                </h3> --}}

                                {{-- Right Side: Add Section --}}
                                {{-- @if(auth()->user()->hasPermission('cms.home.manage'))
                                    <a href="{{ route('admin.cms.about-contents.create') }}"
                                       class="btn btn-sm btn-success">
                                        <i class="bi bi-plus-lg me-1"></i>
                                        Add Section
                                    </a>
                                @endif --}}

                            </div>

                            {{-- Search & Filter --}}
                            <form method="GET"
                                  action="{{ route('admin.cms.about-contents.index') }}"
                                  id="aboutContentFilterForm">

                                <div class="d-flex flex-wrap justify-content-end align-items-end gap-2">

                                    {{-- Search --}}
                                    <div>
                                        <label for="aboutSearch" class="form-label small mb-1">
                                            Search
                                        </label>

                                        <input type="search"
                                               name="search"
                                               id="aboutSearch"
                                               value="{{ request('search') }}"
                                               class="form-control form-control-sm"
                                               placeholder="Section key or title..."
                                               style="width: 220px">
                                    </div>

                                    {{-- Status --}}
                                    <div>
                                        <label for="aboutStatus" class="form-label small mb-1">
                                            Status
                                        </label>

                                        <select name="status"
                                                id="aboutStatus"
                                                class="form-select form-select-sm"
                                                style="width: 150px">

                                            <option value="">All Status</option>

                                            <option value="active"
                                                @selected(request('status') === 'active')>
                                                Active
                                            </option>

                                            <option value="inactive"
                                                @selected(request('status') === 'inactive')>
                                                Inactive
                                            </option>

                                        </select>
                                    </div>

                                    {{-- Filter --}}
                                    <div>
                                        <button type="submit"
                                                class="btn btn-sm btn-primary">

                                            <i class="bi bi-funnel me-1"></i>
                                            Filter
                                        </button>
                                    </div>

                                    {{-- Clear --}}
                                    @if(request()->hasAny(['search', 'status']))

                                        <div>
                                            <a href="{{ route('admin.cms.about-contents.index') }}"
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
                                            <th class="ps-3" style="width: 65px;">#</th>
                                            <th>Section</th>
                                            <th>Title</th>
                                            <th style="width: 120px;">Status</th>
                                            <th class="text-end pe-3" style="width: 130px;">
                                                Actions
                                            </th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        @forelse($contents as $content)

                                            <tr>

                                                {{-- Serial Number --}}
                                                <td class="ps-3">
                                                    {{ $contents->firstItem() + $loop->index }}
                                                </td>

                                                {{-- Section Key --}}
                                                <td>
                                                    <code class="fw-medium">
                                                        {{ $content->section_key }}
                                                    </code>
                                                </td>

                                                {{-- Title --}}
                                                <td>
                                                    <div class="fw-medium">
                                                        {{ $content->title ?: 'Untitled Section' }}
                                                    </div>

                                                    @if($content->subtitle)
                                                        <small class="text-body-secondary">
                                                            {{ \Illuminate\Support\Str::limit($content->subtitle, 80) }}
                                                        </small>
                                                    @endif
                                                </td>

                                                {{-- Status --}}
                                                <td>
                                                    @if($content->is_active)
                                                        <span class="badge text-bg-success">
                                                            Active
                                                        </span>
                                                    @else
                                                        <span class="badge text-bg-danger">
                                                            Inactive
                                                        </span>
                                                    @endif
                                                </td>

                                                {{-- Actions --}}
                                                <td class="text-end pe-3 align-middle">

                                                    @if(auth()->user()->hasPermission('cms.home.manage'))

                                                        <div class="d-flex align-items-center justify-content-end gap-2 flex-nowrap"
                                                             role="group"
                                                             aria-label="About content actions">

                                                            {{-- Edit --}}
                                                            <a href="{{ route('admin.cms.about-contents.edit', $content) }}"
                                                               class="btn btn-sm btn-outline-secondary"
                                                               aria-label="Edit section"
                                                               title="Edit">

                                                                <i class="bi bi-pencil"></i>
                                                            </a>

                                                            {{-- Delete --}}
                                                            <form action="{{ route('admin.cms.about-contents.destroy', $content) }}"
                                                                  method="POST"
                                                                  class="d-inline-flex m-0 js-delete-confirm"
                                                                  data-delete-message="Are you sure you want to delete this about section? This action cannot be undone.">

                                                                @csrf
                                                                @method('DELETE')

                                                                <button type="submit"
                                                                        class="btn btn-sm btn-outline-danger"
                                                                        title="Delete"
                                                                        aria-label="Delete section">

                                                                    <i class="bi bi-trash"></i>
                                                                </button>

                                                            </form>

                                                        </div>

                                                    @endif

                                                </td>

                                            </tr>

                                        @empty

                                            <tr>
                                                <td colspan="5" class="text-center py-5">

                                                    <i class="bi bi-file-earmark-text fs-2 d-block mb-2 text-body-secondary"></i>

                                                    <div class="fw-medium">
                                                        No about content sections found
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
                            'items' => $contents,
                            'label' => 'about content sections',
                        ])

                    </div>

                </div>
            </div>

        </div>
    </div>

@endsection
