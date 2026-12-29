
@extends('cms.main')

@section('title', 'Home | Khagrachari District Bar Association')
@section('view', 'home')

@section('content')

    <!-- ===== HERO SLIDER ===== -->
    @if ($heroSlides->isNotEmpty())
    <header id="home" class="hero carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="6000">

        {{-- Indicators --}}
        <div class="carousel-indicators">
            @foreach ($heroSlides as $slide)
                <button type="button"
                        data-bs-target="#home"
                        data-bs-slide-to="{{ $loop->index }}"
                        class="{{ $loop->first ? 'active' : '' }}"
                        @if ($loop->first) aria-current="true" @endif
                        aria-label="Slide {{ $loop->iteration }}"></button>
            @endforeach
        </div>

        {{-- Slides --}}
        <div class="carousel-inner">
            @foreach ($heroSlides as $slide)
                <div class="carousel-item s{{ ($loop->index % 3) + 1 }} {{ $loop->first ? 'active' : '' }}"
                    @if ($slide->background_color) style="background-color: {{ $slide->background_color }};" @endif>

                    {{-- Media: video hole <video>, image hole <img> --}}
                    @if ($slide->media_type)
                        <div class="hero-emblem" aria-hidden="true">
                            @if ($slide->media_type === 'video')
                                <video class="hero-video"
                                    muted loop playsinline
                                    preload="{{ $loop->first ? 'auto' : 'metadata' }}"
                                    width="360" height="360"
                                    src="{{ $slide->media_url }}"
                                    @if ($loop->first) autoplay @endif></video>
                            @else
                                <img src="{{ $slide->media_url }}" alt="" width="360" height="360">
                            @endif
                                                    </div>
                    @endif

                    {{-- Caption --}}
                    <div class="caption">
                        <div class="container">
                            <h1>{{ $slide->title }}</h1>

                            @if ($slide->subtitle)
                                <p>{{ $slide->subtitle }}</p>
                            @endif

                            @if ($slide->primary_button_text && $slide->primary_button_url)
                                <a href="{{ $slide->primary_button_url }}"
                                class="btn btn-gold me-2"
                                @if ($slide->primary_button_new_tab) target="_blank" rel="noopener noreferrer" @endif>
                                    {{ $slide->primary_button_text }}
                                </a>
                            @endif

                            @if ($slide->secondary_button_text && $slide->secondary_button_url)
                                <a href="{{ $slide->secondary_button_url }}"
                                class="btn btn-line"
                                @if ($slide->secondary_button_new_tab) target="_blank" rel="noopener noreferrer" @endif>
                                    {{ $slide->secondary_button_text }}
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </header>
    @endif


    <!-- ===== HISTORY & CORE VALUES ===== -->
    @php
        $history = $aboutContents->get('history');
        $integrity = $aboutContents->get('core-value-integrity');
        $independence = $aboutContents->get('core-value-independence');
        $inclusion = $aboutContents->get('core-value-inclusion');
    @endphp

    <section id="history">
        <div class="container">
            <div class="row g-5 align-items-stretch">
                <div class="col-lg-7">
                    <h2 class="sec-title">
                        {{ $history->title ?? 'Our history and establishment' }}
                    </h2>
                    <div class="rule"></div>

                    <p class="lead serif">
                        {{ $history->short_description ?? '' }}
                    </p>

                    <p>{{ $history->content ?? '' }}</p>

                    <a href="{{ route('about') }}" class="btn btn-gold mt-2">
                        Read more <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>

                <div class="col-lg-5">
                    <div class="about-card">
                        <h3>Core values</h3>

                        <div class="pillar">
                            <i class="bi bi-shield-check"></i>
                            <div>
                                <h5>{{ $integrity->title ?? 'Integrity' }}</h5>
                                <p>{{ $integrity->short_description ?? $integrity->content ?? '' }}</p>
                            </div>
                        </div>

                        <div class="pillar">
                            <i class="bi bi-award"></i>
                            <div>
                                <h5>{{ $independence->title ?? 'Independence' }}</h5>
                                <p>{{ $independence->short_description ?? $independence->content ?? '' }}</p>
                            </div>
                        </div>

                        <div class="pillar">
                            <i class="bi bi-people"></i>
                            <div>
                                <h5>{{ $inclusion->title ?? 'Inclusion' }}</h5>
                                <p>{{ $inclusion->short_description ?? $inclusion->content ?? '' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- ===== LEADERSHIP MESSAGES ===== -->
    <section id="about" class="alt">
        <div class="container">

            <h2 class="sec-title">Messages from our leadership</h2>
            <div class="rule"></div>

            <div class="row g-4">

                {{-- President --}}
                @if ($president = $leadershipMessages->get('president'))
                    @php
                        $presidentPhoto = $president->photo_url
                            ?: asset('assets/images/member/default-avatar.jpg');
                    @endphp

                    <div class="col-lg-6">
                        <article class="msg">

                            <div class="head">
                                <img
                                    src="{{ $presidentPhoto }}"
                                    class="photo"
                                    alt="{{ $president->person_name }}, President"
                                    loading="lazy"
                                    decoding="async"
                                    onerror="this.onerror=null;this.src='{{ asset('assets/images/member/default-avatar.jpg') }}';"
                                >

                                <div>
                                    <h3 class="h3">
                                        {{ $president->person_name }}
                                    </h3>

                                    <div class="role">
                                        {{ $president->designation ?: 'President' }}
                                    </div>
                                </div>
                            </div>

                            <blockquote>
                                <i class="bi bi-quote"></i>
                                {{ $president->message }}
                                <i class="bi bi-quote quote-end"></i>
                            </blockquote>

                        </article>
                    </div>
                @endif

                {{-- General Secretary --}}
                @if ($generalSecretary = $leadershipMessages->get('general_secretary'))
                    @php
                        $generalSecretaryPhoto = $generalSecretary->photo_url
                            ?: asset('assets/images/member/default-avatar.jpg');
                    @endphp

                    <div class="col-lg-6">
                        <article class="msg">

                            <div class="head">
                                <img
                                    src="{{ $generalSecretaryPhoto }}"
                                    class="photo"
                                    alt="{{ $generalSecretary->person_name }}, General Secretary"
                                    loading="lazy"
                                    decoding="async"
                                    onerror="this.onerror=null;this.src='{{ asset('assets/images/member/default-avatar.jpg') }}';"
                                >

                                <div>
                                    <h3 class="h3">
                                        {{ $generalSecretary->person_name }}
                                    </h3>

                                    <div class="role">
                                        {{ $generalSecretary->designation ?: 'General Secretary' }}
                                    </div>
                                </div>
                            </div>

                            <blockquote>
                                <i class="bi bi-quote"></i>
                                {{ $generalSecretary->message }}
                                <i class="bi bi-quote quote-end"></i>
                            </blockquote>

                        </article>
                    </div>
                @endif

                {{-- No Messages --}}
                @if (!$leadershipMessages->has('president') && !$leadershipMessages->has('general_secretary'))
                    <div class="col-12">
                        <p class="text-center text-muted mb-0">
                            Leadership messages will be available soon.
                        </p>
                    </div>
                @endif

            </div>
        </div>
    </section>



    <!-- ===== NOTICE BOARD ===== -->
    <section id="notices">
        <div class="container">
            <h2 class="sec-title">Notice board</h2>
            <div class="rule"></div>

            <div class="row gx-4" id="noticeList">
                @forelse($notices->chunk(5) as $noticeColumn)
                    <div class="col-lg-6">
                        @foreach($noticeColumn as $notice)
                            @php
                                $pdfUrl = $notice->attachment_path
                                    ? asset('storage/' . ltrim($notice->attachment_path, '/'))
                                    : null;
                            @endphp

                            <div class="notice">
                                <div class="date">
                                    <b>{{ $notice->published_at->format('d') }}</b>
                                    <span>{{ $notice->published_at->format('M Y') }}</span>
                                </div>

                                @if($pdfUrl)
                                    <a class="t"
                                    href="{{ $pdfUrl }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    title="Open PDF in new tab">
                                        {{ $notice->title }}
                                    </a>

                                    <a class="pdf-btn"
                                    href="{{ $pdfUrl }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label="Open PDF: {{ $notice->title }}">
                                        <i class="bi bi-file-earmark-pdf-fill"></i>
                                        <span class="d-none d-sm-inline">View</span>
                                    </a>
                                @else
                                    <a class="t" href="{{ route('notices') }}">
                                        {{ $notice->title }}
                                    </a>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-center">No notices available.</p>
                    </div>
                @endforelse
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('notices') }}" class="btn btn-outline-gold">
                    View all notices <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </section>


    <!-- ===== EVENTS ===== -->
    <section id="events" class="alt">
        <div class="container">
            <h2 class="sec-title">Events and seminars</h2>
            <div class="rule"></div>

            <div class="row g-4" id="eventList">
                @forelse($events as $event)
                    @php
                        $eventDate = $event->starts_at;
                        $isPastEvent = $event->ends_at
                            ? $event->ends_at->isPast()
                            : ($eventDate && $eventDate->isPast());
                    @endphp

                    <div class="col-md-6 col-lg-4">
                        <article class="event {{ $isPastEvent ? 'past' : '' }}">
                            <div class="top">
                                <b>
                                    <i class="bi bi-calendar-event me-2"></i>
                                    {{ $eventDate?->format('d F Y') ?? 'Date not set' }}
                                </b>

                                <span class="tag">
                                    {{ $isPastEvent ? 'Completed' : ($event->category->name ?? 'Event') }}
                                </span>
                            </div>

                            <div class="body">
                                <h4>{{ $event->title }}</h4>

                                <p class="meta mb-1">
                                    <i class="bi bi-clock me-2"></i>
                                    @if($eventDate)
                                        {{ $eventDate->format('h:i A') }}
                                        @if($event->ends_at)
                                            – {{ $event->ends_at->format('h:i A') }}
                                        @endif
                                    @else
                                        Time not announced
                                    @endif
                                </p>

                                <p class="meta">
                                    <i class="bi bi-geo-alt me-2"></i>
                                    {{ $event->venue ?? 'Venue not announced' }}
                                </p>

                                <p>{{ \Illuminate\Support\Str::limit(strip_tags($event->description ?? ''), 150) }}</p>

                                <a href="{{ route('events.index') }}"
                                class="btn {{ $isPastEvent ? 'btn-outline-gold' : 'btn-gold' }} mt-auto align-self-start">
                                    {{ $isPastEvent ? 'View details' : 'View event' }}
                                </a>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <p class="text-center">No upcoming events available.</p>
                    </div>
                @endforelse
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('events.index') }}" class="btn btn-outline-gold">
                    View all events <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </section>


    <!-- ===== CURRENT COMMITTEE SLIDER ===== -->
    <section id="committee">
        <div class="container">
            <h2 class="sec-title">Current executive committee</h2>
            <div class="rule"></div>

            <div class="slider" id="sCommittee" data-autoplay="true">

                <button class="nav-arrow l" type="button" aria-label="Previous">
                    <i class="bi bi-chevron-left"></i>
                </button>

                <div class="track">

                    @forelse($currentCommittee?->members ?? [] as $member)
                        @php
                            $memberName = $member->user?->full_name
                                ?? $member->user?->name
                                ?? 'Member';

                            $designationName = $member->designation?->title
                                ?? $member->designation?->name
                                ?? 'Executive Member';

                            $photoUrl = $member->user?->photo_url
                                ?: asset('assets/images/member/default-avatar.jpg');
                        @endphp

                        <div class="person">

                            <img
                                src="{{ $photoUrl }}"
                                alt="{{ $memberName }}"
                                loading="lazy"
                                decoding="async"
                                onerror="this.onerror=null;this.src='{{ asset('assets/images/member/default-avatar.jpg') }}';"
                            >

                            <h5>{{ $memberName }}</h5>

                            <p>{{ $designationName }}</p>

                        </div>

                    @empty

                        <p class="text-center">
                            Current committee information is not available.
                        </p>

                    @endforelse

                </div>

                <button class="nav-arrow r" type="button" aria-label="Next">
                    <i class="bi bi-chevron-right"></i>
                </button>

            </div>

            <div class="text-center mt-4">
                <a href="{{ route('committee') }}" class="btn btn-outline-gold">
                    Committee archive
                    <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </section>



    <!-- ===== LATEST ARTICLES ===== -->
    <section id="articles" class="alt">
        <div class="container">
            <h2 class="sec-title">Latest articles</h2>
            <div class="rule"></div>

            <div class="row g-4" id="articleList">

                @forelse($articles as $article)
                    <div class="col-md-6 col-lg-4">
                        <article class="article-card h-100">

                            {{-- Featured Image --}}
                            <a href="{{ route('articles.show', $article->slug) }}"
                            class="article-card-image">

                                @if($article->featured_image)
                                    <img
                                        src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($article->featured_image) }}"
                                        alt="{{ $article->title }}"
                                        loading="lazy"
                                    >
                                @else
                                    <div class="article-image-placeholder">
                                        <i class="bi bi-journal-text"></i>
                                    </div>
                                @endif

                            </a>

                            {{-- Article Details --}}
                            <div class="article-card-body">

                                {{-- Published Date & Author --}}
                                <div class="article-meta">
                                    @if($article->published_at)
                                        <span>
                                            {{ $article->published_at->format('d F Y') }}
                                        </span>
                                    @endif

                                    @if($article->author)
                                        <span>·</span>
                                        <span>
                                            {{ $article->author->full_name }}
                                        </span>
                                    @endif
                                </div>

                                {{-- Title --}}
                                <h3 class="article-card-title">
                                    <a href="{{ route('articles.show', $article->slug) }}">
                                        {{ $article->title }}
                                    </a>
                                </h3>

                                {{-- Excerpt --}}
                                @if($article->excerpt)
                                    <p class="article-card-excerpt">
                                        {{ $article->excerpt }}
                                    </p>
                                @endif

                                {{-- Read More --}}
                                <a href="{{ route('articles.show', $article->slug) }}"
                                class="article-read-more">
                                    Read More
                                    <i class="bi bi-arrow-right"></i>
                                </a>

                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty">
                            <i class="bi bi-journal-text"></i>
                            <p class="mb-0 mt-2">No articles published yet.</p>
                        </div>
                    </div>
                @endforelse

            </div>

            <div class="text-center mt-4">
                <a href="{{ route('articles') }}" class="btn btn-outline-gold">
                    All articles
                    <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </section>




    <!-- ===== FOUNDERS ===== -->
    <section id="founders">
        <div class="container">
            <h2 class="sec-title">Founders and builders of the Association</h2>
            <p class="sec-sub">We honour the advocates whose vision and sacrifice built this Bar.</p>
            <div class="rule"></div>

            <div class="slider tribute" id="sFounders">
                <button class="nav-arrow l" aria-label="Previous"><i class="bi bi-chevron-left"></i></button>
                <div class="track"></div>
                <button class="nav-arrow r" aria-label="Next"><i class="bi bi-chevron-right"></i></button>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('digitalization.committee') }}" class="btn btn-outline-gold">All  Founder Member <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </section>


    {{-- ===== PROGRAMME GALLERY ===== --}}
    <section id="gallery" class="alt gallery-section">
        <div class="container">

            <div class="mb-4">
                <h2 class="sec-title mb-1">Programme Gallery</h2>
                <div class="rule"></div>
                <p class="sec-sub mb-0">
                    The best moments from the cultural programs held during seminars,
                    workshops, and training sessions.
                </p>
            </div>

            {{-- Category Filters --}}
            <div class="gallery-filters mb-4">

                <button
                    type="button"
                    class="filter-btn active"
                    data-filter="all"
                >
                    All Programmes
                </button>

                @foreach($galleryCategories as $category)

                    <button
                        type="button"
                        class="filter-btn"
                        data-filter="{{ $category->slug }}"
                    >
                        {{ $category->name }}
                    </button>

                @endforeach

            </div>

            {{-- Gallery Grid --}}
            <div class="row g-4" id="galleryGrid">

                @forelse($galleryPhotos as $photo)

                    <div
                        class="col-lg-4 col-md-6 gallery-item"
                        data-category="{{ $photo['cat'] }}"
                    >

                        <figure
                            class="gallery-card"
                            tabindex="0"
                            role="button"
                            aria-label="View {{ $photo['title'] }}"
                            data-images="{{ json_encode($photo['images'], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) }}"
                            data-title="{{ $photo['title'] }}"
                            data-category-label="{{ $photo['label'] }}"
                        >

                            {{-- Cover Image --}}
                            <img
                                src="{{ $photo['images'][0] }}"
                                alt="{{ $photo['title'] }}"
                                loading="lazy"
                            >

                            <figcaption>

                                <span class="g-cat">
                                    {{ $photo['label'] }}
                                </span>

                                <h5>{{ $photo['title'] }}</h5>

                                @if($photo['date'])
                                    <p>
                                        <i class="bi bi-calendar3 me-1"></i>
                                        {{ $photo['date'] }}
                                    </p>
                                @endif

                            </figcaption>

                            <span class="g-zoom">
                                <i class="bi bi-images me-1"></i>
                                {{ count($photo['images']) }}
                                {{ count($photo['images']) === 1 ? 'Photo' : 'Photos' }}
                            </span>

                        </figure>

                    </div>

                @empty

                    <div class="col-12">
                        <div class="text-center py-5">
                            <i class="bi bi-images display-4 text-muted"></i>

                            <h5 class="mt-3">
                                No Gallery Photos Available
                            </h5>

                            <p class="text-muted mb-0">
                                Gallery photos will appear here when published.
                            </p>
                        </div>
                    </div>

                @endforelse

            </div>

            {{-- View Full Gallery --}}
            <div class="text-center mt-5">
                <a href="{{ route('gallery') }}" class="btn btn-outline-gold px-4">
                    View Full Gallery
                    <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

        </div>

        {{-- Gallery Lightbox Modal --}}
        <div
            class="modal fade"
            id="galleryModal"
            tabindex="-1"
            aria-labelledby="galleryModalTitle"
            aria-hidden="true"
        >
            <div class="modal-dialog modal-lg modal-dialog-centered">

                <div class="modal-content bg-dark border-0 overflow-hidden position-relative">

                    <button
                        type="button"
                        class="btn-close btn-close-white position-absolute top-0 end-0 m-3 z-3"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                    ></button>

                    <button
                        id="prevImg"
                        class="lightbox-nav left"
                        type="button"
                        aria-label="Previous image"
                    >
                        <i class="bi bi-chevron-left"></i>
                    </button>

                    <img
                        id="galleryModalImg"
                        src=""
                        class="w-100"
                        style="max-height:75vh; object-fit:cover;"
                        alt="Gallery preview"
                    >

                    <button
                        id="nextImg"
                        class="lightbox-nav right"
                        type="button"
                        aria-label="Next image"
                    >
                        <i class="bi bi-chevron-right"></i>
                    </button>

                    <div class="p-3 text-white d-flex justify-content-between align-items-center gap-3">

                        <div>
                            <h6 id="galleryModalTitle" class="mb-0"></h6>

                            <small
                                id="galleryModalCounter"
                                class="text-white-50"
                            >
                                1 / 1
                            </small>
                        </div>

                        <span
                            id="galleryModalCat"
                            class="badge bg-warning text-dark"
                        ></span>

                    </div>

                </div>
            </div>
        </div>

    </section>

    <!-- ===== DIGITALIZATION COMMITTEE ===== -->
    <section id="digital" class="sec-flush-top">
        <div class="container">
            <h2 class="sec-title mt-4">Digitalization committee</h2>
            <p class="sec-sub">The special committee moving the Association’s records and services online.</p>
            <div class="rule"></div>

            <div class="slider" id="sDigital">
                <button class="nav-arrow l" aria-label="Previous"><i class="bi bi-chevron-left"></i></button>
                <div class="track"></div>
                <button class="nav-arrow r" aria-label="Next"><i class="bi bi-chevron-right"></i></button>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('digitalization.committee') }}" class="btn btn-outline-gold">All Member <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>
    </section>

@endsection
