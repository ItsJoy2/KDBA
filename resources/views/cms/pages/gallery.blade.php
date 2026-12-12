
@extends('cms.main')

@section('title', 'Gallery | Khagrachari District Bar Association')
@section('view', 'gallery')

@section('content')

{{-- PAGE HEADER --}}
<header class="page-head">
    <div class="container">

        {{-- Breadcrumb --}}
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}">Home</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">
                    Gallery
                </li>
            </ol>
        </nav>

        <h1>Programme Gallery</h1>

        <p>
            Explore memorable moments from seminars, workshops, training sessions,
            and cultural programmes organised by Khagrachari District Bar Association.
        </p>

        {{-- Gallery Statistics --}}
        {{-- <div class="d-flex flex-wrap gap-4 mt-4">

            <div>
                <strong class="d-block fs-4">
                    {{ number_format($totalPhotos) }}
                </strong>
                <span class="small text-muted">Photos</span>
            </div>

            <div>
                <strong class="d-block fs-4">
                    {{ number_format($photos->total()) }}
                </strong>
                <span class="small text-muted">Programmes</span>
            </div>

            <div>
                <strong class="d-block fs-4">
                    {{ number_format($categories->count()) }}
                </strong>
                <span class="small text-muted">Categories</span>
            </div>

        </div> --}}

    </div>
</header>
{{-- GALLERY --}}
<section id="gallery-page" class="gallery-section">
    <div class="container">

        {{-- CATEGORY FILTERS --}}
        <div class="gallery-filters justify-content-center mb-5">

            {{-- All Programmes --}}
            <a
                href="{{ route('gallery') }}"
                class="filter-btn {{ empty($selectedCategory) ? 'active' : '' }}"
            >
                All Programmes
            </a>

            {{-- First 6 Categories --}}
            @foreach($categories->take(6) as $category)

                <a
                    href="{{ route('gallery', ['category' => $category->slug]) }}"
                    class="filter-btn {{ $selectedCategory === $category->slug ? 'active' : '' }}"
                >
                    {{ $category->name }}
                </a>

            @endforeach

            {{-- More Categories --}}
            @if($categories->count() > 6)

                <div class="dropdown d-inline-block">

                    <button
                        type="button"
                        class="filter-btn dropdown-toggle {{ $categories->skip(6)->contains('slug', $selectedCategory) ? 'active' : '' }}"
                        id="moreCategoriesDropdown"
                        data-bs-toggle="dropdown"
                        aria-expanded="false"
                    >
                        More
                        <i class="bi bi-chevron-down ms-1"></i>
                    </button>

                    <ul
                        class="dropdown-menu"
                        aria-labelledby="moreCategoriesDropdown"
                    >

                        @foreach($categories->skip(6) as $category)

                            <li>
                                <a
                                    href="{{ route('gallery', ['category' => $category->slug]) }}"
                                    class="dropdown-item {{ $selectedCategory === $category->slug ? 'active' : '' }}"
                                >
                                    {{ $category->name }}
                                </a>
                            </li>

                        @endforeach

                    </ul>

                </div>

            @endif

        </div>

        {{-- ACTIVE FILTER INFORMATION --}}
        @if($selectedCategory)

            @php
                $activeCategory = $categories->firstWhere('slug', $selectedCategory);
            @endphp

            @if($activeCategory)

                <div class="text-center mb-4">
                    <span class="text-muted">
                        Showing programmes in:
                    </span>

                    <strong>{{ $activeCategory->name }}</strong>

                    <a
                        href="{{ route('gallery') }}"
                        class="ms-2 text-decoration-none"
                        aria-label="Clear category filter"
                    >
                        <i class="bi bi-x-circle"></i>
                        Clear Filter
                    </a>
                </div>

            @endif

        @endif

        {{-- GALLERY GRID --}}
        <div class="row g-4" id="galleryGrid">

            @forelse($photos as $photo)

                @if(!empty($photo['images']))

                    <div class="col-lg-4 col-md-6 gallery-item">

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

                            {{-- Photo Count --}}
                            <span class="g-zoom">
                                <i class="bi bi-images me-1"></i>

                                {{ count($photo['images']) }}

                                {{ count($photo['images']) === 1 ? 'Photo' : 'Photos' }}
                            </span>

                        </figure>

                    </div>

                @endif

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

                        @if($selectedCategory)
                            <a
                                href="{{ route('gallery') }}"
                                class="btn btn-outline-primary mt-3"
                            >
                                View All Programmes
                            </a>
                        @endif

                    </div>

                </div>

            @endforelse

        </div>

        {{-- PAGINATION --}}
        @if($photos->hasPages())
            <div class="mt-5 d-flex justify-content-center">
                {{ $photos->links('cms.components.pagination') }}
            </div>
        @endif

    </div>
</section>

{{-- LIGHTBOX MODAL --}}
<div
    class="modal fade"
    id="galleryModal"
    tabindex="-1"
    aria-labelledby="galleryModalTitle"
    aria-hidden="true"
>
    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content bg-dark border-0 overflow-hidden position-relative">

            {{-- Close Button --}}
            <button
                type="button"
                class="btn-close btn-close-white position-absolute top-0 end-0 m-3 z-3"
                data-bs-dismiss="modal"
                aria-label="Close"
            ></button>

            {{-- Previous Image --}}
            <button
                id="prevImg"
                class="lightbox-nav left"
                type="button"
                aria-label="Previous image"
            >
                <i class="bi bi-chevron-left"></i>
            </button>

            {{-- Preview Image --}}
            <img
                id="galleryModalImg"
                src=""
                class="w-100"
                style="max-height:75vh; object-fit:cover;"
                alt="Gallery preview"
            >

            {{-- Next Image --}}
            <button
                id="nextImg"
                class="lightbox-nav right"
                type="button"
                aria-label="Next image"
            >
                <i class="bi bi-chevron-right"></i>
            </button>

            {{-- Image Information --}}
            <div class="p-3 text-white d-flex justify-content-between align-items-center gap-3">

                <div>

                    <h6
                        id="galleryModalTitle"
                        class="mb-0"
                    ></h6>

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

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | Gallery Elements
    |--------------------------------------------------------------------------
    */

    const galleryGrid = document.getElementById('galleryGrid');

    const modalElement = document.getElementById('galleryModal');

    if (!galleryGrid || !modalElement) {
        return;
    }

    const galleryCards = galleryGrid.querySelectorAll('.gallery-card');

    const modalImage = document.getElementById('galleryModalImg');
    const modalTitle = document.getElementById('galleryModalTitle');
    const modalCounter = document.getElementById('galleryModalCounter');
    const modalCategory = document.getElementById('galleryModalCat');

    const prevButton = document.getElementById('prevImg');
    const nextButton = document.getElementById('nextImg');

    /*
    |--------------------------------------------------------------------------
    | Bootstrap Modal
    |--------------------------------------------------------------------------
    */

    const galleryModal = window.bootstrap
        ? new bootstrap.Modal(modalElement)
        : null;

    if (!galleryModal) {
        return;
    }

    /*
    |--------------------------------------------------------------------------
    | Lightbox State
    |--------------------------------------------------------------------------
    */

    let currentImages = [];
    let currentImageIndex = 0;

    /*
    |--------------------------------------------------------------------------
    | Open Gallery
    |--------------------------------------------------------------------------
    */

    function openGallery(card) {

        try {

            currentImages = JSON.parse(
                card.dataset.images || '[]'
            );

        } catch (error) {

            console.error('Invalid gallery image data:', error);

            currentImages = [];

        }

        if (!Array.isArray(currentImages) || currentImages.length === 0) {
            return;
        }

        currentImageIndex = 0;

        modalTitle.textContent = card.dataset.title || '';

        modalCategory.textContent =
            card.dataset.categoryLabel || '';

        showImage();

        galleryModal.show();

    }

    /*
    |--------------------------------------------------------------------------
    | Display Current Image
    |--------------------------------------------------------------------------
    */

    function showImage() {

        if (!currentImages.length) {
            return;
        }

        modalImage.src = currentImages[currentImageIndex];

        modalCounter.textContent =
            (currentImageIndex + 1) + ' / ' + currentImages.length;

        const hasMultipleImages = currentImages.length > 1;

        prevButton.classList.toggle(
            'd-none',
            !hasMultipleImages
        );

        nextButton.classList.toggle(
            'd-none',
            !hasMultipleImages
        );

    }

    /*
    |--------------------------------------------------------------------------
    | Previous Image
    |--------------------------------------------------------------------------
    */

    prevButton.addEventListener('click', function () {

        if (!currentImages.length) {
            return;
        }

        currentImageIndex =
            (currentImageIndex - 1 + currentImages.length) %
            currentImages.length;

        showImage();

    });

    /*
    |--------------------------------------------------------------------------
    | Next Image
    |--------------------------------------------------------------------------
    */

    nextButton.addEventListener('click', function () {

        if (!currentImages.length) {
            return;
        }

        currentImageIndex =
            (currentImageIndex + 1) % currentImages.length;

        showImage();

    });

    /*
    |--------------------------------------------------------------------------
    | Gallery Card Click
    |--------------------------------------------------------------------------
    */

    galleryCards.forEach(function (card) {

        card.addEventListener('click', function () {
            openGallery(card);
        });

        /*
        |--------------------------------------------------------------------------
        | Keyboard Accessibility
        |--------------------------------------------------------------------------
        */

        card.addEventListener('keydown', function (event) {

            if (event.key === 'Enter' || event.key === ' ') {

                event.preventDefault();

                openGallery(card);

            }

        });

    });

    /*
    |--------------------------------------------------------------------------
    | Lightbox Keyboard Navigation
    |--------------------------------------------------------------------------
    */

    modalElement.addEventListener('keydown', function (event) {

        if (!currentImages.length) {
            return;
        }

        if (event.key === 'ArrowLeft') {

            event.preventDefault();

            currentImageIndex =
                (currentImageIndex - 1 + currentImages.length) %
                currentImages.length;

            showImage();

        }

        if (event.key === 'ArrowRight') {

            event.preventDefault();

            currentImageIndex =
                (currentImageIndex + 1) % currentImages.length;

            showImage();

        }

    });

    /*
    |--------------------------------------------------------------------------
    | Reset Lightbox When Closed
    |--------------------------------------------------------------------------
    */

    modalElement.addEventListener('hidden.bs.modal', function () {

        modalImage.src = '';

        currentImages = [];

        currentImageIndex = 0;

    });

});
</script>
@endpush
