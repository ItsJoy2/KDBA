@extends('cms.main')

@section('title', 'Founders | Khagrachari District Bar Association')
@section('view', 'committee')

@section('content')

<section class="container py-5" id="peopleDirectory" data-directory="founders">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Founders and Builders</h2>
            <p>Founding members of Khagrachari District Bar Association.</p>
        </div>

        <span class="badge-present" id="memberCount">0 Members</span>
    </div>

    <div class="row g-4" id="memberGrid" aria-live="polite"></div>

</section>

@endsection