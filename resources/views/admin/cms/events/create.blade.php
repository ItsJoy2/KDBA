
@extends('layouts.app')

@section('title', 'Create Event')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3>Create Event</h3>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.cms.events.index') }}">Events</a>
                    </li>
                    <li class="breadcrumb-item active">Create</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        @include('components.global-feedback')

        @include('admin.cms.events.partials.__form', [
            'event' => null,
            'categories' => $categories,
            'action' => route('admin.cms.events.store'),
            'method' => 'POST',
            'buttonText' => 'Save Event',
        ])
    </div>
</div>
@endsection
