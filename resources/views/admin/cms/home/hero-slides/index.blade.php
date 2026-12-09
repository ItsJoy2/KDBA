
@extends('layouts.app')

@section('title', 'Hero Slides')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Hero Slides</h3>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">Hero Slides</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Hero Slide List</h5>

                @if(auth()->user()->hasPermission('cms.home.manage'))
                    <a href="{{ route('admin.cms.home.hero-slides.create') }}"
                       class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg"></i> Add Hero Slide
                    </a>
                @endif
            </div>

            <div class="card-body">

                <form method="GET"
                      action="{{ route('admin.cms.home.hero-slides.index') }}"
                      class="row g-2 mb-3">

                    <div class="col-md-6">
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search title or subtitle..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <select name="status" class="form-select">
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

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Search
                        </button>

                        <a href="{{ route('admin.cms.home.hero-slides.index') }}"
                           class="btn btn-secondary">
                            Reset
                        </a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead>
                            <tr>
                                <th width="60">#</th>
                                <th width="130">Background</th>
                                <th>Title</th>
                                <th>Buttons</th>
                                <th width="90">Order</th>
                                <th width="100">Status</th>
                                <th width="130">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($slides as $slide)
                                <tr>
                                    <td>
                                        {{ $slides->firstItem() + $loop->index }}
                                    </td>

                                    <td>
                                        @if($slide->background_image)
                                            <img
                                                src="{{ Storage::disk('public')->url($slide->background_image) }}"
                                                alt="{{ $slide->title }}"
                                                class="img-thumbnail"
                                                style="width: 110px; height: 65px; object-fit: cover;">
                                        @else
                                            <div class="border rounded d-flex align-items-center justify-content-center"
                                                 style="width: 110px; height: 65px; background: {{ $slide->background_color ?: '#e9ecef' }};">
                                                <span class="small">No Image</span>
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        <strong>{{ $slide->title }}</strong>

                                        @if($slide->subtitle)
                                            <div class="text-muted small">
                                                {{ \Illuminate\Support\Str::limit($slide->subtitle, 100) }}
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        @if($slide->primary_button_text)
                                            <span class="badge bg-primary">
                                                {{ $slide->primary_button_text }}
                                            </span>
                                        @endif

                                        @if($slide->secondary_button_text)
                                            <span class="badge bg-secondary">
                                                {{ $slide->secondary_button_text }}
                                            </span>
                                        @endif

                                        @if(!$slide->primary_button_text && !$slide->secondary_button_text)
                                            —
                                        @endif
                                    </td>

                                    <td>{{ $slide->sort_order }}</td>

                                    <td>
                                        @if($slide->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if(auth()->user()->hasPermission('cms.home.manage'))
                                            <a href="{{ route('admin.cms.home.hero-slides.edit', $slide) }}"
                                               class="btn btn-sm btn-warning"
                                               title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <form action="{{ route('admin.cms.home.hero-slides.destroy', $slide) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this hero slide?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-danger"
                                                        title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        No hero slides found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $slides->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
