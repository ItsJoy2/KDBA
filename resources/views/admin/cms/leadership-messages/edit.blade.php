
@extends('layouts.app')

@section('title', 'Edit Leadership Message')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Edit Leadership Message</h1>
                </div>

                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item">CMS</li>
                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.cms.leadership-messages.index') }}">
                                    Leadership Messages
                                </a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">
                                Edit
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <div class="app-content">
        <div class="container-fluid">

            @include('components.global-feedback')

            <div class="row justify-content-center">
                <div class="col-12 col-lg-9 col-xl-8">

                    <div class="card mb-4">
                        <div class="card-header">
                            <h3 class="card-title mb-0">
                                Update Leadership Message
                            </h3>
                        </div>

                        <form
                            action="{{ route('admin.cms.leadership-messages.update', $leadershipMessage) }}"
                            method="POST"
                            enctype="multipart/form-data">

                            @csrf
                            @method('PUT')

                            @include('admin.cms.leadership-messages.partials.__form', [
                                'leadershipMessage' => $leadershipMessage,
                                'submitLabel' => 'Update Leadership Message',
                            ])

                        </form>
                    </div>

                </div>
            </div>

        </div>
    </div>
@endsection
