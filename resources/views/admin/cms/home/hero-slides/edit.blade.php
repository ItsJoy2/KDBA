
@extends('layouts.app')

@section('title', 'Edit Hero Slide')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <h3 class="mb-0">Edit Hero Slide</h3>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <form action="{{ route('admin.cms.home.hero-slides.update', $heroSlide) }}"
              method="POST"
              enctype="multipart/form-data">

            @include('admin.cms.home.hero-slides.partials.__form')

        </form>
    </div>
</div>
@endsection
