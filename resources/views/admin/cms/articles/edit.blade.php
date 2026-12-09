@extends('layouts.app')

@section('title', 'Edit Article')

@section('content')
    <div class="container-fluid py-3">
        <h1 class="h3 mb-3">Edit Article</h1>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form action="{{ route('admin.cms.articles.update', $article) }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    @include('admin.cms.articles.partials.__form', [
                        'article' => $article,
                    ])

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            Update Article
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