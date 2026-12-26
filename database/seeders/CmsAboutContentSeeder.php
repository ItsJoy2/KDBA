<?php

namespace Database\Seeders;

use App\Models\Cms\CmsAboutContent;
use Illuminate\Database\Seeder;

class CmsAboutContentSeeder extends Seeder
{
    public function run(): void
    {
        $contents = [
            [
                'section_key' => 'page-header',
                'title' => 'আমাদের সম্পর্কে',
                'subtitle' => 'ন্যায়বিচার, সততা ও আইনের শাসন প্রতিষ্ঠায় খাগড়াছড়ি জেলা আইনজীবী সমিতি',
                'short_description' => null,
                'content' => null,
                'mission' => null,
                'vision' => null,
                'excerpt_length' => 250,
                'is_active' => true,
            ],

            [
                'section_key' => 'history',
                'title' => 'আমাদের ইতিহাস ও প্রতিষ্ঠা',
                'subtitle' => null,
                'short_description' => 'পাহাড়ি জনপদে ন্যায়বিচারকে দেশের অন্যান্য অঞ্চলের মতো সহজলভ্য করার প্রত্যয় নিয়ে একদল আইনজীবীর সম্মিলিত উদ্যোগে খাগড়াছড়ি জেলা আইনজীবী সমিতির যাত্রা শুরু হয়।',
                'content' => "দীর্ঘ পথপরিক্রমায় এই সমিতি জেলার আইনজীবী সমাজের একটি গুরুত্বপূর্ণ পেশাগত প্রতিষ্ঠানে পরিণত হয়েছে। আইনজীবীদের স্বাধীনতা ও পেশাগত মর্যাদা রক্ষা, সদস্যদের অধিকার সংরক্ষণ এবং জাতি, ভাষা ও সম্প্রদায় নির্বিশেষে সকল নাগরিকের ন্যায়বিচার নিশ্চিত করতে সমিতি নিরলসভাবে কাজ করে যাচ্ছে।\n\nবর্তমানে সমিতি প্রশিক্ষণ ও অভিজ্ঞ আইনজীবীদের দিকনির্দেশনার মাধ্যমে সদস্যদের পেশাগত দক্ষতা বৃদ্ধিতে সহায়তা করছে। অসচ্ছল ও সুবিধাবঞ্চিত মানুষের জন্য বিনামূল্যে আইনি সহায়তা প্রদান এবং বিচার বিভাগ, প্রশাসন ও নাগরিক সমাজের সঙ্গে সমন্বয়ের মাধ্যমে পার্বত্য জেলায় আইনের শাসন প্রতিষ্ঠায় ভূমিকা রাখছে।",
                'mission' => null,
                'vision' => null,
                'excerpt_length' => 250,
                'is_active' => true,
            ],

            [
                'section_key' => 'core-value-integrity',
                'title' => 'সততা ও নৈতিকতা',
                'subtitle' => null,
                'short_description' => 'প্রতিটি মামলায় সততা, নিষ্ঠা ও পেশাগত নৈতিকতা বজায় রেখে আইন পেশা পরিচালনা।',
                'content' => 'bi bi-shield-check',
                'mission' => null,
                'vision' => null,
                'excerpt_length' => 250,
                'is_active' => true,
            ],

            [
                'section_key' => 'core-value-independence',
                'title' => 'পেশাগত স্বাধীনতা',
                'subtitle' => null,
                'short_description' => 'ভয়ভীতি ও পক্ষপাতমুক্ত থেকে মক্কেলের স্বার্থ রক্ষায় স্বাধীন ও নিরপেক্ষ আইন পেশা নিশ্চিত করা।',
                'content' => 'bi bi-award',
                'mission' => null,
                'vision' => null,
                'excerpt_length' => 250,
                'is_active' => true,
            ],

            [
                'section_key' => 'core-value-inclusion',
                'title' => 'অন্তর্ভুক্তি ও সমতা',
                'subtitle' => null,
                'short_description' => 'পাহাড়ি জনপদের প্রতিটি সম্প্রদায়ের মানুষের জন্য সমান ন্যায়বিচার ও আইনি সেবা নিশ্চিত করা।',
                'content' => 'bi bi-people',
                'mission' => null,
                'vision' => null,
                'excerpt_length' => 250,
                'is_active' => true,
            ],

            [
                'section_key' => 'mission-vision',
                'title' => 'আমাদের লক্ষ্য ও উদ্দেশ্য',
                'subtitle' => null,
                'short_description' => null,
                'content' => null,
                'mission' => "নৈতিকতা, দক্ষতা ও পেশাগত স্বাধীনতা বজায় রেখে আইন পেশার উৎকর্ষ সাধন।\nঅসহায়, দরিদ্র ও সুবিধাবঞ্চিত নাগরিকদের বিনামূল্যে আইনি সহায়তা প্রদান।\nবিশেষ করে নবীন আইনজীবীসহ সমিতির সকল সদস্যের পেশাগত জ্ঞান ও দক্ষতা বৃদ্ধিতে সহায়তা করা।",
                'vision' => "একটি আধুনিক, স্বচ্ছ, জবাবদিহিমূলক ও মর্যাদাপূর্ণ আইনজীবী সমিতি প্রতিষ্ঠা।\nপার্বত্য জেলার প্রত্যন্ত অঞ্চলের প্রতিটি মানুষের কাছে ন্যায়বিচার পৌঁছে দেওয়া।\nসেবা, জ্ঞানচর্চা ও আইনের শাসন প্রতিষ্ঠায় অগ্রণী ভূমিকা পালনকারী একটি আদর্শ আইনজীবী সমাজ গড়ে তোলা।",
                'excerpt_length' => 250,
                'is_active' => true,
            ],

            [
                'section_key' => 'statistic-year-established',
                'title' => 'প্রতিষ্ঠার সাল',
                'subtitle' => null,
                'short_description' => '১৯৮৪',
                'content' => null,
                'mission' => null,
                'vision' => null,
                'excerpt_length' => 250,
                'is_active' => true,
            ],

            [
                'section_key' => 'statistic-active-members',
                'title' => 'সক্রিয় আইনজীবী সদস্য',
                'subtitle' => null,
                'short_description' => '২৫০+',
                'content' => null,
                'mission' => null,
                'vision' => null,
                'excerpt_length' => 250,
                'is_active' => true,
            ],

            [
                'section_key' => 'statistic-legal-aid-clinics',
                'title' => 'আইনি সহায়তা কার্যক্রম',
                'subtitle' => null,
                'short_description' => '১২',
                'content' => null,
                'mission' => null,
                'vision' => null,
                'excerpt_length' => 250,
                'is_active' => true,
            ],

            [
                'section_key' => 'statistic-legal-aid-cases',
                'title' => 'বিনামূল্যে আইনি সহায়তা প্রাপ্ত মামলা',
                'subtitle' => null,
                'short_description' => '১,২০০+',
                'content' => null,
                'mission' => null,
                'vision' => null,
                'excerpt_length' => 250,
                'is_active' => true,
            ],

            [
                'section_key' => 'committee-heading',
                'title' => 'বর্তমান কার্যনির্বাহী কমিটি',
                'subtitle' => null,
                'short_description' => null,
                'content' => null,
                'mission' => null,
                'vision' => null,
                'excerpt_length' => 250,
                'is_active' => true,
            ],
        ];

        foreach ($contents as $content) {
            CmsAboutContent::updateOrCreate(
                ['section_key' => $content['section_key']],
                $content
            );
        }
    }
}