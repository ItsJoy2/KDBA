
@extends('layouts.app')

@section('title', 'Create Gallery Album')

@section('content')
    <div class="container-fluid py-3">
        <h1 class="h3 mb-3">Create Gallery Album</h1>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form action="{{ route('admin.cms.gallery.items.store') }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf

                    @include('admin.cms.gallery._form')

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i> Save Album
                        </button>

                        <a href="{{ route('admin.cms.gallery.items.index') }}"
                           class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
