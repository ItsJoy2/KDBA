
@extends('layouts.app')

@section('title', 'Navigation Menus')

@section('content')
<div class="app-content-header">
    <div class="container-fluid">
        <div class="row">
            <div class="col-sm-6">
                <h3 class="mb-0">Navigation Menus</h3>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item">
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                    </li>
                    <li class="breadcrumb-item active">Navigation Menus</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="app-content">
    <div class="container-fluid">

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if($errors->has('menu'))
            <div class="alert alert-danger">
                {{ $errors->first('menu') }}
            </div>
        @endif

        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Menu List</h5>

                @if(auth()->user()->hasPermission('cms.settings.manage'))
                    <a href="{{ route('admin.cms.menus.create') }}"
                       class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg"></i> Add Menu
                    </a>
                @endif
            </div>

            <div class="card-body">
                <form method="GET"
                      action="{{ route('admin.cms.menus.index') }}"
                      class="row g-2 mb-3">

                    <div class="col-md-5">
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search menu..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <select name="status" class="form-select">
                            <option value="">All Status</option>
                            <option value="active" @selected(request('status') === 'active')>
                                Active
                            </option>
                            <option value="inactive" @selected(request('status') === 'inactive')>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <select name="visibility" class="form-select">
                            <option value="">All Visibility</option>
                            <option value="visible" @selected(request('visibility') === 'visible')>
                                Visible
                            </option>
                            <option value="hidden" @selected(request('visibility') === 'hidden')>
                                Hidden
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button class="btn btn-primary" type="submit">
                            Search
                        </button>
                        <a href="{{ route('admin.cms.menus.index') }}"
                           class="btn btn-secondary">
                            Reset
                        </a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead>
                            <tr>
                                <th width="60">#</th>
                                <th>Menu Label</th>
                                <th>Parent</th>
                                <th>Destination</th>
                                <th width="90">Order</th>
                                <th width="100">Visibility</th>
                                <th width="90">Status</th>
                                <th width="150">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($menus as $menu)
                                <tr>
                                    <td>{{ $menus->firstItem() + $loop->index }}</td>

                                    <td>
                                        @if($menu->parent_menu_id)
                                            <span class="text-muted">↳</span>
                                        @endif
                                        <strong>{{ $menu->label }}</strong>

                                        @if($menu->open_in_new_tab)
                                            <i class="bi bi-box-arrow-up-right text-muted"
                                               title="Opens in new tab"></i>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $menu->parent?->label ?? '—' }}
                                    </td>

                                    <td>
                                        @if($menu->route_name)
                                            <code>{{ $menu->route_name }}</code>
                                        @else
                                            <span class="text-break">
                                                {{ $menu->url }}
                                            </span>
                                        @endif
                                    </td>

                                    <td>{{ $menu->sort_order }}</td>

                                    <td>
                                        @if($menu->is_visible)
                                            <span class="badge bg-success">Visible</span>
                                        @else
                                            <span class="badge bg-secondary">Hidden</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($menu->is_active)
                                            <span class="badge bg-success">Active</span>
                                        @else
                                            <span class="badge bg-danger">Inactive</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if(auth()->user()->hasPermission('cms.settings.manage'))
                                            <a href="{{ route('admin.cms.menus.edit', $menu) }}"
                                               class="btn btn-sm btn-warning"
                                               title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <form action="{{ route('admin.cms.menus.destroy', $menu) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this menu?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-danger"
                                                        title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4">
                                        No navigation menus found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{ $menus->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
