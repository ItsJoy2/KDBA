
@extends('cms.main')

@section('title', 'Leadership Messages | Khagrachari District Bar Association')
@section('view', 'leadership-messages')

@section('content')

@php
    $totalMessages = $messages->total();
    $firstMessage = $messages->firstItem() ?? 0;
    $lastMessage = $messages->lastItem() ?? 0;

    /*
    |--------------------------------------------------------------------------
    | Sort Current Page Messages
    |--------------------------------------------------------------------------
    | President will always appear on the left side.
    | General Secretary will appear on the right side.
    */
    $sortedMessages = $messages->getCollection()
        ->sortBy(function ($message) {
            return $message->position === 'president' ? 0 : 1;
        })
        ->values();
@endphp

{{-- ===== PAGE HEADER ===== --}}
<header class="page-head">
    <div class="container">

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}">Home</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">
                    Leadership Messages
                </li>
            </ol>
        </nav>

        <h1>Leadership Messages</h1>

        <p>
            Messages, guidance, and thoughts from the President and General Secretary
            of Khagrachari District Bar Association.
        </p>

    </div>
</header>

{{-- ===== MESSAGE COUNT ===== --}}
<div class="filter-bar">
    <div class="container d-flex flex-wrap align-items-center justify-content-between gap-2">

        <span class="fw-semibold">
            {{-- <i class="bi bi-chat-square-text me-1"></i>
            Leadership Messages --}}
        </span>

        <span class="text-muted small">
            Showing {{ $firstMessage }}–{{ $lastMessage }}
            of {{ $totalMessages }} messages
        </span>

    </div>
</div>

{{-- ===== LEADERSHIP MESSAGE LIST ===== --}}
<section class="py-4">
    <div class="container">

        <div class="row">
            <div class="col-xl-11 mx-auto">

                @if ($sortedMessages->isNotEmpty())

                    <div class="row g-3">

                        @foreach ($sortedMessages as $message)

                            @php
                                $isPresident = $message->position === 'president';

                                $designation = $message->designation ?: (
                                    $isPresident
                                        ? 'President'
                                        : 'General Secretary'
                                );

                                $today = now()->toDateString();

                                $isCurrent = $message->is_active
                                    && (
                                        !$message->effective_from
                                        || $message->effective_from->toDateString() <= $today
                                    )
                                    && (
                                        !$message->effective_until
                                        || $message->effective_until->toDateString() >= $today
                                    );

                                $photoUrl = $message->photo
                                    ? \Illuminate\Support\Facades\Storage::disk('public')->url($message->photo)
                                    : asset('assets/images/member/default-avatar.jpg');
                            @endphp

                            <div class="col-12 col-lg-6">

                                <article class="leadership-item h-100">

                                    {{-- IMAGE --}}
                                    <div class="leadership-image">
                                        <img
                                            src="{{ $photoUrl }}"
                                            alt="{{ $message->person_name }}"
                                            loading="lazy">
                                    </div>

                                    {{-- CONTENT --}}
                                    <div class="leadership-content">

                                        {{-- NAME --}}
                                        <div class="leadership-name-row">
                                            <h2 class="leadership-name">
                                                {{ $message->person_name }}
                                            </h2>
                                        </div>

                                        {{-- DESIGNATION --}}
                                        <div class="leadership-designation {{ $isPresident ? 'president' : 'general-secretary' }}">
                                            {{ $designation }}
                                        </div>

                                        {{-- MESSAGE --}}
                                        <div class="leadership-message">
                                            <blockquote class="leadership-message mb-0">
                                                <i class="bi bi-quote"></i>
                                                {!! nl2br(e($message->message)) !!}
                                                <i class="bi bi-quote quote-end"></i>
                                            </blockquote> 
                                        </div>

                                        {{-- DATES --}}
                                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3 pt-3 border-top">

                                            {{-- FROM --}}
                                            <div>
                                                <small class="d-block text-muted mb-1">
                                                    <i class="bi bi-calendar-event me-1"></i>
                                                    From
                                                </small>

                                                <span class="small fw-semibold text-body">
                                                    {{ $message->effective_from
                                                        ? $message->effective_from->format('d M Y')
                                                        : 'Not specified' }}
                                                </span>
                                            </div>

                                            {{-- UNTIL --}}
                                            <div class="text-end">
                                                <small class="d-block text-muted mb-1">
                                                    <i class="bi bi-calendar-check me-1"></i>
                                                    Until
                                                </small>

                                                @if ($isCurrent)
                                                    <span class="small fw-semibold text-success">
                                                        <i class="bi bi-check-circle-fill me-1"></i>
                                                        Current
                                                    </span>
                                                @elseif ($message->effective_until)
                                                    <span class="small fw-semibold text-body">
                                                        {{ $message->effective_until->format('d M Y') }}
                                                    </span>
                                                @else
                                                    <span class="small fw-semibold text-body">
                                                        Until further notice
                                                    </span>
                                                @endif
                                            </div>

                                        </div>

                                    </div>

                                </article>

                            </div>

                        @endforeach

                    </div>

                    {{-- ===== PAGINATION ===== --}}
                    @if ($messages->hasPages())
                        <div class="mt-4">
                            {{ $messages->links('cms.components.pagination') }}
                        </div>
                    @endif

                @else

                    {{-- ===== EMPTY STATE ===== --}}
                    <div class="empty text-center py-5">

                        <i class="bi bi-chat-square-text"></i>

                        <p class="mt-2 mb-0">
                            No leadership messages found.
                        </p>

                    </div>

                @endif

            </div>
        </div>

    </div>
</section>

@endsection
