
@extends('layouts.app')

@section('title', 'Gallery Categories')

@section('content')

    {{-- App Content Header --}}
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Gallery Categories</h1>
                </div>

                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}">Home</a>
                            </li>

                            <li class="breadcrumb-item">
                                <a href="{{ route('admin.cms.gallery.items.index') }}">
                                    Gallery Albums
                                </a>
                            </li>

                            <li class="breadcrumb-item active" aria-current="page">
                                Categories
                            </li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    {{-- App Content --}}
    <div class="app-content">
        <div class="container-fluid">

            {{-- Global Feedback --}}
            @include('components.global-feedback')

            <div class="row">
                <div class="col-12">
                    <div class="card mb-4">

                        {{-- Card Header --}}
                        <div class="card-header">

                            <div class="d-flex flex-wrap justify-content-between align-items-center">

                                <h3 class="card-title mb-0">
                                    Category Directory
                                </h3>

                                <div class="d-flex flex-wrap gap-2">

                                    <a href="{{ route('admin.cms.gallery.items.index') }}"
                                       class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-images me-1"></i>
                                        Gallery Albums
                                    </a>

                                    <a href="{{ route('admin.cms.gallery.categories.create') }}"
                                       class="btn btn-sm btn-success">
                                        <i class="bi bi-plus-circle me-1"></i>
                                        New Category
                                    </a>

                                </div>
                            </div>

                        </div>

                        {{-- Card Body --}}
                        <div class="card-body p-0">
                            <div class="table-responsive">

                                <table class="table table-hover align-middle m-0">

                                    <thead>
                                        <tr>
                                            <th class="ps-3">#</th>
                                            <th>Name</th>
                                            <th>Slug</th>
                                            <th class="text-center">Albums</th>
                                            <th class="text-center">Status</th>
                                            <th class="text-end pe-3">Actions</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @forelse ($categories as $category)
                                            <tr>

                                                {{-- Serial --}}
                                                <td class="ps-3">
                                                    {{ $categories->firstItem() + $loop->index }}
                                                </td>

                                                {{-- Name --}}
                                                <td>
                                                    <div class="fw-medium">
                                                        {{ $category->name }}
                                                    </div>
                                                </td>

                                                {{-- Slug --}}
                                                <td>
                                                    <code>{{ $category->slug }}</code>
                                                </td>

                                                {{-- Albums Count --}}
                                                <td class="text-center">
                                                    <span class="badge text-bg-info">
                                                        {{ $category->items_count }}
                                                    </span>
                                                </td>

                                                {{-- Status --}}
                                                <td class="text-center">
                                                    @if ($category->is_active)
                                                        <span class="badge text-bg-success">
                                                            Active
                                                        </span>
                                                    @else
                                                        <span class="badge text-bg-secondary">
                                                            Inactive
                                                        </span>
                                                    @endif
                                                </td>

                                                {{-- Actions --}}
                                                <td class="text-end pe-3 align-middle">
                                                    <div class="d-flex align-items-center justify-content-end gap-2 flex-nowrap"
                                                         role="group"
                                                         aria-label="Category actions">

                                                        {{-- Edit --}}
                                                        <a href="{{ route('admin.cms.gallery.categories.edit', $category) }}"
                                                           class="btn btn-sm btn-outline-secondary"
                                                           title="Edit"
                                                           aria-label="Edit {{ $category->name }}">
                                                            <i class="bi bi-pencil"></i>
                                                        </a>

                                                        {{-- Delete --}}
                                                        <form method="POST"
                                                              action="{{ route('admin.cms.gallery.categories.destroy', $category) }}"
                                                              class="d-inline-flex m-0 js-delete-confirm"
                                                              data-delete-message="Are you sure you want to delete {{ $category->name }}?">

                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit"
                                                                    class="btn btn-sm btn-outline-danger"
                                                                    title="Delete"
                                                                    aria-label="Delete {{ $category->name }}">
                                                                <i class="bi bi-trash"></i>
                                                            </button>
                                                        </form>

                                                    </div>
                                                </td>

                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="6" class="text-center py-5">
                                                    <i class="bi bi-tags fs-2 d-block mb-2 text-body-secondary"></i>

                                                    <div class="fw-medium">
                                                        No gallery categories found
                                                    </div>

                                                    <small class="text-body-secondary">
                                                        Create a category to organize your gallery albums.
                                                    </small>
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>

                                </table>

                            </div>
                        </div>

                        {{-- Pagination --}}
                        @include('layouts.partials.__pagination', [
                            'items' => $categories,
                            'label' => 'gallery categories',
                        ])

                    </div>
                </div>
            </div>

        </div>
    </div>
@endsection
