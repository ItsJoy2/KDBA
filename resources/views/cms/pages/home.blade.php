
@extends('cms.main')

@section('title', 'Home | Khagrachari District Bar Association')
@section('view', 'home')

@section('content')

    <!-- ===== HERO SLIDER ===== -->
    <header id="home" class="hero carousel slide carousel-fade" data-bs-ride="carousel" data-bs-interval="6000">
        <div class="carousel-indicators">
            <button data-bs-target="#home" data-bs-slide-to="0" class="active" aria-label="Slide 1"></button>
            <button data-bs-target="#home" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button data-bs-target="#home" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>

        <div class="carousel-inner">
            <div class="carousel-item s1 active">
                <div class="caption">
                    <div class="container">
                        <h1>Defending justice for every citizen</h1>
                        <p>The Khagrachari District Bar Association unites advocates committed to integrity, independence and public service.</p>
                        <a href="#history" class="btn btn-gold me-2">About the Association</a>
                        <a href="#notices" class="btn btn-line">Latest notices</a>
                    </div>
                </div>
            </div>

            <div class="carousel-item s2">
                <div class="caption">
                    <div class="container">
                        <h1>Learning, ethics and advocacy</h1>
                        <p>Seminars, workshops and training that keep our members sharp and our profession respected.</p>
                        <a href="{{ route('events.index') }}" class="btn btn-gold me-2">Upcoming events</a>
                        <a href="#articles" class="btn btn-line">Read articles</a>
                    </div>
                </div>
            </div>

            <div class="carousel-item s3">
                <div class="caption">
                    <div class="container">
                        <h1>A modern bar for a changing court</h1>
                        <p>Our digitalization committee is bringing records, notices and services online for members and the public.</p>
                        <a href="#digital" class="btn btn-gold me-2">Meet the team</a>
                        <a href="{{ route('contact') }}" class="btn btn-line">Contact us</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Animated emblem: transparent WebM, PNG (APNG) fallback --}}
        <div class="hero-emblem" aria-hidden="true">
            <video autoplay loop muted playsinline preload="auto" width="360" height="360">
                <source src="{{ asset('assets/images/khagrachari_bar_logo_v5.webm') }}" type="video/webm">
                <img src="{{ asset('assets/images/khagrachari_bar_logo_v4.png') }}" alt="" width="360" height="360">
            </video>
        </div>
    </header>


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

                    <a href="#leadership-messages" class="btn btn-gold mt-2">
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
                <div class="col-lg-6">
                    <article class="msg">
                        <div class="head">
                            <img src="{{ asset('assets/images/member/adv-abdul-malek-mintu.jpg') }}" class="photo" alt="Adv. Md. Abdul Malek Mintu, President">
                            <div>
                                <h3 class="h3">Adv. Md. Abdul Malek Mintu</h3>
                                <div class="role">President</div>
                            </div>
                        </div>
                        <blockquote>“Our bar stands on one promise: no one who seeks justice should be turned away. We will keep strengthening our members, our ethics and our service to the people of this district.”</blockquote>
                    </article>
                </div>

                <div class="col-lg-6">
                    <article class="msg">
                        <div class="head">
                            <img src="{{ asset('assets/images/member/adv-shaikh-md-jamal-hossain-siddiky.jpeg') }}" class="photo" alt="Adv. Shaikh Md. Jamal Hossain Siddiky, General Secretary">
                            <div>
                                <h3 class="h3">Adv. Shaikh Md. Jamal Hossain Siddiky</h3>
                                <div class="role">General Secretary</div>
                            </div>
                        </div>
                        <blockquote>“Transparency and teamwork drive everything we do. From training to digital services, our focus is to make the Association open, accountable and useful to every advocate.”</blockquote>
                    </article>
                </div>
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

            <div class="slider" id="sCommittee">
                <button class="nav-arrow l" type="button" aria-label="Previous">
                    <i class="bi bi-chevron-left"></i>
                </button>

                <div class="track">
                    @forelse($currentCommittee?->members ?? [] as $member)
                        @php
                            $memberName = $member->user->full_name
                                ?? $member->user->name
                                ?? 'Member';

                            $designationName = $member->designation->title
                                ?? $member->designation->name
                                ?? 'Executive Member';

                            $photo = $member->user->photo
                                ?? $member->user->profile_photo_path
                                ?? null;

                            $photoUrl = $photo
                                ? (str_starts_with($photo, 'http')
                                    ? $photo
                                    : asset('storage/' . ltrim($photo, '/')))
                                : asset('assets/images/member/default-avatar.jpg');
                        @endphp

                        <div class="person">
                            <img src="{{ $photoUrl }}"
                                alt="{{ $memberName }}"
                                loading="lazy"
                                onerror="this.onerror=null;this.src='{{ asset('assets/images/member/default-avatar.jpg') }}'">

                            <h5>{{ $memberName }}</h5>
                            <p>{{ $designationName }}</p>
                        </div>
                    @empty
                        <p class="text-center">Current committee information is not available.</p>
                    @endforelse
                </div>

                <button class="nav-arrow r" type="button" aria-label="Next">
                    <i class="bi bi-chevron-right"></i>
                </button>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('committee') }}" class="btn btn-outline-gold">
                    Committee archive <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </section>


    <!-- ===== LATEST ARTICLES ===== -->
    <section id="articles" class="alt">
        <div class="container">
            <h2 class="sec-title">Latest articles</h2>
            <div class="rule"></div>

            <div class="row g-4" id="articleList"></div>

            <div class="text-center mt-4">
                <a href="{{ route('articles') }}" class="btn btn-outline-gold">All articles <i class="bi bi-arrow-right ms-1"></i></a>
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

    <!-- ===== PROGRAMME GALLERY ===== -->
    <section id="gallery" class="alt gallery-section">
        <div class="container">
            <div class="mb-4">
                <h2 class="sec-title mb-1">Programme Gallery</h2>
                <div class="rule"></div>
                <p class="sec-sub mb-0">The best moments from the cultural programs held during seminars, workshops, and training sessions.</p>
            </div>

            <!-- Filter -->
            <div class="gallery-filters mb-4">
                <button class="filter-btn active" data-filter="all">All Programmes</button>
                <button class="filter-btn" data-filter="seminar">Seminar</button>
                <button class="filter-btn" data-filter="training">Training</button>
                <button class="filter-btn" data-filter="cultural">Cultural</button>
                <button class="filter-btn" data-filter="legal-aid">Legal Aid</button>
            </div>

            <div class="row g-4" id="galleryGrid">

                <!-- 1 : SEMINAR -->
                <div class="col-lg-4 col-md-6 gallery-item" data-category="seminar">
                    <figure class="gallery-card" tabindex="0"
                        data-images='["https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=1200&auto=format&fit=crop","https://images.unsplash.com/photo-1475721027785-f74eccf877e2?q=80&w=1200&auto=format&fit=crop","https://images.unsplash.com/photo-1505373877841-8d25f7d46678?q=80&w=1200&auto=format&fit=crop"]'>
                        <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=900&auto=format&fit=crop" alt="Annual Legal Seminar">
                        <figcaption>
                            <span class="g-cat">Seminar</span>
                            <h5>Annual Legal Seminar 2026</h5>
                            <p><i class="bi bi-calendar3 me-1"></i> 12 Jan 2026 • Khagrachari</p>
                        </figcaption>
                        <span class="g-zoom"><i class="bi bi-images me-1"></i>3 Photos</span>
                    </figure>
                </div>

                <!-- 2 : TRAINING -->
                <div class="col-lg-4 col-md-6 gallery-item" data-category="training">
                    <figure class="gallery-card" tabindex="0"
                        data-images='["https://images.unsplash.com/photo-1552664730-d307ca884978?q=80&w=1200&auto=format&fit=crop","https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=1200&auto=format&fit=crop","https://images.unsplash.com/photo-1521737604893-d14cc237f11d?q=80&w=1200&auto=format&fit=crop"]'>
                        <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?q=80&w=900&auto=format&fit=crop" alt="Advocacy Training Workshop">
                        <figcaption>
                            <span class="g-cat">Training</span>
                            <h5>Advocacy Training Workshop</h5>
                            <p><i class="bi bi-calendar3 me-1"></i> 28 Dec 2025 • Bar Bhaban</p>
                        </figcaption>
                        <span class="g-zoom"><i class="bi bi-images me-1"></i>3 Photos</span>
                    </figure>
                </div>

                <!-- 3 : CULTURAL -->
                <div class="col-lg-4 col-md-6 gallery-item" data-category="cultural">
                    <figure class="gallery-card" tabindex="0"
                        data-images='["https://images.unsplash.com/photo-1511632765486-a01980e01a18?q=80&w=1200&auto=format&fit=crop","https://images.unsplash.com/photo-1529156069898-49953e39b3ac?q=80&w=1200&auto=format&fit=crop","https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=1200&auto=format&fit=crop"]'>
                        <img src="https://images.unsplash.com/photo-1511632765486-a01980e01a18?q=80&w=900&auto=format&fit=crop" alt="Cultural Programme">
                        <figcaption>
                            <span class="g-cat">Cultural</span>
                            <h5>Bar Annual Cultural Night</h5>
                            <p><i class="bi bi-calendar3 me-1"></i> 15 Dec 2025 • Khagrachari</p>
                        </figcaption>
                        <span class="g-zoom"><i class="bi bi-images me-1"></i>3 Photos</span>
                    </figure>
                </div>

                <!-- 4 : LEGAL AID -->
                <div class="col-lg-4 col-md-6 gallery-item" data-category="legal-aid">
                    <figure class="gallery-card" tabindex="0"
                        data-images='["https://images.unsplash.com/photo-1589829545856-d10d557cf95f?q=80&w=1200&auto=format&fit=crop","https://images.unsplash.com/photo-1450101499163-c8848c66ca85?q=80&w=1200&auto=format&fit=crop","https://images.unsplash.com/photo-1521791136064-7986c2920216?q=80&w=1200&auto=format&fit=crop"]'>
                        <img src="https://images.unsplash.com/photo-1589829545856-d10d557cf95f?q=80&w=900&auto=format&fit=crop" alt="Legal Aid Camp">
                        <figcaption>
                            <span class="g-cat">Legal Aid</span>
                            <h5>Free Legal Aid Camp</h5>
                            <p><i class="bi bi-calendar3 me-1"></i> 02 Dec 2025 • Dighinala</p>
                        </figcaption>
                        <span class="g-zoom"><i class="bi bi-images me-1"></i>3 Photos</span>
                    </figure>
                </div>

                <!-- 5 : SEMINAR -->
                <div class="col-lg-4 col-md-6 gallery-item" data-category="seminar">
                    <figure class="gallery-card" tabindex="0"
                        data-images='["https://images.unsplash.com/photo-1475721027785-f74eccf877e2?q=80&w=1200&auto=format&fit=crop","https://images.unsplash.com/photo-1515187029135-18ee286d815b?q=80&w=1200&auto=format&fit=crop","https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=1200&auto=format&fit=crop"]'>
                        <img src="https://images.unsplash.com/photo-1475721027785-f74eccf877e2?q=80&w=900&auto=format&fit=crop" alt="National Conference">
                        <figcaption>
                            <span class="g-cat">Seminar</span>
                            <h5>National Lawyers Conference</h5>
                            <p><i class="bi bi-calendar3 me-1"></i> 20 Nov 2025 • Dhaka</p>
                        </figcaption>
                        <span class="g-zoom"><i class="bi bi-images me-1"></i>3 Photos</span>
                    </figure>
                </div>

                <!-- 6 : TRAINING -->
                <div class="col-lg-4 col-md-6 gallery-item" data-category="training">
                    <figure class="gallery-card" tabindex="0"
                        data-images='["https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=1200&auto=format&fit=crop","https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=1200&auto=format&fit=crop","https://images.unsplash.com/photo-1552664730-d307ca884978?q=80&w=1200&auto=format&fit=crop"]'>
                        <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=900&auto=format&fit=crop" alt="Young Lawyers Training">
                        <figcaption>
                            <span class="g-cat">Training</span>
                            <h5>Young Lawyers Orientation</h5>
                            <p><i class="bi bi-calendar3 me-1"></i> 08 Nov 2025 • Bar Bhaban</p>
                        </figcaption>
                        <span class="g-zoom"><i class="bi bi-images me-1"></i>3 Photos</span>
                    </figure>
                </div>

                <!-- 7 : TRAINING -->
                <div class="col-lg-4 col-md-6 gallery-item" data-category="training">
                    <figure class="gallery-card" tabindex="0"
                        data-images='["https://images.unsplash.com/photo-1521737604893-d14cc237f11d?q=80&w=1200&auto=format&fit=crop","https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=1200&auto=format&fit=crop","https://images.unsplash.com/photo-1552664730-d307ca884978?q=80&w=1200&auto=format&fit=crop"]'>
                        <img src="https://images.unsplash.com/photo-1521737604893-d14cc237f11d?q=80&w=900&auto=format&fit=crop" alt="Team Building Workshop">
                        <figcaption>
                            <span class="g-cat">Training</span>
                            <h5>Team Building Workshop</h5>
                            <p><i class="bi bi-calendar3 me-1"></i> 18 Oct 2025 • Bar Bhaban</p>
                        </figcaption>
                        <span class="g-zoom"><i class="bi bi-images me-1"></i>3 Photos</span>
                    </figure>
                </div>

                <!-- 8 : SEMINAR -->
                <div class="col-lg-4 col-md-6 gallery-item" data-category="seminar">
                    <figure class="gallery-card" tabindex="0"
                        data-images='["https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=1200&auto=format&fit=crop","https://images.unsplash.com/photo-1475721027785-f74eccf877e2?q=80&w=1200&auto=format&fit=crop","https://images.unsplash.com/photo-1515187029135-18ee286d815b?q=80&w=1200&auto=format&fit=crop"]'>
                        <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=900&auto=format&fit=crop" alt="Human Rights Seminar">
                        <figcaption>
                            <span class="g-cat">Seminar</span>
                            <h5>Human Rights Seminar</h5>
                            <p><i class="bi bi-calendar3 me-1"></i> 05 Oct 2025 • Khagrachari</p>
                        </figcaption>
                        <span class="g-zoom"><i class="bi bi-images me-1"></i>3 Photos</span>
                    </figure>
                </div>

                <!-- 9 : CULTURAL -->
                <div class="col-lg-4 col-md-6 gallery-item" data-category="cultural">
                    <figure class="gallery-card" tabindex="0"
                        data-images='["https://images.unsplash.com/photo-1529156069898-49953e39b3ac?q=80&w=1200&auto=format&fit=crop","https://images.unsplash.com/photo-1511632765486-a01980e01a18?q=80&w=1200&auto=format&fit=crop","https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=1200&auto=format&fit=crop"]'>
                        <img src="https://images.unsplash.com/photo-1529156069898-49953e39b3ac?q=80&w=900&auto=format&fit=crop" alt="Members Family Day">
                        <figcaption>
                            <span class="g-cat">Cultural</span>
                            <h5>Members Family Day</h5>
                            <p><i class="bi bi-calendar3 me-1"></i> 22 Sep 2025 • Khagrachari</p>
                        </figcaption>
                        <span class="g-zoom"><i class="bi bi-images me-1"></i>3 Photos</span>
                    </figure>
                </div>

            </div>

            <div class="text-center mt-5">
                <a href="{{ route('gallery') }}" class="btn btn-outline-gold px-4">View Full Gallery <i class="bi bi-arrow-right ms-1"></i></a>
            </div>
        </div>

        <!-- Gallery Lightbox Modal : ektai, section er vitore -->
        <div class="modal fade" id="galleryModal" tabindex="-1">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content bg-dark border-0 overflow-hidden position-relative">
                    <button class="btn-close btn-close-white position-absolute top-0 end-0 m-3 z-3" data-bs-dismiss="modal" aria-label="Close"></button>
                    <button id="prevImg" class="lightbox-nav left" type="button"><i class="bi bi-chevron-left"></i></button>
                    <img id="galleryModalImg" src="" class="w-100" style="max-height:75vh; object-fit:cover;" alt="Gallery preview">
                    <button id="nextImg" class="lightbox-nav right" type="button"><i class="bi bi-chevron-right"></i></button>
                    <div class="p-3 text-white d-flex justify-content-between align-items-center gap-3">
                        <div>
                            <h6 id="galleryModalTitle" class="mb-0"></h6>
                            <small id="galleryModalCounter" class="text-white-50">1 / 3</small>
                        </div>
                        <span id="galleryModalCat" class="badge bg-warning text-dark"></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== DIGITALIZATION COMMITTEE ===== -->
    <section id="digital" class="sec-flush-top">
        <div class="container">
            <h2 class="sec-title">Digitalization committee</h2>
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
@push('scripts')
    <script src="{{ asset('assets/js/committee-current.js') }}"></script>
@endpush