@extends('layouts.app')

@section('title', 'Events')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Events</h1>
                </div>

                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">
                                Events
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            @include('components.global-feedback')

            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">
                        <h3 class="card-title mb-0">Event Directory</h3>

                        <a href="{{ route('admin.cms.events.create') }}"
                           class="btn btn-sm btn-success">
                            <i class="bi bi-calendar-plus me-1"></i>
                            Add Event
                        </a>
                    </div>

                    <form method="GET" action="{{ route('admin.cms.events.index') }}">
                        <div class="d-flex flex-wrap justify-content-end align-items-end gap-2">

                            <div>
                                <label for="eventSearch" class="form-label small mb-1">
                                    Search
                                </label>

                                <input type="search"
                                       name="search"
                                       id="eventSearch"
                                       value="{{ request('search') }}"
                                       class="form-control form-control-sm"
                                       placeholder="Event title or slug..."
                                       style="width: 220px">
                            </div>

                            <div>
                                <label for="eventCategory" class="form-label small mb-1">
                                    Category
                                </label>

                                <select name="category_id"
                                        id="eventCategory"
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

                            <div>
                                <label for="eventStatus" class="form-label small mb-1">
                                    Status
                                </label>

                                <select name="status"
                                        id="eventStatus"
                                        class="form-select form-select-sm"
                                        style="width: 145px">
                                    <option value="">All Statuses</option>
                                    <option value="active" @selected(request('status') === 'active')>
                                        Published
                                    </option>
                                    <option value="inactive" @selected(request('status') === 'inactive')>
                                        Unpublished
                                    </option>
                                </select>
                            </div>

                            <div>
                                <button type="submit" class="btn btn-sm btn-primary">
                                    <i class="bi bi-funnel me-1"></i>
                                    Filter
                                </button>
                            </div>

                            @if (request()->hasAny(['search', 'category_id', 'status']))
                                <div>
                                    <a href="{{ route('admin.cms.events.index') }}"
                                       class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                                        Clear
                                    </a>
                                </div>
                            @endif

                        </div>
                    </form>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle m-0">
                            <thead>
                                <tr>
                                    <th class="ps-3">Event</th>
                                    <th>Category</th>
                                    <th>Venue</th>
                                    <th>Start Date</th>
                                    <th class="text-center">Registrations</th>
                                    <th class="text-center">Registration</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-end pe-3">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($events as $event)
                                    <tr>
                                        {{-- Event --}}
                                        <td class="ps-3">
                                            <div class="d-flex align-items-center">

                                                {{-- @if ($event->featured_image)
                                                    <img src="{{ Storage::disk('public')->url($event->featured_image) }}"
                                                         alt="{{ $event->title }}"
                                                         class="rounded me-2"
                                                         width="48"
                                                         height="48"
                                                         style="object-fit: cover;">
                                                @else
                                                    <span class="rounded bg-secondary-subtle text-secondary d-inline-flex align-items-center justify-content-center me-2"
                                                          style="width: 48px; height: 48px;">
                                                        <i class="bi bi-calendar-event fs-4"></i>
                                                    </span>
                                                @endif --}}

                                                <div>
                                                    <div class="fw-medium">
                                                        {{ $event->title }}

                                                        @if ($event->is_featured)
                                                            <span class="badge text-bg-warning ms-1">
                                                                <i class="bi bi-star-fill me-1"></i>
                                                                Featured
                                                            </span>
                                                        @endif
                                                    </div>

                                                    <small class="text-body-secondary">
                                                        {{ $event->slug }}
                                                    </small>
                                                </div>
                                            </div>
                                        </td>

                                        {{-- Category --}}
                                        <td>
                                            {{ $event->category?->name ?? 'Uncategorized' }}
                                        </td>

                                        {{-- Venue --}}
                                        <td>
                                            {{ $event->venue ?: '—' }}
                                        </td>

                                        {{-- Start Date --}}
                                        <td>
                                            <div>
                                                {{ $event->starts_at?->format('d M Y') ?? '—' }}
                                            </div>

                                            @if ($event->starts_at)
                                                <small class="text-body-secondary">
                                                    {{ $event->starts_at->format('h:i A') }}
                                                </small>
                                            @endif
                                        </td>

                                        {{-- Registration Count --}}
                                        <td class="text-center">
                                            <span class="badge text-bg-primary">
                                                {{ $event->registrations_count ?? 0 }}
                                            </span>

                                            @if ($event->registration_limit)
                                                <div class="small text-body-secondary mt-1">
                                                    Limit: {{ $event->registration_limit }}
                                                </div>
                                            @else
                                                <div class="small text-body-secondary mt-1">
                                                    Unlimited
                                                </div>
                                            @endif
                                        </td>

                                        {{-- Registration --}}
                                        <td class="text-center">
                                            @if ($event->registration_enabled)
                                                <span class="badge text-bg-success">
                                                    Enabled
                                                </span>

                                                <div class="small text-body-secondary mt-1">
                                                    @if ((float) $event->registration_fee > 0)
                                                        Fee: {{ number_format((float) $event->registration_fee, 2) }}
                                                    @else
                                                        Free
                                                    @endif
                                                </div>
                                            @else
                                                <span class="badge text-bg-secondary">
                                                    Disabled
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Publication Status --}}
                                        <td class="text-center">
                                            @if ($event->is_active)
                                                <span class="badge text-bg-success">
                                                    Published
                                                </span>
                                            @else
                                                <span class="badge text-bg-secondary">
                                                    Unpublished
                                                </span>
                                            @endif
                                        </td>

                                        {{-- Actions --}}
                                        <td class="text-end pe-3">
                                            <div class="d-flex align-items-center justify-content-end gap-2 flex-nowrap">

                                                <a href="{{ route('admin.cms.events.show', $event) }}"
                                                   class="btn btn-sm btn-outline-primary"
                                                   title="View Event"
                                                   aria-label="View {{ $event->title }}">
                                                    <i class="bi bi-eye"></i>
                                                </a>

                                                <a href="{{ route('admin.cms.events.edit', $event) }}"
                                                   class="btn btn-sm btn-outline-secondary"
                                                   title="Edit Event"
                                                   aria-label="Edit {{ $event->title }}">
                                                    <i class="bi bi-pencil"></i>
                                                </a>

                                                <form action="{{ route('admin.cms.events.destroy', $event) }}"
                                                      method="POST"
                                                      class="d-inline-flex m-0 js-delete-confirm"
                                                      data-delete-message="Are you sure you want to delete this event?">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline-danger"
                                                            title="Delete Event"
                                                            aria-label="Delete {{ $event->title }}">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>

                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <i class="bi bi-calendar-x fs-2 d-block mb-2 text-body-secondary"></i>

                                            <div class="fw-medium">
                                                No events found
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

                @if ($events->hasPages())
                    <div class="card-footer">
                        {{ $events->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection