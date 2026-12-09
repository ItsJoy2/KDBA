@extends('layouts.app')

@section('title', 'Edit Committee Term')

@section('content')
    <div class="container-fluid py-3">
        <h1 class="h3 mb-3">Edit Committee Term</h1>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form method="POST"
                      action="{{ route('admin.cms.committee.terms.update', $term) }}">
                    @csrf
                    @method('PUT')

                    @include('admin.cms.committee.term-form', ['term' => $term])

                    <button class="btn btn-primary" type="submit">Update Term</button>
                    <a href="{{ route('admin.cms.committee.index') }}"
                       class="btn btn-outline-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
@endsection