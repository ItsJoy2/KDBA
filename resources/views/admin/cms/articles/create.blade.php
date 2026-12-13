
@extends('layouts.app')

@section('title', 'Create Article')

@section('content')
<div class="container-fluid">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="mb-1">Create Article</h4>
            <p class="text-muted mb-0">Write and submit an article.</p>
        </div>

        <a href="{{ route('admin.cms.articles.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Articles
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="card-header py-3">
            <h5 class="mb-0">Article Information</h5>
        </div>

        <div class="card-body">
            @include('admin.cms.articles.partials.__form', [
                'article' => null,
                'action' => route('admin.cms.articles.store'),
                'method' => 'POST',
                'submitLabel' => 'Create Article',
            ])
        </div>
    </div>

</div>
@endsection
