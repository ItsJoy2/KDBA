<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            DefaultRolesSeeder::class,
            DefaultPermissionsSeeder::class,
            DefaultSuperAdminSeeder::class,
            MembershipFeeSettingsSeeder::class,
            PaymentGatewaySeeder::class,
            TransactionCategorySeeder::class,
            VakalatnamaStickerSettingSeeder::class,
            VakalatnamaStickerTransactionCategorySeeder::class,
            VakalatnamaStickerPermissionSeeder::class,
            CmsPermissionSeeder::class,
            CmsInitialDataSeeder::class,
            CmsAboutContentSeeder::class,
            ProductSeeder::class,
            CmsNoticeSeeder::class,
            CmsEventSeeder::class,
            CmsArticlesSeeder::class,
            CmsDefaultHeroSlideSeeder::class,
            CmsGallerySeeder::class,
            DefaultStaffAccountsSeeder::class,
        ]);
    }
}