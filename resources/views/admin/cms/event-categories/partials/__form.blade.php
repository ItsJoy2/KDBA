
@csrf

@if(isset($category))
    @method('PUT')
@endif

<div class="row">
    <div class="col-md-8">
        <div class="form-group mb-3">
            <label for="name">Category Name <span class="text-danger">*</span></label>

            <input
                type="text"
                name="name"
                id="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name', $category->name ?? '') }}"
                maxlength="150"
                required
            >

            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-4">
        <div class="form-group mb-3">
            <label for="slug">Slug <span class="text-danger">*</span></label>

            <input
                type="text"
                name="slug"
                id="slug"
                class="form-control @error('slug') is-invalid @enderror"
                value="{{ old('slug', $category->slug ?? '') }}"
                maxlength="180"
                required
            >

            @error('slug')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>
</div>

<div class="form-group mb-3">
    <label for="description">Description</label>

    <textarea
        name="description"
        id="description"
        rows="4"
        maxlength="3000"
        class="form-control @error('description') is-invalid @enderror"
    >{{ old('description', $category->description ?? '') }}</textarea>

    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6">
        <div class="form-group mb-3">
            <label for="sort_order">Sort Order</label>

            <input
                type="number"
                name="sort_order"
                id="sort_order"
                min="0"
                class="form-control @error('sort_order') is-invalid @enderror"
                value="{{ old('sort_order', $category->sort_order ?? 0) }}"
            >

            @error('sort_order')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
    </div>

    <div class="col-md-6">
        <div class="form-group mb-3">
            <label>Status</label>

            <div class="custom-control custom-switch mt-2">
                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    id="is_active"
                    class="custom-control-input"
                    @checked(old('is_active', $category->is_active ?? true))
                >

                <label class="custom-control-label" for="is_active">
                    Active
                </label>
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-save"></i>
        {{ isset($category) ? 'Update Category' : 'Create Category' }}
    </button>

    <a href="{{ route('admin.cms.event-categories.index') }}"
       class="btn btn-secondary">
        Cancel
    </a>
</div>
