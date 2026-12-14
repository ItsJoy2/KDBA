@extends('cms.main')

@section('title', 'Events, Seminars &amp; Workshops | Khagrachari District Bar Association')
@section('view', 'events')

@section('content')

<!-- ===== PAGE HEADER ===== -->
<header class="page-head">
  <div class="container">
    <nav aria-label="breadcrumb"><ol class="breadcrumb">
      <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
      <li class="breadcrumb-item active" aria-current="page">Events</li>
    </ol></nav>
    <h1>Events, Seminars &amp; Workshops</h1>
    <p>Stay updated with our professional development events, legal seminars, and community programs</p>
  </div>
</header>

<!-- ===== FILTER ===== -->
@php
  $filters = ['all' => 'All events', 'upcoming' => 'Upcoming', 'past' => 'Past'];
@endphp

<div class="filter-bar">
  <div class="container">
    <div class="pills" id="filters" role="group" aria-label="Filter events">
      @foreach ($filters as $key => $label)
        <a href="{{ route('events.index', array_filter(array_merge(request()->except(['page', 'status']), ['status' => $key === 'all' ? null : $key]))) }}"
           class="term-pill text-decoration-none {{ $status === $key ? 'active' : '' }}"
           @if ($status === $key) aria-current="true" @endif>
          {{ $label }} <small>{{ $counts[$key] }}</small>
        </a>
      @endforeach
    </div>
  </div>
</div>

<!-- ===== EVENTS GRID ===== -->
<section>
  <div class="container">

    @if (session('success'))
      <div class="alert alert-success mb-4">{{ session('success') }}</div>
    @endif
    @if (session('error'))
      <div class="alert alert-danger mb-4">{{ session('error') }}</div>
    @endif

    <div class="row g-4" id="eventGrid">
      @forelse ($events as $event)
        @php
          $past = $event->isPast();
          $open = $event->isRegistrationOpen();
          $sameDay = $event->ends_at && $event->ends_at->isSameDay($event->starts_at);
        @endphp

        <div class="col-md-6 col-lg-4">
          <article class="event {{ $past ? 'past' : '' }}">
            <div class="top">
              <b><i class="bi bi-calendar3 me-1"></i>{{ $event->starts_at->format('j F Y') }}</b>
              <span class="tag">{{ $past ? 'Completed' : ($event->category->name ?? 'Event') }}</span>
            </div>

            {{-- @if ($event->image_url)
              <div class="ratio ratio-16x9 ">
                <img src="{{ $event->image_url }}"
                     alt="{{ $event->title }}"
                     class="object-fit-cover mt-2"
                     loading="lazy">
              </div>
            @endif --}}

            <div class="body">
              <h4>{{ $event->title }}</h4>

              <div class="meta mb-1">
                <i class="bi bi-clock me-1"></i>
                {{ $event->starts_at->format('g:i A') }}
                @if ($event->ends_at && $sameDay)
                  &ndash; {{ $event->ends_at->format('g:i A') }}
                @elseif ($event->ends_at)
                  &ndash; {{ $event->ends_at->format('j M, g:i A') }}
                @endif
              </div>

              @if ($event->venue)
                <div class="meta mb-2">
                  <i class="bi bi-geo-alt me-1"></i>{{ $event->venue }}
                </div>
              @endif

              @if ($event->description)
                <p class="text-muted">
                  {{ \Illuminate\Support\Str::limit(strip_tags($event->description), 110) }}
                </p>
              @endif

              <div class="mt-auto">
                @if ($open)
                  <a href="{{ route('events.register', $event->slug) }}" class="btn btn-gold">
                    <i class="bi bi-pencil-square me-1"></i>Register Now
                  </a>
                @else
                  <button type="button" class="btn btn-outline-gold" disabled>Registration closed</button>
                @endif
              </div>
            </div>
          </article>
        </div>
      @empty
        <div class="col-12">
          <div class="empty">
            <i class="bi bi-calendar-x"></i>
            <p class="mb-0 mt-2">No events found.</p>
          </div>
        </div>
      @endforelse
    </div>

    @if ($events->hasPages())
      <div class="mt-5 d-flex justify-content-center">
        {{ $events->links('cms.components.pagination') }}
      </div>
    @endif

  </div>
</section>

@endsection