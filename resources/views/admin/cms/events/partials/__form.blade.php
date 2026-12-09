
@php
    $isEdit = isset($event) && $event !== null;

    $registrationEnabled = (bool) old(
        'registration_enabled',
        $event?->registration_enabled ?? false
    );

    $registrationFee = old(
        'registration_fee',
        $event?->registration_fee ?? '0.00'
    );
@endphp

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Please correct the following errors:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ $action }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    @if($method !== 'POST')
        @method($method)
    @endif

    <div class="row">
        <div class="col-lg-8">

            {{-- Event Information --}}
            <div class="card card-outline card-primary">
                <div class="card-header">
                    <h3 class="card-title">Event Information</h3>
                </div>

                <div class="card-body">

                    <div class="mb-3">
                        <label for="title" class="form-label">
                            Event Title <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="title"
                            id="title"
                            class="form-control @error('title') is-invalid @enderror"
                            value="{{ old('title', $event?->title) }}"
                            maxlength="250"
                            placeholder="Enter event title"
                            required
                        >

                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="slug" class="form-label">
                            Slug <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            name="slug"
                            id="slug"
                            class="form-control @error('slug') is-invalid @enderror"
                            value="{{ old('slug', $event?->slug) }}"
                            maxlength="280"
                            placeholder="event-slug"
                            data-slug-source="#title"
                            required
                        >

                        @error('slug')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        <small class="text-muted">
                            Automatically generated from the event title. You can edit it manually.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">
                            Description
                        </label>

                        <textarea
                            name="description"
                            id="description"
                            rows="8"
                            class="form-control @error('description') is-invalid @enderror"
                            placeholder="Write event details..."
                        >{{ old('description', $event?->description) }}</textarea>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- <div class="mb-3">
                        <label for="featured_image" class="form-label">
                            Featured Image
                        </label>

                        @if($isEdit && $event->featured_image)
                            <div class="mb-2">
                                <img
                                    src="{{ Storage::disk('public')->url($event->featured_image) }}"
                                    alt="{{ $event->title }}"
                                    class="img-thumbnail"
                                    style="max-width: 220px;"
                                >
                            </div>
                        @endif

                        <input
                            type="file"
                            name="featured_image"
                            id="featured_image"
                            class="form-control @error('featured_image') is-invalid @enderror"
                            accept="image/jpeg,image/png,image/webp"
                        >

                        <small class="text-muted">
                            Allowed image formats: JPG, PNG, WEBP.
                            Leave empty to keep the current image.
                        </small>

                        @error('featured_image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div> --}}

                </div>
            </div>

            {{-- Schedule and Venue --}}
            <div class="card card-outline card-info">
                <div class="card-header">
                    <h3 class="card-title">Schedule & Venue</h3>
                </div>

                <div class="card-body">
                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label for="starts_at" class="form-label">
                                Start Date & Time
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="datetime-local"
                                name="starts_at"
                                id="starts_at"
                                class="form-control @error('starts_at') is-invalid @enderror"
                                value="{{ old('starts_at', $event?->starts_at?->format('Y-m-d\TH:i')) }}"
                                required
                            >

                            @error('starts_at')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="ends_at" class="form-label">
                                End Date & Time
                            </label>

                            <input
                                type="datetime-local"
                                name="ends_at"
                                id="ends_at"
                                class="form-control @error('ends_at') is-invalid @enderror"
                                value="{{ old('ends_at', $event?->ends_at?->format('Y-m-d\TH:i')) }}"
                            >

                            @error('ends_at')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-12 mb-3">
                            <label for="venue" class="form-label">
                                Venue
                            </label>

                            <input
                                type="text"
                                name="venue"
                                id="venue"
                                class="form-control @error('venue') is-invalid @enderror"
                                value="{{ old('venue', $event?->venue) }}"
                                maxlength="250"
                                placeholder="Enter event venue"
                            >

                            @error('venue')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                    </div>
                </div>
            </div>

            {{-- Registration --}}
            <div class="card card-outline card-warning">
                <div class="card-header">
                    <h3 class="card-title">Event Registration</h3>
                </div>

                <div class="card-body">

                    <input type="hidden" name="registration_enabled" value="0">

                    <div class="form-check mb-3">
                        <input
                            type="checkbox"
                            name="registration_enabled"
                            id="registration_enabled"
                            value="1"
                            class="form-check-input"
                            @checked($registrationEnabled)
                        >

                        <label for="registration_enabled" class="form-check-label">
                            Enable Event Registration
                        </label>
                    </div>

                    <div id="registrationSettings"
                         class="{{ $registrationEnabled ? '' : 'd-none' }}">

                        <div class="row">

                            {{-- Registration Fee --}}
                            <div class="col-md-6 mb-3">
                                <label for="registration_fee" class="form-label">
                                    Registration Fee (BDT)
                                </label>

                                <div class="input-group">
                                    <span class="input-group-text">৳</span>

                                    <input
                                        type="number"
                                        name="registration_fee"
                                        id="registration_fee"
                                        class="form-control @error('registration_fee') is-invalid @enderror"
                                        value="{{ $registrationFee }}"
                                        min="0"
                                        max="99999999.99"
                                        step="0.01"
                                        placeholder="0.00"
                                        @disabled(!$registrationEnabled)
                                    >
                                </div>

                                @error('registration_fee')
                                    <div class="text-danger small mt-1">
                                        {{ $message }}
                                    </div>
                                @enderror

                                <small class="text-muted">
                                    Enter 0 for a free event.
                                </small>

                                <div class="mt-2">
                                    <span id="eventFeeStatus"
                                          class="badge {{ (float) $registrationFee > 0 ? 'badge-warning' : 'badge-success' }}">
                                        {{ (float) $registrationFee > 0 ? 'Paid Event' : 'Free Event' }}
                                    </span>
                                </div>
                            </div>

                            {{-- Registration Limit --}}
                            <div class="col-md-6 mb-3">
                                <label for="registration_limit" class="form-label">
                                    Registration Limit
                                </label>

                                <input
                                    type="number"
                                    name="registration_limit"
                                    id="registration_limit"
                                    min="1"
                                    class="form-control @error('registration_limit') is-invalid @enderror"
                                    value="{{ old('registration_limit', $event?->registration_limit) }}"
                                    placeholder="Unlimited"
                                    @disabled(!$registrationEnabled)
                                >

                                @error('registration_limit')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Registration Deadline --}}
                            <div class="col-md-6 mb-3">
                                <label for="registration_deadline" class="form-label">
                                    Registration Deadline
                                </label>

                                <input
                                    type="datetime-local"
                                    name="registration_deadline"
                                    id="registration_deadline"
                                    class="form-control @error('registration_deadline') is-invalid @enderror"
                                    value="{{ old('registration_deadline', $event?->registration_deadline?->format('Y-m-d\TH:i')) }}"
                                    @disabled(!$registrationEnabled)
                                >

                                @error('registration_deadline')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>

                        <div class="alert alert-info mb-0">
                            <i class="fas fa-info-circle"></i>
                            Set registration fee to <strong>0.00</strong>
                            for a free event. Enter an amount for a paid event.
                        </div>

                    </div>

                    <div id="registrationDisabledMessage"
                         class="alert alert-secondary mb-0 {{ $registrationEnabled ? 'd-none' : '' }}">
                        Event registration is disabled. Participants will not be able to register.
                    </div>

                </div>
            </div>

        </div>

        <div class="col-lg-4">

            {{-- Category --}}
            <div class="card card-outline card-secondary">
                <div class="card-header">
                    <h3 class="card-title">Category</h3>
                </div>

                <div class="card-body">
                    <label for="category_id" class="form-label">
                        Event Category<span class="text-danger">*</span>
                    </label>

                    <select
                        name="category_id"
                        id="category_id"
                        class="form-select @error('category_id') is-invalid @enderror required"
                    >
                        <option value="">Select Category</option>

                        @foreach($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                @selected(old('category_id', $event?->category_id) == $category->id)
                            >
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>

                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    @if($categories->isEmpty())
                        <small class="text-muted">
                            No categories available.
                        </small>
                    @endif
                </div>
            </div>

            {{-- Publishing --}}
            <div class="card card-outline card-success">
                <div class="card-header">
                    <h3 class="card-title">Publishing Options</h3>
                </div>

                <div class="card-body">

                    <input type="hidden" name="is_active" value="0">

                    <div class="form-check mb-3">
                        <input
                            type="checkbox"
                            name="is_active"
                            id="is_active"
                            value="1"
                            class="form-check-input"
                            @checked(old('is_active', $event?->is_active ?? true))
                        >

                        <label for="is_active" class="form-check-label">
                            Publish Event
                        </label>
                    </div>

                    <input type="hidden" name="is_featured" value="0">

                    <div class="form-check">
                        <input
                            type="checkbox"
                            name="is_featured"
                            id="is_featured"
                            value="1"
                            class="form-check-input"
                            @checked(old('is_featured', $event?->is_featured ?? false))
                        >

                        <label for="is_featured" class="form-check-label">
                            Featured Event
                        </label>
                    </div>

                </div>
            </div>

        </div>
    </div>

    {{-- Form Actions --}}
    <div class="card">
        <div class="card-body d-flex justify-content-between">
            <a href="{{ route('admin.cms.events.index') }}"
               class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save"></i> {{ $buttonText }}
            </button>
        </div>
    </div>

</form>

{{-- Registration Fee Toggle --}}
@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const registrationCheckbox = document.getElementById('registration_enabled');
        const registrationSettings = document.getElementById('registrationSettings');
        const registrationDisabledMessage = document.getElementById('registrationDisabledMessage');

        const registrationFee = document.getElementById('registration_fee');
        const registrationLimit = document.getElementById('registration_limit');
        const registrationDeadline = document.getElementById('registration_deadline');
        const eventFeeStatus = document.getElementById('eventFeeStatus');

        function updateRegistrationSettings() {
            const enabled = registrationCheckbox.checked;

            registrationSettings.classList.toggle('d-none', !enabled);
            registrationDisabledMessage.classList.toggle('d-none', enabled);

            registrationFee.disabled = !enabled;
            registrationLimit.disabled = !enabled;
            registrationDeadline.disabled = !enabled;

            updateFeeStatus();
        }

        function updateFeeStatus() {
            const fee = parseFloat(registrationFee.value) || 0;
            const isPaid = fee > 0;

            eventFeeStatus.textContent = isPaid ? 'Paid Event' : 'Free Event';

            eventFeeStatus.classList.toggle('badge-warning', isPaid);
            eventFeeStatus.classList.toggle('badge-success', !isPaid);
        }

        registrationCheckbox.addEventListener('change', updateRegistrationSettings);
        registrationFee.addEventListener('input', updateFeeStatus);

        updateRegistrationSettings();
    });
</script>
@endpush
