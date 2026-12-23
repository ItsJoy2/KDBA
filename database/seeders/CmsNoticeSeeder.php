<?php

namespace Database\Seeders;

use App\Models\Cms\CmsNotice;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CmsNoticeSeeder extends Seeder
{
    public function run(): void
    {
        $notices = [
            [
                'title' => 'নিয়োগ বিজ্ঞপ্তি – খাগড়াছড়ি জেলা আইনজীবী সমিতি',
                'published_at' => '2026-12-01',
                'attachment_path' => 'cms/notices/নিয়োগ-বিজ্ঞপ্তি-খাগড়াছড়ি-জেলা-আইনজীবী-সমিতি.pdf',
                'attachment_name' => 'নিয়োগ বিজ্ঞপ্তি.pdf',
            ],
            [
                'title' => 'রুবেলের জন্য সহযোগিতা ও দোয়ার দরখাস্ত',
                'published_at' => '2026-12-16',
                'attachment_path' => 'cms/notices/রুবেলের-জন্য-সহযোগিতা-ও-দোয়ার-দরখাস্ত.pdf',
                'attachment_name' => 'রুবেলের জন্য সহযোগিতা ও দোয়ার দরখাস্ত.pdf',
            ],
            [
                'title' => 'শোক প্রস্তাব – খাগড়াছড়ি জেলা আইনজীবী সমিতি',
                'published_at' => '2026-07-13',
                'attachment_path' => 'cms/notices/শোক-প্রস্তাব-খাগড়াছড়ি-জেলা-আইনজীবী-সমিতি.pdf',
                'attachment_name' => 'শোক প্রস্তাব.pdf',
            ],
            [
                'title' => 'সদস্য পদে ভর্তির নোটিশ – খাগড়াছড়ি জেলা আইনজীবী সমিতি',
                'published_at' => '2026-07-13',
                'attachment_path' => 'cms/notices/সদস্য-পদে-ভর্তির-নোটিশ-খাগড়াছড়ি-জেলা-আইনজীবী-সমিতি.pdf',
                'attachment_name' => 'সদস্য পদে ভর্তির নোটিশ.pdf',
            ],
        ];

        foreach ($notices as $notice) {
            $slug = Str::slug($notice['title']);

            if (blank($slug)) {
                $slug = 'notice-' . md5($notice['title']);
            }

            CmsNotice::updateOrCreate(
                ['slug' => $slug],
                [
                    'title' => $notice['title'],
                    'content' => null,
                    'attachment_path' => $notice['attachment_path'],
                    'attachment_name' => $notice['attachment_name'],
                    'published_at' => $notice['published_at'],
                    'expires_at' => null,
                    'is_pinned' => false,
                    'is_active' => true,
                    'created_by' => null,
                ]
            );
        }
    }
}
