@extends('layouts.app')

@section('title', $title)

@section('content')
    @php
        $routePrefix = \Illuminate\Support\Str::beforeLast(
            request()->route()->getName(),
            '.'
        );

        $columns = $resource['columns'] ?? [];
    @endphp

    <div class="container-fluid py-3">

        {{-- Page Header --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div>
                <h1 class="h3 mb-1">{{ $title }}</h1>
                <p class="text-muted mb-0">
                    Manage public website content.
                </p>
            </div>

            <a href="{{ route($routePrefix . '.create') }}"
               class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Add New
            </a>
        </div>

        {{-- Flash Messages --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show"
                 role="alert">
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close">
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show"
                 role="alert">
                {{ session('error') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close">
                </button>
            </div>
        @endif

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Please correct the following errors:</strong>

                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Records Table --}}
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">{{ $title }}</h5>

                    <span class="badge bg-secondary">
                        {{ $records->total() }} Records
                    </span>
                </div>
            </div>

            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th style="width: 70px;">#</th>

                                @foreach ($columns as $column => $label)
                                    <th>{{ $label }}</th>
                                @endforeach

                                <th class="text-end" style="width: 120px;">
                                    Actions
                                </th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($records as $record)
                                <tr>
                                    <td>
                                        {{ $records->firstItem() + $loop->index }}
                                    </td>

                                    @foreach ($columns as $column => $label)
                                        @php
                                            $value = data_get($record, $column);

                                            $statusColumns = [
                                                'is_active',
                                                'is_published',
                                                'is_featured',
                                                'is_current',
                                            ];

                                            $isStatusColumn = in_array(
                                                $column,
                                                $statusColumns,
                                                true
                                            );
                                        @endphp

                                        <td>
                                            @if ($isStatusColumn)
                                                <span class="badge {{ $value ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ $value ? 'Active' : 'Inactive' }}
                                                </span>

                                            @elseif ($value instanceof \DateTimeInterface)
                                                {{ $value->format('d M Y') }}

                                            @elseif (is_bool($value))
                                                {{ $value ? 'Yes' : 'No' }}

                                            @elseif (is_null($value) || $value === '')
                                                <span class="text-muted">—</span>

                                            @elseif (is_array($value) || is_object($value))
                                                <span class="text-muted">—</span>

                                            @else
                                                {{ \Illuminate\Support\Str::limit(
                                                    strip_tags((string) $value),
                                                    80
                                                ) }}
                                            @endif
                                        </td>
                                    @endforeach

                                    {{-- Actions --}}
                                    <td class="text-end text-nowrap">
                                        <a href="{{ route(
                                                $routePrefix . '.edit',
                                                ['record' => $record->getKey()]
                                            ) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="Edit"
                                           aria-label="Edit record">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route(
                                                $routePrefix . '.destroy',
                                                ['record' => $record->getKey()]
                                            ) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to delete this record?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Delete"
                                                    aria-label="Delete record">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="{{ count($columns) + 2 }}"
                                        class="text-center text-muted py-5">

                                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>

                                        No records found.

                                        <div class="mt-3">
                                            <a href="{{ route($routePrefix . '.create') }}"
                                               class="btn btn-sm btn-primary">
                                                <i class="bi bi-plus-lg me-1"></i>
                                                Add New
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                    </table>
                </div>

                {{-- Pagination --}}
                @if ($records->hasPages())
                    <div class="mt-3">
                        {{ $records->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
