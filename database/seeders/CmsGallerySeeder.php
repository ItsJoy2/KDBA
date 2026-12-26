<?php

namespace Database\Seeders;

use App\Models\Cms\CmsGalleryCategory;
use App\Models\Cms\CmsGalleryItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class CmsGallerySeeder extends Seeder
{
    private const CREATED_BY = 1;

    private const CATEGORY = [
        'name' => 'সমিতির কার্যক্রম',
        'slug' => 'association-activities',
        'description' => 'খাগড়াছড়ি জেলা আইনজীবী সমিতির বিভিন্ন সাংগঠনিক, সামাজিক ও পেশাগত কার্যক্রমের ছবি।',
        'sort_order' => 1,
        'is_active' => true,
    ];

    private const ALBUMS = [
        [
            'slug' => 'bar-association-digitalization-mou',
            'title' => 'বার সমিতির ডিজিটালাইজেশন কার্যক্রমে সমঝোতা স্মারক স্বাক্ষর',
            'description' => 'খাগড়াছড়ি জেলা আইনজীবী সমিতির কার্যক্রম ডিজিটালাইজেশন ও আধুনিকায়নের লক্ষ্যে সমঝোতা স্মারক (MoU) স্বাক্ষর অনুষ্ঠানের কিছু মুহূর্ত।',
            'event_date' => null,
            'cover_image' => 'cms/gallery/covers/1.jpg',
            'photos' => [
                'cms/gallery/photos/2.jpg',
                'cms/gallery/photos/3.jpg',
                'cms/gallery/photos/4.jpg',
            ],
            'sort_order' => 1,
            'is_featured' => true,
        ],
        [
            'slug' => 'welcome-to-apprentice-delegation-2026',
            'title' => 'শিক্ষানবিশ প্রতিনিধি দলকে ফুলেল শুভেচ্ছা',
            'description' => '২১.০৯.২০২৬ তারিখে মাননীয় অ্যাটর্নি জেনারেলের পাঠানো ১৮ সদস্যের শিক্ষানবিশ প্রতিনিধি দলকে খাগড়াছড়ি জেলা আইনজীবী সমিতির কার্যনির্বাহী পরিষদের পক্ষ থেকে ফুলেল শুভেচ্ছা জানানো হয়।',
            'event_date' => '2026-09-21',
            'cover_image' => 'cms/gallery/covers/5.jpg',
            'photos' => [
                'cms/gallery/photos/6.jpg',
            ],
            'sort_order' => 2,
            'is_featured' => true,
        ],
        [
            'slug' => 'welcome-to-hill-district-council-chairman',
            'title' => 'পার্বত্য জেলা পরিষদের চেয়ারম্যানকে ফুলেল শুভেচ্ছা',
            'description' => 'খাগড়াছড়ি পার্বত্য জেলা পরিষদের মাননীয় চেয়ারম্যান জনাব ম্রাসাথোয়াই মারমা মহোদয়কে খাগড়াছড়ি জেলা আইনজীবী সমিতির কার্যনির্বাহী পরিষদের পক্ষ থেকে ফুলেল শুভেচ্ছা জানানো হয়।',
            'event_date' => null,
            'cover_image' => 'cms/gallery/covers/7.jpg',
            'photos' => [
                'cms/gallery/photos/8.jpg',
                'cms/gallery/photos/9.jpg',
            ],
            'sort_order' => 3,
            'is_featured' => true,
        ],
    ];

    /**
     * Run the gallery seeder.
     */
    public function run(): void
    {
        $creator = User::query()->find(self::CREATED_BY);

        if (! $creator) {
            throw new RuntimeException(
                'Super Admin user ID 1 পাওয়া যায়নি।'
            );
        }

        $disk = Storage::disk('public');

        /*
        |--------------------------------------------------------------------------
        | Validate All Gallery Images Before Database Changes
        |--------------------------------------------------------------------------
        */

        foreach (self::ALBUMS as $album) {
            $this->validateImage($disk, $album['cover_image']);

            foreach ($album['photos'] as $photoPath) {
                $this->validateImage($disk, $photoPath);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Create Category, Albums and Photos
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use ($creator): void {
            $category = CmsGalleryCategory::query()->firstOrNew([
                'slug' => self::CATEGORY['slug'],
            ]);

            $category->fill(self::CATEGORY);
            $category->save();

            foreach (self::ALBUMS as $albumData) {
                $album = CmsGalleryItem::query()->firstOrNew([
                    'slug' => $albumData['slug'],
                ]);

                $album->fill([
                    'category_id' => $category->id,
                    'title' => $albumData['title'],
                    'slug' => $albumData['slug'],
                    'description' => $albumData['description'],
                    'event_date' => $albumData['event_date'],
                    'cover_image' => $albumData['cover_image'],
                    'sort_order' => $albumData['sort_order'],
                    'is_featured' => $albumData['is_featured'],
                    'is_active' => true,
                    'created_by' => $creator->id,
                ]);

                $album->save();

                /*
                 * Replace existing additional photos.
                 * Cover image remains in cms_gallery_items.
                 */
                $album->photos()->delete();

                $photoRecords = [];

                foreach ($albumData['photos'] as $index => $photoPath) {
                    $photoRecords[] = [
                        'image_path' => $photoPath,
                        'alt_text' => $albumData['title'],
                        'caption' => $albumData['title'],
                        'sort_order' => $index + 1,
                        'is_active' => true,
                    ];
                }

                if (! empty($photoRecords)) {
                    $album->photos()->createMany($photoRecords);
                }

                $this->command?->info(
                    "Gallery album seeded: {$album->title}"
                );
            }
        });

        $this->command?->newLine();

        $this->command?->info(
            '৩টি Gallery Album এবং ৯টি ছবি সফলভাবে যুক্ত হয়েছে।'
        );
    }

    /**
     * Validate that the image exists on the public storage disk.
     */
    private function validateImage(
        $disk,
        string $imagePath
    ): void {
        if (! $disk->exists($imagePath)) {
            throw new RuntimeException(
                "Gallery image পাওয়া যায়নি: "
                . $disk->path($imagePath)
            );
        }

        $mimeType = $disk->mimeType($imagePath);

        if (
            ! in_array(
                $mimeType,
                ['image/jpeg', 'image/png', 'image/webp'],
                true
            )
        ) {
            throw new RuntimeException(
                "Invalid gallery image format: {$imagePath}"
            );
        }
    }
}
