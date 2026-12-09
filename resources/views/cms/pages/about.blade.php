
@extends('cms.main')

@section('title', ($sections->get('page-header')?->title ?? 'About the Association') . ' | Khagrachari District Bar Association')

@section('view', 'about')

@section('content')

@php
    $header = $sections->get('page-header');
    $history = $sections->get('history');
    $committeeHeading = $sections->get('committee-heading');

    $missionItems = $missionVision?->mission
        ? preg_split('/\R+/', trim($missionVision->mission))
        : [];

    $visionItems = $missionVision?->vision
        ? preg_split('/\R+/', trim($missionVision->vision))
        : [];

    $historyParagraphs = $history?->content
        ? preg_split('/\R{2,}/', trim($history->content))
        : [];
@endphp

{{-- PAGE HEADER --}}
<header class="page-head">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}">Home</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">
                    About
                </li>
            </ol>
        </nav>

        <h1>{{ $header?->title ?? 'About the Association' }}</h1>

        @if($header?->subtitle)
            <p>{{ $header->subtitle }}</p>
        @endif
    </div>
</header>


{{-- HISTORY --}}
@if($history)
<section id="history">
    <div class="container">
        <div class="row g-5">

            <div class="col-lg-7">
                <h2 class="sec-title">
                    {{ $history->title }}
                </h2>

                <div class="rule"></div>

                @if($history->short_description)
                    <p class="lead serif">
                        {{ $history->short_description }}
                    </p>
                @endif

                @foreach($historyParagraphs as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>

            <div class="col-lg-5">

                @if($coreValues->isNotEmpty())
                    <div class="about-card">
                        <h3>Core values</h3>

                        @foreach($coreValues as $value)
                            <div class="pillar">
                                <i class="{{ $value->content ?: 'bi bi-check-circle' }}"></i>

                                <div>
                                    <h5>{{ $value->title }}</h5>

                                    @if($value->short_description)
                                        <p>{{ $value->short_description }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif

                @if($history->cover_image)
                    <img src="{{ Storage::disk('public')->url($history->cover_image) }}"
                         alt="{{ $history->title }}"
                         class="img-fluid rounded mt-3">
                @elseif($history->image)
                    <img src="{{ Storage::disk('public')->url($history->image) }}"
                         alt="{{ $history->title }}"
                         class="img-fluid rounded mt-3">
                @endif

            </div>
        </div>
    </div>
</section>
@endif


{{-- MISSION & VISION --}}
@if($missionVision)
<section class="alt sec-tight">
    <div class="container">
        <div class="row g-4">

            @if(count($missionItems))
                <div class="col-md-6">
                    <div class="vm">
                        <div class="ic">
                            <i class="bi bi-bullseye"></i>
                        </div>

                        <h3>Our mission</h3>

                        <ul>
                            @foreach($missionItems as $item)
                                @if(trim($item) !== '')
                                    <li>{{ trim($item) }}</li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            @if(count($visionItems))
                <div class="col-md-6">
                    <div class="vm">
                        <div class="ic">
                            <i class="bi bi-eye"></i>
                        </div>

                        <h3>Our vision</h3>

                        <ul>
                            @foreach($visionItems as $item)
                                @if(trim($item) !== '')
                                    <li>{{ trim($item) }}</li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

        </div>
    </div>
</section>
@endif


{{-- KEY STATISTICS --}}
@if($statistics->isNotEmpty())
<div class="band">
    <div class="container">
        <div class="row g-4 text-center text-md-start">

            @foreach($statistics as $statistic)
                <div class="col-6 col-md-3">
                    <div class="stat">
                        <b>{{ $statistic->short_description }}</b>
                        <span>{{ $statistic->title }}</span>
                    </div>
                </div>
            @endforeach

        </div>
    </div>
</div>
@endif


{{-- PRESENT EXECUTIVE COMMITTEE --}}
<section id="committee">
    <div class="container">

        {{-- Section Heading --}}
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

            <h2 class="sec-title mb-0">
                {{ $sections->get('committee-heading')?->title ?? 'Present Executive Committee' }}
            </h2>

            @if ($currentCommitteeTerm)
                <span class="badge-present">
                    {{ $currentCommitteeTerm->term_label }}
                </span>
            @endif

        </div>

        <div class="rule"></div>

        {{-- Committee Members --}}
        <div class="row g-4" id="memberGrid" aria-live="polite">

            @forelse ($currentCommitteeGroups as $group)

                @foreach ($group->members as $member)

                    @php
                        $user = $member->user;
                        $designation = $member->designation;

                        $defaultAvatar = asset(
                            'assets/images/member/default-avatar.jpg'
                        );

                        $photo = $user->photo;

                        if (blank($photo)) {
                            $photoUrl = $defaultAvatar;
                        } elseif (
                            str_starts_with($photo, 'http://') ||
                            str_starts_with($photo, 'https://')
                        ) {
                            $photoUrl = $photo;
                        } elseif (str_starts_with($photo, 'assets/')) {
                            $photoUrl = asset($photo);
                        } elseif (str_starts_with($photo, 'storage/')) {
                            $photoUrl = asset($photo);
                        } else {
                            $photoUrl = asset(
                                'storage/' . ltrim($photo, '/')
                            );
                        }

                        $memberName = filled($user->full_name)
                            ? $user->full_name
                            : 'Committee Member';
                    @endphp

                    <div class="col-sm-6 col-lg-4 col-xl-3">

                        <div class="member">

                            <img
                                src="{{ $photoUrl }}"
                                alt="{{ $memberName }}"
                                loading="lazy"
                                onerror="this.onerror=null;this.src='{{ $defaultAvatar }}'"
                            >

                            <h5>{{ $memberName }}</h5>

                            <p>{{ $designation->name }}</p>

                        </div>

                    </div>

                @endforeach

            @empty

                <div class="col-12">
                    <p class="empty-state">
                        No current executive committee members have been published yet.
                    </p>
                </div>

            @endforelse

        </div>

    </div>
</section>


@endsection
