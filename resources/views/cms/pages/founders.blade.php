
@extends('cms.main')

@section('title', 'Founders | Khagrachari District Bar Association')
@section('view', 'committee')

@section('content')

{{-- ===== PAGE HERO ===== --}}
<header class="page-head">
    <div class="container">

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}">Home</a>
                </li>

                <li class="breadcrumb-item active" aria-current="page">
                    Founders and Builders
                </li>
            </ol>
        </nav>

        <h1>Founders and Builders</h1>

        <p>
            Honouring the vision, dedication, and contributions of the founding
            members who laid the foundation of Khagrachari District Bar Association.
        </p>

    </div>
</header>

{{-- ===== FOUNDERS DIRECTORY ===== --}}
<section class="container py-5"
         id="peopleDirectory"
         data-directory="founders">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>
            <h2>Founders and Builders</h2>
            <p class="mb-0">
                Founding members of Khagrachari District Bar Association.
            </p>
        </div>

        <span class="badge-present" id="memberCount">
            0 Members
        </span>

    </div>

    <div class="row g-4" id="memberGrid" aria-live="polite"></div>

</section>

@endsection
