
@extends('layouts.app')

@section('title', 'Products')

@section('content')
    <div class="app-content-header">
        <div class="container-fluid">
            <div class="row">
                <div class="col-sm-6">
                    <h1 class="mb-0 fs-3">Products</h1>
                </div>

                <div class="col-sm-6">
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb float-sm-end">
                            <li class="breadcrumb-item">
                                <a href="{{ route('dashboard') }}">Home</a>
                            </li>
                            <li class="breadcrumb-item active" aria-current="page">
                                Products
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

            <div class="card mb-4">
                <div class="card-header">
                    <div class="row g-2 align-items-center">
                        <div class="col-12 col-lg-3">
                            <h3 class="card-title">Product Directory</h3>
                        </div>

                        <div class="col-12 col-lg-9">
                            <form method="GET"
                                  action="{{ route('products.index') }}"
                                  class="d-flex flex-wrap justify-content-lg-end gap-2">

                                <div class="input-group input-group-sm w-auto">
                                    <span class="input-group-text">
                                        <i class="bi bi-search" aria-hidden="true"></i>
                                    </span>

                                    <input
                                        type="search"
                                        name="search"
                                        value="{{ request('search') }}"
                                        class="form-control"
                                        placeholder="Search products..."
                                        aria-label="Search products"
                                        style="width: 190px">
                                </div>

                                <select name="status"
                                        class="form-select form-select-sm w-auto"
                                        aria-label="Filter by status">
                                    <option value="">All statuses</option>
                                    @foreach (['active', 'inactive'] as $status)
                                        <option value="{{ $status }}"
                                            @selected(request('status') === $status)>
                                            {{ ucfirst($status) }}
                                        </option>
                                    @endforeach
                                </select>

                                <select name="stock_type"
                                        class="form-select form-select-sm w-auto"
                                        aria-label="Filter by stock type">
                                    <option value="">All stock types</option>
                                    <option value="limited"
                                        @selected(request('stock_type') === 'limited')>
                                        Limited
                                    </option>
                                    <option value="unlimited"
                                        @selected(request('stock_type') === 'unlimited')>
                                        Unlimited
                                    </option>
                                </select>

                                <button type="submit" class="btn btn-sm btn-primary">
                                    <i class="bi bi-funnel me-1" aria-hidden="true"></i>
                                    Filter
                                </button>

                                @if (request()->hasAny(['search', 'status', 'stock_type']))
                                    <a href="{{ route('products.index') }}"
                                       class="btn btn-sm btn-outline-secondary"
                                       title="Clear filters"
                                       aria-label="Clear filters">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                    </a>
                                @endif

                                @if (auth()->user()->hasPermission('products.create'))
                                    <a href="{{ route('products.create') }}"
                                       class="btn btn-sm btn-success">
                                        <i class="bi bi-plus-circle me-1" aria-hidden="true"></i>
                                        Add Product
                                    </a>
                                @endif
                            </form>
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle m-0">
                            <thead>
                                <tr>
                                    <th class="ps-3">Product</th>
                                    <th>Sale Type</th>
                                    <th>Pricing</th>
                                    <th>Stock</th>
                                    <th>Serial Tracking</th>
                                    <th>Status</th>
                                    <th class="text-end pe-3">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($products as $product)
                                    <tr>
                                        <td class="ps-3">
                                            <div class="fw-medium">
                                                {{ $product->name }}
                                            </div>
                                            <small class="text-body-secondary">
                                                {{ $product->slug }}
                                            </small>
                                        </td>

                                        <td>
                                            @if ($product->has_pages)
                                                <span class="badge text-bg-info">Book / Page</span>
                                                <div class="small text-body-secondary mt-1">
                                                    {{ number_format($product->pages_per_book) }} pages/book
                                                </div>
                                            @else
                                                <span class="badge text-bg-secondary">Unit</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($product->has_pages)
                                                <div class="small">
                                                    Page:
                                                    <strong>
                                                        ৳{{ number_format((float) $product->selling_price, 2) }}
                                                    </strong>
                                                </div>
                                                <div class="small">
                                                    Book:
                                                    <strong>
                                                        ৳{{ number_format(
                                                            (float) $product->selling_price * (int) $product->pages_per_book,
                                                            2
                                                        ) }}
                                                    </strong>
                                                </div>
                                            @else
                                                <strong>
                                                    ৳{{ number_format((float) $product->selling_price, 2) }}
                                                </strong>
                                                <small class="text-body-secondary">/ unit</small>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($product->stock_type === 'unlimited')
                                                <span class="text-success fw-semibold">
                                                    <i class="bi bi-infinity"></i> Unlimited
                                                </span>
                                            @elseif ($product->stock_quantity > 0)
                                                <span class="text-primary fw-semibold">
                                                    {{ number_format($product->stock_quantity) }}
                                                </span>
                                                <small class="text-body-secondary">
                                                    {{ $product->has_pages ? 'pages' : 'units' }}
                                                </small>
                                            @else
                                                <span class="text-danger fw-semibold">
                                                    <i class="bi bi-x-circle me-1"></i>
                                                    Out of Stock
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            @if ($product->track_serials)
                                                <span class="badge text-bg-success">Enabled</span>
                                            @else
                                                <span class="badge text-bg-secondary">Disabled</span>
                                            @endif
                                        </td>

                                        <td>
                                            <span class="badge text-bg-{{ $product->status === 'active' ? 'success' : 'secondary' }}">
                                                {{ ucfirst($product->status) }}
                                            </span>
                                        </td>

                                        <td class="text-end pe-3">
                                            <div class="btn-group btn-group-sm gap-2"
                                                 role="group"
                                                 aria-label="Product actions">

                                                @if (auth()->user()->hasPermission('products.edit'))
                                                    <a href="{{ route('products.edit', $product) }}"
                                                       class="btn btn-outline-secondary"
                                                       title="Edit"
                                                       aria-label="Edit {{ $product->name }}">
                                                        <i class="bi bi-pencil" aria-hidden="true"></i>
                                                    </a>
                                                @endif

                                                @if (auth()->user()->hasPermission('products.delete'))
                                                    <form method="POST"
                                                          action="{{ route('products.destroy', $product) }}"
                                                          class="d-inline js-delete-confirm"
                                                          data-delete-message="Are you sure you want to delete {{ $product->name }}? This action cannot be undone.">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                class="btn btn-outline-danger"
                                                                title="Delete"
                                                                aria-label="Delete {{ $product->name }}">
                                                            <i class="bi bi-trash" aria-hidden="true"></i>
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5">
                                            <i class="bi bi-box-seam fs-2 d-block mb-2 text-body-secondary"></i>
                                            <div class="fw-medium">No products found</div>
                                            <small class="text-body-secondary">
                                                Try changing your search or filters.
                                            </small>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card-footer">
                    @include('layouts.partials.__pagination', [
                        'items' => $products,
                        'label' => 'products',
                    ])
                </div>
            </div>
        </div>
    </div>
@endsection
