
@extends('layouts.app')

@section('title', 'Edit Event')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3>Edit Event</h3>
            </div>

            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item">
                        <a href="{{ route('admin.cms.events.index') }}">Events</a>
                    </li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        @include('components.global-feedback')

        @include('admin.cms.events.partials.__form', [
            'event' => $event,
            'categories' => $categories,
            'action' => route('admin.cms.events.update', $event),
            'method' => 'PUT',
            'buttonText' => 'Update Event',
        ])
    </div>
</div>
@endsection
