@extends('layouts.app')

@section('title', 'Notice Management')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-sm-6">
                <h3 class="mb-0">Notice Management</h3>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">CMS</li>
                    <li class="breadcrumb-item active">Notices</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        {{-- Flash message --}}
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

        {{-- Header --}}
        <div class="card mb-3">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <h5 class="mb-1">All Notices</h5>
                        <small class="text-muted">
                            Manage association notices and attachments.
                        </small>
                    </div>

                    @if(auth()->user()->hasPermission('cms.notices.manage'))
                        <a href="{{ route('admin.cms.notices.create') }}"
                        class="btn btn-primary">
                            <i class="bi bi-plus-circle me-1"></i>
                            Create Notice
                        </a>
                    @endif
                </div>
            </div>
        </div>

        {{-- Filters --}}
        <div class="card mb-3">
            <div class="card-body">
                <form method="GET"
                      action="{{ route('admin.cms.notices.index') }}">

                    <div class="row g-2">
                        <div class="col-md-6">
                            <input
                                type="search"
                                name="search"
                                class="form-control"
                                placeholder="Search by title, slug or content..."
                                value="{{ request('search') }}"
                            >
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
                                <i class="bi bi-search me-1"></i> Search
                            </button>

                            <a href="{{ route('admin.cms.notices.index') }}"
                               class="btn btn-outline-secondary">
                                Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Notices table --}}
        <div class="card">
            <div class="card-header">
                <h5 class="card-title mb-0">Notice List</h5>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle mb-0">
                        <thead>
                            <tr>
                                <th width="60">#</th>
                                <th>Notice</th>
                                <th>Attachment</th>
                                <th>Published Date</th>
                                <th>Status</th>
                                <th>Created By</th>
                                <th width="150">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($notices as $notice)
                                <tr>
                                    <td>
                                        {{ $notices->firstItem() + $loop->index }}
                                    </td>

                                    <td>
                                        <div class="fw-semibold">
                                            {{ $notice->title }}
                                        </div>

                                        <small class="text-muted">
                                            {{ $notice->slug }}
                                        </small>

                                        @if($notice->is_pinned)
                                            <div class="mt-1">
                                                <span class="badge text-bg-warning">
                                                    <i class="bi bi-pin-angle-fill"></i>
                                                    Pinned
                                                </span>
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        @if($notice->attachment_path)
                                            <a href="{{ Storage::disk('public')->url($notice->attachment_path) }}"
                                               target="_blank"
                                               rel="noopener noreferrer"
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-paperclip"></i>
                                                View File
                                            </a>

                                            <div class="small text-muted mt-1">
                                                {{ $notice->attachment_name }}
                                            </div>
                                        @else
                                            <span class="text-muted">No attachment</span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $notice->published_at?->format('d M Y') ?? 'Not scheduled' }}

                                        @if($notice->expires_at)
                                            <div class="small text-muted">
                                                Expires:
                                                {{ $notice->expires_at->format('d M Y') }}
                                            </div>
                                        @endif
                                    </td>

                                    <td>
                                        @if($notice->is_active)
                                            <span class="badge text-bg-success">
                                                Active
                                            </span>
                                        @else
                                            <span class="badge text-bg-secondary">
                                                Inactive
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $notice->creator?->full_name
                                            ?? $notice->creator?->name
                                            ?? 'System' }}
                                    </td>

                                    <td>
                                        <div class="d-flex gap-1">
                                            @if(auth()->user()->hasPermission('cms.notices.manage'))
                                                <a href="{{ route('admin.cms.notices.edit', $notice->id) }}"
                                                class="btn btn-sm btn-outline-primary"
                                                title="Edit">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>

                                                <form
                                                    action="{{ route('admin.cms.notices.destroy', $notice->id) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Are you sure you want to delete this notice?');"
                                                >
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline-danger"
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
                                    <td colspan="7" class="text-center py-5">
                                        <i class="bi bi-bell fs-1 text-muted"></i>
                                        <p class="mt-2 mb-0 text-muted">
                                            No notices found.
                                        </p>

                                        @if(auth()->user()->hasPermission('cms.notices.manage'))
                                            <a href="{{ route('admin.cms.notices.create') }}"
                                            class="btn btn-sm btn-primary mt-3">
                                                Create First Notice
                                            </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if($notices->hasPages())
                <div class="card-footer">
                    {{ $notices->links() }}
                </div>
            @endif
        </div>

    </div>
</div>
@endsection
