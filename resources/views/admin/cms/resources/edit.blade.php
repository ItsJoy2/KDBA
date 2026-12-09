@extends('layouts.app')

@section('title', 'Edit ' . $title)

@section('content')
    @php
        $routePrefix = \Illuminate\Support\Str::beforeLast(
            request()->route()->getName(),
            '.'
        );
    @endphp

    <div class="container-fluid py-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0">Edit {{ $title }}</h1>

            <a href="{{ route($routePrefix . '.index') }}"
               class="btn btn-outline-secondary">
                Back
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form action="{{ route($routePrefix . '.update', ['record' => $item->getKey()]) }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    @include('admin.cms.resources.partials.__form', [
                        'record' => $item,
                    ])

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            Update
                        </button>

                        <a href="{{ route($routePrefix . '.index') }}"
                           class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection