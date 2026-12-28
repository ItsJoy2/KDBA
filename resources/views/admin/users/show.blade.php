
@extends('layouts.app')

@section('title', 'Member Profile')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="mb-1">Member Profile</h4>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>

            @if(auth()->user()->hasPermission('users.edit'))
                <a href="{{ route('users.edit', $user) }}" class="btn btn-primary">
                    <i class="bi bi-pencil me-1"></i> Edit
                </a>
            @endif
        </div>
    </div>

    @include('components.global-feedback')

    <div class="row g-4">
        <div class="col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center p-4">

                    @if($photoUrl)
                        <img
                            src="{{ $photoUrl }}"
                            alt="Member Photo"
                            class="rounded-circle mb-3 border"
                            style="width:90px;height:90px;object-fit:cover;"
                        >
                    @else
                        <div class="rounded-circle bg-primary-subtle text-primary d-inline-flex
                                    justify-content-center align-items-center mb-3"
                            style="width:90px;height:90px;font-size:30px;">
                            {{ mb_strtoupper(mb_substr($user->full_name ?? 'M', 0, 1)) }}
                        </div>
                    @endif

                    <h5 class="mb-1">{{ $user->full_name }}</h5>

                    <div class="text-muted mb-3">
                        {{ $user->membership_number ?: 'Membership number not assigned' }}
                    </div>

                    <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
                        <span class="badge text-bg-{{ $user->approval_status === 'approved' ? 'success' : ($user->approval_status === 'pending' ? 'warning' : 'danger') }}">
                            {{ ucfirst($user->approval_status) }}
                        </span>

                        <span class="badge text-bg-secondary">
                            {{ ucwords(str_replace('_', ' ', $user->member_status)) }}
                        </span>
                    </div>

                    <div class="text-start border-top pt-3">
                        <div class="mb-3">
                            <small class="text-muted d-block">Mobile</small>
                            <span>{{ $user->mobile ?: '—' }}</span>
                        </div>

                        <div class="mb-3">
                            <small class="text-muted d-block">Email</small>
                            <span>{{ $user->email ?: '—' }}</span>
                        </div>

                        <div>
                            <small class="text-muted d-block">Record created</small>
                            <span>{{ $user->created_at?->format('d M Y, h:i A') ?? '—' }}</span>
                        </div>
                    </div>

                    <div class="card border-0 shadow-sm mt-4 border-top">
                        <div class="card-header text-start px-0">
                            <strong>
                                <i class="bi bi-award me-2"></i>Professional Details
                            </strong>
                        </div>

                        <div class="text-start pt-3">
                            <div class="mb-3">
                                <small class="text-muted d-block">Membership number</small>
                                <span>{{ $user->membership_number ?: '—' }}</span>
                            </div>

                            <div class="mb-3">
                                <small class="text-muted d-block">Bar joining date</small>
                                <span>{{ $user->bar_join_date?->format('d M Y') ?? '—' }}</span>
                            </div>

                            {{-- <div>
                                <small class="text-muted d-block">Sanad number</small>
                                <span>{{ $user->sanad_number ?: '—' }}</span>
                            </div>
                            <div>
                                <small class="text-muted d-block">Sanad number</small>
                                <span>{{ $user->sanad_number ?: '—' }}</span>
                            </div> --}}

                            @if($user->ppt)
                                <div class="text-center">
                                    <div id="qr-box-{{ $user->id }}" style="display:inline-block;background:#fff;padding:8px">
                                        {!! $user->qrSvg(180) !!}
                                    </div>

                                    <div class="d-flex justify-content-center gap-2 mt-2 flex-wrap">
                                        <a href="{{ $user->publicCardUrl() }}" target="_blank"
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-person-vcard me-1"></i>Open ID card
                                        </a>

                                        <div class="dropdown">
                                            <button class="btn btn-sm btn-primary dropdown-toggle" type="button"
                                                    data-bs-toggle="dropdown">
                                                <i class="bi bi-download me-1"></i>Download QR
                                            </button>

                                            <ul class="dropdown-menu">
                                                <li>
                                                    <a class="dropdown-item" href="#"
                                                       onclick="downloadQrJpg({{ $user->id }}, '{{ $user->membership_number ?: $user->id }}'); return false;">
                                                        JPG
                                                    </a>
                                                </li>

                                                <li>
                                                    <a class="dropdown-item" href="{{ route('users.qr.pdf', $user) }}">
                                                        PDF
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-xl-8">
            {{-- @if( auth()->user()?->hasPermission('users.approve') || auth()->user()?->roles()->where('slug', 'super-admin')->exists())
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-header py-3">
                        <strong><i class="bi bi-patch-check me-2"></i>Approval</strong>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('users.approve', $user) }}"
                              class="d-flex flex-wrap align-items-end gap-3">
                            @csrf
                            @method('PATCH')

                            <div class="flex-grow-1">
                                <label class="form-label">Approval status</label>
                                <select name="approval_status" class="form-select" required>
                                    @foreach(['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $value => $label)
                                        <option value="{{ $value }}"
                                            @selected(old('approval_status', $user->approval_status) === $value)>
                                            {{ $label }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary">
                                Update Approval
                            </button>
                        </form>
                    </div>
                </div>
            @endif --}}

            @php
                $canAssignRoles = auth()->user()?->roles()->where('slug', 'super-admin')->exists()
                    || auth()->user()?->hasPermission('users.assign_roles');

                $canChangeStatus = auth()->user()?->hasPermission('users.change_status');
            @endphp

            @if($canAssignRoles || $canChangeStatus)
                <div class="row g-4 mt-1 mb-4">

                    {{-- Change User Role --}}
                    {{-- @if($canAssignRoles)
                        <div class="col-12 col-md-6">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-header py-3">
                                    <strong><i class="bi bi-shield-check me-2"></i>Change User Role</strong>
                                </div>

                                <div class="card-body">
                                    <p class="text-muted small">
                                        Select a role to update this user's permissions.
                                    </p>

                                    <form action="{{ route('users.roles.update', $user) }}" method="POST">
                                        @csrf
                                        @method('PATCH')

                                        <div class="mb-3">
                                            <label for="role_id" class="form-label">Assigned Role</label>

                                            <select name="role_id" id="role_id" class="form-select" required>
                                                <option value="">Select a role</option>

                                                @foreach($roles as $role)
                                                    <option value="{{ $role->id }}"
                                                        @selected($user->roles->contains('id', $role->id))>
                                                        {{ $role->name }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            @error('role_id')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <button type="submit" class="btn btn-primary">Update Role</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif --}}

                    {{-- Member Status --}}
                    @if($canChangeStatus)
                        <div class="col-12 col-md-12">
                            <div class="card border-0 shadow-sm h-100">
                                <div class="card-header py-3">
                                    <strong>
                                        <i class="bi bi-person-gear me-2"></i>Member Status
                                    </strong>
                                </div>

                                <div class="card-body">
                                    <p class="text-muted small">
                                        Change this user's membership status.
                                    </p>

                                    <form
                                        method="POST"
                                        action="{{ route('users.change-status', $user) }}"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <div class="mb-3">
                                            <label for="member_status" class="form-label">
                                                Member status
                                            </label>

                                            <select
                                                name="member_status"
                                                id="member_status"
                                                class="form-select"
                                                required
                                            >
                                                @foreach([
                                                    'member' => 'Member',
                                                    'inactive' => 'Inactive',
                                                    'suspended' => 'Suspended',
                                                    'deceased' => 'Deceased',
                                                    'apprentice' => 'Apprentice',
                                                    'lawyer_assistant' => 'Lawyer Assistant',
                                                    'office_staff' => 'Office Staff',
                                                ] as $value => $label)
                                                    <option
                                                        value="{{ $value }}"
                                                        @selected(old('member_status', $user->member_status) === $value)
                                                    >
                                                        {{ $label }}
                                                    </option>
                                                @endforeach
                                            </select>

                                            @error('member_status')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- Member Type --}}
                                        <div
                                            class="mb-3"
                                            id="member-type-section"
                                            style="{{ old('member_status', $user->member_status) === 'member' ? '' : 'display:none;' }}"
                                        >
                                            <label for="member_type" class="form-label">
                                                Member Type <span class="text-danger">*</span>
                                            </label>

                                            <select
                                                name="member_type"
                                                id="member_type"
                                                class="form-select"
                                            >
                                                <option value="">Select member type</option>

                                                <option
                                                    value="mother_member"
                                                    @selected(old('member_type', $user->member_type) === 'mother_member')
                                                >
                                                    Mother Member
                                                </option>

                                                <option
                                                    value="sub_member"
                                                    @selected(old('member_type', $user->member_type) === 'sub_member')
                                                >
                                                    Sub Member
                                                </option>
                                            </select>

                                            @error('member_type')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- Bar Transfer Information --}}
                                        <div class="mb-3">
                                            <label for="bar_transfer_info" class="form-label">
                                                Bar Transfer Information
                                            </label>

                                            <textarea
                                                name="bar_transfer_info"
                                                id="bar_transfer_info"
                                                class="form-control"
                                                rows="3"
                                                maxlength="10000"
                                                placeholder="Enter bar transfer information..."
                                            >{{ old('bar_transfer_info', $user->bar_transfer_info) }}</textarea>

                                            @error('bar_transfer_info')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        {{-- Death Information --}}
                                        <div
                                            class="mb-3"
                                            id="death-info-section"
                                            style="{{ old('member_status', $user->member_status) === 'deceased' ? '' : 'display:none;' }}"
                                        >
                                            <label for="death_info" class="form-label">
                                                Death Information
                                            </label>

                                            <textarea
                                                name="death_info"
                                                id="death_info"
                                                class="form-control"
                                                rows="3"
                                                maxlength="10000"
                                                placeholder="Enter death information..."
                                                {{ old('member_status', $user->member_status) === 'deceased' ? '' : 'disabled' }}
                                            >{{ old('death_info', $user->death_info) }}</textarea>

                                            @error('death_info')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="d-grid">
                                            <button type="submit" class="btn btn-outline-primary">
                                                <i class="bi bi-check-circle me-1"></i>
                                                Update Status
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif

                </div>
            @endif

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header py-3">
                    <strong>
                        <i class="bi bi-person-lines-fill me-2"></i>Personal Details
                    </strong>
                </div>

                <div class="card-body">
                    <div class="row g-3">
                        @foreach([
                            'Father’s name' => $user->father_name,
                            'Mother’s name' => $user->mother_name,
                            'Date of birth' => $user->dob?->format('d M Y'),
                            'Gender' => $user->gender ? ucfirst($user->gender) : null,
                            'Blood group' => $user->blood_group,
                            'NID / Passport number' => $user->nid_passport_number,
                            'Present address' => $user->present_address,
                            'Permanent address' => $user->permanent_address,
                        ] as $label => $value)
                            <div class="col-md-6">
                                <small class="text-muted d-block">{{ $label }}</small>
                                <div class="fw-medium">{{ $value ?: '—' }}</div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header py-3">
                    <strong>
                        <i class="bi bi-card-image me-2"></i>
                        NID Documents
                    </strong>
                </div>

                <div class="card-body">
                    <div class="row g-4">
                        @foreach(['front' => 'NID Front', 'back' => 'NID Back'] as $side => $label)
                            <div class="col-md-6">
                                <h6>{{ $label }}</h6>

                                @if($nidImages[$side])
                                    <a href="{{ $nidImages[$side] }}"
                                       target="_blank"
                                       rel="noopener noreferrer">
                                        <img
                                            src="{{ $nidImages[$side] }}"
                                            alt="{{ $label }}"
                                            class="img-fluid border rounded"
                                            style="width:100%;max-height:300px;object-fit:contain;"
                                        >
                                    </a>
                                @else
                                    <p class="text-muted">Image not uploaded.</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function downloadQrJpg(userId, label) {
    const svgEl = document.querySelector('#qr-box-' + userId + ' svg');
    if (!svgEl) return;

    const svgData = new XMLSerializer().serializeToString(svgEl);
    const size = 1000;
    const pad = 60;

    const img = new Image();
    img.onload = function () {
        const canvas = document.createElement('canvas');
        canvas.width = size + pad * 2;
        canvas.height = size + pad * 2;

        const ctx = canvas.getContext('2d');
        ctx.fillStyle = '#ffffff';          // JPG-te transparent hoy na, tai white background
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        ctx.drawImage(img, pad, pad, size, size);

        canvas.toBlob(function (blob) {
            const url = URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = 'qr-' + label + '.jpg';
            document.body.appendChild(a);
            a.click();
            a.remove();
            setTimeout(() => URL.revokeObjectURL(url), 1000);
        }, 'image/jpeg', 0.95);
    };

    img.src = 'data:image/svg+xml;base64,' + btoa(unescape(encodeURIComponent(svgData)));
}

document.addEventListener('DOMContentLoaded', function () {
    const memberStatus = document.getElementById('member_status');
    const memberTypeSection = document.getElementById('member-type-section');
    const memberType = document.getElementById('member_type');
    const deathInfoSection = document.getElementById('death-info-section');
    const deathInfo = document.getElementById('death_info');

    if (!memberStatus) {
        return;
    }

    function toggleMemberFields() {
        const isMember = memberStatus.value === 'member';
        const isDeceased = memberStatus.value === 'deceased';

        if (memberTypeSection) {
            memberTypeSection.style.display = isMember ? 'block' : 'none';
        }

        if (memberType) {
            memberType.required = isMember;
            memberType.disabled = !isMember;
        }

        if (deathInfoSection) {
            deathInfoSection.style.display = isDeceased ? 'block' : 'none';
        }

        if (deathInfo) {
            deathInfo.disabled = !isDeceased;
        }
    }

    memberStatus.addEventListener('change', toggleMemberFields);

    toggleMemberFields();
});
</script>
@endpush
