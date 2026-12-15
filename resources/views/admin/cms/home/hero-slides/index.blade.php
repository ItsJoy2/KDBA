
@extends('layouts.app')

@section('title', 'Hero Slides')

@section('content')
<div class="container-fluid">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h4 class="mb-1">Hero Slides</h4>
            <p class="text-muted mb-0">
                Manage homepage hero carousel slides.
            </p>
        </div>

        @if(auth()->user()->hasPermission('cms.home.manage'))
            <a href="{{ route('admin.cms.home.hero-slides.create') }}"
               class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Add Hero Slide
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="GET"
                  action="{{ route('admin.cms.home.hero-slides.index') }}">

                <div class="row g-2 align-items-end">

                    <div class="col-md-6">
                        <label for="search" class="form-label">Search</label>
                        <input type="text"
                               name="search"
                               id="search"
                               class="form-control"
                               placeholder="Search by title..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="1" @selected(request('status') === '1')>
                                Active
                            </option>
                            <option value="0" @selected(request('status') === '0')>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i> Filter
                        </button>

                        <a href="{{ route('admin.cms.home.hero-slides.index') }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h6 class="mb-0">Hero Slide List</h6>
            <span class="badge bg-secondary">
                {{ $slides->total() }} Records
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="70">#</th>
                            <th width="130">Preview</th>
                            <th>Title</th>
                            <th width="100">Order</th>
                            <th width="110">Status</th>
                            <th width="150" class="text-end">Actions</th>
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
                            @endphp

                            <tr>
                                <td>
                                    {{ $slides->firstItem() + $loop->index }}
                                </td>

                                <td>
                                    @if($mediaUrl && $isVideo)
                                        <video width="110"
                                               height="65"
                                               class="rounded border"
                                               muted
                                               autoplay
                                               loop
                                               playsinline
                                               style="object-fit: cover;">
                                            <source src="{{ $mediaUrl }}"
                                                    type="{{ $extension === 'webm' ? 'video/webm' : 'video/mp4' }}">
                                        </video>
                                    @elseif($mediaUrl)
                                        <img src="{{ $mediaUrl }}"
                                             alt="{{ $slide->title }}"
                                             width="110"
                                             height="65"
                                             class="rounded border"
                                             style="object-fit: cover;">
                                    @else
                                        <div class="bg-light border rounded d-flex align-items-center justify-content-center"
                                             style="width:110px;height:65px;">
                                            <i class="bi bi-image text-muted fs-4"></i>
                                        </div>
                                    @endif
                                </td>

                                <td>
                                    <div class="fw-semibold">
                                        {{ $slide->title }}
                                    </div>

                                    @if($slide->subtitle)
                                        <small class="text-muted">
                                            {{ \Illuminate\Support\Str::limit($slide->subtitle, 75) }}
                                        </small>
                                    @endif

                                    @if($isVideo)
                                        <div>
                                            <span class="badge bg-info text-dark mt-1">
                                                {{ strtoupper($extension) }} Video
                                            </span>
                                        </div>
                                    @endif
                                </td>

                                <td>{{ $slide->sort_order }}</td>

                                <td>
                                    @if($slide->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>

                                <td class="text-end">
                                    <div class="d-inline-flex gap-1">
                                        <a href="{{ route('admin.cms.home.hero-slides.edit', $slide) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Edit">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>

                                        <form action="{{ route('admin.cms.home.hero-slides.destroy', $slide) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this hero slide?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Delete">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <i class="bi bi-images fs-1 text-muted"></i>
                                    <p class="text-muted mt-2 mb-0">
                                        No hero slides found.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($slides->hasPages())
            <div class="card-footer bg-white">
                {{ $slides->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
