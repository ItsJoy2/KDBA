@extends('cms.main')

@section('title', 'Digitalization Committee | Khagrachari District Bar Association')
@section('view', 'committee')

@section('content')

<section class="container py-5" id="peopleDirectory" data-directory="digitalization">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Digitalization Committee</h2>
            <p>Members of the Digitalization Committee.</p>
        </div>

        <span class="badge-present" id="memberCount">0 Members</span>
    </div>

    <div class="row g-4" id="memberGrid" aria-live="polite"></div>

</section>

@endsection