<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\Invoice;
use App\Models\PaymentGateway;
use App\Models\Role;
use App\Models\User;
use App\Services\Membership\MembershipFeeService;
use App\Services\Rbac\PermissionService;
use App\Services\UserManagementService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Mpdf\Mpdf;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class UserController extends Controller
{
    private const APPROVAL_STATUSES = [
        'pending',
        'approved',
        'rejected',
    ];

    private const MEMBER_STATUSES = [
        User::MEMBER_STATUS_MEMBER,
        User::MEMBER_STATUS_APPRENTICE,
        User::MEMBER_STATUS_LAWYER_ASSISTANT,
        User::MEMBER_STATUS_INACTIVE,
        User::MEMBER_STATUS_SUSPENDED,
        User::MEMBER_STATUS_DECEASED,
        User::MEMBER_STATUS_OFFICE_STAFF,
    ];



public function index(Request $request): View
{
    $actor = $request->user();

    abort_unless(
        $actor?->hasPermission('users.view')
            || $actor?->roles()
                ->where('slug', 'super-admin')
                ->exists(),
        403
    );

    $filters = $request->validate([
        'search' => ['nullable', 'string', 'max:150'],

        'approval_status' => [
            'nullable',
            Rule::in(self::APPROVAL_STATUSES),
        ],

        'member_status' => [
            'nullable',
            Rule::in([
                '__general__',
                ...self::MEMBER_STATUSES,
            ]),
        ],

        'member_type' => [
            'nullable',
            Rule::in(User::MEMBER_TYPES),
        ],

        'per_page' => [
            'nullable',
            'integer',
            'in:10,20,50,100',
        ],
    ]);

    $query = User::query()
        // Exclude Super Admin users.
        ->whereDoesntHave('roles', function (Builder $roleQuery) {
            $roleQuery->where('slug', 'super-admin');
        })

        // Exclude only these two office users.
        ->where(function (Builder $builder) {
            $builder->whereNull('email')
                ->orWhereRaw(
                    "LOWER(TRIM(email)) NOT IN (?, ?)",
                    [
                        'secretary@kdba.bd',
                        'officestaff@kdba.bd',
                    ]
                );
        })

        ->select([
            'id',
            'full_name',
            'email',
            'mobile',
            'photo',
            'membership_number',
            'blood_group',
            'approval_status',
            'member_status',
            'member_type',
            'chamber_room_no',
            'chamber_type',
            'lawyer_id',
            'created_at',
        ])
        ->with([
            'lawyer:id,full_name',
            'roles:id,name,slug',
        ]);

    // Search Filter
    if (!empty($filters['search'])) {
        $search = trim($filters['search']);

        $query->where(function (Builder $builder) use ($search) {
            $builder->where('full_name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('mobile', 'like', "%{$search}%")
                ->orWhere('membership_number', 'like', "%{$search}%")
                ->orWhere('blood_group', 'like', "%{$search}%");
        });
    }

    // Approval Status Filter
    if (!empty($filters['approval_status'])) {
        $query->where(
            'approval_status',
            $filters['approval_status']
        );
    }

    // Member Status Filter
    if (!empty($filters['member_status'])) {
        if ($filters['member_status'] === '__general__') {
            $query->whereNull('member_status');
        } else {
            $query->where(
                'member_status',
                $filters['member_status']
            );
        }
    }

    // Member Type Filter
    if (!empty($filters['member_type'])) {
        $query->where(
            'member_type',
            $filters['member_type']
        );
    }

    // Pagination
    $users = $query
        ->latest('id')
        ->paginate((int) ($filters['per_page'] ?? 15))
        ->withQueryString();

    // Private Photo URL
    $disk = Storage::disk('local');

    $users->getCollection()->transform(function ($member) use ($disk) {
        $path = $member->photo;

        $member->photo_url = (
            is_string($path)
            && $path !== ''
            && $disk->exists($path)
        )
            ? 'data:' . ($disk->mimeType($path) ?: 'image/jpeg')
                . ';base64,' . base64_encode($disk->get($path))
            : null;

        return $member;
    });

    // Payment Gateways
    $paymentGateways = PaymentGateway::query()
        ->where('is_active', true)
        ->orderBy('sort_order')
        ->orderBy('name')
        ->get();

    return view('admin.users.index', compact(
        'users',
        'filters',
        'paymentGateways'
    ));
}


    public function create(Request $request): View
    {
        abort_unless(
            $request->user()?->hasPermission('users.create'),
            403
        );

        $roles = Role::query()
            ->where('slug', '!=', 'super-admin')
            ->orderBy('name')
            ->get();

        $lawyers = User::query()
            ->where('member_status', User::MEMBER_STATUS_MEMBER)
            ->whereIn('member_type', User::MEMBER_TYPES)
            ->orderBy('full_name')
            ->get([
                'id',
                'full_name',
                'membership_number',
                'bar_join_date',
            ]);

        return view('admin.users.create', compact(
            'roles',
            'lawyers'
        ));
    }

    public function store(
        StoreUserRequest $request,
        PermissionService $permissionService
    ): RedirectResponse {
        $actor = $request->user();
        $data = $request->validated();

        abort_unless($actor, 403);

        // Lawyers can only create their own assistants/apprentices.
        if (! $this->canManageAllUsers($actor)) {
            abort_unless(
                $this->isEligibleLawyer($actor),
                403,
                'You are not authorized to create users.'
            );

            abort_unless(
                in_array($data['member_status'] ?? null, [
                    User::MEMBER_STATUS_LAWYER_ASSISTANT,
                    User::MEMBER_STATUS_APPRENTICE,
                ], true),
                403,
                'You can only create your own lawyer assistants or apprentices.'
            );

            $data['lawyer_id'] = $actor->id;
        }

        // Enforce the senior-lawyer requirement on the server.
        $this->validateApprenticeSeniorLawyer($data);

        // Capture role selection before removing request-only fields.
        $canAssignRoles = $this->canAssignRoles();

        $rolesSubmitted = $canAssignRoles
            && (bool) ($data['roles_selection_submitted'] ?? false);

        $selectedRoleIds = $data['roles'] ?? [];

        unset(
            $data['roles'],
            $data['roles_selection_submitted']
        );

        $uploadedFiles = [];

        try {
            if ($request->hasFile('photo')) {
                $data['photo'] = $this->storePrivateFile(
                    $request->file('photo'),
                    'members/photos'
                );

                $uploadedFiles[] = $data['photo'];
            }

            $nidImages = [];

            foreach (['front', 'back'] as $side) {
                if ($request->hasFile("nid_images.{$side}")) {
                    $path = $this->storePrivateFile(
                        $request->file("nid_images.{$side}"),
                        'members/nid'
                    );

                    $nidImages[$side] = $path;
                    $uploadedFiles[] = $path;
                }
            }

            unset($data['nid_images']);

            $user = DB::transaction(function () use (
                $data,
                $nidImages,
                $actor,
                $permissionService,
                $canAssignRoles,
                $rolesSubmitted,
                $selectedRoleIds
            ) {
                $user = new User();

                $user->forceFill($data);

                $user->nid_images = $nidImages ?: null;
                $user->created_by = $actor->id;
                $user->updated_by = $actor->id;

                // Clear membership-specific fields for non-members.
                if ($user->member_status !== User::MEMBER_STATUS_MEMBER) {
                    $user->member_type = null;
                    $user->chamber_room_no = null;
                    $user->chamber_type = null;
                }

                $user->status = $this->legacyStatus(
                    $user->member_status
                );

                $user->save();

                // Generate initial admission invoice for members only.
                if ($user->isMember() && $user->member_type) {
                    app(MembershipFeeService::class)
                        ->createRegistrationInvoice($user, $actor->id);
                }

                if ($canAssignRoles && $rolesSubmitted) {
                    $roleIds = $this->resolveRoleIds(
                        $selectedRoleIds,
                        $user->member_status
                    );
                } else {
                    $roleIds = $this->defaultRoleIds(
                        $user->member_status
                    );
                }

                $this->syncUserRoles(
                    $user,
                    $roleIds,
                    $permissionService
                );

                return $user;
            });

            $this->clearUserCaches();

            return redirect()
                ->route('users.index', $user)
                ->with('success', 'User created successfully.');
        } catch (Throwable $exception) {
            foreach ($uploadedFiles as $path) {
                Storage::disk('local')->delete($path);
            }

            report($exception);

            return back()
                ->withInput($request->except([
                    'password',
                    'password_confirmation',
                    'nid_images',
                    'photo',
                ]))
                ->with(
                    'error',
                    'Unable to create the user. Please try again.'
                );
        }
    }

    public function show(Request $request, User $user): View
    {
        $actor = $request->user();

        $user = $this->findManageableUser($actor, $user);

        abort_unless(
            $actor?->hasPermission('users.view')
                || $actor?->roles()
                    ->where('slug', 'super-admin')
                    ->exists(),
            403
        );

        $disk = Storage::disk('local');

        $photoUrl = null;

        if ($user->photo && $disk->exists($user->photo)) {
            $photoUrl = 'data:' . ($disk->mimeType($user->photo) ?: 'image/jpeg')
                . ';base64,' . base64_encode($disk->get($user->photo));
        }

        $nidImages = [];

        foreach (['front', 'back'] as $side) {
            $path = data_get($user->nid_images, $side);

            $nidImages[$side] = (
                $path && $disk->exists($path)
            )
                ? 'data:' . ($disk->mimeType($path) ?: 'image/jpeg')
                    . ';base64,' . base64_encode($disk->get($path))
                : null;
        }

        $user->load('roles');

        $roles = Role::query()
            ->where('slug', '!=', 'super-admin')
            ->orderBy('name')
            ->get();

        return view('admin.users.show', compact(
            'user',
            'photoUrl',
            'nidImages',
            'roles'
        ));
    }

    public function edit(Request $request, User $user): View
    {
        $actor = $request->user();

        $member = $this->findManageableUser($actor, $user);

        abort_unless(
            $actor?->hasPermission('users.edit')
                || $actor?->roles()
                    ->where('slug', 'super-admin')
                    ->exists(),
            403
        );

        $user = $member;

        $disk = Storage::disk('local');

        $photoUrl = null;

        if ($member->photo && $disk->exists($member->photo)) {
            $photoUrl = 'data:' . ($disk->mimeType($member->photo) ?: 'image/jpeg')
                . ';base64,'
                . base64_encode($disk->get($member->photo));
        }

        $nidImages = [];

        foreach (['front', 'back'] as $side) {
            $path = data_get($member->nid_images, $side);

            $nidImages[$side] = (
                $path && $disk->exists($path)
            )
                ? 'data:' . ($disk->mimeType($path) ?: 'image/jpeg')
                    . ';base64,'
                    . base64_encode($disk->get($path))
                : null;
        }

        $roles = Role::query()
            ->where('slug', '!=', 'super-admin')
            ->orderBy('name')
            ->get();

        $member->load('roles');

        $lawyers = User::query()
            ->where('member_status', User::MEMBER_STATUS_MEMBER)
            ->whereIn('member_type', User::MEMBER_TYPES)
            ->where('id', '!=', $member->id)
            ->orderBy('full_name')
            ->get([
                'id',
                'full_name',
                'membership_number',
                'bar_join_date',
            ]);

        return view('admin.users.edit', compact(
            'user',
            'member',
            'photoUrl',
            'nidImages',
            'roles',
            'lawyers'
        ));
    }

    public function update(
        UpdateUserRequest $request,
        User $user,
        PermissionService $permissionService
    ): RedirectResponse {
        $actor = $request->user();

        abort_unless(
            $actor && $actor->hasPermission('users.edit'),
            403
        );

        $target = $this->findManageableUser($actor, $user);

        $data = $request->validated();

        // Lawyers can only update their own assistants/apprentices.
        if (! $this->canManageAllUsers($actor)) {
            abort_unless(
                (int) $target->lawyer_id === (int) $actor->id
                    && in_array($target->member_status, [
                        User::MEMBER_STATUS_LAWYER_ASSISTANT,
                        User::MEMBER_STATUS_APPRENTICE,
                    ], true),
                403,
                'You can only update your own lawyer assistants or apprentices.'
            );

            $data['lawyer_id'] = $actor->id;
        }

        // Enforce the senior-lawyer requirement on the server.
        $this->validateApprenticeSeniorLawyer($data);

        // Preserve the existing password when the password field is blank.
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }

        // File fields are handled separately.
        unset($data['photo'], $data['nid_images']);

        $canAssignRoles = $this->canAssignRoles();

        $rolesSubmitted = $canAssignRoles
            && (bool) ($data['roles_selection_submitted'] ?? false);

        $selectedRoleIds = $data['roles'] ?? [];

        unset(
            $data['roles'],
            $data['roles_selection_submitted']
        );

        $uploadedFiles = [];
        $oldFilesToDelete = [];

        try {
            /*
            * Store new profile photo.
            */
            if ($request->hasFile('photo')) {
                $newPhoto = $this->storePrivateFile(
                    $request->file('photo'),
                    'members/photos'
                );

                $uploadedFiles[] = $newPhoto;

                if ($target->photo) {
                    $oldFilesToDelete[] = $target->photo;
                }

                $data['photo'] = $newPhoto;
            }

            /*
            * Preserve existing NID images.
            * Replace only the side for which a new file was uploaded.
            */
            $existingNidImages = $target->nid_images ?? [];

            if (is_string($existingNidImages)) {
                $existingNidImages = json_decode(
                    $existingNidImages,
                    true
                ) ?: [];
            }

            if (! is_array($existingNidImages)) {
                $existingNidImages = [];
            }

            $nidImagesChanged = false;

            foreach (['front', 'back'] as $side) {
                if (! $request->hasFile("nid_images.{$side}")) {
                    continue;
                }

                $newPath = $this->storePrivateFile(
                    $request->file("nid_images.{$side}"),
                    'members/nid'
                );

                $uploadedFiles[] = $newPath;

                if (! empty($existingNidImages[$side])) {
                    $oldFilesToDelete[] = $existingNidImages[$side];
                }

                $existingNidImages[$side] = $newPath;
                $nidImagesChanged = true;
            }

            $targetId = $target->id;

            DB::transaction(function () use (
                $targetId,
                $data,
                $existingNidImages,
                $nidImagesChanged,
                $actor,
                $canAssignRoles,
                $rolesSubmitted,
                $selectedRoleIds,
                $permissionService
            ): void {
                $lockedUser = User::query()
                    ->whereKey($targetId)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Update only the validated fields.
                $lockedUser->fill($data);

                $memberStatusChanged = $lockedUser->isDirty('member_status');
                $memberTypeChanged = $lockedUser->isDirty('member_type');

                // Update NID images only when a new file was uploaded.
                if ($nidImagesChanged) {
                    $lockedUser->nid_images = $existingNidImages ?: null;
                }

                // Clear membership-specific fields for non-members.
                if (
                    $lockedUser->member_status
                    !== User::MEMBER_STATUS_MEMBER
                ) {
                    $lockedUser->member_type = null;
                    $lockedUser->chamber_room_no = null;
                    $lockedUser->chamber_type = null;
                }

                $lockedUser->updated_by = $actor->id;

                if ($memberStatusChanged) {
                    $lockedUser->status = $this->legacyStatus(
                        $lockedUser->member_status
                    );
                }

                $lockedUser->save();

                /*
                * Generate registration invoice when:
                * - A user becomes a member, or
                * - An existing member gets a membership type.
                *
                * MembershipFeeService should handle duplicate invoice prevention.
                */
                if (
                    $lockedUser->isMember()
                    && $lockedUser->member_type
                    && ($memberStatusChanged || $memberTypeChanged)
                ) {
                    app(MembershipFeeService::class)
                        ->createRegistrationInvoice(
                            $lockedUser,
                            $actor->id
                        );
                }

                // Synchronize roles only when authorized.
                if ($canAssignRoles && $rolesSubmitted) {
                    $roleIds = $this->resolveRoleIds(
                        $selectedRoleIds,
                        $lockedUser->member_status
                    );

                    $this->syncUserRoles(
                        $lockedUser,
                        $roleIds,
                        $permissionService
                    );
                } elseif ($memberStatusChanged) {
                    $roleIds = $this->defaultRoleIds(
                        $lockedUser->member_status
                    );

                    $this->syncUserRoles(
                        $lockedUser,
                        $roleIds,
                        $permissionService
                    );
                }
            });

            /*
            * Delete old files only after the database transaction succeeds.
            */
            foreach (array_unique($oldFilesToDelete) as $path) {
                Storage::disk('local')->delete($path);
            }

            $this->clearUserCaches();

            return redirect()
                ->route('users.index', $target)
                ->with('success', 'User updated successfully.');

        } catch (ValidationException $exception) {
            // Remove newly uploaded files if validation inside the transaction fails.
            foreach ($uploadedFiles as $path) {
                Storage::disk('local')->delete($path);
            }

            throw $exception;

        } catch (Throwable $exception) {
            // Rollback cleanup: do not leave newly uploaded orphan files.
            foreach ($uploadedFiles as $path) {
                Storage::disk('local')->delete($path);
            }

            report($exception);

            return back()
                ->withInput($request->except([
                    'password',
                    'password_confirmation',
                    'nid_images',
                    'photo',
                ]))
                ->with(
                    'error',
                    'Unable to update the user. Please try again.'
                );
        }
    }
    public function approve(Request $request, User $user): RedirectResponse
    {
        abort_unless(
            $request->user()?->hasPermission('users.approve'),
            403
        );

        $data = $request->validate([
            'approval_status' => [
                'required',
                Rule::in(['approved', 'rejected']),
            ],
        ]);

        DB::transaction(function () use ($user, $data, $request) {
            $lockedUser = User::query()
                ->whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedUser->forceFill([
                'approval_status' => $data['approval_status'],
                'updated_by' => $request->user()->id,
            ])->save();
        });

        $this->clearUserCaches();

        return back()->with(
            'success',
            $data['approval_status'] === 'approved'
                ? 'User approved successfully.'
                : 'User rejected successfully.'
        );
    }

    public function changeStatus(
        Request $request,
        User $user,
        PermissionService $permissionService
    ): RedirectResponse {
        abort_unless(
            $request->user()?->hasPermission('users.change_status'),
            403
        );

        $data = $request->validate([
            'member_status' => [
                'required',
                Rule::in(self::MEMBER_STATUSES),
            ],

            'member_type' => [
                'nullable',
                Rule::requiredIf(
                    fn () => $request->input('member_status')
                        === User::MEMBER_STATUS_MEMBER
                ),
                Rule::prohibitedIf(
                    fn () => $request->input('member_status')
                        !== User::MEMBER_STATUS_MEMBER
                ),
                Rule::in(User::MEMBER_TYPES),
            ],

            'bar_transfer_info' => [
                'nullable',
                'string',
                'max:10000',
            ],

            'death_info' => [
                'sometimes',
                'nullable',
                'string',
                'max:10000',
            ],
        ]);

        DB::transaction(function () use (
            $user,
            $data,
            $request,
            $permissionService
        ) {
            $lockedUser = User::query()
                ->whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Update member status.
            $lockedUser->member_status = $data['member_status'];

            // Update member type and chamber information.
            if (
                $data['member_status']
                === User::MEMBER_STATUS_MEMBER
            ) {
                $lockedUser->member_type = $data['member_type'];
            } else {
                $lockedUser->member_type = null;
                $lockedUser->chamber_room_no = null;
                $lockedUser->chamber_type = null;
            }

            // Update bar transfer information.
            $lockedUser->bar_transfer_info =
                $data['bar_transfer_info'] ?? null;

            // Update death information only for deceased members.
            // Otherwise, preserve the existing death information.
            if (
                $data['member_status']
                    === User::MEMBER_STATUS_DECEASED
                && array_key_exists('death_info', $data)
            ) {
                $lockedUser->death_info = $data['death_info'];
            }

            // Synchronize legacy status.
            $lockedUser->status = $this->legacyStatus(
                $lockedUser->member_status
            );

            $lockedUser->updated_by = $request->user()->id;

            $lockedUser->save();

            // Generate registration invoice for eligible members.
            if (
                $lockedUser->isMember()
                && $lockedUser->member_type
            ) {
                app(MembershipFeeService::class)
                    ->createRegistrationInvoice(
                        $lockedUser,
                        $request->user()->id
                    );
            }

            // Synchronize default roles based on member status.
            $roleIds = $this->defaultRoleIds(
                $lockedUser->member_status
            );

            $this->syncUserRoles(
                $lockedUser,
                $roleIds,
                $permissionService
            );
        });

        $this->clearUserCaches();

        return back()->with(
            'success',
            'Member status updated successfully.'
        );
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        abort_unless(
            $request->user()?->hasPermission('users.delete'),
            403
        );

        abort_if(
            $request->user()->is($user),
            422,
            'You cannot delete your own account.'
        );

        DB::transaction(function () use ($user, $request) {
            $lockedUser = User::query()
                ->whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedUser->updated_by = $request->user()->id;
            $lockedUser->save();
            $lockedUser->delete();
        });

        $this->clearUserCaches();

        return redirect()
            ->route('users.index')
            ->with('success', 'User archived successfully.');
    }

    public function updateApproval(
        Request $request,
        User $user
    ): RedirectResponse {
        abort_unless(
            $request->user()?->hasPermission('users.approve'),
            403,
            'You are not authorized to update approval status.'
        );

        $validated = $request->validate([
            'approval_status' => [
                'required',
                Rule::in(self::APPROVAL_STATUSES),
            ],
        ]);

        DB::transaction(function () use ($user, $validated, $request) {
            $lockedUser = User::query()
                ->whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedUser->approval_status = $validated['approval_status'];
            $lockedUser->updated_by = $request->user()->id;
            $lockedUser->save();
        });

        $this->clearUserCaches();

        return back()->with(
            'success',
            'Approval status updated successfully.'
        );
    }

    private function storePrivateFile(
        UploadedFile $file,
        string $directory
    ): string {
        $path = $file->store($directory, 'local');

        if (! $path) {
            throw new RuntimeException(
                'Unable to store uploaded file.'
            );
        }

        return $path;
    }

    private function legacyStatus(?string $memberStatus): string
    {
        return match ($memberStatus) {
            User::MEMBER_STATUS_MEMBER => 'Active',
            User::MEMBER_STATUS_INACTIVE => 'Inactive',
            User::MEMBER_STATUS_SUSPENDED => 'Suspended',
            User::MEMBER_STATUS_DECEASED => 'Deceased',
            User::MEMBER_STATUS_APPRENTICE,
            User::MEMBER_STATUS_LAWYER_ASSISTANT,
            User::MEMBER_STATUS_OFFICE_STAFF => 'Active',
            default => 'Inactive',
        };
    }

    private function clearUserCaches(): void
    {
        app(UserManagementService::class)
            ->clearDashboardStats();
    }

    private function canManageAllUsers(User $actor): bool
    {
        return $actor->roles()
            ->whereIn('slug', [
                'super-admin',
                'system',
                'general-secretary',
                'office-staff',
            ])
            ->exists();
    }

    private function isEligibleLawyer(User $actor): bool
    {
        return $actor->isMember()
            && in_array($actor->member_type, User::MEMBER_TYPES, true);
    }

    private function manageableUsersQuery(User $actor): Builder
    {
        if ($this->canManageAllUsers($actor)) {
            return User::query();
        }

        if ($this->isEligibleLawyer($actor)) {
            return User::query()->forLawyer($actor->id);
        }

        abort(403, 'You are not authorized to manage users.');
    }

    private function findManageableUser(
        User $actor,
        User $target
    ): User {
        return $this->manageableUsersQuery($actor)
            ->whereKey($target->getKey())
            ->firstOrFail();
    }

    private function canAssignRoles(): bool
    {
        return auth()->user()?->hasPermission('users.assign_roles') ?? false;
    }

    private function defaultRoleIds(?string $memberStatus): array
    {
        $roleSlug = $memberStatus
            ? config("member_roles.mapping.{$memberStatus}", 'member')
            : 'general-user';

        $role = Role::query()
            ->where('slug', $roleSlug)
            ->where('slug', '!=', 'super-admin')
            ->first();

        // General Portal User must not automatically receive member role.
        if (! $role && $memberStatus === null) {
            throw new RuntimeException(
                'The general-user role is missing. Please create it first.'
            );
        }

        // Fallback for other member-status mappings.
        if (! $role) {
            $role = Role::query()
                ->where('slug', 'member')
                ->where('slug', '!=', 'super-admin')
                ->first();
        }

        if (! $role) {
            throw new RuntimeException(
                'Default role is missing. Please create it first.'
            );
        }

        return [$role->id];
    }

    private function resolveRoleIds(
        array $selectedRoleIds,
        ?string $memberStatus
    ): array {
        if (empty($selectedRoleIds)) {
            return $this->defaultRoleIds($memberStatus);
        }

        $selectedRoleIds = array_values(array_unique(
            array_map('intval', $selectedRoleIds)
        ));

        $roles = Role::query()
            ->whereIn('id', $selectedRoleIds)
            ->get();

        if (
            $roles->count() !== count($selectedRoleIds)
            || $roles->contains(
                fn (Role $role) => $role->slug === 'super-admin'
            )
        ) {
            throw ValidationException::withMessages([
                'roles' => 'One or more selected roles are invalid.',
            ]);
        }

        return $roles->modelKeys();
    }

    private function syncUserRoles(
        User $user,
        array $roleIds,
        PermissionService $permissionService
    ): void {
        $user->roles()->sync($roleIds);

        $permissionService->clearUserCache($user->id);
    }

    public function updateRole(
        Request $request,
        User $user,
        PermissionService $permissionService
    ): RedirectResponse {
        $actor = $request->user();

        abort_unless($actor, 403);

        $isSuperAdmin = $actor->roles()
            ->where('slug', 'super-admin')
            ->where('is_active', true)
            ->exists();

        abort_unless(
            $isSuperAdmin || $actor->hasPermission('users.assign_roles'),
            403,
            'You are not authorized to assign roles.'
        );

        $user = $this->findManageableUser($actor, $user);

        $data = $request->validate([
            'role_id' => [
                'required',
                'integer',
                Rule::exists('roles', 'id')
                    ->where('slug', '!=', 'super-admin'),
            ],
        ]);

        $role = Role::findOrFail($data['role_id']);

        abort_if(
            $role->slug === 'super-admin',
            403,
            'The Super Admin role cannot be assigned here.'
        );

        DB::transaction(function () use (
            $user,
            $role,
            $actor,
            $permissionService
        ) {
            $lockedUser = User::query()
                ->whereKey($user->id)
                ->lockForUpdate()
                ->firstOrFail();

            $lockedUser->roles()->sync([$role->id]);

            $lockedUser->updated_by = $actor->id;
            $lockedUser->save();

            $permissionService->clearUserCache($lockedUser->id);
        });

        $this->clearUserCaches();

        return redirect()
            ->route('users.show', $user)
            ->with(
                'success',
                "User role updated to {$role->name} successfully."
            );
    }

    public function unpaidInvoices(User $user): JsonResponse
    {
        $actor = auth()->user();

        abort_unless(
            $actor
                && (
                    $actor->hasPermission('transactions.create')
                    || $actor->hasPermission('invoices.pay')
                ),
            403
        );

        if (! $user->isMember()) {
            return response()->json([
                'message' => 'This user is not eligible for membership payments.',
                'invoices' => [],
            ]);
        }

        $invoices = Invoice::query()
            ->where('user_id', $user->id)
            ->whereIn('status', ['pending', 'overdue'])
            ->whereDoesntHave('transactions', function ($query) {
                $query->whereIn('status', ['pending', 'approved']);
            })
            ->orderBy('due_date')
            ->orderBy('id')
            ->get([
                'id',
                'invoice_number',
                'invoice_type',
                'cycle_key',
                'title',
                'amount',
                'status',
                'due_date',
            ]);

        return response()->json([
            'invoices' => $invoices,
        ]);
    }

    public function memberCardShow(string $ppt): View
    {
        
        $member = User::query()
            ->where('ppt', $ppt)
            // ->where('approval_status', 'approved')
            ->firstOrFail(['id', 'full_name', 'email', 'mobile', 'photo',
                'membership_number', 'father_name', 'member_status', 'blood_group', 'dob',
                'member_type', 'ppt']);

        $disk = Storage::disk('local');
        $photoUrl = null;

        if ($member->photo && $disk->exists($member->photo)) {
            $photoUrl = 'data:' . ($disk->mimeType($member->photo) ?: 'image/jpeg')
                . ';base64,' . base64_encode($disk->get($member->photo));
        }

        return view('admin.users.member-card', compact('member', 'photoUrl'));
    }
    
    public function memberCardPdf(string $ppt)
    {
        $member = User::query()
            ->where('ppt', $ppt)
            ->where('approval_status', 'approved')
            ->firstOrFail(['id', 'full_name', 'email', 'mobile', 'photo',
            'membership_number', 'father_name', 'dob', 'blood_group',
            'member_status', 'member_type', 'ppt']);

        $disk = Storage::disk('local');
        $photoUrl = null;

        if ($member->photo && $disk->exists($member->photo)) {
            $photoUrl = 'data:' . ($disk->mimeType($member->photo) ?: 'image/jpeg')
                . ';base64,' . base64_encode($disk->get($member->photo));
        }

        $qrSvg = $member->qrSvg(160);
        $qrDataUri = 'data:image/svg+xml;base64,' . base64_encode($qrSvg);

        $html = view('admin.users.member-card-pdf', compact('member', 'photoUrl', 'qrDataUri'))->render();

        $mpdf = new Mpdf([
            'mode'          => 'utf-8',
            'format'        => [90, 140],
            'margin_left'   => 0,
            'margin_right'  => 0,
            'margin_top'    => 0,
            'margin_bottom' => 0,
            'tempDir'       => storage_path('app/mpdf'),
        ]);

        $mpdf->WriteHTML($html);

        return response($mpdf->Output('', 'S'), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="member-card-' . $member->id . '.pdf"',
        ]);
    }

    public function qrPdf(Request $request, User $user)
    {
        $actor = $request->user();

        $member = $this->findManageableUser($actor, $user);

        abort_unless(
            $actor?->hasPermission('users.view')
                || $actor?->roles()->where('slug', 'super-admin')->exists(),
            403
        );

        abort_if(blank($member->ppt), 404);

        $html = view('admin.users.qr-pdf', [
            'member' => $member,
            'url'    => $member->publicCardUrl(),
        ])->render();

        $mpdf = new Mpdf([
            'mode'          => 'utf-8',
            'format'        => [80, 100],
            'margin_left'   => 5,
            'margin_right'  => 5,
            'margin_top'    => 8,
            'margin_bottom' => 5,
            'tempDir'       => storage_path('app/mpdf'),
        ]);

        $mpdf->WriteHTML($html);

        $name = 'qr-' . ($member->membership_number ?: $member->id) . '.pdf';

        return response($mpdf->Output('', 'S'), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $name . '"',
        ]);
    }


    private function authorizeUserExport(Request $request): void
    {
        $actor = $request->user();

        abort_unless($actor, 403);

        $isSuperAdmin = $actor->roles()
            ->where('slug', 'super-admin')
            ->where('is_active', true)
            ->exists();

        abort_unless(
            $isSuperAdmin || $actor->hasPermission('users.export'),
            403,
            'You are not authorized to export members.'
        );
    }

    
    private function validateExportFilters(Request $request): array
    {
        return $request->validate([
            'search' => [
                'nullable',
                'string',
                'max:150',
            ],

            'approval_status' => [
                'nullable',
                Rule::in(self::APPROVAL_STATUSES),
            ],

            'member_status' => [
                'nullable',
                Rule::in([
                    '__all__',
                    '__general__',
                    ...self::MEMBER_STATUSES,
                ]),
            ],

            'member_type' => [
                'nullable',
                Rule::in(User::MEMBER_TYPES),
            ],
        ]);
    }


    private function getExportMembersQuery(array $filters): Builder
    {
        $assistantStatuses = [
            'apprentice',
            'lawyer_assistant',
        ];

        // Pending invoice summary.
        $pendingInvoices = DB::table('invoices as i')
            ->select('i.user_id')
            ->selectRaw('COUNT(*) as pending_invoice_count')
            ->selectRaw('COALESCE(SUM(i.amount), 0) as pending_invoice_amount')
            ->whereIn('i.status', ['pending', 'overdue'])
            ->whereNotExists(function ($query) {
                $query->selectRaw('1')
                    ->from('transactions as t')
                    ->whereColumn('t.invoice_id', 'i.id')
                    ->whereIn('t.status', ['pending', 'approved']);
            })
            ->groupBy('i.user_id');

        $query = User::query()
            ->leftJoin(
                'users as senior_members',
                'users.lawyer_id',
                '=',
                'senior_members.id'
            )
            ->leftJoinSub(
                $pendingInvoices,
                'pending_invoice_summary',
                function ($join) {
                    $join->on(
                        'users.id',
                        '=',
                        'pending_invoice_summary.user_id'
                    );
                }
            )
            ->whereDoesntHave('roles', function (Builder $roleQuery) {
                $roleQuery->where('slug', 'super-admin');
            })
            ->select([
                'users.id',
                'users.full_name',
                'users.email',
                'users.mobile',
                'users.membership_number',
                'users.bar_join_date',
                'users.member_status',
                'users.member_type',
                'users.approval_status',
                'senior_members.full_name as senior_member_name',
            ])
            ->selectRaw(
                'COALESCE(pending_invoice_summary.pending_invoice_count, 0)
                as pending_invoice_count'
            )
            ->selectRaw(
                'COALESCE(pending_invoice_summary.pending_invoice_amount, 0)
                as pending_invoice_amount'
            );

        // Search filter.
        if (!empty($filters['search'])) {
            $search = trim($filters['search']);

            $query->where(function (Builder $builder) use ($search) {
                $builder->where('users.full_name', 'like', "%{$search}%")
                    ->orWhere('users.email', 'like', "%{$search}%")
                    ->orWhere('users.mobile', 'like', "%{$search}%")
                    ->orWhere('users.membership_number', 'like', "%{$search}%")
                    ->orWhere('users.blood_group', 'like', "%{$search}%")
                    ->orWhere('senior_members.full_name', 'like', "%{$search}%");
            });
        }

        // Approval status filter.
        if (!empty($filters['approval_status'])) {
            $query->where(
                'users.approval_status',
                $filters['approval_status']
            );
        }

        // Member status filter.
        $status = $filters['member_status'] ?? '__all__';

        if ($status === '__general__') {
            $query->whereNull('users.member_status');
        } elseif ($status !== '__all__') {
            $query->where('users.member_status', $status);
        }

        // Member type filter.
        if (!empty($filters['member_type'])) {
            $query->where(
                'users.member_type',
                $filters['member_type']
            );
        }

        // Oldest joining date first.
        // Null joining dates will appear at the end.
        return $query
            ->orderByRaw('users.bar_join_date IS NULL ASC')
            ->orderBy('users.bar_join_date', 'asc')
            ->orderByRaw('users.membership_number IS NULL ASC')
            ->orderBy('users.membership_number', 'asc')
            ->orderBy('users.full_name', 'asc');
    }

   public function exportCsv(Request $request): StreamedResponse
    {
        $this->authorizeUserExport($request);

        $filters = $this->validateExportFilters($request);

        $members = $this->getExportMembersQuery($filters)->get();

        $assistantStatuses = [
            'apprentice',
            'lawyer_assistant',
        ];

        $hasSeniorMember = $members->contains(
            fn ($member) => in_array(
                $member->member_status,
                $assistantStatuses,
                true
            )
        );

        $hasNonAssistantMembers = $members->contains(
            fn ($member) => !in_array(
                $member->member_status,
                $assistantStatuses,
                true
            )
        );

        $directoryTitle = match ($filters['member_type'] ?? null) {
            'mother_member' => 'Main Member Directory',
            'sub_member' => 'Sub Member Directory',
            default => 'Member Directory',
        };

        $fileName = Str::slug($directoryTitle)
            . '-'
            . now()->format('Y-m-d-His')
            . '.csv';

        return response()->streamDownload(
            function () use (
                $members,
                $assistantStatuses,
                $hasSeniorMember,
                $hasNonAssistantMembers
            ) {
                $handle = fopen('php://output', 'w');

                // UTF-8 BOM for Microsoft Excel.
                fwrite($handle, "\xEF\xBB\xBF");

                $headers = [
                    'SL',
                    'Member Name',
                    'Email',
                    'Phone',
                    'Membership Number',
                    'Bar Joining Date',
                    'Approval Status',
                    'Member Status',
                ];

                if ($hasSeniorMember) {
                    $headers[] = 'Senior Member';
                }

                if ($hasNonAssistantMembers) {
                    $headers[] = 'Member Type';
                    $headers[] = 'Pending Invoice';
                    $headers[] = 'Pending Amount (BDT)';
                }

                fputcsv($handle, $headers);

                foreach ($members as $index => $member) {
                    $isAssistant = in_array(
                        $member->member_status,
                        $assistantStatuses,
                        true
                    );

                    $row = [
                        $index + 1,
                        $member->full_name,
                        $member->email,
                        $member->mobile,
                        $member->membership_number,
                        $member->bar_join_date
                            ? \Carbon\Carbon::parse($member->bar_join_date)
                                ->format('d-m-Y')
                            : 'N/A',
                        $member->approval_status
                            ? ucfirst($member->approval_status)
                            : 'N/A',
                        $member->member_status
                            ? ucwords(str_replace('_', ' ', $member->member_status))
                            : 'General Portal User',
                    ];

                    if ($hasSeniorMember) {
                        $row[] = $isAssistant
                            ? ($member->senior_member_name ?: 'N/A')
                            : '—';
                    }

                    if ($hasNonAssistantMembers) {
                        if ($isAssistant) {
                            // Keep CSV column alignment.
                            $row[] = '';
                            $row[] = '';
                            $row[] = '';
                        } else {
                            $row[] = $member->member_type
                                ? ucwords(str_replace('_', ' ', $member->member_type))
                                : 'N/A';

                            $row[] = (int) $member->pending_invoice_count > 0
                                ? 'Yes'
                                : 'No';

                            $row[] = number_format(
                                (float) $member->pending_invoice_amount,
                                2,
                                '.',
                                ''
                            );
                        }
                    }

                    fputcsv($handle, $row);
                }

                fclose($handle);
            },
            $fileName,
            [
                'Content-Type' => 'text/csv; charset=UTF-8',
                'Cache-Control' => 'no-store, no-cache, must-revalidate',
            ]
        );
    }

    public function exportPdf(Request $request)
    {
        $this->authorizeUserExport($request);

        $filters = $this->validateExportFilters($request);

        $members = $this->getExportMembersQuery($filters)->get();

        $assistantStatuses = [
            'apprentice',
            'lawyer_assistant',
        ];

        $hasSeniorMember = $members->contains(
            fn ($member) => in_array(
                $member->member_status,
                $assistantStatuses,
                true
            )
        );

        $hasNonAssistantMembers = $members->contains(
            fn ($member) => !in_array(
                $member->member_status,
                $assistantStatuses,
                true
            )
        );

        $directoryTitle = match ($filters['member_type'] ?? null) {
            'mother_member' => 'Main Member Directory',
            'sub_member' => 'Sub Member Directory',
            default => 'Member Directory',
        };

        $html = view('admin.users.members-pdf', [
            'members' => $members,
            'filters' => $filters,
            'directoryTitle' => $directoryTitle,
            'hasSeniorMember' => $hasSeniorMember,
            'hasNonAssistantMembers' => $hasNonAssistantMembers,
            'assistantStatuses' => $assistantStatuses,
        ])->render();

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => 'A4',
            'margin_left' => 8,
            'margin_right' => 8,
            'margin_top' => 12,
            'margin_bottom' => 12,
            'tempDir' => storage_path('app/mpdf'),
        ]);

        $mpdf->SetTitle($directoryTitle);
        $mpdf->SetAuthor('Khagrachari District Bar Association');

        // Logo watermark on every PDF page
        $logoPath = public_path('assets/images/icons/KDBA.png');

        if (file_exists($logoPath)) {
            $mpdf->SetWatermarkImage(
                $logoPath,
                0.08,       // Opacity: 8%
                [130, 130], // Width and height in mm
                'P'         // Behind page content
            );

            $mpdf->showWatermarkImage = true;
        }

        $mpdf->WriteHTML($html);

        $fileName = Str::slug($directoryTitle)
            . '-'
            . now()->format('Y-m-d-His')
            . '.pdf';

        return response($mpdf->Output($fileName, 'S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ]);
    }


    private function validateApprenticeSeniorLawyer(array $data): void
    {
        if (
            ($data['member_status'] ?? null)
            !== User::MEMBER_STATUS_APPRENTICE
        ) {
            return;
        }

        $lawyerId = $data['lawyer_id'] ?? null;

        // Exactly 10 years is not sufficient.
        $cutoffDate = now()
            ->subYearsNoOverflow(10)
            ->toDateString();

        $eligible = User::query()
            ->whereKey($lawyerId)
            ->where(
                'member_status',
                User::MEMBER_STATUS_MEMBER
            )
            ->whereIn('member_type', User::MEMBER_TYPES)
            ->whereNotNull('bar_join_date')
            ->whereDate('bar_join_date', '<', $cutoffDate)
            ->exists();

        if (! $eligible) {
            throw ValidationException::withMessages([
                'lawyer_id' => 'An apprentice must be assigned to a senior lawyer who has more than 10 years of Bar membership.',
            ]);
        }
    }
}