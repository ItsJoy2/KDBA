
@extends('cms.main')

@section('title', 'Official Notice Board | Khagrachari District Bar Association')
@section('view', 'notices')

@section('content')

@php
    $totalNotices = $notices->total();
    $firstNotice = $notices->firstItem() ?? 0;
    $lastNotice = $notices->lastItem() ?? 0;
@endphp

<!-- ===== PAGE HEADER ===== -->
<header class="page-head">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}">Home</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">
                    Notices
                </li>
            </ol>
        </nav>

        <h1>Official Notice Board</h1>

        <p>
            Browse all official announcements, circulars, AGM schedules, and legal notices
        </p>
    </div>
</header>

<!-- ===== SEARCH BAR ===== -->
<div class="filter-bar">
    <div class="container d-flex flex-wrap align-items-center justify-content-between gap-2">

        <form
            action="{{ route('notices') }}"
            method="GET"
            class="input-group search search-wrap"
            role="search"
        >
            <span class="input-group-text">
                <i class="bi bi-search"></i>
            </span>

            <input
                type="search"
                name="search"
                class="form-control"
                placeholder="Search notices by keyword"
                aria-label="Search notices"
                value="{{ $search ?? '' }}"
            >

            @if (!empty($search))
                <a
                    href="{{ route('notices') }}"
                    class="btn btn-outline-secondary"
                    aria-label="Clear search"
                    title="Clear search"
                >
                    <i class="bi bi-x-lg"></i>
                </a>
            @endif

            <button type="submit" class="btn btn-outline-secondary">
                Search
            </button>
        </form>

        <span class="text-muted small" aria-live="polite">
            @if (!empty($search))
                Found {{ $totalNotices }}
                {{ \Illuminate\Support\Str::plural('notice', $totalNotices) }}
                for "{{ $search }}"
            @else
                Showing {{ $firstNotice }}–{{ $lastNotice }}
                of {{ $totalNotices }} notices
            @endif
        </span>

    </div>
</div>

<!-- ===== NOTICE LIST + PAGINATION ===== -->
<section>
    <div class="container">
        <div class="row">
            <div class="col-xl-10 mx-auto">

                @if ($notices->count())

                    <div class="row g-0">

                        @foreach ($notices as $notice)

                            @php
                                $noticeDate = $notice->published_at ?? $notice->created_at;

                                $pdfPath = $notice->attachment_path;

                                $pdfUrl = filled($pdfPath)
                                    ? \Illuminate\Support\Facades\Storage::disk('public')->url($pdfPath)
                                    : null;
                            @endphp

                            <div class="col-12 col-lg-6 px-1">
                                <div class="notice">

                                    <!-- NOTICE DATE -->
                                    <div class="date">
                                        <b>
                                            {{ $noticeDate
                                                ? \Carbon\Carbon::parse($noticeDate)->format('d')
                                                : '--' }}
                                        </b>

                                        <span>
                                            {{ $noticeDate
                                                ? \Carbon\Carbon::parse($noticeDate)->format('M Y')
                                                : '' }}
                                        </span>
                                    </div>

                                    <!-- NOTICE TITLE + PDF -->
                                    @if ($pdfUrl)

                                        <a
                                            class="t"
                                            href="{{ $pdfUrl }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            title="View {{ $notice->title }}"
                                        >
                                            {{ $notice->title }}
                                        </a>

                                        <a
                                            class="pdf-btn"
                                            href="{{ $pdfUrl }}"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            aria-label="Open PDF: {{ $notice->title }}"
                                            title="View PDF"
                                        >
                                            <i class="bi bi-file-earmark-pdf-fill"></i>
                                        </a>

                                    @else

                                        <span class="t">
                                            {{ $notice->title }}
                                        </span>

                                        <span
                                            class="pdf-btn"
                                            aria-label="PDF not available"
                                            title="PDF not available"
                                        >
                                            <i class="bi bi-file-earmark-pdf"></i>
                                        </span>

                                    @endif

                                </div>
                            </div>

                        @endforeach

                    </div>

                    <!-- ===== GLOBAL PAGINATION ===== -->
                    @if ($notices->hasPages())
                        <div class="mt-4">
                            {{ $notices->links('cms.components.pagination') }}
                        </div>
                    @endif

                @else

                    <!-- ===== EMPTY STATE ===== -->
                    <div class="empty text-center py-5">
                        <i class="bi bi-search"></i>

                        @if (!empty($search))
                            <p class="mt-2">
                                No notices found for "{{ $search }}".
                            </p>

                            <a
                                href="{{ route('notices') }}"
                                class="btn btn-outline-gold"
                            >
                                Clear search
                            </a>
                        @else
                            <p class="mt-2">
                                No notices found.
                            </p>
                        @endif
                    </div>

                @endif

            </div>
        </div>
    </div>
</section>

@endsection
