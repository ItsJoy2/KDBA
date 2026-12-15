
@extends('layouts.app')

@section('title', 'Create Hero Slide')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="mb-1">Create Hero Slide</h4>
            <p class="text-muted mb-0">Add a new homepage carousel slide.</p>
        </div>

        <a href="{{ route('admin.cms.home.hero-slides.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back
        </a>
    </div>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('admin.cms.home.hero-slides.store') }}"
          method="POST"
          enctype="multipart/form-data">
        @csrf

        @include('admin.cms.home.hero-slides.partials.__form', [
            'heroSlide' => $heroSlide,
            'submitLabel' => 'Create Hero Slide',
        ])
    </form>

</div>
@endsection
