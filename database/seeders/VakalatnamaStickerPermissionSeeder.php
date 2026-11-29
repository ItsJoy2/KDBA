<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class VakalatnamaStickerPermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'vakalatnama.view' => ['View Vakalatnama Stickers', 'view', 'View Vakalatnama sticker records.'],
            'vakalatnama.view_all' => ['View All Vakalatnama Stickers', 'view_all', 'View all members Vakalatnama sticker orders.'],
            'vakalatnama.view_own' => ['View Own Vakalatnama Stickers', 'view_own', 'View own Vakalatnama sticker orders.'],
            'vakalatnama.create' => ['Create Vakalatnama Sticker Orders', 'create', 'Create sticker orders for any eligible member.'],
            'vakalatnama.create_own' => ['Create Own Vakalatnama Sticker Orders', 'create_own', 'Create sticker orders for own account only.'],
            'vakalatnama.pay' => ['Pay Vakalatnama Sticker Orders', 'pay', 'Submit or record payments for sticker orders.'],
            'vakalatnama.print' => ['Print Vakalatnama Stickers', 'print', 'Print any eligible paid order for the first time.'],
            'vakalatnama.print_own' => ['Print Own Vakalatnama Stickers', 'print_own', 'Print own paid sticker orders for the first time.'],
            'vakalatnama.reprint' => ['Reprint Vakalatnama Stickers', 'reprint', 'Authorize and perform sticker reprints.'],
            'vakalatnama.verify' => ['Verify Vakalatnama Stickers', 'verify', 'Access sticker verification operations.'],
            'vakalatnama.settings' => ['Manage Vakalatnama Sticker Settings', 'settings', 'Manage sticker prices and feature settings.'],
        ];

        $permissionIds = [];

        foreach ($permissions as $slug => [$name, $action, $description]) {
            $record = Permission::updateOrCreate(
                ['slug' => $slug],
                [
                    'name'        => $name,
                    'module'      => 'vakalatnama',
                    'action'      => $action,
                    'description' => $description,
                ]
            );

            $permissionIds[] = $record->id;
        }

        // Super Admin: all permissions
        $superAdmin = Role::where('slug', 'super-admin')->first();

        if ($superAdmin) {
            $superAdmin->permissions()->syncWithoutDetaching($permissionIds);
        }

        // Member: own view, own create, own print
        $member = Role::where('slug', 'member')->first();

        if ($member) {
            $memberPermissionIds = Permission::whereIn('slug', [
                'vakalatnama.view_own',
                'vakalatnama.create_own',
                'vakalatnama.print_own',
            ])->pluck('id')->all();

            $member->permissions()->syncWithoutDetaching($memberPermissionIds);
        }
    }
}