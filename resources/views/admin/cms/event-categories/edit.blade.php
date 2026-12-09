
@extends('layouts.app')

@section('title', 'Edit Event Category')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3>Edit Event Category</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.cms.event-categories.index') }}">Event Categories</a>
                    </li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <div class="card card-primary card-outline">
            <div class="card-header">
                <h3 class="card-title">Update Category</h3>
            </div>

            <form
                action="{{ route('admin.cms.event-categories.update', $category) }}"
                method="POST"
            >
                <div class="card-body">
                    @include('admin.cms.event-categories.partials.__form')
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
