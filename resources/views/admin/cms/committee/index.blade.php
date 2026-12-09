
@extends('layouts.app')

@section('title', 'Executive Committee Management')

@section('content')
    <div class="container-fluid py-3">

        {{-- Page Header --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h1 class="h3 mb-1">Executive Committee</h1>
                <p class="text-muted mb-0">
                    Manage committee terms and board members.
                </p>
            </div>

            <div class="d-flex gap-2">
                @if (auth()->user()->hasPermission('cms.designations.manage'))
                    <a href="{{ route('admin.cms.committee.designations.index') }}"
                       class="btn btn-outline-primary">
                        <i class="bi bi-list-ul me-1"></i>
                        Designations
                    </a>
                @endif

                @if (auth()->user()->hasPermission('cms.committee.create'))
                    <a href="{{ route('admin.cms.committee.terms.create') }}"
                       class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>
                        New Term
                    </a>
                @endif
            </div>
        </div>

        {{-- Flash Messages --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close"></button>
            </div>
        @endif

        {{-- Summary Cards --}}
        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">Current Committee</div>

                        <div class="fs-4 fw-semibold">
                            {{ $currentTerm?->term_label ?? 'Not configured' }}
                        </div>

                        <div class="text-muted small">
                            {{ $currentTerm?->members_count ?? $currentTerm?->members?->count() ?? 0 }}
                            assigned members
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">Total Terms</div>

                        <div class="fs-4 fw-semibold">
                            {{ $terms->total() }}
                        </div>

                        <div class="text-muted small">
                            Committee terms in the system
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="text-muted small">Active Designations</div>

                        <div class="fs-4 fw-semibold">
                            {{ $designations->where('is_active', true)->count() }}
                        </div>

                        <div class="text-muted small">
                            Available board positions
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- Committee Terms --}}
        <div class="card border-0 shadow-sm">

            <div class="card-header py-3">
                <h2 class="h5 mb-0">Committee Terms</h2>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th>Term</th>
                                <th>Members</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($terms as $term)
                                <tr>
                                    <td class="fw-semibold">
                                        {{ $term->term_label }}
                                    </td>

                                    <td>
                                        {{ $term->members_count }}
                                    </td>

                                    <td>
                                        @if ($term->is_current)
                                            <span class="badge bg-success">
                                                Current
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                Previous
                                            </span>
                                        @endif

                                        @if (!$term->is_active)
                                            <span class="badge bg-warning text-dark">
                                                Inactive
                                            </span>
                                        @endif
                                    </td>

                                    <td class="text-end text-nowrap">

                                        @if (
                                            auth()->user()->hasPermission('cms.committee.edit')
                                            || auth()->user()->hasPermission('cms.committee.view')
                                        )
                                            <a href="{{ route('admin.cms.committee.edit', $term) }}"
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-people me-1"></i>
                                                Board
                                            </a>

                                            <a href="{{ route('admin.cms.committee.terms.edit', $term) }}"
                                               class="btn btn-sm btn-outline-secondary"
                                               aria-label="Edit term">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endif

                                        @if (!$term->is_current && auth()->user()->hasPermission('cms.committee.edit'))
                                            <form action="{{ route('admin.cms.committee.terms.current', $term) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Set this term as the current committee?')">
                                                @csrf
                                                {{-- @method('PATCH')

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-success">
                                                    Set Current
                                                </button> --}}
                                            </form>
                                        @endif

                                        @if (auth()->user()->hasPermission('cms.committee.delete'))
                                            <form action="{{ route('admin.cms.committee.terms.destroy', $term) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Delete this committee term?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger"
                                                        aria-label="Delete term">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif

                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        No committee terms have been created.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>
            </div>

            {{-- Global Pagination --}}
            @if ($terms->hasPages())
                <div class="card-footer">
                    @include('layouts.partials.__pagination', [
                        'items' => $terms
                    ])
                </div>
            @endif

        </div>
    </div>
@endsection
