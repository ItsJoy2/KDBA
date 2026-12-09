
@extends('layouts.app')

@section('title', 'Edit About Section')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <h3 class="mb-0">Edit About Section</h3>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('admin.cms.about-contents.update', $about) }}"
              method="POST"
              enctype="multipart/form-data">

            @include('admin.cms.about-contents.partials.__form')

        </form>
    </div>
</div>
@endsection
