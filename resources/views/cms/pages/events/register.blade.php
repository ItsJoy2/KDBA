
@extends('cms.main')

@section('title', 'Event Registration | ' . $event->title)
@section('view', 'event-registration')

@section('content')

@php
    $registrationFee = (float) $event->registration_fee;
    $isPaidEvent = $registrationFee > 0;
@endphp

{{-- PAGE HEADER --}}
<header class="page-head">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}">Home</a>
                </li>
                <li class="breadcrumb-item">
                    <a href="{{ route('events.index') }}">Events</a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    Registration
                </li>
            </ol>
        </nav>

        <h1>Event Registration</h1>

        <p>
            Complete the registration form below to reserve your
            participation in this event.
        </p>
    </div>
</header>

<section class="py-5">
    <div class="container">

        {{-- SUCCESS MESSAGE --}}
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>
                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close"></button>
            </div>
        @endif

        {{-- ERROR MESSAGE --}}
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                <i class="bi bi-exclamation-circle-fill me-2"></i>
                {{ session('error') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Close"></button>
            </div>
        @endif

        @if ($errors->has('registration'))
            <div class="alert alert-danger mb-4">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                {{ $errors->first('registration') }}
            </div>
        @endif

        <div class="row g-4 align-items-start">

            {{-- EVENT DETAILS --}}
            <div class="col-lg-5">
                <div class="card border-0 shadow-sm overflow-hidden">

                    {{-- Featured Image --}}
                    @if ($event->featured_image)
                        <img
                            src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($event->featured_image) }}"
                            class="card-img-top"
                            alt="{{ $event->title }}"
                            style="width: 100%; height: 280px; object-fit: cover;"
                        >
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center"
                             style="height: 240px;">
                            <i class="bi bi-calendar-event display-1 text-secondary"></i>
                        </div>
                    @endif

                    <div class="card-body p-4">

                        {{-- Category --}}
                        @if ($event->category)
                            <span class="badge bg-light text-dark border mb-3">
                                {{ $event->category->name }}
                            </span>
                        @endif

                        <h2 class="h4 fw-bold mb-3">
                            {{ $event->title }}
                        </h2>

                        @if ($event->description)
                            <div class="text-muted mb-4">
                                {!! nl2br(e($event->description)) !!}
                            </div>
                        @endif

                        <hr>

                        {{-- Event Schedule --}}
                        <div class="d-flex gap-3 mb-3">
                            <div class="text-primary fs-4">
                                <i class="bi bi-calendar-event"></i>
                            </div>

                            <div>
                                <div class="fw-semibold">Event Date</div>

                                <div class="text-muted">
                                    {{ $event->starts_at->format('d M Y, h:i A') }}
                                </div>

                                @if ($event->ends_at)
                                    <small class="text-muted">
                                        Until {{ $event->ends_at->format('d M Y, h:i A') }}
                                    </small>
                                @endif
                            </div>
                        </div>

                        {{-- Venue --}}
                        @if ($event->venue)
                            <div class="d-flex gap-3 mb-3">
                                <div class="text-primary fs-4">
                                    <i class="bi bi-geo-alt"></i>
                                </div>

                                <div>
                                    <div class="fw-semibold">Venue</div>
                                    <div class="text-muted">
                                        {{ $event->venue }}
                                    </div>
                                </div>
                            </div>
                        @endif

                        {{-- Registration Deadline --}}
                        @if ($event->registration_deadline)
                            <div class="d-flex gap-3 mb-3">
                                <div class="text-primary fs-4">
                                    <i class="bi bi-clock-history"></i>
                                </div>

                                <div>
                                    <div class="fw-semibold">Registration Deadline</div>
                                    <div class="text-muted">
                                        {{ $event->registration_deadline->format('d M Y, h:i A') }}
                                    </div>
                                </div>
                            </div>
                        @endif

                        <hr>

                        {{-- Registration Fee --}}
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <div class="fw-semibold">Registration Fee</div>

                                <small class="text-muted">
                                    {{ $isPaidEvent ? 'Paid Registration' : 'Free Registration' }}
                                </small>
                            </div>

                            <div class="text-end">
                                <div class="h4 fw-bold mb-0 {{ $isPaidEvent ? 'text-primary' : 'text-success' }}">
                                    @if ($isPaidEvent)
                                        ৳{{ number_format($registrationFee, 2) }}
                                    @else
                                        FREE
                                    @endif
                                </div>
                            </div>
                        </div>

                        {{-- Registration Capacity --}}
                        @if ($event->registration_limit)
                            <hr>

                            <div class="d-flex justify-content-between">
                                <span class="text-muted">
                                    Registration Capacity
                                </span>

                                <span class="fw-semibold">
                                    {{ $event->registrations_count ?? $event->registrations()->count() }}
                                    / {{ $event->registration_limit }}
                                </span>
                            </div>
                        @endif

                    </div>
                </div>

                <div class="mt-3">
                    <a href="{{ route('events.index') }}"
                       class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>
                        Back to Events
                    </a>
                </div>
            </div>

            {{-- REGISTRATION FORM --}}
            <div class="col-lg-7">
                <div class="card border-0 shadow-sm">

                    <div class="card-header bg-white border-0 px-4 pt-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center"
                                 style="width: 50px; height: 50px;">
                                <i class="bi bi-person-plus fs-4 text-primary"></i>
                            </div>

                            <div>
                                <h2 class="h4 fw-bold mb-1">
                                    Registration Form
                                </h2>

                                <p class="text-muted mb-0 small">
                                    Please provide your information accurately.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-4">

                        {{-- Validation Errors --}}
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <strong>
                                    Please correct the following errors:
                                </strong>

                                <ul class="mb-0 mt-2">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        @if (!empty($alreadyRegistered) && $alreadyRegistered)

                            <div class="alert alert-info mb-0">
                                <i class="bi bi-info-circle me-2"></i>
                                This member has already registered for this event.
                            </div>

                        @else

                            <form
                                action="{{ route('events.store', $event->slug) }}"
                                method="POST"
                                id="regForm"
                            >
                                @csrf

                                <input
                                    type="hidden"
                                    name="member_id"
                                    id="member_id"
                                    value="{{ old('member_id', $member->id ?? '') }}"
                                >

                                {{-- Full Name / Member Search --}}
                                <div class="mb-3 position-relative">
                                    <label for="full_name" class="form-label fw-semibold">
                                        Full Name
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="full_name"
                                        class="form-control form-control-lg"
                                        value="{{ old('member_search', $member->full_name ?? '') }}"
                                        placeholder="Search by full name or membership number"
                                        autocomplete="off"
                                        required
                                    >

                                    <div
                                        id="memberResults"
                                        class="list-group position-absolute w-100 shadow d-none"
                                        style="z-index: 20;"
                                    ></div>

                                    <small class="text-muted">
                                        Search using your full name or Bar membership number.
                                        Only approved members can register.
                                    </small>
                                </div>

                                {{-- Membership ID --}}
                                <div class="mb-3">
                                    <label for="membership_id" class="form-label fw-semibold">
                                        Bar Membership ID / Enrolment No.
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="text"
                                        id="membership_id"
                                        class="form-control form-control-lg"
                                        value="{{ $member->membership_number ?? '' }}"
                                        placeholder="Select a member first"
                                        readonly
                                    >
                                </div>

                                <div class="row">

                                    {{-- Mobile --}}
                                    <div class="col-md-6 mb-3">
                                        <label for="mobile" class="form-label fw-semibold">
                                            Mobile / WhatsApp
                                        </label>

                                        <input
                                            type="tel"
                                            id="mobile"
                                            class="form-control form-control-lg"
                                            value="{{ $member->mobile ?? '' }}"
                                            placeholder="Select a member first"
                                            readonly
                                        >
                                    </div>

                                    {{-- Email --}}
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label fw-semibold">
                                            Email Address
                                        </label>

                                        <input
                                            type="email"
                                            id="email"
                                            class="form-control form-control-lg"
                                            value="{{ $member->email ?? '' }}"
                                            placeholder="Select a member first"
                                            readonly
                                        >
                                    </div>

                                </div>

                                {{-- Address --}}
                                <div class="mb-4">
                                    <label for="address" class="form-label fw-semibold">
                                        Chamber / Office Address
                                        <span class="text-danger">*</span>
                                    </label>

                                    <textarea
                                        name="address"
                                        id="address"
                                        rows="3"
                                        class="form-control @error('address') is-invalid @enderror"
                                        placeholder="Enter your chamber or office address"
                                        minlength="5"
                                        maxlength="1000"
                                        required
                                    >{{ old('address', $member->present_address ?? '') }}</textarea>

                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Fee Summary --}}
                                <div class="bg-light rounded p-3 mb-4">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <div class="fw-semibold">
                                                Registration Fee
                                            </div>

                                            <small class="text-muted">
                                                {{ $isPaidEvent
                                                    ? 'Payment instructions will be provided separately.'
                                                    : 'No payment required.'
                                                }}
                                            </small>
                                        </div>

                                        <div class="fw-bold fs-5 {{ $isPaidEvent ? 'text-primary' : 'text-success' }}">
                                            {{ $isPaidEvent
                                                ? '৳' . number_format($registrationFee, 2)
                                                : 'FREE'
                                            }}
                                        </div>
                                    </div>
                                </div>

                                {{-- Submit --}}
                                <div class="d-grid">
                                    <button
                                        type="submit"
                                        class="btn btn-gold btn-lg"
                                        id="regSubmit"
                                        @disabled(empty($member))
                                    >
                                        <i class="bi bi-check2-circle me-2"></i>
                                        {{ $isPaidEvent ? 'Continue to Payment' : 'Submit Registration' }}
                                    </button>
                                </div>

                                <p class="text-muted small text-center mt-3 mb-0">
                                    <i class="bi bi-shield-check me-1"></i>
                                    Your registration information will be handled securely.
                                </p>

                            </form>

                        @endif

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- MEMBER SEARCH --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const searchUrl = @json(route('events.register', $event->slug));

    const input = document.getElementById('full_name');
    const results = document.getElementById('memberResults');
    const hidden = document.getElementById('member_id');
    const submit = document.getElementById('regSubmit');

    if (!input || !results || !hidden || !submit) {
        return;
    }

    const fields = {
        membership: document.getElementById('membership_id'),
        mobile: document.getElementById('mobile'),
        email: document.getElementById('email'),
        address: document.getElementById('address'),
    };

    let timer = null;
    let controller = null;

    function hideResults() {
        results.classList.add('d-none');
    }

    function clearSelection() {
        hidden.value = '';
        submit.disabled = true;

        fields.membership.value = '';
        fields.mobile.value = '';
        fields.email.value = '';
        fields.address.value = '';
    }

    function choose(member) {
        hidden.value = member.id;

        input.value = member.full_name || '';
        fields.membership.value = member.membership_number || '';
        fields.mobile.value = member.mobile || '';
        fields.email.value = member.email || '';
        fields.address.value = member.address || '';

        submit.disabled = false;
        hideResults();
    }

    function render(items) {
        results.replaceChildren();

        if (!items.length) {
            const empty = document.createElement('div');
            empty.className = 'list-group-item text-muted';
            empty.textContent = 'No eligible member found.';
            results.appendChild(empty);
        }

        items.forEach(member => {
            const button = document.createElement('button');

            button.type = 'button';
            button.className = 'list-group-item list-group-item-action';

            const name = document.createElement('strong');
            name.textContent = member.full_name || '';

            const meta = document.createElement('small');
            meta.className = 'd-block text-muted';
            meta.textContent = 'Membership ID: ' +
                (member.membership_number || 'N/A');

            button.append(name, meta);

            button.addEventListener('click', () => {
                choose(member);
            });

            results.appendChild(button);
        });

        results.classList.remove('d-none');
    }

    input.addEventListener('input', () => {
        clearTimeout(timer);

        if (controller) {
            controller.abort();
        }

        clearSelection();

        const query = input.value.trim();

        if (query.length < 3) {
            hideResults();
            return;
        }

        timer = setTimeout(async () => {
            controller = new AbortController();

            try {
                const url = new URL(searchUrl, window.location.origin);

                url.searchParams.set('q', query);
                url.searchParams.set('ajax', '1');

                const response = await fetch(url, {
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    signal: controller.signal,
                });

                if (!response.ok) {
                    throw new Error('Member search failed.');
                }

                const members = await response.json();

                render(members);

            } catch (error) {
                if (error.name !== 'AbortError') {
                    hideResults();
                }
            }
        }, 300);
    });

    document.addEventListener('click', event => {
        if (
            event.target !== input &&
            !results.contains(event.target)
        ) {
            hideResults();
        }
    });
});
</script>

@endsection
