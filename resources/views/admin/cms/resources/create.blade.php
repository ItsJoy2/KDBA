@extends('layouts.app')

@section('title', 'Create ' . $title)

@section('content')
    <div class="container-fluid py-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0">Create {{ $title }}</h1>

            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
                Back
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form action="{{ route(
                    \Illuminate\Support\Str::beforeLast(request()->route()->getName(), '.') . '.store'
                ) }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf

                    @include('admin.cms.resources.partials.__form')

                    <div class="d-flex gap-2 mt-4">
                        <button type="submit" class="btn btn-primary">
                            Save
                        </button>

                        <a href="{{ url()->previous() }}"
                           class="btn btn-outline-secondary">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection