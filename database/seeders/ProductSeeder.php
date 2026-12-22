<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Default products for Khagrachari District Bar Association.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'ওকালতনামা',
                'slug' => 'vakalatnama',
                'selling_price' => 300,
            ],
            [
                'name' => 'বেইল বন্ড',
                'slug' => 'bail-bond',
                'selling_price' => 100,
            ],
            [
                'name' => 'হাজিরা ফরম',
                'slug' => 'hazira-form',
                'selling_price' => 20,
            ],
            [
                'name' => 'পিটিশন',
                'slug' => 'petition',
                'selling_price' => 50,
            ],
            [
                'name' => 'অনাপত্তিপত্র (NOC)',
                'slug' => 'noc',
                'selling_price' => 200,
            ],
            [
                'name' => 'ছাড়পত্র',
                'slug' => 'clearance-certificate',
                'selling_price' => 150,
            ],
            [
                'name' => 'অবগতিপত্র',
                'slug' => 'notification-form',
                'selling_price' => 50,
            ],
            [
                'name' => 'নিষেধাজ্ঞা ফরম',
                'slug' => 'injunction-form',
                'selling_price' => 100,
            ],
            [
                'name' => 'মামলার টোকেন',
                'slug' => 'case-token',
                'selling_price' => 20,
            ],
            [
                'name' => 'কার্টিজ পেপার',
                'slug' => 'cartridge-paper',
                'selling_price' => 50,
            ],
            [
                'name' => 'এফিডেভিট ফরম',
                'slug' => 'affidavit-form',
                'selling_price' => 50,
            ],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(
                ['slug' => $product['slug']],
                [
                    'name' => $product['name'],
                    'description' => null,
                    'buy_price' => 0,
                    'selling_price' => $product['selling_price'],

                    // Default stock configuration
                    'has_pages' => false,
                    'pages_per_book' => null,
                    'stock_type' => 'unlimited',
                    'stock_quantity' => 0,

                    // Default serial configuration
                    'has_serial' => false,
                    'track_serials' => false,
                    'serial_start' => null,
                    'serial_end' => null,
                    'current_serial' => null,

                    'status' => 'active',
                    'created_by' => null,
                    'updated_by' => null,
                ]
            );
        }
    }
}
