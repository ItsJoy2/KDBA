
@extends('layouts.app')

@section('title', 'Edit Product')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h1 class="mb-0 fs-4">Edit Product</h1>

                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">Home</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('products.index') }}">Products</a>
                    </li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">
            @include('components.global-feedback')

            <div class="row justify-content-center">
                <div class="col-12 col-xl-9 col-xxl-8">
                    <form method="POST" action="{{ route('products.update', $product) }}">
                        @method('PUT')

                        @include('products.partials.__form', [
                            'product' => $product,
                        ])
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
