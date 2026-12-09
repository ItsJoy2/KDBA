
@php
    $term = $term ?? null;
@endphp

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="start_year" class="form-label">
            Start Year <span class="text-danger">*</span>
        </label>

        <input
            type="number"
            name="start_year"
            id="start_year"
            class="form-control @error('start_year') is-invalid @enderror"
            value="{{ old('start_year', $term?->start_year ?? '') }}"
            min="1900"
            max="2200"
            required
        >

        @error('start_year')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="end_year" class="form-label">
            End Year <span class="text-danger">*</span>
        </label>

        <input
            type="number"
            name="end_year"
            id="end_year"
            class="form-control @error('end_year') is-invalid @enderror"
            value="{{ old('end_year', $term?->end_year ?? '') }}"
            min="1900"
            max="2200"
            required
        >

        @error('end_year')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label for="description" class="form-label">
        Description
    </label>

    <textarea
        name="description"
        id="description"
        rows="3"
        class="form-control @error('description') is-invalid @enderror"
    >{{ old('description', $term?->description ?? '') }}</textarea>

    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="start_date" class="form-label">
            Start Date
        </label>

        <input
            type="date"
            name="start_date"
            id="start_date"
            class="form-control @error('start_date') is-invalid @enderror"
            value="{{ old('start_date', $term?->start_date?->format('Y-m-d') ?? '') }}"
        >

        @error('start_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="end_date" class="form-label">
            End Date
        </label>

        <input
            type="date"
            name="end_date"
            id="end_date"
            class="form-control @error('end_date') is-invalid @enderror"
            value="{{ old('end_date', $term?->end_date?->format('Y-m-d') ?? '') }}"
        >

        @error('end_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-check mb-3">
    <input type="hidden" name="is_current" value="0">

    <input
        type="checkbox"
        name="is_current"
        id="is_current"
        value="1"
        class="form-check-input"
        @checked(old('is_current', $term?->is_current ?? false))
    >

    <label for="is_current" class="form-check-label">
        Set as current committee
    </label>
</div>

<div class="form-check mb-3">
    <input type="hidden" name="is_active" value="0">

    <input
        type="checkbox"
        name="is_active"
        id="is_active"
        value="1"
        class="form-check-input"
        @checked(old('is_active', $term?->is_active ?? true))
    >

    <label for="is_active" class="form-check-label">
        Active
    </label>
</div>
