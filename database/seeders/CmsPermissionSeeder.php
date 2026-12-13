<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CmsPermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            'cms.settings.manage' => [
                'name' => 'Manage CMS Settings',
                'description' => 'Manage navigation menus, page headers, footer, social links, quick links and emergency contacts.',
            ],

            'cms.home.manage' => [
                'name' => 'Manage Homepage',
                'description' => 'Manage homepage hero slides, association history, core values, statistics and leadership messages.',
            ],

            'cms.leadership_messages.manage' => [
                'name' => 'Manage Leadership Messages',
                'description' => 'Create, edit, activate, deactivate and delete President and General Secretary leadership messages.',
            ],

            'cms.committee.view' => [
                'name' => 'View Committees',
                'description' => 'View committee terms and committee members.',
            ],

            'cms.committee.create' => [
                'name' => 'Create Committees',
                'description' => 'Create committee terms and assign committee members.',
            ],

            'cms.committee.edit' => [
                'name' => 'Edit Committees',
                'description' => 'Edit committee terms and committee member assignments.',
            ],

            'cms.committee.delete' => [
                'name' => 'Delete Committees',
                'description' => 'Delete committee terms and their member assignments.',
            ],

            'cms.committee.designations' => [
                'name' => 'Manage Committee Designations',
                'description' => 'Create, edit, delete and reorder committee designations.',
            ],

            'cms.notices.manage' => [
                'name' => 'Manage Notices',
                'description' => 'Create, edit, publish, reorder and delete public notices.',
            ],

            'cms.events.manage' => [
                'name' => 'Manage Events',
                'description' => 'Manage event categories, events and event registrations.',
            ],

            'cms.gallery.manage' => [
                'name' => 'Manage Gallery',
                'description' => 'Manage gallery categories, albums and gallery photographs.',
            ],

            /*
            |--------------------------------------------------------------------------
            | Article Permissions
            |--------------------------------------------------------------------------
            */

            'cms.articles.create' => [
                'name' => 'Create Articles',
                'description' => 'Write articles and submit them for editorial review.',
            ],

            'cms.articles.edit_own' => [
                'name' => 'Edit Own Articles',
                'description' => 'Edit articles created by the authenticated user.',
            ],

            'cms.articles.view_all' => [
                'name' => 'View All Articles',
                'description' => 'View articles submitted by all authors, including drafts, pending reviews and rejected articles.',
            ],

            'cms.articles.publish' => [
                'name' => 'Review and Publish Articles',
                'description' => 'Review submitted articles and publish approved articles publicly.',
            ],

            'cms.articles.reject' => [
                'name' => 'Reject Articles',
                'description' => 'Reject submitted articles and provide rejection notes to authors.',
            ],

            'cms.articles.delete' => [
                'name' => 'Delete Articles',
                'description' => 'Delete articles.',
            ],
        ];

        DB::transaction(function () use ($permissions) {
            $now = now();
            $permissionIds = [];

            foreach ($permissions as $slug => $details) {
                DB::table('permissions')->updateOrInsert(
                    ['slug' => $slug],
                    [
                        'name' => $details['name'],
                        'module' => 'cms',
                        'action' => substr($slug, strlen('cms.')),
                        'description' => $details['description'],
                        'updated_at' => $now,
                        'created_at' => $now,
                    ]
                );

                $permission = DB::table('permissions')
                    ->where('slug', $slug)
                    ->first(['id']);

                if ($permission) {
                    $permissionIds[] = $permission->id;
                }
            }

            /*
             * Assign all CMS permissions to Super Admin.
             */
            $superAdmin = DB::table('roles')
                ->where('slug', 'super-admin')
                ->first(['id']);

            if ($superAdmin && !empty($permissionIds)) {
                $assignments = [];

                foreach (array_unique($permissionIds) as $permissionId) {
                    $assignments[] = [
                        'role_id' => $superAdmin->id,
                        'permission_id' => $permissionId,
                    ];
                }

                DB::table('role_has_permissions')->insertOrIgnore(
                    $assignments
                );
            }
        });
    }
}
