
@extends('layouts.app')

@section('title', 'Edit Navigation Menu')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <h3 class="mb-0">Edit Navigation Menu</h3>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">
                    Editing: {{ $menu->label }}
                </h5>
            </div>

            <div class="card-body">
                <form action="{{ route('admin.cms.menus.update', $menu) }}"
                      method="POST">
                    @include('admin.cms.menus.partials.__form')
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
