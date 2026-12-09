@extends('layouts.app')

@section('title', 'Create Committee Term')

@section('content')
    <div class="container-fluid py-3">
        <h1 class="h3 mb-3">Create Committee Term</h1>

        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <form method="POST" action="{{ route('admin.cms.committee.terms.store') }}">
                    @csrf

                    @include('admin.cms.committee.term-form')

                    <button class="btn btn-primary" type="submit">Save Term</button>
                    <a href="{{ route('admin.cms.committee.index') }}"
                       class="btn btn-outline-secondary">Cancel</a>
                </form>
            </div>
        </div>
    </div>
@endsection