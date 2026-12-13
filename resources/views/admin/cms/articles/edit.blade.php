
@extends('layouts.app')

@section('title', 'Edit Article')

@section('content')
<div class="container-fluid">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="mb-1">Edit Article</h4>
            <p class="text-muted mb-0">Update article information and content.</p>
        </div>

        <a href="{{ route('admin.cms.articles.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Articles
        </a>
    </div>

    {{-- STATUS --}}
    <div class="alert alert-light border d-flex flex-wrap justify-content-between align-items-center gap-2">

        <div>
            <strong>Current Status:</strong>

            @switch($article->status)
                @case('published')
                    <span class="badge bg-success ms-1">Published</span>
                    @break

                @case('pending_review')
                    <span class="badge bg-warning text-dark ms-1">Pending Review</span>
                    @break

                @case('rejected')
                    <span class="badge bg-danger ms-1">Rejected</span>
                    @break

                @default
                    <span class="badge bg-secondary ms-1">Draft</span>
            @endswitch
        </div>

        @if($article->submitted_at)
            <small class="text-muted">
                Submitted: {{ $article->submitted_at->format('d M Y, h:i A') }}
            </small>
        @endif

    </div>

    {{-- REJECTION NOTE --}}
    @if($article->status === 'rejected' && $article->rejection_note)
        <div class="alert alert-danger">
            <h6 class="alert-heading">
                <i class="bi bi-exclamation-circle me-1"></i>
                Rejection Reason
            </h6>

            <p class="mb-0">{{ $article->rejection_note }}</p>
        </div>
    @endif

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
                'article' => $article,
                'action' => route('admin.cms.articles.update', $article),
                'method' => 'PUT',
                'submitLabel' => 'Update Article',
            ])
        </div>
    </div>

</div>
@endsection
