<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class DefaultStaffAccountsSeeder extends Seeder
{
    private const GENERAL_SECRETARY_PASSWORD = 'Secretary@123$';

    private const OFFICE_STAFF_PASSWORD = 'OfficeStaff@123$';

    public function run(): void
    {
        DB::transaction(function (): void {

            $generalSecretaryRole = Role::updateOrCreate(
                ['slug' => 'general-secretary'],
                [
                    'name' => 'General Secretary',
                    'description' => 'General Secretary with full system access.',
                    'is_system' => true,
                    'is_active' => true,
                ]
            );

            $officeStaffRole = Role::updateOrCreate(
                ['slug' => 'office-staff'],
                [
                    'name' => 'Office Staff',
                    'description' => 'Office staff with restricted operational access.',
                    'is_system' => false,
                    'is_active' => true,
                ]
            );

            // General Secretary: all available permissions.
            $allPermissionIds = DB::table('permissions')->pluck('id');

            $this->syncRolePermissions(
                $generalSecretaryRole->id,
                $allPermissionIds->all()
            );

            // Office Staff: only required permissions.
            $officePermissionSlugs = [
                'dashboard.view',

                'members.view',
                'members.create',
                'members.edit',

                'products.view',
                'products.buy_for_others',

                'orders.view',
                'orders.view_all',

                // CMS permissions available in the project.
                'cms.home.manage',
                'cms.notices.manage',
                'cms.events.manage',
                'cms.gallery.manage',

                'cms.committee.view',
                'cms.committee.create',
                'cms.committee.edit',
                'cms.designations.manage',

                'cms.articles.view_all',
                'cms.articles.create',
                'cms.articles.edit_own',
                'cms.articles.publish',
                'cms.articles.reject',
            ];

            $officePermissionIds = DB::table('permissions')
                ->whereIn('slug', $officePermissionSlugs)
                ->pluck('id');

            $requiredOfficePermissions = [
                'dashboard.view',
                'members.view',
                'members.create',
                'members.edit',
                'products.view',
                'products.buy_for_others',
                'orders.view',
                'orders.view_all',
            ];

            $foundRequiredPermissions = DB::table('permissions')
                ->whereIn('slug', $requiredOfficePermissions)
                ->pluck('slug')
                ->all();

            $missingPermissions = array_diff(
                $requiredOfficePermissions,
                $foundRequiredPermissions
            );

            if ($missingPermissions !== []) {
                throw new RuntimeException(
                    'Office Staff permissions missing: '
                    . implode(', ', $missingPermissions)
                );
            }

            $this->syncRolePermissions(
                $officeStaffRole->id,
                $officePermissionIds->all()
            );

            // Create accounts without resetting existing passwords.
            $generalSecretary = $this->createAccount(
                'General Secretary',
                'secretary@kdba.bd',
                self::GENERAL_SECRETARY_PASSWORD
            );

            $officeStaff = $this->createAccount(
                'Office Staff',
                'officestaff@kdba.bd',
                self::OFFICE_STAFF_PASSWORD
            );

            // Assign roles.
            $this->assignRole(
                $generalSecretary->id,
                $generalSecretaryRole->id
            );

            $this->assignRole(
                $officeStaff->id,
                $officeStaffRole->id
            );

            // Clear user permission caches.
            Cache::forget(
                "rbac:user:{$generalSecretary->id}:permissions"
            );

            Cache::forget(
                "rbac:user:{$officeStaff->id}:permissions"
            );
        });

        Cache::forget('permissions');
        Cache::forget('roles');

        $this->command?->info(
            'General Secretary and Office Staff accounts created successfully.'
        );

        $this->command?->info(
            'General Secretary: All permissions assigned.'
        );

        $this->command?->info(
            'Office Staff: Restricted permissions assigned.'
        );
    }

    private function createAccount(
        string $name,
        string $email,
        string $password
    ): object {
        DB::table('users')->insertOrIgnore([
            'full_name' => $name,
            'email' => $email,
            'mobile' => null,
            'password' => Hash::make($password),
            'status' => 'Active',
            'approval_status' => 'Approved',
            'two_factor_enabled' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $user = DB::table('users')
            ->where('email', $email)
            ->first(['id', 'email']);

        if (! $user) {
            throw new RuntimeException(
                "Unable to create or find account: {$email}"
            );
        }

        return $user;
    }

    private function assignRole(int $userId, int $roleId): void
    {
        DB::table('model_has_roles')->insertOrIgnore([
            'user_id' => $userId,
            'role_id' => $roleId,
        ]);
    }

    private function syncRolePermissions(
        int $roleId,
        array $permissionIds
    ): void {
        DB::table('role_has_permissions')
            ->where('role_id', $roleId)
            ->delete();

        $records = collect($permissionIds)
            ->unique()
            ->map(fn ($permissionId) => [
                'role_id' => $roleId,
                'permission_id' => $permissionId,
            ])
            ->all();

        if ($records !== []) {
            DB::table('role_has_permissions')->insert($records);
        }
    }
}