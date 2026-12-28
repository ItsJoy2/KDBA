
@extends('cms.main')

@section('title', ($pageTitle ?? 'All Members') . ' | Khagrachari District Bar Association')
@section('view', 'members')

@section('content')

@php
    $defaultAvatar = asset('assets/images/member/default-avatar.jpg');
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
                    {{ $pageTitle ?? 'Our Members' }}
                </li>
            </ol>
        </nav>

        <h1>{{ $pageTitle ?? 'Our Members' }}</h1>

        <p>
            {{ $pageDescription ?? 'Meet the members of Khagrachari District Bar Association. Our members are committed to justice, professionalism and the rule of law.' }}
        </p>
    </div>
</header>

{{-- MEMBERS SECTION --}}
<section class="py-5">
    <div class="container">

        {{-- SEARCH --}}
        <div class="d-flex justify-content-end mb-4">
            <form
                method="GET"
                action="{{ route($searchRoute ?? 'members') }}"
                class="d-flex gap-2"
                style="width: 100%; max-width: 420px;"
            >
                <input
                    type="search"
                    name="search"
                    class="form-control"
                    value="{{ $search ?? '' }}"
                    placeholder="Search by name, membership number, mobile or email..."
                    aria-label="Search members"
                >

                <button type="submit" class="btn btn-gold flex-shrink-0">
                    <i class="bi bi-search me-1"></i>
                    Search
                </button>

                @if(($search ?? '') !== '')
                    <a
                        href="{{ route($searchRoute ?? 'members') }}"
                        class="btn btn-outline-secondary flex-shrink-0"
                        aria-label="Clear search"
                    >
                        <i class="bi bi-x-lg"></i>
                    </a>
                @endif
            </form>
        </div>

        {{-- STATUS LEGEND --}}
        @if(!($isDeceased ?? false))
            <div class="d-flex flex-wrap align-items-center gap-3 mb-3">

                <div class="d-flex align-items-center gap-2">
                    <span
                        class="rounded border"
                        style="width: 18px; height: 18px; background-color: #fff3cd;"
                    ></span>
                    <small class="text-muted">Inactive Member</small>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <span
                        class="rounded border"
                        style="width: 18px; height: 18px; background-color: #f8d7da;"
                    ></span>
                    <small class="text-muted">Deceased Member</small>
                </div>

            </div>
        @endif

        {{-- MEMBERS TABLE --}}
        <div class="card border-0 shadow-sm">

            {{-- CARD HEADER --}}
            <div class="card-header py-3">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

                    <h5 class="mb-0">
                        {{ $pageTitle ?? 'Our Members' }}
                    </h5>

                    <span class="badge bg-secondary">
                        Total: {{ $members->total() }}
                    </span>

                </div>
            </div>

            {{-- TABLE --}}
            <div class="card-body p-0">
                <div class="table-responsive">

                    <table class="table table-hover table-bordered align-middle mb-0">

                        <thead>
                            <tr>
                                <th class="text-center" width="65">SL</th>
                                <th class="text-center" width="90">Picture</th>
                                <th>Membership Number</th>
                                <th>Name</th>
                                <th>Enrolment Date</th>
                                <th>Membership Date</th>
                                <th class="text-center" width="80">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($members as $member)

                                @php
                                    $photo = $member->photo_url ?: $defaultAvatar;

                                    $doe = $member->doe
                                        ? \Illuminate\Support\Carbon::parse($member->doe)->format('d-m-Y')
                                        : 'N/A';

                                    $barJoinDate = $member->bar_join_date
                                        ? \Illuminate\Support\Carbon::parse($member->bar_join_date)->format('d-m-Y')
                                        : 'N/A';

                                    $memberName = $member->full_name ?: 'N/A';
                                    $membershipNumber = $member->membership_number ?: 'N/A';
                                    $mobile = $member->mobile ?: 'N/A';
                                    $email = $member->email ?: 'N/A';

                                    $memberStatus = strtolower(
                                        (string) $member->member_status
                                    );

                                    $rowClass = match ($memberStatus) {
                                        'deceased' => 'table-danger',
                                        'inactive' => 'table-warning',
                                        default => '',
                                    };
                                @endphp

                                <tr class="{{ $rowClass }}">

                                    {{-- SERIAL --}}
                                    <td class="text-center">
                                        {{ $members->firstItem() + $loop->index }}
                                    </td>

                                    {{-- PICTURE --}}
                                    <td class="text-center">
                                        <img
                                            src="{{ $photo }}"
                                            alt="{{ $memberName }}"
                                            width="60"
                                            height="60"
                                            class="rounded border"
                                            style="width: 60px; height: 60px; object-fit: cover;"
                                            loading="lazy"
                                            onerror="this.onerror=null; this.src='{{ $defaultAvatar }}';"
                                        >
                                    </td>

                                    {{-- MEMBERSHIP NUMBER --}}
                                    <td>
                                        {{ $membershipNumber }}
                                    </td>

                                    {{-- NAME AND STATUS --}}
                                    <td>

                                        @if($memberStatus === 'deceased')
                                            <span>
                                                মৃত
                                            </span>
                                        @endif

                                        {{ $memberName }}

                                    </td>

                                    {{-- ENROLMENT DATE --}}
                                    <td>
                                        {{ $doe }}
                                    </td>

                                    {{-- MEMBERSHIP DATE --}}
                                    <td>
                                        {{ $barJoinDate }}
                                    </td>

                                    {{-- ACTION --}}
                                    <td class="text-center">

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-secondary"
                                            data-bs-toggle="modal"
                                            data-bs-target="#memberDetailsModal"
                                            data-member-name="{{ $memberName }}"
                                            data-member-number="{{ $membershipNumber }}"
                                            data-member-doe="{{ $doe }}"
                                            data-member-join-date="{{ $barJoinDate }}"
                                            data-member-mobile="{{ $mobile }}"
                                            data-member-email="{{ $email }}"
                                            title="View Details"
                                            aria-label="View {{ $memberName }} details"
                                        >
                                            <i class="bi bi-eye"></i>
                                        </button>

                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="7" class="text-center py-5">

                                        <i class="bi bi-people fs-1 text-muted d-block mb-2"></i>

                                        <h6 class="text-muted mb-1">
                                            No Members Found
                                        </h6>

                                        <p class="text-muted mb-0">
                                            No member information is available.
                                        </p>

                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>
            </div>

            {{-- PAGINATION --}}
            @if($members->hasPages())
                <div class="mt-4 d-flex justify-content-center mb-4">
                    {{ $members->links('cms.components.pagination') }}
                </div>
            @endif

        </div>

    </div>
</section>

{{-- MEMBER DETAILS MODAL --}}
<div
    class="modal fade"
    id="memberDetailsModal"
    tabindex="-1"
    aria-labelledby="memberDetailsModalLabel"
    aria-hidden="true"
>
    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content border-0 shadow">

            {{-- MODAL HEADER --}}
            <div class="modal-header">

                <h5 class="modal-title" id="memberDetailsModalLabel">
                    Member Details
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Close"
                ></button>

            </div>

            {{-- MODAL BODY --}}
            <div class="modal-body p-4">

                <div class="card border-0 shadow-sm">

                    <div class="card-body p-4">

                        <div class="row align-items-center g-4">

                            {{-- MEMBER IMAGE --}}
                            <div class="col-12 col-md-5 text-center">

                                <img
                                    id="modalMemberPhoto"
                                    src="{{ $defaultAvatar }}"
                                    alt="Member photo"
                                    class="img-fluid rounded border shadow-sm"
                                    style="width: 100%; max-width: 260px; aspect-ratio: 1 / 1; object-fit: cover;"
                                >

                            </div>

                            {{-- MEMBER INFORMATION --}}
                            <div class="col-12 col-md-7">

                                <h4
                                    class="fw-bold mb-3"
                                    id="modalMemberName"
                                >
                                    Member Name
                                </h4>

                                <div class="table-responsive">

                                    <table class="table table-bordered align-middle mb-0">

                                        <tbody>

                                            <tr>
                                                <th style="width: 42%;">
                                                    Membership Number
                                                </th>
                                                <td id="modalMemberNumber">
                                                    N/A
                                                </td>
                                            </tr>

                                            <tr>
                                                <th>
                                                    Enrolment Date
                                                </th>
                                                <td id="modalMemberDoe">
                                                    N/A
                                                </td>
                                            </tr>

                                            <tr>
                                                <th>
                                                    Membership Date
                                                </th>
                                                <td id="modalMemberJoinDate">
                                                    N/A
                                                </td>
                                            </tr>

                                            {{-- MOBILE --}}
                                            {{--
                                            <tr>
                                                <th>Mobile</th>
                                                <td id="modalMemberMobile">N/A</td>
                                            </tr>
                                            --}}

                                            <tr>
                                                <th>
                                                    Email
                                                </th>
                                                <td id="modalMemberEmail">
                                                    N/A
                                                </td>
                                            </tr>

                                        </tbody>

                                    </table>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

            {{-- MODAL FOOTER --}}
            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal"
                >
                    Close
                </button>

            </div>

        </div>

    </div>
</div>

{{-- MODAL DATA HANDLER --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const modal = document.getElementById('memberDetailsModal');

        if (!modal) {
            return;
        }

        const defaultAvatar = @json($defaultAvatar);

        const fields = {
            name: document.getElementById('modalMemberName'),
            photo: document.getElementById('modalMemberPhoto'),
            number: document.getElementById('modalMemberNumber'),
            doe: document.getElementById('modalMemberDoe'),
            joinDate: document.getElementById('modalMemberJoinDate'),
            mobile: document.getElementById('modalMemberMobile'),
            email: document.getElementById('modalMemberEmail'),
        };

        /**
         * Display member information.
         */
        modal.addEventListener('show.bs.modal', function (event) {

            const button = event.relatedTarget;

            if (!button) {
                return;
            }

            const data = button.dataset;

            // MEMBER INFORMATION
            fields.name.textContent = data.memberName || 'N/A';
            fields.number.textContent = data.memberNumber || 'N/A';
            fields.doe.textContent = data.memberDoe || 'N/A';
            fields.joinDate.textContent = data.memberJoinDate || 'N/A';
            fields.email.textContent = data.memberEmail || 'N/A';

            // MOBILE
            if (fields.mobile) {
                fields.mobile.textContent = data.memberMobile || 'N/A';
            }

            // GET MEMBER IMAGE FROM TABLE ROW
            const row = button.closest('tr');

            const rowImage = row
                ? row.querySelector('td img')
                : null;

            const memberPhoto = rowImage
                ? rowImage.getAttribute('src')
                : null;

            // IMAGE FALLBACK
            fields.photo.onerror = function () {
                this.onerror = null;
                this.src = defaultAvatar;
            };

            // SET MEMBER IMAGE
            fields.photo.src = memberPhoto || defaultAvatar;
            fields.photo.alt = data.memberName || 'Member photo';

        });

        /**
         * Reset modal image when closed.
         */
        modal.addEventListener('hidden.bs.modal', function () {

            fields.photo.onerror = null;
            fields.photo.src = defaultAvatar;
            fields.photo.alt = 'Member photo';

        });

    });
</script>

@endsection
