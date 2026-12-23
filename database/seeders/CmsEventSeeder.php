<?php

namespace Database\Seeders;

use App\Models\Cms\CmsEvent;
use App\Models\Cms\CmsEventCategory;
use Illuminate\Database\Seeder;

class CmsEventSeeder extends Seeder
{
    public function run(): void
    {
        $workshopCategory = CmsEventCategory::firstOrCreate(
            ['slug' => 'workshop-and-training'],
            [
                'name' => 'কর্মশালা ও প্রশিক্ষণ',
                'description' => 'খাগড়াছড়ি জেলা আইনজীবী সমিতির বিভিন্ন প্রশিক্ষণ ও কর্মশালা সংক্রান্ত ইভেন্টসমূহ।',
                'sort_order' => 1,
                'is_active' => true,
            ]
        );
        CmsEvent::updateOrCreate(
            ['slug' => 'boron-o-proshikkhon-kormoshala-2026'],
            [
                'category_id' => $workshopCategory->id,
                'title' => 'বরণ ও প্রশিক্ষণ কর্মশালা',
                'description' => "এতদ্বারা খাগড়াছড়ি জেলা আইনজীবী সমিতির বিজ্ঞ সদস্যগণের অবগতির জন্য জানানো যাচ্ছে যে, আগামী ০৫.১০.২৬ খ্রি. রোজ-সোমবার বেলা ২.০০ ঘটিকায় আইনজীবী ভবনের হলরুমে নবীন সদস্যগণের \"বরণ ও প্রশিক্ষণ কর্মশালা\" অনুষ্ঠিত হবে।\n\nউক্ত অনুষ্ঠানে যথা সময়ে সকলকে উপস্থিত থাকার জন্য বিশেষভাবে অনুরোধ করা গেল।\n\nবিঃ দ্রঃ অনুষ্ঠানে সকলের জন্য লাঞ্চের ব্যবস্থা থাকবে।\n\nধন্যবাদান্তে,\nএড. জামাল হোসেন সিদ্দিকী\nসেক্রেটারী, কেডিবিএ",
                'featured_image' => null,
                'venue' => 'হলরুম, আইনজীবী ভবন',
                'starts_at' => '2026-10-05 14:00:00',
                'ends_at' => null,
                'registration_enabled' => false,
                'registration_fee' => 0.00,
                'registration_limit' => null,
                'registration_deadline' => null,
                'is_featured' => true,
                'is_active' => true,
                'created_by' => 1,
            ]
        );

        $culturalCategory = CmsEventCategory::firstOrCreate(
            ['slug' => 'cultural-event'],
            [
                'name' => 'সাংস্কৃতিক অনুষ্ঠান',
                'description' => 'খাগড়াছড়ি জেলা আইনজীবী সমিতির বিভিন্ন সাংস্কৃতিক অনুষ্ঠান, উদযাপন ও নৈশ ভোজ সংক্রান্ত ইভেন্টসমূহ।',
                'sort_order' => 2,
                'is_active' => true,
            ]
        );
        CmsEvent::updateOrCreate(
            ['slug' => 'pohela-boishakh-1433-cultural-evening-and-dinner'],
            [
                'category_id' => $culturalCategory->id,
                'title' => 'বাংলা নববর্ষ ১৪৩৩ উদযাপন উপলক্ষ্যে সাংস্কৃতিক সন্ধ্যা ও নৈশ ভোজ',
                'description' => "খাগড়াছড়ি জেলা আইনজীবী সমিতির উদ্যোগে বাংলা নববর্ষ ১৪৩৩ উদযাপন উপলক্ষ্যে \"সাংস্কৃতিক সন্ধ্যা ও নৈশ ভোজ\" অনুষ্ঠিত হবে।\n\nতারিখ: ১লা বৈশাখ ১৪৩৩ বঙ্গাব্দ, ১৪ এপ্রিল ২০২৬ খ্রি., সন্ধ্যা ৭.০০ ঘটিকা\nস্থান: হলরুম, আইনজীবী ভবন\n\nঅর্থায়নে: এডভোকেট মো: আবদুল্লাহ আল মামুন\nক্রীড়া ও সাংস্কৃতিক সম্পাদক, খাগড়াছড়ি জেলা আইনজীবী সমিতি\n\nআয়োজনে: খাগড়াছড়ি জেলা আইনজীবী সমিতি",
                'featured_image' => null,
                'venue' => 'হলরুম, আইনজীবী ভবন',
                'starts_at' => '2026-04-14 19:00:00',
                'ends_at' => null,
                'registration_enabled' => false,
                'registration_fee' => 0.00,
                'registration_limit' => null,
                'registration_deadline' => null,
                'is_featured' => true,
                'is_active' => true,
                'created_by' => 1,
            ]
        );
    }
}
