
@php
    $editing = isset($leadershipMessage) && $leadershipMessage;

    $positions = [
        'president' => 'President',
        'general_secretary' => 'General Secretary',
    ];

    $selectedPosition = old(
        'position',
        $editing ? $leadershipMessage->position : ''
    );

    $selectedDesignation = $positions[$selectedPosition] ?? '';

    $isActive = old(
        'is_active',
        $editing ? $leadershipMessage->is_active : true
    );

    $selectedUserId = old(
        'user_id',
        $editing ? $leadershipMessage->user_id : ''
    );

    $selectedPersonName = old(
        'person_name',
        $editing ? $leadershipMessage->person_name : ''
    );

    $searchUrl = $editing
        ? route('admin.cms.leadership-messages.edit', $leadershipMessage)
        : route('admin.cms.leadership-messages.create');
@endphp

<div class="card-body">

    {{-- Position --}}
    <div class="mb-3">
        <label for="position" class="form-label">
            Designation <span class="text-danger">*</span>
        </label>

        <select
            name="position"
            id="position"
            class="form-select @error('position') is-invalid @enderror"
            required>

            <option value="">Select Designation</option>

            @foreach ($positions as $value => $label)
                <option value="{{ $value }}"
                    @selected($selectedPosition === $value)>
                    {{ $label }}
                </option>
            @endforeach

        </select>

        @error('position')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        {{-- Hidden designation value --}}
        <input
            type="hidden"
            name="designation"
            id="designation"
            value="{{ old('designation', $selectedDesignation) }}">
    </div>

    {{-- Person Name / User Autocomplete --}}
    <div
        class="mb-3 position-relative"
        id="personAutocomplete"
        data-search-url="{{ $searchUrl }}">

        <label for="person_name" class="form-label">
            Person Name <span class="text-danger">*</span>
        </label>

        <input
            type="hidden"
            name="user_id"
            id="user_id"
            value="{{ $selectedUserId }}">

        <input
            type="text"
            name="person_name"
            id="person_name"
            value="{{ $selectedPersonName }}"
            class="form-control @error('person_name') is-invalid @enderror"
            placeholder="Search by name, email or membership number..."
            maxlength="200"
            autocomplete="off"
            required>

        @error('person_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        @error('user_id')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror

        {{-- Search Results --}}
        <div
            id="personSearchResults"
            class="list-group position-absolute w-100 shadow-sm d-none"
            style="z-index: 1050; max-height: 300px; overflow-y: auto;">
        </div>

        {{-- Selected User --}}
        <div id="selectedUserWrapper" class="mt-3 d-none">
            <div class="border rounded p-3">
                <div class="d-flex align-items-center gap-3">

                    <img
                        id="selectedUserPhoto"
                        src=""
                        alt="Selected user"
                        width="55"
                        height="55"
                        class="rounded-circle border flex-shrink-0"
                        style="object-fit: cover;">

                    <div class="flex-grow-1">
                        <div id="selectedUserName" class="fw-semibold"></div>

                        <small
                            id="selectedUserEmail"
                            class="d-block text-body-secondary">
                        </small>

                        <small
                            id="selectedUserMembership"
                            class="d-block text-body-secondary">
                        </small>

                        <div class="small text-success mt-1">
                            <i class="bi bi-check-circle-fill me-1"></i>
                            User selected
                        </div>
                    </div>

                    <button
                        type="button"
                        id="clearSelectedUser"
                        class="btn btn-sm btn-outline-danger"
                        title="Remove selected user">

                        <i class="bi bi-x-lg"></i>
                    </button>

                </div>
            </div>
        </div>
    </div>

    {{-- Profile Photo --}}
    <div class="mb-3">
        <label for="photo" class="form-label">
            Profile Photo <small class="text-body-secondary">( Allowed formats: JPG, JPEG, PNG.)</small>
        </label>

        <input
            type="file"
            name="photo"
            id="photo"
            class="form-control @error('photo') is-invalid @enderror"
            accept="image/jpeg,image/png,image/webp">

        <small class="text-body-secondary">
            Uploaded photo takes priority; otherwise, the selected user's profile photo is used automatically.
        </small>

        @error('photo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror

        {{-- Existing Photo --}}
        @if ($editing && $leadershipMessage->photo)
            <div class="mt-3">
                <div class="small text-body-secondary mb-2">
                    Current Photo
                </div>

                <img
                    src="{{ asset('storage/' . $leadershipMessage->photo) }}"
                    alt="{{ $leadershipMessage->person_name }}"
                    class="img-thumbnail"
                    width="110"
                    height="110"
                    style="object-fit: cover;">
            </div>
        @endif

        {{-- Uploaded Photo Preview --}}
        <div id="photoPreviewWrapper" class="mt-3 d-none">
            <div class="small text-body-secondary mb-2">
                Uploaded Photo Preview
            </div>

            <img
                id="photoPreview"
                src=""
                alt="Uploaded photo preview"
                class="img-thumbnail"
                width="110"
                height="110"
                style="object-fit: cover;">
        </div>
    </div>

    <hr>

    {{-- Message --}}
    <div class="mb-3">
        <label for="message" class="form-label">
            Message <span class="text-danger">*</span>
        </label>

        <textarea
            name="message"
            id="message"
            rows="8"
            class="form-control @error('message') is-invalid @enderror"
            placeholder="Write leadership message..."
            required>{{ old('message', $editing ? $leadershipMessage->message : '') }}</textarea>

        @error('message')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <hr>

    {{-- Effective Period --}}
    <div class="row">

        <div class="col-md-6 mb-3">
            <label for="effective_from" class="form-label">
                Effective From
            </label>

            <input
                type="date"
                name="effective_from"
                id="effective_from"
                value="{{ old(
                    'effective_from',
                    $editing ? $leadershipMessage->effective_from?->format('Y-m-d') : ''
                ) }}"
                class="form-control @error('effective_from') is-invalid @enderror">

            @error('effective_from')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6 mb-3">
            <label for="effective_until" class="form-label">
                Effective Until
            </label>

            <input
                type="date"
                name="effective_until"
                id="effective_until"
                value="{{ old(
                    'effective_until',
                    $editing ? $leadershipMessage->effective_until?->format('Y-m-d') : ''
                ) }}"
                class="form-control @error('effective_until') is-invalid @enderror">

            @error('effective_until')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

    </div>

    {{-- Active Status --}}
    <div class="mb-3">
        <div class="form-check form-switch">
            <input
                type="checkbox"
                name="is_active"
                id="is_active"
                value="1"
                class="form-check-input"
                role="switch"
                @checked((bool) $isActive)>

            <label for="is_active" class="form-check-label">
                Active
            </label>
        </div>

        <small class="text-body-secondary">
            Only active leadership messages should be displayed on the public website.
        </small>

        @error('is_active')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>

</div>

{{-- Form Footer --}}
<div class="card-footer d-flex align-items-center gap-2">

    <a
        href="{{ route('admin.cms.leadership-messages.index') }}"
        class="btn btn-outline-secondary">

        <i class="bi bi-arrow-left me-1"></i>
        Back
    </a>

    <button type="submit" class="btn btn-success ms-auto">
        <i class="bi bi-check-circle me-1"></i>
        {{ $submitLabel }}
    </button>

</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* =========================================
       Position -> Designation Auto Update
    ========================================= */

    const positionInput = document.getElementById('position');
    const designationInput = document.getElementById('designation');

    const designationMap = {
        president: 'President',
        general_secretary: 'General Secretary'
    };

    function updateDesignation() {
        designationInput.value =
            designationMap[positionInput.value] || '';
    }

    if (positionInput && designationInput) {
        positionInput.addEventListener('change', updateDesignation);
        updateDesignation();
    }

    /* =========================================
       User Autocomplete
    ========================================= */

    const autocomplete = document.getElementById('personAutocomplete');

    if (autocomplete) {
        const searchUrl = autocomplete.dataset.searchUrl;

        const personInput = document.getElementById('person_name');
        const userIdInput = document.getElementById('user_id');
        const resultsContainer = document.getElementById('personSearchResults');

        const selectedWrapper = document.getElementById('selectedUserWrapper');
        const selectedPhoto = document.getElementById('selectedUserPhoto');
        const selectedName = document.getElementById('selectedUserName');
        const selectedEmail = document.getElementById('selectedUserEmail');
        const selectedMembership = document.getElementById('selectedUserMembership');
        const clearSelectedButton = document.getElementById('clearSelectedUser');

        let searchTimer = null;
        let activeController = null;
        let selectedUser = null;

        const defaultAvatar = 'data:image/svg+xml;charset=UTF-8,' +
            encodeURIComponent(`
                <svg xmlns="http://www.w3.org/2000/svg" width="100" height="100">
                    <rect width="100%" height="100%" fill="#e9ecef"/>
                    <circle cx="50" cy="38" r="18" fill="#adb5bd"/>
                    <path d="M15 95c2-22 16-34 35-34s33 12 35 34" fill="#adb5bd"/>
                </svg>
            `);

        function hideResults() {
            resultsContainer.innerHTML = '';
            resultsContainer.classList.add('d-none');
        }

        function showSelectedUser(user) {
            selectedUser = user;

            userIdInput.value = user.id;
            personInput.value = user.full_name;

            selectedName.textContent = user.full_name || 'Unknown User';
            selectedEmail.textContent = user.email || 'Email not available';

            selectedMembership.textContent = user.membership_number
                ? 'Membership No: ' + user.membership_number
                : 'Membership number not available';

            selectedPhoto.src = user.photo_url || defaultAvatar;

            selectedWrapper.classList.remove('d-none');

            hideResults();
        }

        function clearSelectedUser() {
            selectedUser = null;
            userIdInput.value = '';

            selectedWrapper.classList.add('d-none');

            selectedPhoto.src = '';
            selectedName.textContent = '';
            selectedEmail.textContent = '';
            selectedMembership.textContent = '';
        }

        function renderUsers(users) {
            resultsContainer.innerHTML = '';

            if (!Array.isArray(users) || users.length === 0) {
                const empty = document.createElement('div');

                empty.className = 'list-group-item text-body-secondary small';
                empty.textContent = 'No matching users found.';

                resultsContainer.appendChild(empty);
                resultsContainer.classList.remove('d-none');

                return;
            }

            users.forEach(function (user) {
                const button = document.createElement('button');

                button.type = 'button';
                button.className =
                    'list-group-item list-group-item-action d-flex align-items-center gap-3';

                const avatar = document.createElement('img');

                avatar.src = user.photo_url || defaultAvatar;
                avatar.alt = '';
                avatar.width = 45;
                avatar.height = 45;
                avatar.className = 'rounded-circle border flex-shrink-0';
                avatar.style.objectFit = 'cover';

                const details = document.createElement('div');
                details.className = 'text-start flex-grow-1';

                const name = document.createElement('div');
                name.className = 'fw-semibold';
                name.textContent = user.full_name || 'Unknown User';

                const email = document.createElement('div');
                email.className = 'small text-body-secondary';
                email.textContent = user.email || 'Email not available';

                const membership = document.createElement('div');
                membership.className = 'small text-body-secondary';
                membership.textContent = user.membership_number
                    ? 'Membership No: ' + user.membership_number
                    : 'Membership number not available';

                details.appendChild(name);
                details.appendChild(email);
                details.appendChild(membership);

                button.appendChild(avatar);
                button.appendChild(details);

                button.addEventListener('click', function () {
                    showSelectedUser(user);
                });

                resultsContainer.appendChild(button);
            });

            resultsContainer.classList.remove('d-none');
        }

        async function searchUsers(query) {
            if (query.length < 2) {
                hideResults();
                return;
            }

            if (activeController) {
                activeController.abort();
            }

            activeController = new AbortController();

            const controller = activeController;

            const url = new URL(searchUrl, window.location.origin);
            url.searchParams.set('q', query);

            try {
                const response = await fetch(url, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    credentials: 'same-origin',
                    signal: controller.signal
                });

                if (!response.ok) {
                    throw new Error('Unable to search users.');
                }

                const users = await response.json();

                if (controller !== activeController) {
                    return;
                }

                renderUsers(users);

            } catch (error) {
                if (error.name !== 'AbortError') {
                    console.error(error);
                    hideResults();
                }
            }
        }

        personInput.addEventListener('input', function () {
            const query = this.value.trim();

            if (selectedUser && query !== selectedUser.full_name) {
                clearSelectedUser();
            }

            clearTimeout(searchTimer);

            if (activeController) {
                activeController.abort();
            }

            if (query.length < 2) {
                hideResults();
                return;
            }

            searchTimer = setTimeout(function () {
                searchUsers(query);
            }, 300);
        });

        clearSelectedButton.addEventListener('click', function () {
            clearSelectedUser();
            personInput.value = '';
            personInput.focus();
        });

        document.addEventListener('click', function (event) {
            if (!autocomplete.contains(event.target)) {
                hideResults();
            }
        });

        // Restore selected user in edit mode or after validation errors.
        const initialUserId = userIdInput.value;
        const initialPersonName = personInput.value.trim();

        if (initialUserId && initialPersonName.length >= 2) {
            const url = new URL(searchUrl, window.location.origin);
            url.searchParams.set('q', initialPersonName);

            fetch(url, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            })
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('Unable to restore selected user.');
                }

                return response.json();
            })
            .then(function (users) {
                const user = users.find(function (item) {
                    return String(item.id) === String(initialUserId);
                });

                if (user) {
                    showSelectedUser(user);
                }
            })
            .catch(function (error) {
                console.error(error);
            });
        }
    }


    const photoInput = document.getElementById('photo');
    const previewWrapper = document.getElementById('photoPreviewWrapper');
    const previewImage = document.getElementById('photoPreview');

    if (photoInput && previewWrapper && previewImage) {
        let previewUrl = null;

        photoInput.addEventListener('change', function () {
            const file = this.files?.[0];

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
                previewUrl = null;
            }

            if (!file) {
                previewImage.src = '';
                previewWrapper.classList.add('d-none');
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/jpg'
            ];

            if (!allowedTypes.includes(file.type)) {
                this.value = '';
                previewImage.src = '';
                previewWrapper.classList.add('d-none');

                alert('Please select a valid JPG, PNG image.');
                return;
            }

            previewUrl = URL.createObjectURL(file);
            previewImage.src = previewUrl;

            previewWrapper.classList.remove('d-none');
        });

        window.addEventListener('beforeunload', function () {
            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
            }
        });
    }

});
</script>
@endpush
