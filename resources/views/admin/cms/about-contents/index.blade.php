
@extends('layouts.app')

@section('title', 'About Contents')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">About Contents</h3>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">About Contents</li>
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
                <h5 class="mb-0">About Content Sections</h5>

                {{-- @if(auth()->user()->hasPermission('cms.home.manage'))
                    <a href="{{ route('admin.cms.about-contents.create') }}"
                       class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg"></i> Add Section
                    </a>
                @endif --}}
            </div>

            <div class="card-body">
                <form method="GET"
                      action="{{ route('admin.cms.about-contents.index') }}"
                      class="row g-2 mb-3">

                    <div class="col-md-6">
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search section key or title..."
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

                        <a href="{{ route('admin.cms.about-contents.index') }}"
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
                                <th>Section</th>
                                <th>Title</th>
                                {{-- <th>Images</th> --}}
                                <th width="100">Status</th>
                                <th width="130">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($contents as $content)
                                <tr>
                                    <td>
                                        {{ $contents->firstItem() + $loop->index }}
                                    </td>

                                    <td>
                                        <code>{{ $content->section_key }}</code>
                                    </td>

                                    <td>
                                        <strong>{{ $content->title ?: 'Untitled Section' }}</strong>

                                        @if($content->subtitle)
                                            <div class="small text-muted">
                                                {{ \Illuminate\Support\Str::limit($content->subtitle, 80) }}
                                            </div>
                                        @endif
                                    </td>

                                    {{-- <td>
                                        @if($content->image)
                                            <img src="{{ Storage::disk('public')->url($content->image) }}"
                                                 alt="{{ $content->title }}"
                                                 class="img-thumbnail me-1"
                                                 style="width: 65px; height: 45px; object-fit: cover;">
                                        @endif

                                        @if($content->cover_image)
                                            <img src="{{ Storage::disk('public')->url($content->cover_image) }}"
                                                 alt="{{ $content->title }}"
                                                 class="img-thumbnail"
                                                 style="width: 65px; height: 45px; object-fit: cover;">
                                        @endif

                                        @if(!$content->image && !$content->cover_image)
                                            —
                                        @endif
                                    </td> --}}

                                    <td>
                                        @if($content->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if(auth()->user()->hasPermission('cms.home.manage'))
                                            <a href="{{ route('admin.cms.about-contents.edit', $content) }}"
                                               class="btn btn-sm btn-warning"
                                               title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <form action="{{ route('admin.cms.about-contents.destroy', $content) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Delete this about section?')">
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
                                    <td colspan="5" class="text-center py-4">
                                        No about content sections found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $contents->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
