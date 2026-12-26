<?php

namespace Database\Seeders;

use App\Models\Cms\CmsArticle;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class CmsArticlesSeeder extends Seeder
{
    private const AUTHOR_ID = 1;

    private const ARTICLES = [
        [
            'slug' => 'bar-association-digital-services',
            'title' => 'বার সমিতির ডিজিটাল সেবার নতুন দিগন্ত',
            'excerpt' => 'প্রযুক্তিনির্ভর সেবার মাধ্যমে সদস্যদের তথ্যপ্রাপ্তি, যোগাযোগ ও প্রশাসনিক কার্যক্রম আরও সহজ ও গতিশীল করা সম্ভব।',
            'featured_image' => 'cms/articles/article-digital-services.jpg',
            'is_featured' => true,
            'days_ago' => 0,
            'content' => <<<'HTML'
<h2>প্রযুক্তিনির্ভর সেবার গুরুত্ব</h2>

<p>বর্তমান সময়ে তথ্যপ্রযুক্তি মানুষের দৈনন্দিন জীবন ও পেশাগত কার্যক্রমকে আরও সহজ করে তুলেছে। আইনজীবীদের পেশাগত কাজেও ডিজিটাল প্রযুক্তির ব্যবহার সময়ের প্রয়োজন। একটি আধুনিক বার সমিতির কার্যক্রম পরিচালনায় প্রযুক্তির যথাযথ ব্যবহার গুরুত্বপূর্ণ ভূমিকা রাখতে পারে।</p>

<h2>সদস্যদের জন্য ডিজিটাল সুবিধা</h2>

<p>অনলাইনভিত্তিক তথ্যসেবা, নোটিশ প্রকাশ, সদস্যদের তথ্য সংরক্ষণ এবং প্রয়োজনীয় যোগাযোগব্যবস্থা চালুর মাধ্যমে সমিতির কার্যক্রম আরও সুসংগঠিত করা সম্ভব। এতে সদস্যরা সহজে প্রয়োজনীয় তথ্য জানতে পারবেন এবং প্রশাসনিক কাজে সময় সাশ্রয় হবে।</p>

<ul>
    <li>অনলাইনে গুরুত্বপূর্ণ নোটিশ ও বিজ্ঞপ্তি প্রকাশ।</li>
    <li>সদস্যদের তথ্যের সুশৃঙ্খল সংরক্ষণ।</li>
    <li>প্রয়োজনীয় তথ্য ও সেবা সহজে পাওয়ার সুযোগ।</li>
    <li>প্রশাসনিক কার্যক্রমে স্বচ্ছতা ও জবাবদিহিতা বৃদ্ধি।</li>
</ul>

<h2>আগামীর প্রত্যাশা</h2>

<p>প্রযুক্তির সঠিক ব্যবহার বার সমিতির কার্যক্রমকে আরও গতিশীল, স্বচ্ছ ও সদস্যবান্ধব করতে পারে। এ লক্ষ্য বাস্তবায়নে সদস্যদের অংশগ্রহণ, সহযোগিতা এবং নিয়মিত মতামত গুরুত্বপূর্ণ।</p>
HTML,
        ],

        [
            'slug' => 'professional-development-of-lawyers',
            'title' => 'আইনজীবীদের পেশাগত দক্ষতা বৃদ্ধির গুরুত্ব',
            'excerpt' => 'আইন ও বিচারব্যবস্থার পরিবর্তনের সঙ্গে তাল মিলিয়ে একজন আইনজীবীর জ্ঞান, দক্ষতা ও পেশাগত প্রস্তুতি নিয়মিত উন্নত করা প্রয়োজন।',
            'featured_image' => 'cms/articles/article-legal-profession.jpg',
            'is_featured' => true,
            'days_ago' => 2,
            'content' => <<<'HTML'
<h2>পেশাগত উৎকর্ষ অর্জনের ধারাবাহিকতা</h2>

<p>আইন পেশা একটি দায়িত্বশীল ও সম্মানজনক পেশা। একজন আইনজীবীকে প্রতিনিয়ত নতুন আইন, সংশোধনী, বিচারিক সিদ্ধান্ত এবং আইনি প্রক্রিয়া সম্পর্কে হালনাগাদ জ্ঞান রাখতে হয়। পেশাগত দক্ষতা উন্নয়নের এই ধারাবাহিকতা একজন আইনজীবীকে আরও দক্ষ ও দায়িত্বশীল করে তোলে।</p>

<h2>জ্ঞান ও দক্ষতা উন্নয়নের ক্ষেত্র</h2>

<p>নিয়মিত আইন অধ্যয়ন, উচ্চ আদালতের গুরুত্বপূর্ণ সিদ্ধান্ত পর্যালোচনা, প্রশিক্ষণ, সেমিনার এবং অভিজ্ঞ আইনজীবীদের সঙ্গে জ্ঞান বিনিময়ের মাধ্যমে পেশাগত দক্ষতা বৃদ্ধি করা যায়। পাশাপাশি প্রযুক্তির ব্যবহার এবং কার্যকর যোগাযোগ দক্ষতাও বর্তমান সময়ে অত্যন্ত গুরুত্বপূর্ণ।</p>

<ul>
    <li>নতুন আইন ও সংশোধনী সম্পর্কে নিয়মিত অধ্যয়ন।</li>
    <li>গুরুত্বপূর্ণ বিচারিক সিদ্ধান্ত পর্যালোচনা।</li>
    <li>সেমিনার, প্রশিক্ষণ ও পেশাগত আলোচনায় অংশগ্রহণ।</li>
    <li>গবেষণা, যুক্তি উপস্থাপন ও আইনি লেখার দক্ষতা বৃদ্ধি।</li>
</ul>

<h2>বার সমিতির ভূমিকা</h2>

<p>বার সমিতি আইনজীবীদের পেশাগত উন্নয়নে গুরুত্বপূর্ণ সহায়ক ভূমিকা পালন করতে পারে। নিয়মিত আলোচনা সভা, প্রশিক্ষণ এবং অভিজ্ঞতা বিনিময়ের সুযোগ তৈরি হলে সদস্যদের মধ্যে পারস্পরিক সহযোগিতা ও পেশাগত সক্ষমতা আরও বৃদ্ধি পাবে।</p>
HTML,
        ],

        [
            'slug' => 'importance-of-bar-association-general-meeting',
            'title' => 'বার সমিতির সাধারণ সভা: সদস্যদের অংশগ্রহণের গুরুত্ব',
            'excerpt' => 'সাধারণ সভা সদস্যদের মতামত প্রকাশ, গুরুত্বপূর্ণ বিষয়ে আলোচনা এবং সমিতির ভবিষ্যৎ কার্যক্রম নির্ধারণের একটি গুরুত্বপূর্ণ মাধ্যম।',
            'featured_image' => 'cms/articles/article-general-meeting.jpg',
            'is_featured' => true,
            'days_ago' => 4,
            'content' => <<<'HTML'
<h2>সাধারণ সভার গুরুত্ব</h2>

<p>একটি পেশাজীবী সংগঠনের কার্যক্রম সুষ্ঠু ও অংশগ্রহণমূলকভাবে পরিচালনার ক্ষেত্রে সাধারণ সভার গুরুত্ব অপরিসীম। সাধারণ সভায় সদস্যরা সমিতির বিভিন্ন কার্যক্রম সম্পর্কে জানতে পারেন, নিজেদের মতামত তুলে ধরতে পারেন এবং গুরুত্বপূর্ণ বিষয়ে আলোচনায় অংশ নিতে পারেন।</p>

<h2>সদস্যদের দায়িত্ব ও অংশগ্রহণ</h2>

<p>সমিতির উন্নয়ন ও কল্যাণমূলক কার্যক্রমকে এগিয়ে নিতে সদস্যদের সক্রিয় অংশগ্রহণ প্রয়োজন। সভায় উপস্থিত থাকা, আলোচনায় গঠনমূলক মতামত দেওয়া এবং সংগঠনের নিয়মনীতি অনুসরণ করা প্রত্যেক সদস্যের পেশাগত ও সাংগঠনিক দায়িত্বের অংশ।</p>

<ul>
    <li>সমিতির কার্যক্রম ও সিদ্ধান্ত সম্পর্কে অবগত থাকা।</li>
    <li>গঠনমূলক আলোচনা ও মতামত প্রদান।</li>
    <li>সাংগঠনিক স্বচ্ছতা ও জবাবদিহিতা বজায় রাখতে সহযোগিতা।</li>
    <li>সদস্যদের কল্যাণে বাস্তবসম্মত প্রস্তাব উপস্থাপন।</li>
</ul>

<h2>ঐক্যবদ্ধ উদ্যোগের প্রত্যাশা</h2>

<p>পারস্পরিক শ্রদ্ধা, সৌহার্দ্য এবং সম্মিলিত উদ্যোগ একটি বার সমিতিকে শক্তিশালী করে। সদস্যদের সক্রিয় অংশগ্রহণের মাধ্যমে সমিতির সাংগঠনিক কার্যক্রম আরও সুসংহত ও কার্যকর হয়ে উঠতে পারে।</p>
HTML,
        ],
    ];

    /**
     * Seed three published Bengali articles.
     */
    public function run(): void
    {
        $author = User::query()->find(self::AUTHOR_ID);

        if (! $author) {
            throw new RuntimeException(
                'Super Admin user ID 1 পাওয়া যায়নি।'
            );
        }

        $disk = Storage::disk('public');

        $sourceDirectory = database_path(
            'seeders/data/articles'
        );

        foreach (self::ARTICLES as $articleData) {
            $imagePath = ltrim(
                $articleData['featured_image'],
                '/'
            );

            $this->ensureImageExists(
                $disk,
                $imagePath,
                $sourceDirectory
            );

            $publishedAt = now()->subDays(
                $articleData['days_ago']
            );

            DB::transaction(function () use (
                $articleData,
                $author,
                $imagePath,
                $publishedAt
            ): void {
                $article = CmsArticle::query()->firstOrNew([
                    'slug' => $articleData['slug'],
                ]);

                $isNew = ! $article->exists;

                $article->fill([
                    'author_id' => $author->id,
                    'reviewed_by' => $author->id,
                    'title' => $articleData['title'],
                    'slug' => $articleData['slug'],
                    'excerpt' => $articleData['excerpt'],
                    'content' => $articleData['content'],
                    'featured_image' => $imagePath,
                    'status' => 'published',
                    'rejection_note' => null,
                    'submitted_at' => $publishedAt,
                    'reviewed_at' => $publishedAt,
                    'published_at' => $publishedAt,
                    'allow_comments' => true,
                    'is_featured' => $articleData['is_featured'],
                ]);

                if ($isNew) {
                    $article->view_count = 0;
                }

                $article->save();
            });

            $this->command?->info(
                "Article seeded: {$articleData['title']}"
            );
        }

        $this->command?->newLine();

        $this->command?->info(
            '৩টি বাংলা Article সফলভাবে তৈরি হয়েছে।'
        );
    }

    /**
     * Ensure the article image exists on the public disk.
     *
     * First checks public storage, then copies from the
     * database/seeders/data/articles directory.
     */
    private function ensureImageExists(
        $disk,
        string $imagePath,
        string $sourceDirectory
    ): void {
        if ($disk->exists($imagePath)) {
            return;
        }

        $filename = basename($imagePath);

        $sourceImage = $sourceDirectory
            . DIRECTORY_SEPARATOR
            . $filename;

        if (
            ! is_file($sourceImage)
            || ! is_readable($sourceImage)
        ) {
            throw new RuntimeException(
                "Article image পাওয়া যায়নি। "
                . "Storage path: {$disk->path($imagePath)} "
                . "| Source path: {$sourceImage}"
            );
        }

        $imageContents = file_get_contents($sourceImage);

        if ($imageContents === false) {
            throw new RuntimeException(
                "Article image পড়া যায়নি: {$sourceImage}"
            );
        }

        if (! $disk->put($imagePath, $imageContents)) {
            throw new RuntimeException(
                "Article image storage-এ save করা যায়নি: {$imagePath}"
            );
        }

        $this->command?->info(
            "Article image copied: {$imagePath}"
        );
    }
}
