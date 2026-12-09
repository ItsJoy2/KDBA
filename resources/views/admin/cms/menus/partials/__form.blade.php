
@csrf

@if(isset($menu))
    @method('PUT')
@endif

<div class="row">
    <div class="col-md-8">

        <div class="mb-3">
            <label for="label" class="form-label">
                Menu Label <span class="text-danger">*</span>
            </label>

            <input type="text"
                   name="label"
                   id="label"
                   class="form-control @error('label') is-invalid @enderror"
                   value="{{ old('label', $menu->label ?? '') }}"
                   maxlength="100"
                   required>

            @error('label')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="route_name" class="form-label">Laravel Route Name</label>

            <input type="text"
                   name="route_name"
                   id="route_name"
                   class="form-control @error('route_name') is-invalid @enderror"
                   value="{{ old('route_name', $menu->route_name ?? '') }}"
                   maxlength="150"
                   placeholder="e.g. cms.about">

            @error('route_name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror

            <small class="text-muted">
                Use either a Laravel route name or an external/internal URL.
            </small>
        </div>

        <div class="mb-3">
            <label for="url" class="form-label">URL</label>

            <input type="text"
                   name="url"
                   id="url"
                   class="form-control @error('url') is-invalid @enderror"
                   value="{{ old('url', $menu->url ?? '') }}"
                   maxlength="500"
                   placeholder="e.g. https://example.com or /about">

            @error('url')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="parent_menu_id" class="form-label">Parent Menu</label>

            <select name="parent_menu_id"
                    id="parent_menu_id"
                    class="form-select @error('parent_menu_id') is-invalid @enderror">

                <option value="">None (Top Level Menu)</option>

                @foreach($parentMenus as $parent)
                    <option value="{{ $parent->id }}"
                        @selected((string) old(
                            'parent_menu_id',
                            $menu->parent_menu_id ?? ''
                        ) === (string) $parent->id)>
                        {{ $parent->label }}
                    </option>
                @endforeach
            </select>

            @error('parent_menu_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="sort_order" class="form-label">Sort Order</label>

            <input type="number"
                   name="sort_order"
                   id="sort_order"
                   class="form-control @error('sort_order') is-invalid @enderror"
                   value="{{ old('sort_order', $menu->sort_order ?? 0) }}"
                   min="0">

            @error('sort_order')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

    </div>

    <div class="col-md-4">
        <div class="card card-body">

            <h6 class="mb-3">Menu Options</h6>

            <div class="form-check form-switch mb-3">
                <input type="hidden" name="is_visible" value="0">

                <input type="checkbox"
                       name="is_visible"
                       id="is_visible"
                       value="1"
                       class="form-check-input"
                       @checked(old('is_visible', $menu->is_visible ?? true))>

                <label for="is_visible" class="form-check-label">
                    Visible on Website
                </label>
            </div>

            <div class="form-check form-switch mb-3">
                <input type="hidden" name="is_active" value="0">

                <input type="checkbox"
                       name="is_active"
                       id="is_active"
                       value="1"
                       class="form-check-input"
                       @checked(old('is_active', $menu->is_active ?? true))>

                <label for="is_active" class="form-check-label">
                    Active
                </label>
            </div>

            <div class="form-check form-switch mb-3">
                <input type="hidden" name="open_in_new_tab" value="0">

                <input type="checkbox"
                       name="open_in_new_tab"
                       id="open_in_new_tab"
                       value="1"
                       class="form-check-input"
                       @checked(old('open_in_new_tab', $menu->open_in_new_tab ?? false))>

                <label for="open_in_new_tab" class="form-check-label">
                    Open in New Tab
                </label>
            </div>

        </div>
    </div>
</div>

<div class="d-flex gap-2 mt-3">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg"></i>
        {{ isset($menu) ? 'Update Menu' : 'Create Menu' }}
    </button>

    <a href="{{ route('admin.cms.menus.index') }}"
       class="btn btn-secondary">
        Cancel
    </a>
</div>
