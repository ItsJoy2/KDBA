
@extends('layouts.app')

@section('title', 'Committee Designations')

@section('content')
    <div class="container-fluid py-3">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h1 class="h3 mb-1">Committee Designations</h1>
                <p class="text-muted mb-0">Manage executive committee positions.</p>
            </div>

            <a href="{{ route('admin.cms.committee.index') }}"
               class="btn btn-outline-secondary">
                Back to Committee
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-3">
            <div class="col-lg-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h2 class="h5 mb-0">Add Designation</h2>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('admin.cms.committee.designations.store') }}"
                              method="POST">
                            @csrf

                            <div class="mb-3">
                                <label for="title" class="form-label">Title</label>
                                <input type="text"
                                       name="title"
                                       id="title"
                                       value="{{ old('title') }}"
                                       class="form-control @error('title') is-invalid @enderror"
                                       required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="slug" class="form-label">Slug</label>
                                <input type="text"
                                       name="slug"
                                       id="slug"
                                       value="{{ old('slug') }}"
                                       class="form-control @error('slug') is-invalid @enderror"
                                       required>
                                @error('slug')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="sort_order" class="form-label">Display Order</label>
                                <input type="number"
                                       name="sort_order"
                                       id="sort_order"
                                       min="0"
                                       value="{{ old('sort_order', 0) }}"
                                       class="form-control"
                                       required>
                            </div>

                            <div class="form-check mb-2">
                                <input type="hidden" name="is_president" value="0">
                                <input type="checkbox"
                                       name="is_president"
                                       id="is_president"
                                       value="1"
                                       class="form-check-input"
                                       @checked(old('is_president'))>
                                <label for="is_president" class="form-check-label">
                                    President designation
                                </label>
                            </div>

                            <div class="form-check mb-3">
                                <input type="hidden" name="is_active" value="0">
                                <input type="checkbox"
                                       name="is_active"
                                       id="is_active"
                                       value="1"
                                       class="form-check-input"
                                       @checked(old('is_active', true))>
                                <label for="is_active" class="form-check-label">
                                    Active
                                </label>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                Save Designation
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h2 class="h5 mb-0">Existing Designations</h2>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Designation</th>
                                        <th>Slug</th>
                                        <th>Order</th>
                                        <th>President</th>
                                        <th>Status</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($designations as $designation)
                                        <tr>
                                            <td class="fw-semibold">
                                                {{ $designation->title }}
                                            </td>

                                            <td>
                                                <code>{{ $designation->slug }}</code>
                                            </td>

                                            <td>{{ $designation->sort_order }}</td>

                                            <td>
                                                @if ($designation->is_president)
                                                    <span class="badge bg-primary">Yes</span>
                                                @else
                                                    <span class="text-muted">No</span>
                                                @endif
                                            </td>

                                            <td>
                                                <span class="badge {{ $designation->is_active ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ $designation->is_active ? 'Active' : 'Inactive' }}
                                                </span>
                                            </td>

                                            <td class="text-end text-nowrap">
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-primary"
                                                        data-bs-toggle="collapse"
                                                        data-bs-target="#edit-designation-{{ $designation->id }}"
                                                        aria-expanded="false">
                                                    <i class="bi bi-pencil"></i>
                                                </button>

                                                <form action="{{ route('admin.cms.committee.designations.destroy', $designation) }}"
                                                      method="POST"
                                                      class="d-inline"
                                                      onsubmit="return confirm('Delete this designation?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="btn btn-sm btn-outline-danger">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>

                                        <tr class="collapse" id="edit-designation-{{ $designation->id }}">
                                            <td colspan="6">
                                                <form action="{{ route('admin.cms.committee.designations.update', $designation) }}"
                                                      method="POST"
                                                      class="border rounded p-3 bg-light">
                                                    @csrf
                                                    @method('PUT')

                                                    <div class="row g-3">
                                                        <div class="col-md-4">
                                                            <label class="form-label">Title</label>
                                                            <input type="text"
                                                                   name="title"
                                                                   value="{{ $designation->title }}"
                                                                   class="form-control"
                                                                   required>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <label class="form-label">Slug</label>
                                                            <input type="text"
                                                                   name="slug"
                                                                   value="{{ $designation->slug }}"
                                                                   class="form-control"
                                                                   required>
                                                        </div>

                                                        <div class="col-md-2">
                                                            <label class="form-label">Order</label>
                                                            <input type="number"
                                                                   name="sort_order"
                                                                   min="0"
                                                                   value="{{ $designation->sort_order }}"
                                                                   class="form-control"
                                                                   required>
                                                        </div>

                                                        <div class="col-md-3 d-flex flex-column justify-content-end gap-2">
                                                            <div class="form-check">
                                                                <input type="hidden"
                                                                       name="is_president"
                                                                       value="0">
                                                                <input type="checkbox"
                                                                       name="is_president"
                                                                       value="1"
                                                                       class="form-check-input"
                                                                       id="president-{{ $designation->id }}"
                                                                       @checked($designation->is_president)>
                                                                <label class="form-check-label"
                                                                       for="president-{{ $designation->id }}">
                                                                    President
                                                                </label>
                                                            </div>

                                                            <div class="form-check">
                                                                <input type="hidden"
                                                                       name="is_active"
                                                                       value="0">
                                                                <input type="checkbox"
                                                                       name="is_active"
                                                                       value="1"
                                                                       class="form-check-input"
                                                                       id="active-{{ $designation->id }}"
                                                                       @checked($designation->is_active)>
                                                                <label class="form-check-label"
                                                                       for="active-{{ $designation->id }}">
                                                                    Active
                                                                </label>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="text-end mt-3">
                                                        <button class="btn btn-primary btn-sm" type="submit">
                                                            Update Designation
                                                        </button>
                                                    </div>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6"
                                                class="text-center text-muted py-4">
                                                No designations have been created.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const title = document.getElementById('title');
    const slug = document.getElementById('slug');

    if (!title || !slug) {
        return;
    }

    let slugManuallyChanged = false;

    slug.addEventListener('input', () => {
        slugManuallyChanged = true;
    });

    title.addEventListener('input', () => {
        if (slugManuallyChanged) {
            return;
        }

        slug.value = title.value
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-|-$/g, '');
    });
});
</script>
@endpush
