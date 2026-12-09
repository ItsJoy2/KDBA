```blade
@extends('cms.main')

@section('title', 'Registration Status | Khagrachari District Bar Association')
@section('view', 'events')

@section('content')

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
                    Registration status
                </li>
            </ol>
        </nav>

        <h1>Registration status</h1>
        <p>{{ $registration->event->title }}</p>
    </div>
</header>

<section>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">

                <div class="vm">
                    <div class="done">

                        {{-- Free registration: successful --}}
                        @if ((float) $registration->fee_amount <= 0)
                            <div class="ok">
                                <i class="bi bi-check-lg"></i>
                            </div>

                            <h3>Registration successful</h3>

                            <p class="mb-1">
                                Thank you,
                                <b>{{ $registration->user?->full_name ?? 'Member' }}</b>.
                                You have successfully registered for
                                <b>{{ $registration->event->title }}</b>.
                            </p>

                        {{-- Paid registration: payment verified --}}
                        @elseif ($registration->status === 'confirmed')
                            <div class="ok">
                                <i class="bi bi-check-lg"></i>
                            </div>

                            <h3>Registration confirmed</h3>

                            <p class="mb-1">
                                Thank you,
                                <b>{{ $registration->user?->full_name ?? 'Member' }}</b>.
                                Your registration for
                                <b>{{ $registration->event->title }}</b>
                                has been confirmed.
                            </p>

                        {{-- Paid registration: awaiting payment verification --}}
                        @elseif ($registration->status === 'pending_verification')
                            <div class="ok">
                                <i class="bi bi-hourglass-split"></i>
                            </div>

                            <h3>Payment under verification</h3>

                            <p class="mb-1">
                                Thank you,
                                <b>{{ $registration->user?->full_name ?? 'Member' }}</b>.
                                Your payment has been submitted.
                                Your registration will be confirmed once the payment is verified.
                            </p>

                        {{-- Payment not completed --}}
                        @else
                            <div class="ok">
                                <i class="bi bi-credit-card"></i>
                            </div>

                            <h3>Payment required</h3>

                            <p class="mb-1">
                                Your registration is not complete until the payment is made.
                            </p>

                            <a href="{{ route('events.registrations.payment', $registration->token) }}"
                               class="btn btn-gold mt-2">
                                Go to Payment
                            </a>
                        @endif

                        <p class="text-muted mb-0 mt-2">
                            {{ $registration->event->starts_at?->format('j F Y, g:i A') }}

                            @if ($registration->event->venue)
                                &middot; {{ $registration->event->venue }}
                            @endif
                        </p>

                        <div class="ref">
                            {{ $registration->registration_no }}
                        </div>

                        <div class="mt-4">
                            <a href="{{ route('events.index') }}"
                               class="btn btn-outline-gold">
                                Back to events
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

@endsection
```