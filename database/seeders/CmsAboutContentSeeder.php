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
                'title' => 'About the Association',
                'subtitle' => 'Guardians of Justice, Integrity, and the Rule of Law in Khagrachari',
                'short_description' => null,
                'content' => null,
                'mission' => null,
                'vision' => null,
                'excerpt_length' => 250,
                'is_active' => true,
            ],

            [
                'section_key' => 'history',
                'title' => 'Our history and establishment',
                'subtitle' => null,
                'short_description' => 'The Khagrachari District Bar Association began as a small gathering of advocates who believed that justice in the hills should be as accessible as it is anywhere in the country.',
                'content' => "Over the decades it has grown into the professional home of the district’s legal community, defending the independence of the Bar, protecting the dignity of its members and serving citizens of every community, language and background.\n\nToday the Association supports advocates through training and mentoring, runs legal aid for people who cannot afford counsel, and works with the courts, administration and civil society to keep the rule of law strong in the hill district.",
                'mission' => null,
                'vision' => null,
                'excerpt_length' => 250,
                'is_active' => true,
            ],

            [
                'section_key' => 'core-value-integrity',
                'title' => 'Integrity',
                'subtitle' => null,
                'short_description' => 'Honest, ethical advocacy in every case.',
                'content' => 'bi bi-shield-check',
                'mission' => null,
                'vision' => null,
                'excerpt_length' => 250,
                'is_active' => true,
            ],

            [
                'section_key' => 'core-value-independence',
                'title' => 'Independence',
                'subtitle' => null,
                'short_description' => 'A free Bar that serves clients without fear or favour.',
                'content' => 'bi bi-award',
                'mission' => null,
                'vision' => null,
                'excerpt_length' => 250,
                'is_active' => true,
            ],

            [
                'section_key' => 'core-value-inclusion',
                'title' => 'Inclusion',
                'subtitle' => null,
                'short_description' => 'Equal access to justice for every community in the hills.',
                'content' => 'bi bi-people',
                'mission' => null,
                'vision' => null,
                'excerpt_length' => 250,
                'is_active' => true,
            ],

            [
                'section_key' => 'mission-vision',
                'title' => 'Our Mission & Vision',
                'subtitle' => null,
                'short_description' => null,
                'content' => null,
                'mission' => "Promote ethical, skilled and independent advocacy.\nProvide legal aid to underprivileged citizens.\nSupport the professional growth of every member, especially juniors.",
                'vision' => "A modern, transparent and respected Bar Association.\nJustice that reaches every village of the hill district.\nA legal community that leads in service, learning and the rule of law.",
                'excerpt_length' => 250,
                'is_active' => true,
            ],

            [
                'section_key' => 'statistic-year-established',
                'title' => 'Year established',
                'subtitle' => null,
                'short_description' => '1984',
                'content' => null,
                'mission' => null,
                'vision' => null,
                'excerpt_length' => 250,
                'is_active' => true,
            ],

            [
                'section_key' => 'statistic-active-members',
                'title' => 'Active member advocates',
                'subtitle' => null,
                'short_description' => '250+',
                'content' => null,
                'mission' => null,
                'vision' => null,
                'excerpt_length' => 250,
                'is_active' => true,
            ],

            [
                'section_key' => 'statistic-legal-aid-clinics',
                'title' => 'Legal aid clinics held',
                'subtitle' => null,
                'short_description' => '12',
                'content' => null,
                'mission' => null,
                'vision' => null,
                'excerpt_length' => 250,
                'is_active' => true,
            ],

            [
                'section_key' => 'statistic-legal-aid-cases',
                'title' => 'Free legal aid cases',
                'subtitle' => null,
                'short_description' => '1,200+',
                'content' => null,
                'mission' => null,
                'vision' => null,
                'excerpt_length' => 250,
                'is_active' => true,
            ],

            [
                'section_key' => 'committee-heading',
                'title' => 'Present Executive Committee',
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
