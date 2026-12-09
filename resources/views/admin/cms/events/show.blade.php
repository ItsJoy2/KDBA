@extends('layouts.app')

@section('title', 'Event Details')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Event Details</h1>
                </div>

                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.cms.events.index') }}">Events</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">
                                Details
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

            {{-- Event Information --}}
            <div class="card mb-4">
                <div class="card-header">
                    <div class="d-flex flex-wrap justify-content-between align-items-center">
                        <h3 class="card-title mb-0">Event Information</h3>

                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.cms.events.edit', $event) }}"
                               class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-pencil me-1"></i>
                                Edit Event
                            </a>

                            <a href="{{ route('admin.cms.events.index') }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-arrow-left me-1"></i>
                                Back
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row g-4">

                        {{-- Featured Image --}}
                        {{-- <div class="col-lg-4">
                            @if ($event->featured_image)
                                <img src="{{ asset('storage/' . $event->featured_image) }}"
                                     alt="{{ $event->title }}"
                                     class="img-fluid rounded w-100"
                                     style="max-height: 280px; object-fit: cover;">
                            @else
                                <div class="bg-body-secondary rounded d-flex align-items-center justify-content-center"
                                     style="height: 220px;">
                                    <i class="bi bi-calendar-event display-3 text-secondary"></i>
                                </div>
                            @endif
                        </div> --}}

                        {{-- Basic Information --}}
                        <div class="col-lg-12">
                            <h4 class="mb-2">{{ $event->title }}</h4>

                            <div class="mb-">
                                @if ($event->is_active)
                                    <span class="badge text-bg-success">Published</span>
                                @else
                                    <span class="badge text-bg-secondary">Unpublished</span>
                                @endif

                                @if ($event->is_featured)
                                    <span class="badge text-bg-warning">
                                        <i class="bi bi-star-fill me-1"></i>
                                        Featured
                                    </span>
                                @endif

                                @if ($event->registration_enabled)
                                    <span class="badge text-bg-primary">Registration Enabled</span>
                                @else
                                    <span class="badge text-bg-secondary">Registration Disabled</span>
                                @endif
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="small text-body-secondary">Category</div>
                                    <div class="fw-medium">
                                        {{ $event->category?->name ?? 'Uncategorized' }}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="small text-body-secondary">Slug</div>
                                    <div class="fw-medium">{{ $event->slug }}</div>
                                </div>

                                <div class="col-md-6">
                                    <div class="small text-body-secondary">Start Date</div>
                                    <div class="fw-medium">
                                        {{ $event->starts_at?->format('d M Y, h:i A') ?? '—' }}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="small text-body-secondary">End Date</div>
                                    <div class="fw-medium">
                                        {{ $event->ends_at?->format('d M Y, h:i A') ?? '—' }}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="small text-body-secondary">Venue</div>
                                    <div class="fw-medium">
                                        {{ $event->venue ?: '—' }}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="small text-body-secondary">Registration Fee</div>
                                    <div class="fw-medium">
                                        {{ number_format((float) $event->registration_fee, 2) }}
                                        @if ((float) $event->registration_fee <= 0)
                                            <span class="badge text-bg-success ms-1">Free</span>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="small text-body-secondary">Registration Limit</div>
                                    <div class="fw-medium">
                                        {{ $event->registration_limit ?: 'Unlimited' }}
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="small text-body-secondary">Registration Deadline</div>
                                    <div class="fw-medium">
                                        {{ $event->registration_deadline?->format('d M Y, h:i A') ?? '—' }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Description --}}
                        @if ($event->description)
                            <div class="col-12">
                                <hr>
                                <h6 class="fw-semibold">Description</h6>
                                <div class="text-body-secondary">
                                    {!! nl2br(e($event->description)) !!}
                                </div>
                            </div>
                        @endif

                    </div>
                </div>
            </div>

            {{-- Registration Summary --}}
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="text-body-secondary small">Total Registrations</div>
                                    <h3 class="mb-0">{{ $registrations->total() }}</h3>
                                </div>
                                <i class="bi bi-people fs-1 text-primary"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="text-body-secondary small">Registration Fee</div>
                                    <h3 class="mb-0">
                                        {{ number_format((float) $event->registration_fee, 2) }}
                                    </h3>
                                </div>
                                <i class="bi bi-cash-coin fs-1 text-success"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between">
                                <div>
                                    <div class="text-body-secondary small">Registration Capacity</div>
                                    <h3 class="mb-0">
                                        {{ $event->registration_limit ?: 'Unlimited' }}
                                    </h3>
                                </div>
                                <i class="bi bi-person-check fs-1 text-info"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Registered Members --}}
            <div class="card">
                
                <div class="card-header d-flex align-items-center">
                    <h3 class="card-title mb-0">
                        Registered Members
                        <span class="badge text-bg-secondary ms-1">
                            {{ $registrations->total() }}
                        </span>
                    </h3>

                    <div class="card-tools ms-auto">
                        <div class="btn-group">
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-primary dropdown-toggle"
                                data-bs-toggle="dropdown"
                                aria-expanded="false"
                            >
                                <i class="bi bi-download me-1"></i>
                                Export
                            </button>

                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <a href="{{ route('admin.cms.events.export.pdf', $event) }}"
                                    class="dropdown-item">
                                        <i class="bi bi-file-earmark-pdf text-danger me-2"></i>
                                        Export PDF
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.cms.events.export.csv', $event) }}"
                                    class="dropdown-item">
                                        <i class="bi bi-file-earmark-spreadsheet text-success me-2"></i>
                                        Export CSV
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle m-0">
                            <thead>
                                <tr>
                                    <th class="ps-3">Member</th>
                                    <th>Contact</th>
                                    <th>Membership No.</th>
                                    <th>Registration No.</th>
                                    <th>Fee</th>
                                    <th>Registration Date</th>
                                    <th class="text-center">Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($registrations as $registration)
                                    @php
                                        $member = $registration->user;

                                        $statusColors = [
                                            'confirmed' => 'success',
                                            'pending' => 'warning',
                                            'pending_payment' => 'warning',
                                            'pending_verification' => 'info',
                                            'rejected' => 'danger',
                                            'cancelled' => 'secondary',
                                        ];

                                        $status = $registration->status;
                                    @endphp

                                    <tr>
                                        {{-- Member --}}
                                        <td class="ps-3">
                                            <div class="d-flex align-items-center">
                                                @if ($member?->photo_url)
                                                    <img src="{{ $member->photo_url }}"
                                                         alt="{{ $member->full_name }}"
                                                         class="rounded-circle me-2"
                                                         width="36"
                                                         height="36"
                                                         style="object-fit: cover;">
                                                {{-- @else
                                                    <span class="rounded-circle bg-secondary-subtle text-secondary d-inline-flex align-items-center justify-content-center me-2"
                                                          style="width: 36px; height: 36px;">
                                                        <i class="bi bi-person"></i>
                                                    </span> --}}
                                                @endif

                                                <div>
                                                    <div class="fw-medium">
                                                        {{ $member?->full_name ?? 'Member unavailable' }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>

                                        {{-- Contact --}}
                                        <td>
                                            <div>{{ $member?->mobile ?: '—' }}</div>
                                            <small class="text-body-secondary">
                                                {{ $member?->email ?: 'No email' }}
                                            </small>
                                        </td>

                                        {{-- Membership Number --}}
                                        <td>
                                            {{ $member?->membership_number ?: '—' }}
                                        </td>

                                        {{-- Registration Number --}}
                                        <td>
                                            <span class="fw-medium">
                                                {{ $registration->registration_no }}
                                            </span>
                                        </td>

                                        {{-- Fee --}}
                                        <td>
                                            {{ number_format((float) $registration->fee_amount, 2) }}
                                        </td>

                                        {{-- Registered At --}}
                                        <td>
                                            {{ $registration->registered_at?->format('d M Y, h:i A') ?? $registration->created_at?->format('d M Y, h:i A') ?? '—' }}
                                        </td>

                                        {{-- Status --}}
                                        <td class="text-center">
                                            <span class="badge text-bg-{{ $statusColors[$status] ?? 'success' }}">
                                                {{ ucwords(str_replace('_', ' ', $status)) }}
                                            </span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5">
                                            <i class="bi bi-person-x fs-2 d-block mb-2 text-body-secondary"></i>

                                            <div class="fw-medium">
                                                No registrations found
                                            </div>

                                            <small class="text-body-secondary">
                                                No members have registered for this event yet.
                                            </small>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($registrations->hasPages())
                    <div class="card-footer">
                        {{ $registrations->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
@endsection