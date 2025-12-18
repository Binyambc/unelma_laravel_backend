<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'name' => 'Open-source software',
                'category' => 'Open source',
                'price' => 0.00,
                'stripe_price_id' => 'price_1SfbzFJg4Qxq8pC44WWcKzgr',
                'payment_type' => 'one_time',
                'sku' => '123456_UnelmaPlatforms_OpenSource',
                'highlights' => 'Unelma Platforms brings to you UnelmaBrowser and Unelma-Code Translator - innovative software designed for optimised user experience.',
                'description' => 'Empower your digital journey with Unelma Platforms\' cutting-edge innovations - UnelmaBrowser and Unelma-Code Translator!',
                'rating' => null,
                'rating_count' => 0,
                'image' => 'products/6opUc7ffy1KlwKgxW62B6cyEIHg0LJhKAJHvPKjQ.png',
                'image_url' => null,
                'is_featured' => false,
                'is_active' => true,
                'order' => 0,
                'favorite_count' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'UnelmaMail',
                'category' => 'Enterprise Software',
                'price' => 49675.00,
                'stripe_price_id' => 'price_1Sfc4pJg4Qxq8pC4QJ6EEsYv',
                'payment_type' => 'one_time',
                'sku' => '123456_UnelmaMail',
                'highlights' => 'AI-powered email marketing platform by Unelma Platforms.',
                'description' => 'Unleash the full potential of your email marketing with UnelmaMail.',
                'rating' => 4.0,
                'rating_count' => 1,
                'image' => 'products/DMgeHOo41m4PzF3ZiOfRSemTlLowLTzOq1caWF5q.png',
                'image_url' => null,
                'is_featured' => false,
                'is_active' => true,
                'order' => 1,
                'favorite_count' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'UnelmaCRM',
                'category' => 'Enterprise Software',
                'price' => 10950.00,
                'stripe_price_id' => 'price_1SfcBeJg4Qxq8pC46miGhPeq',
                'payment_type' => 'one_time',
                'sku' => '12345_10950',
                'highlights' => 'CRM with 1 year support, hosting, SaaS, security, and bug fixes.',
                'description' => 'Comprehensive CRM solution with hosting, security, and maintenance.',
                'rating' => 2.0,
                'rating_count' => 0,
                'image' => 'products/89cYknVauCCVeU4Ng6ILgddLm7ohcg3KCHo1wgnj.jpg',
                'image_url' => null,
                'is_featured' => false,
                'is_active' => true,
                'order' => 3,
                'favorite_count' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'UnelmaCloud',
                'category' => 'Enterprise Software',
                'price' => 24950.00,
                'stripe_price_id' => 'price_1SfcGTJg4Qxq8pC4XDCDhWul',
                'payment_type' => 'one_time',
                'sku' => '12345_24950',
                'highlights' => 'Cloud storage with 1 year support, maintenance, and security.',
                'description' => 'Secure and fully supported cloud storage solution.',
                'rating' => null,
                'rating_count' => 0,
                'image' => 'products/fjWfdQpYd7gXkG8x4uMXB6znZM0koBb4Znl6ghue.jpg',
                'image_url' => null,
                'is_featured' => false,
                'is_active' => true,
                'order' => 4,
                'favorite_count' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        Product::insert($products);
    }
}
