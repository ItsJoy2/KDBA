
@extends('layouts.app')

@section('title', 'Vakalatnama Sticker Settings')

@section('content')

<div class="app-content-header">
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center">
            <h3 class="mb-0">
                Vakalatnama Sticker Settings
            </h3>

            <a href="{{ route('admin.vakalatnama.index') }}"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Back
            </a>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        @include('components.global-feedback')

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row justify-content-center">
            <div class="col-md-7 col-lg-5">

                <div class="card shadow-sm">

                    <div class="card-header">
                        <h5 class="mb-0">
                            General Configuration
                        </h5>
                    </div>

                    <form method="POST"
                          action="{{ route('admin.vakalatnama.settings.update') }}">

                        @csrf
                        @method('PUT')

                        <div class="card-body p-4">

                            <div class="mb-4">
                                <label for="price" class="form-label fw-semibold">
                                    Sticker Unit Price (৳)
                                </label>

                                <div class="input-group">
                                    <span class="input-group-text">৳</span>

                                    <input
                                        type="number"
                                        name="price"
                                        id="price"
                                        class="form-control @error('price') is-invalid @enderror"
                                        min="0.01"
                                        max="9999999999.99"
                                        step="0.01"
                                        value="{{ old('price', $settings['unit_price'] ?? $settings['price'] ?? 0) }}"
                                        required
                                    >
                                </div>

                                @error('price')
                                    <div class="text-danger small mt-1">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <hr>

                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <label for="enabled" class="form-label fw-semibold mb-1">
                                        Enable Sticker Orders
                                    </label>

                                    <div class="text-muted small">
                                        Allow sticker order creation.
                                    </div>
                                </div>

                                <div class="form-check form-switch">
                                    <input
                                        type="hidden"
                                        name="enabled"
                                        value="0"
                                    >

                                    <input
                                        type="checkbox"
                                        class="form-check-input"
                                        role="switch"
                                        id="enabled"
                                        name="enabled"
                                        value="1"
                                        style="width: 2.8em; height: 1.4em;"
                                        @checked((bool) old('enabled', $settings['enabled'] ?? false))
                                    >
                                </div>
                            </div>

                            @error('enabled')
                                <div class="text-danger small mt-1">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary w-100">
                                Update Settings
                            </button>
                        </div>

                    </form>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection
