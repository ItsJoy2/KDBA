@extends('cms.main')

@section('title', 'Gallery | Khagrachari District Bar Association')
@section('view', 'gallery')

@section('content')

@php
    $photos = [
        ['images' => ['https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=1200&auto=format&fit=crop','https://images.unsplash.com/photo-1475721027785-f74eccf877e2?q=80&w=1200&auto=format&fit=crop','https://images.unsplash.com/photo-1505373877841-8d25f7d46678?q=80&w=1200&auto=format&fit=crop'], 'cat' => 'seminar', 'label' => 'Seminar', 'title' => 'Annual Legal Seminar 2026', 'date' => '12 Jan 2026 • Khagrachari'],
        ['images' => ['https://images.unsplash.com/photo-1552664730-d307ca884978?q=80&w=1200&auto=format&fit=crop','https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=1200&auto=format&fit=crop','https://images.unsplash.com/photo-1521737604893-d14cc237f11d?q=80&w=1200&auto=format&fit=crop'], 'cat' => 'training', 'label' => 'Training', 'title' => 'Advocacy Training Workshop', 'date' => '28 Dec 2025 • Bar Bhaban'],
        ['images' => ['https://images.unsplash.com/photo-1511632765486-a01980e01a18?q=80&w=1200&auto=format&fit=crop','https://images.unsplash.com/photo-1529156069898-49953e39b3ac?q=80&w=1200&auto=format&fit=crop','https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=1200&auto=format&fit=crop'], 'cat' => 'cultural', 'label' => 'Cultural', 'title' => 'Bar Annual Cultural Night', 'date' => '15 Dec 2025 • Khagrachari'],
        ['images' => ['https://images.unsplash.com/photo-1589829545856-d10d557cf95f?q=80&w=1200&auto=format&fit=crop','https://images.unsplash.com/photo-1450101499163-c8848c66ca85?q=80&w=1200&auto=format&fit=crop','https://images.unsplash.com/photo-1521791136064-7986c2920216?q=80&w=1200&auto=format&fit=crop'], 'cat' => 'legal-aid', 'label' => 'Legal Aid', 'title' => 'Free Legal Aid Camp', 'date' => '02 Dec 2025 • Dighinala'],
        ['images' => ['https://images.unsplash.com/photo-1475721027785-f74eccf877e2?q=80&w=1200&auto=format&fit=crop','https://images.unsplash.com/photo-1515187029135-18ee286d815b?q=80&w=1200&auto=format&fit=crop','https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=1200&auto=format&fit=crop'], 'cat' => 'seminar', 'label' => 'Seminar', 'title' => 'National Lawyers Conference', 'date' => '20 Nov 2025 • Dhaka'],
        ['images' => ['https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=1200&auto=format&fit=crop','https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=1200&auto=format&fit=crop','https://images.unsplash.com/photo-1552664730-d307ca884978?q=80&w=1200&auto=format&fit=crop'], 'cat' => 'training', 'label' => 'Training', 'title' => 'Young Lawyers Orientation', 'date' => '08 Nov 2025 • Bar Bhaban'],
        ['images' => ['https://images.unsplash.com/photo-1505373877841-8d25f7d46678?q=80&w=1200&auto=format&fit=crop','https://images.unsplash.com/photo-1540575467063-178a50c2df87?q=80&w=1200&auto=format&fit=crop','https://images.unsplash.com/photo-1515187029135-18ee286d815b?q=80&w=1200&auto=format&fit=crop'], 'cat' => 'court', 'label' => 'Court Events', 'title' => 'District Court Bar Day', 'date' => '25 Oct 2025 • Khagrachari'],
        ['images' => ['https://images.unsplash.com/photo-1521737604893-d14cc237f11d?q=80&w=1200&auto=format&fit=crop','https://images.unsplash.com/photo-1552664730-d307ca884978?q=80&w=1200&auto=format&fit=crop','https://images.unsplash.com/photo-1524178232363-1fb2b075b655?q=80&w=1200&auto=format&fit=crop'], 'cat' => 'training', 'label' => 'Training', 'title' => 'Team Building Workshop', 'date' => '18 Oct 2025 • Bar Bhaban'],
        ['images' => ['https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?q=80&w=1200&auto=format&fit=crop','https://images.unsplash.com/photo-1475721027785-f74eccf877e2?q=80&w=1200&auto=format&fit=crop','https://images.unsplash.com/photo-1515187029135-18ee286d815b?q=80&w=1200&auto=format&fit=crop'], 'cat' => 'seminar', 'label' => 'Seminar', 'title' => 'Human Rights Seminar', 'date' => '05 Oct 2025 • Khagrachari'],
        ['images' => ['https://images.unsplash.com/photo-1529156069898-49953e39b3ac?q=80&w=1200&auto=format&fit=crop','https://images.unsplash.com/photo-1511632765486-a01980e01a18?q=80&w=1200&auto=format&fit=crop','https://images.unsplash.com/photo-1492684223066-81342ee5ff30?q=80&w=1200&auto=format&fit=crop'], 'cat' => 'cultural', 'label' => 'Cultural', 'title' => 'Members Family Day', 'date' => '22 Sep 2025 • Khagrachari'],
        ['images' => ['https://images.unsplash.com/photo-1515187029135-18ee286d815b?q=80&w=1200&auto=format&fit=crop','https://images.unsplash.com/photo-1505373877841-8d25f7d46678?q=80&w=1200&auto=format&fit=crop','https://images.unsplash.com/photo-1475721027785-f74eccf877e2?q=80&w=1200&auto=format&fit=crop'], 'cat' => 'court', 'label' => 'Court Events', 'title' => 'New Members Welcome', 'date' => '10 Sep 2025 • District Court'],
        ['images' => ['https://images.unsplash.com/photo-1560250097-0b93528c311a?q=80&w=1200&auto=format&fit=crop','https://images.unsplash.com/photo-1589829545856-d10d557cf95f?q=80&w=1200&auto=format&fit=crop','https://images.unsplash.com/photo-1450101499163-c8848c66ca85?q=80&w=1200&auto=format&fit=crop'], 'cat' => 'legal-aid', 'label' => 'Legal Aid', 'title' => 'Legal Awareness Programme', 'date' => '01 Sep 2025 • Panchari'],
    ];
@endphp

<!-- ===== PAGE HERO ===== -->
<section class="page-hero">
    <div class="container">
        <nav class="hero-crumb"><a href="{{ route('home') }}">Home</a> <i class="bi bi-chevron-right"></i> Gallery</nav>
        <h1>Programme Gallery</h1>
        <p>Seminar, workshop, training ar cultural programme er sera muhurto gulo ek jaygay.</p>
        <div class="hero-stats">
            <div><strong>{{ count($photos) }}</strong><span>Photos</span></div>
            <div><strong>{{ count($photos) }}</strong><span>Programmes</span></div>
            <div><strong>{{ count(array_unique(array_column($photos, 'cat'))) }}</strong><span>Categories</span></div>
        </div>
    </div>
</section>

<!-- ===== GALLERY ===== -->
<section id="gallery-page" class="gallery-section">
    <div class="container">

        <!-- Filter -->
        <div class="gallery-filters justify-content-center mb-5">
            <button class="filter-btn active" data-filter="all">All Programmes</button>
            <button class="filter-btn" data-filter="seminar">Seminar</button>
            <button class="filter-btn" data-filter="training">Training</button>
            <button class="filter-btn" data-filter="cultural">Cultural</button>
            <button class="filter-btn" data-filter="legal-aid">Legal Aid</button>
            <button class="filter-btn" data-filter="court">Court Events</button>
        </div>

        <div class="row g-4" id="galleryGrid">
            @foreach($photos as $index => $photo)
            <div class="col-lg-4 col-md-6 gallery-item {{ $index >= 9 ? 'extra-gallery d-none' : '' }}" data-category="{{ $photo['cat'] }}">
                <figure class="gallery-card" tabindex="0" data-images='{{ json_encode($photo['images']) }}'>
                    <img src="{{ $photo['images'][0] }}" alt="{{ $photo['title'] }}" loading="lazy">
                    <figcaption>
                        <span class="g-cat">{{ $photo['label'] }}</span>
                        <h5>{{ $photo['title'] }}</h5>
                        <p><i class="bi bi-calendar3 me-1"></i> {{ $photo['date'] }}</p>
                    </figcaption>
                    <span class="g-zoom"><i class="bi bi-images me-1"></i>3 Photos</span>
                </figure>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-5">
            <button id="loadMoreBtn" class="btn btn-gold px-4">Load More Photos <i class="bi bi-arrow-down ms-1"></i></button>
            <p id="noResult" class="text-muted mt-3 d-none">Ei category te kono photo pawa jayni.</p>
        </div>

    </div>
</section>

<!-- Lightbox Modal -->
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

@endsection