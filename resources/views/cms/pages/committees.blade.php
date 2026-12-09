
@extends('cms.main')

@section('title', 'Executive Committees Archive | Khagrachari District Bar Association')
@section('view', 'committee')

@section('content')

    @php
        $currentTermId = (int) ($currentTerm->id ?? 0);
        $selectedTermId = (int) ($selectedTerm->id ?? 0);

        $defaultAvatar = asset('assets/images/member/default-avatar.jpg');

        $allTerms = collect($archiveTerms ?? []);

        // Desktop: Latest 6 terms as tabs.
        $desktopTabTerms = $allTerms->take(6);

        // Mobile: Current term only as tab.
        $mobileTabTerms = $allTerms->filter(
            fn ($term) => (int) $term->id === $currentTermId
        );

        // Both dropdowns show all active terms.
        $desktopDropdownTerms = $allTerms;
        $mobileDropdownTerms = $allTerms;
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
                        Committee
                    </li>
                </ol>
            </nav>

            <h1>Executive Committees Archive</h1>

            <p>
                Honoring the leadership across years who guided our Bar Association
            </p>

        </div>
    </header>

    {{-- COMMITTEE TERM FILTER --}}
    <div class="filter-bar">
        <div class="container d-flex align-items-center gap-3 flex-wrap">

            {{-- DESKTOP: LATEST 6 TERMS --}}
            <div
                class="pills d-none d-md-flex"
                id="pills-desktop"
                role="group"
                aria-label="Select committee term"
            >

                @forelse ($desktopTabTerms as $term)

                    @php
                        $termId = (int) $term->id;

                        $isCurrentTerm = $termId === $currentTermId;
                        $isSelectedTerm = $termId === $selectedTermId;

                        $termUrl = $isCurrentTerm
                            ? route('committee')
                            : route('committee.term', ['term' => $termId]);
                    @endphp

                    <a
                        href="{{ $termUrl }}"
                        class="btn {{ $isSelectedTerm ? 'active' : '' }}"
                        @if ($isSelectedTerm)
                            aria-current="page"
                        @endif
                    >
                        {{ $term->term_label }}

                        @if ($isCurrentTerm)
                            <span class="ms-1">(Present)</span>
                        @endif
                    </a>

                @empty

                    <span class="text-muted">
                        No committee terms available
                    </span>

                @endforelse

            </div>

            {{-- MOBILE: CURRENT TERM ONLY --}}
            <div
                class="pills d-flex d-md-none"
                id="pills-mobile"
                role="group"
                aria-label="Current committee"
            >

                @forelse ($mobileTabTerms as $term)

                    <a
                        href="{{ route('committee') }}"
                        class="btn {{ (int) $term->id === $selectedTermId ? 'active' : '' }}"
                        @if ((int) $term->id === $selectedTermId)
                            aria-current="page"
                        @endif
                    >
                        {{ $term->term_label }}

                        <span class="ms-1">(Present)</span>
                    </a>

                @empty

                    <span class="text-muted">
                        No current committee
                    </span>

                @endforelse

            </div>

            {{-- DESKTOP: ALL TERMS DROPDOWN --}}
            <div class="dropdown term-dd d-none d-md-block">

                <button
                    class="btn dropdown-toggle"
                    type="button"
                    id="committeeDesktopDropdown"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                    aria-label="Select committee term"
                >
                    <i class="bi bi-calendar3 me-2"></i>

                    <span>
                        {{ $selectedTerm?->term_label ?? 'Select Term' }}
                    </span>
                </button>

                <ul
                    class="dropdown-menu dropdown-menu-end"
                    aria-labelledby="committeeDesktopDropdown"
                >

                    @forelse ($desktopDropdownTerms as $term)

                        @php
                            $termId = (int) $term->id;

                            $isCurrentTerm = $termId === $currentTermId;
                            $isSelectedTerm = $termId === $selectedTermId;

                            $termUrl = $isCurrentTerm
                                ? route('committee')
                                : route('committee.term', ['term' => $termId]);
                        @endphp

                        <li>
                            <a
                                href="{{ $termUrl }}"
                                class="dropdown-item {{ $isSelectedTerm ? 'active' : '' }}"
                                @if ($isSelectedTerm)
                                    aria-current="page"
                                @endif
                            >
                                {{ $term->term_label }}

                                @if ($isCurrentTerm)
                                    <span class="ms-1">(Present)</span>
                                @endif
                            </a>
                        </li>

                    @empty

                        <li>
                            <span class="dropdown-item-text text-muted">
                                No committee terms available
                            </span>
                        </li>

                    @endforelse

                </ul>

            </div>

            {{-- MOBILE: ALL TERMS DROPDOWN --}}
            <div class="dropdown term-dd d-block d-md-none">

                <button
                    class="btn dropdown-toggle"
                    type="button"
                    id="committeeMobileDropdown"
                    data-bs-toggle="dropdown"
                    aria-expanded="false"
                    aria-label="Select committee term"
                >
                    <i class="bi bi-calendar3 me-2"></i>

                    <span>
                        {{ $selectedTerm?->term_label ?? 'Select Term' }}
                    </span>
                </button>

                <ul
                    class="dropdown-menu dropdown-menu-end"
                    aria-labelledby="committeeMobileDropdown"
                >

                    @forelse ($mobileDropdownTerms as $term)

                        @php
                            $termId = (int) $term->id;

                            $isCurrentTerm = $termId === $currentTermId;
                            $isSelectedTerm = $termId === $selectedTermId;

                            $termUrl = $isCurrentTerm
                                ? route('committee')
                                : route('committee.term', ['term' => $termId]);
                        @endphp

                        <li>
                            <a
                                href="{{ $termUrl }}"
                                class="dropdown-item {{ $isSelectedTerm ? 'active' : '' }}"
                                @if ($isSelectedTerm)
                                    aria-current="page"
                                @endif
                            >
                                {{ $term->term_label }}

                                @if ($isCurrentTerm)
                                    <span class="ms-1">(Present)</span>
                                @endif
                            </a>
                        </li>

                    @empty

                        <li>
                            <span class="dropdown-item-text text-muted">
                                No committee terms available
                            </span>
                        </li>

                    @endforelse

                </ul>

            </div>

        </div>
    </div>

    {{-- SELECTED COMMITTEE --}}
    <section id="committee">

        <div class="container">

            @if ($selectedTerm)

                {{-- SELECTED TERM HEADING --}}
                <div class="term-head">

                    <h2 class="sec-title mb-0">
                        {{ $selectedTerm->term_label }}
                    </h2>

                    @if ($selectedTermId === $currentTermId)
                        <span class="badge-present">
                            Present committee
                        </span>
                    @endif

                </div>

                {{-- MEMBER COUNT --}}
                <p class="sec-sub" id="termCount">
                    {{ $selectedTerm->members_count }}
                    {{ \Illuminate\Support\Str::plural('Member', $selectedTerm->members_count) }}
                </p>

                <div class="rule"></div>

                {{-- MEMBERS: ORIGINAL DESIGN --}}
                <div class="row g-4" id="memberGrid" aria-live="polite">

                    @forelse ($designationGroups as $group)

                        @foreach ($group->members as $member)

                            @php
                                $user = $member->user;
                                $designation = $member->designation;

                                $photo = $user->photo ?? null;

                                if (blank($photo)) {
                                    $photoUrl = $defaultAvatar;
                                } elseif (
                                    str_starts_with($photo, 'http://') ||
                                    str_starts_with($photo, 'https://')
                                ) {
                                    $photoUrl = $photo;
                                } elseif (str_starts_with($photo, 'assets/')) {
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

                                    <h5>
                                        {{ $memberName }}
                                    </h5>

                                    <p>
                                        {{ $designation->name }}
                                    </p>

                                </div>

                            </div>

                        @endforeach

                    @empty

                        <div class="col-12">
                            <p class="empty-state">
                                No committee members have been assigned to this term yet.
                            </p>
                        </div>

                    @endforelse

                </div>

            @else

                {{-- NO COMMITTEE AVAILABLE --}}
                <div class="term-head">

                    <h2 class="sec-title mb-0">
                        Executive Committee
                    </h2>

                </div>

                <div class="rule"></div>

                <p class="empty-state">
                    The executive committee has not been published yet.
                </p>

            @endif

        </div>

    </section>

@endsection
