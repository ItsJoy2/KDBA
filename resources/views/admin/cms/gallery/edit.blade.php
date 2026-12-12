
@extends('layouts.app')

@section('title', 'Edit Gallery Album')

@section('content')

    {{-- App Content Header --}}
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Edit Gallery Album</h1>
                </div>

                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-end mb-0">
                        <li class="breadcrumb-item">
                            <a href="{{ route('dashboard') }}">Home</a>
                        </li>

                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.cms.gallery.items.index') }}">
                                Gallery Albums
                            </a>
                        </li>

                        <li class="breadcrumb-item active">Edit</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>

    {{-- App Content --}}
    <div class="app-content">
        <div class="container-fluid">

            @include('components.global-feedback')

            <div class="row">
                <div class="col-12 col-lg-9 col-xl-8 mx-auto">

                    <div class="card mb-4">

                        <div class="card-header">
                            <h3 class="card-title mb-0">
                                <i class="bi bi-images me-1"></i>
                                Gallery Album Information
                            </h3>
                        </div>

                        <form
                            action="{{ route('admin.cms.gallery.items.update', $item) }}"
                            method="POST"
                            enctype="multipart/form-data"
                        >
                            @csrf
                            @method('PUT')

                            <div class="card-body">
                                @include('admin.cms.gallery.partials.__form', [
                                    'item' => $item,
                                    'categories' => $categories,
                                ])
                            </div>

                            <div class="card-footer d-flex justify-content-between">

                                <a href="{{ route('admin.cms.gallery.items.index') }}"
                                   class="btn btn-secondary">
                                    <i class="bi bi-arrow-left me-1"></i>
                                    Back
                                </a>

                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle me-1"></i>
                                    Update Album
                                </button>

                            </div>
                        </form>

                    </div>

                </div>
            </div>

        </div>
    </div>

@endsection
