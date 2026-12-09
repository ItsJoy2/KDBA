<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CmsInitialDataSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $this->seedMenus();

            $this->seedPageHeaders();

            $this->seedFooter();

            $this->seedAboutContent();

            $this->seedCommitteeDesignations();
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Navigation Menus
    |--------------------------------------------------------------------------
    */

    private function seedMenus(): void
    {
        $menus = [
            [
                'label' => 'Home',
                'route_name' => 'home',
                'url' => null,
                'sort_order' => 1,
            ],
            [
                'label' => 'About',
                'route_name' => 'about',
                'url' => null,
                'sort_order' => 2,
            ],
            [
                'label' => 'Committee',
                'route_name' => 'committee',
                'url' => null,
                'sort_order' => 3,
            ],
            [
                'label' => 'Notices',
                'route_name' => 'notices',
                'url' => null,
                'sort_order' => 4,
            ],
            [
                'label' => 'Events',
                'route_name' => 'events',
                'url' => null,
                'sort_order' => 5,
            ],
            [
                'label' => 'Articles',
                'route_name' => 'articles',
                'url' => null,
                'sort_order' => 6,
            ],
            [
                'label' => 'Contact',
                'route_name' => 'contact',
                'url' => null,
                'sort_order' => 7,
            ],
        ];

        foreach ($menus as $menu) {
            DB::table('cms_menus')->updateOrInsert(
                [
                    'route_name' => $menu['route_name'],
                ],
                [
                    'label' => $menu['label'],
                    'url' => $menu['url'],
                    'sort_order' => $menu['sort_order'],
                    'is_visible' => true,
                    'is_active' => true,
                    'open_in_new_tab' => false,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Default Page Headers
    |--------------------------------------------------------------------------
    */

    private function seedPageHeaders(): void
    {
        $headers = [
            'about' => [
                'breadcrumb' => 'Home / About Us',
                'title' => 'About Khagrachari District Bar Association',
                'subtitle' => 'Learn about our history, mission, vision and commitment to justice.',
            ],

            'committee' => [
                'breadcrumb' => 'Home / Committee',
                'title' => 'Executive Committee',
                'subtitle' => 'Meet the elected representatives of our association.',
            ],

            'notices' => [
                'breadcrumb' => 'Home / Notices',
                'title' => 'Notices & Announcements',
                'subtitle' => 'Official announcements and important information.',
            ],

            'events' => [
                'breadcrumb' => 'Home / Events',
                'title' => 'Events & Activities',
                'subtitle' => 'Explore our association events and activities.',
            ],

            'articles' => [
                'breadcrumb' => 'Home / Articles',
                'title' => 'Articles & Publications',
                'subtitle' => 'Legal insights, opinions and professional publications.',
            ],

            'contact' => [
                'breadcrumb' => 'Home / Contact',
                'title' => 'Contact Us',
                'subtitle' => 'Get in touch with Khagrachari District Bar Association.',
            ],

            'gallery' => [
                'breadcrumb' => 'Home / Gallery',
                'title' => 'Photo Gallery',
                'subtitle' => 'Memorable moments and activities of our association.',
            ],
        ];

        foreach ($headers as $pageKey => $header) {
            DB::table('cms_page_headers')->updateOrInsert(
                [
                    'page_key' => $pageKey,
                ],
                [
                    'breadcrumb' => $header['breadcrumb'],
                    'title' => $header['title'],
                    'subtitle' => $header['subtitle'],
                    'is_active' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Footer Configuration
    |--------------------------------------------------------------------------
    */

    private function seedFooter(): void
    {
        DB::table('cms_footer_settings')->updateOrInsert(
            [
                'id' => 1,
            ],
            [
                'association_name' => 'Khagrachari District Bar Association',
                'description' => null,
                'logo' => null,
                'address' => null,
                'phone' => null,
                'email' => null,
                'copyright_text' => '© ' . date('Y') . ' Khagrachari District Bar Association. All rights reserved.',
                'map_embed_url' => null,
                'show_social_links' => true,
                'show_quick_links' => true,
                'is_active' => true,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | About / History Configuration
    |--------------------------------------------------------------------------
    */

    private function seedAboutContent(): void
    {
        DB::table('cms_about_contents')->updateOrInsert(
            [
                'section_key' => 'association_history',
            ],
            [
                'title' => 'About Khagrachari District Bar Association',
                'subtitle' => 'Our History, Mission and Vision',
                'content' => null,
                'short_description' => null,
                'image' => null,
                'cover_image' => null,
                'mission' => null,
                'vision' => null,
                'excerpt_length' => 250,
                'is_active' => true,
                'updated_at' => now(),
                'created_at' => now(),
            ]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Default Committee Designations
    |--------------------------------------------------------------------------
    */

    private function seedCommitteeDesignations(): void
    {
        $designations = [
            [
                'name' => 'President',
                'slug' => 'president',
                'is_president' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Senior Vice President',
                'slug' => 'senior-vice-president',
                'is_president' => false,
                'sort_order' => 2,
            ],
            [
                'name' => 'Vice President',
                'slug' => 'vice-president',
                'is_president' => false,
                'sort_order' => 3,
            ],
            [
                'name' => 'General Secretary',
                'slug' => 'general-secretary',
                'is_president' => false,
                'sort_order' => 4,
            ],
            [
                'name' => 'Joint Secretary',
                'slug' => 'joint-secretary',
                'is_president' => false,
                'sort_order' => 5,
            ],
            [
                'name' => 'Assistant General Secretary',
                'slug' => 'assistant-general-secretary',
                'is_president' => false,
                'sort_order' => 6,
            ],
            [
                'name' => 'Treasurer',
                'slug' => 'treasurer',
                'is_president' => false,
                'sort_order' => 7,
            ],
            [
                'name' => 'Library Secretary',
                'slug' => 'library-secretary',
                'is_president' => false,
                'sort_order' => 8,
            ],
            [
                'name' => 'Executive Member',
                'slug' => 'executive-member',
                'is_president' => false,
                'sort_order' => 9,
            ],
        ];

        foreach ($designations as $designation) {
            DB::table('committee_designations')->updateOrInsert(
                [
                    'slug' => $designation['slug'],
                ],
                [
                    'name' => $designation['name'],
                    'description' => null,
                    'is_president' => $designation['is_president'],
                    'sort_order' => $designation['sort_order'],
                    'is_active' => true,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }
}
