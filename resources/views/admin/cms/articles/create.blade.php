@extends('layouts.app')

@section('title', 'Create Article')

@section('content')
    <div class="container-fluid py-3">
        <h1 class="h3 mb-3">Create Article</h1>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form action="{{ route('admin.cms.articles.store') }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf

                    @include('admin.cms.articles.partials.__form')

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            Save Article
                        </button>

                        <a href="{{ route('admin.cms.articles.index') }}"
                           class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection