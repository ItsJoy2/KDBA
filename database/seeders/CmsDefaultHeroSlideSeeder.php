<?php

namespace Database\Seeders;

use App\Models\Cms\CmsHeroSlide;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class CmsDefaultHeroSlideSeeder extends Seeder
{
    private const VIDEO_PATH =
        'cms/hero-slides/khagrachari_bar_logo_stars_v2.webm';

    private const SLIDE = [
        'title' => 'ঐতিহ্য, ঐক্য ও ন্যায়বিচারের অঙ্গীকার',

        'subtitle' => 'খাগড়াছড়ি জেলা আইনজীবী সমিতি—আইনজীবীদের পেশাগত মর্যাদা, অধিকার ও কল্যাণে ঐক্যবদ্ধ একটি সংগঠন। স্বচ্ছতা, সহযোগিতা ও আধুনিক প্রযুক্তির সমন্বয়ে এগিয়ে চলেছে আমাদের পথচলা।',

        'background_style' => 'cover',
        'background_color' => '#0B1F3A',

        'primary_button_text' => 'আমাদের সম্পর্কে জানুন',
        'primary_button_url' => '/about',
        'primary_button_new_tab' => false,

        'secondary_button_text' => 'সদস্য তালিকা',
        'secondary_button_url' => '/members',
        'secondary_button_new_tab' => false,

        'sort_order' => 1,
        'is_active' => true,
    ];

    public function run(): void
    {
        $disk = Storage::disk('public');

        /*
        |--------------------------------------------------------------------------
        | Validate Existing WEBM Video
        |--------------------------------------------------------------------------
        */

        if (! $disk->exists(self::VIDEO_PATH)) {
            throw new RuntimeException(
                'Hero video পাওয়া যায়নি: '
                . $disk->path(self::VIDEO_PATH)
            );
        }

        $mimeType = $disk->mimeType(self::VIDEO_PATH);

        if ($mimeType !== 'video/webm') {
            throw new RuntimeException(
                'Hero video অবশ্যই WEBM format হতে হবে। পাওয়া গেছে: '
                . ($mimeType ?: 'Unknown')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Create One Default Active Slide
        |--------------------------------------------------------------------------
        */

        DB::transaction(function (): void {
            /*
             * Existing slides inactive করা হচ্ছে,
             * যেন Homepage-এ শুধুমাত্র একটি active slide থাকে।
             */
            CmsHeroSlide::query()->update([
                'is_active' => false,
            ]);

            /*
             * একই ভিডিও দিয়ে আগে তৈরি করা slide থাকলে সেটিই update হবে।
             */
            $slide = CmsHeroSlide::query()->firstOrNew([
                'background_image' => self::VIDEO_PATH,
            ]);

            $slide->fill([
                ...self::SLIDE,
                'background_image' => self::VIDEO_PATH,
            ]);

            $slide->save();
        });

        $this->command?->newLine();

        $this->command?->info(
            'Default Hero Slider সফলভাবে তৈরি হয়েছে।'
        );

        $this->command?->info(
            'শুধুমাত্র একটি Hero Slider Active রাখা হয়েছে।'
        );

        $this->command?->info(
            'Video: ' . self::VIDEO_PATH
        );
    }
}
