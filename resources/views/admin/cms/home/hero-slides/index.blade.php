
@extends('layouts.app')

@section('title', 'Hero Slides')

@section('content')

    {{-- App Content Header --}}
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Hero Slides</h1>
                </div>

                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}">Home</a>
                            </li>

                            <li class="breadcrumb-item active" aria-current="page">
                                Hero Slides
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
                                    Hero Slide Directory
                                </h3>

                                @if(auth()->user()->hasPermission('cms.home.manage'))
                                    <a href="{{ route('admin.cms.home.hero-slides.create') }}"
                                       class="btn btn-sm btn-success">

                                        <i class="bi bi-plus-lg me-1"></i>
                                        Add Hero Slide
                                    </a>
                                @endif

                            </div>

                            {{-- Filters --}}
                            <form method="GET"
                                  action="{{ route('admin.cms.home.hero-slides.index') }}"
                                  id="heroSlideFilterForm">

                                <div class="d-flex flex-wrap justify-content-end align-items-end gap-2">

                                    {{-- Search --}}
                                    <div>
                                        <label for="heroSlideSearch" class="form-label small mb-1">
                                            Search
                                        </label>

                                        <input type="search"
                                               name="search"
                                               id="heroSlideSearch"
                                               value="{{ request('search') }}"
                                               class="form-control form-control-sm"
                                               placeholder="Search by title..."
                                               style="width: 190px">
                                    </div>

                                    {{-- Status --}}
                                    <div>
                                        <label for="heroSlideStatus" class="form-label small mb-1">
                                            Status
                                        </label>

                                        <select name="status"
                                                id="heroSlideStatus"
                                                class="form-select form-select-sm"
                                                style="width: 145px">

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
                                        <button type="submit"
                                                class="btn btn-sm btn-primary">

                                            <i class="bi bi-funnel me-1"></i>
                                            Filter
                                        </button>
                                    </div>

                                    {{-- Clear --}}
                                    @if(request()->hasAny(['search', 'status']))
                                        <div>
                                            <a href="{{ route('admin.cms.home.hero-slides.index') }}"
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
                                            <th class="ps-3">Preview</th>
                                            <th>Slide Information</th>
                                            <th>Media Type</th>
                                            <th>Order</th>
                                            <th>Status</th>
                                            <th class="text-end pe-3">Actions</th>
                                        </tr>
                                    </thead>

                                    <tbody>

                                        @forelse($slides as $slide)

                                            @php
                                                $extension = strtolower(
                                                    pathinfo(
                                                        $slide->background_image ?? '',
                                                        PATHINFO_EXTENSION
                                                    )
                                                );

                                                $isVideo = in_array(
                                                    $extension,
                                                    ['mp4', 'webm'],
                                                    true
                                                );

                                                $mediaUrl = $slide->background_image
                                                    ? \Illuminate\Support\Facades\Storage::disk('public')->url($slide->background_image)
                                                    : null;

                                                $mediaType = match (true) {
                                                    $isVideo && $extension === 'webm' => 'WEBM Video',
                                                    $isVideo && $extension === 'mp4' => 'MP4 Video',
                                                    in_array($extension, ['jpg', 'jpeg', 'png', 'webp'], true) => 'Image',
                                                    default => 'No Media',
                                                };
                                            @endphp

                                            <tr>

                                                {{-- Preview --}}
                                                <td class="ps-3">
                                                    @if($mediaUrl && $isVideo)
                                                        <video
                                                            width="80"
                                                            height="80"
                                                            class="rounded border"
                                                            autoplay
                                                            muted
                                                            loop
                                                            playsinline
                                                            webkit-playsinline
                                                            preload="auto"
                                                            style="width: 80px; height: 80px; object-fit: contain; background: #f1f3f5;">

                                                            <source
                                                                src="{{ $mediaUrl }}"
                                                                type="{{ $extension === 'webm' ? 'video/webm' : 'video/mp4' }}">
                                                        </video>

                                                    @elseif($mediaUrl)
                                                        <img
                                                            src="{{ $mediaUrl }}"
                                                            alt="{{ $slide->title }}"
                                                            width="80"
                                                            height="80"
                                                            class="rounded border"
                                                            style="width: 80px; height: 80px; object-fit: contain; background: #f1f3f5;">

                                                    @else
                                                        <span
                                                            class="rounded border bg-body-secondary text-body-secondary d-inline-flex align-items-center justify-content-center"
                                                            style="width: 80px; height: 80px;">

                                                            <i class="bi bi-image fs-4"></i>
                                                        </span>
                                                    @endif
                                                </td>

                                                {{-- Slide Information --}}
                                                <td>

                                                    <div class="fw-medium">
                                                        {{ $slide->title }}
                                                    </div>

                                                    @if($slide->subtitle)
                                                        <div class="small text-body-secondary mt-1">
                                                            {{ \Illuminate\Support\Str::limit($slide->subtitle, 85) }}
                                                        </div>
                                                    @endif

                                                </td>

                                                {{-- Media Type --}}
                                                <td>
                                                    @if($isVideo)
                                                        <span class="badge text-bg-info">
                                                            <i class="bi bi-camera-video me-1"></i>
                                                            {{ $mediaType }}
                                                        </span>
                                                    @elseif($mediaUrl)
                                                        <span class="badge text-bg-primary">
                                                            <i class="bi bi-image me-1"></i>
                                                            Image
                                                        </span>
                                                    @else
                                                        <span class="text-body-secondary">
                                                            No media
                                                        </span>
                                                    @endif
                                                </td>

                                                {{-- Sort Order --}}
                                                <td>
                                                    {{ $slide->sort_order ?? 0 }}
                                                </td>

                                                {{-- Status --}}
                                                <td>
                                                    @if($slide->is_active)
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
                                                         aria-label="Hero slide actions">

                                                        {{-- Edit --}}
                                                        @if(auth()->user()->hasPermission('cms.home.manage'))
                                                            <a href="{{ route('admin.cms.home.hero-slides.edit', $slide) }}"
                                                               class="btn btn-sm btn-outline-secondary"
                                                               aria-label="Edit {{ $slide->title }}"
                                                               title="Edit">

                                                                <i class="bi bi-pencil"></i>
                                                            </a>
                                                        @endif

                                                        {{-- Delete --}}
                                                        @if(auth()->user()->hasPermission('cms.home.manage'))
                                                            <form method="POST"
                                                                  action="{{ route('admin.cms.home.hero-slides.destroy', $slide) }}"
                                                                  class="d-inline-flex m-0 js-delete-confirm"
                                                                  data-delete-message="Are you sure you want to delete this hero slide? This action cannot be undone.">

                                                                @csrf
                                                                @method('DELETE')

                                                                <button type="submit"
                                                                        class="btn btn-sm btn-outline-danger"
                                                                        aria-label="Delete {{ $slide->title }}"
                                                                        title="Delete">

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

                                                    <i class="bi bi-images fs-2 d-block mb-2 text-body-secondary"></i>

                                                    <div class="fw-medium">
                                                        No hero slides found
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
                            'items' => $slides,
                            'label' => 'hero slides',
                        ])

                    </div>

                </div>
            </div>

        </div>
    </div>

@endsection
