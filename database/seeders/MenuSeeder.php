<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            // Makanan Berat
            [
                'category_id' => 1,
                'name' => 'Nasi Goreng Spesial',
                'description' => 'Nasi goreng dengan telur, ayam, dan sayuran segar',
                'price' => 25000,
                'type' => 'food',
                'is_recommended' => true,
                'rating' => 4.5,
                'total_reviews' => 120,
                'total_sold' => 350,
            ],
            [
                'category_id' => 1,
                'name' => 'Mie Goreng Seafood',
                'description' => 'Mie goreng dengan udang, cumi, dan sayuran',
                'price' => 28000,
                'type' => 'food',
                'is_recommended' => true,
                'rating' => 4.7,
                'total_reviews' => 95,
                'total_sold' => 280,
            ],
            [
                'category_id' => 1,
                'name' => 'Ayam Bakar Madu',
                'description' => 'Ayam bakar dengan saus madu spesial',
                'price' => 32000,
                'type' => 'food',
                'is_recommended' => false,
                'rating' => 4.3,
                'total_reviews' => 78,
                'total_sold' => 210,
            ],
            [
                'category_id' => 1,
                'name' => 'Sate Ayam (10 tusuk)',
                'description' => 'Sate ayam dengan bumbu kacang',
                'price' => 30000,
                'type' => 'food',
                'is_recommended' => true,
                'rating' => 4.6,
                'total_reviews' => 150,
                'total_sold' => 420,
            ],
            [
                'category_id' => 1,
                'name' => 'Nasi Rendang',
                'description' => 'Nasi putih dengan rendang daging sapi',
                'price' => 35000,
                'type' => 'food',
                'is_recommended' => false,
                'rating' => 4.8,
                'total_reviews' => 200,
                'total_sold' => 500,
            ],

            // Makanan Ringan
            [
                'category_id' => 2,
                'name' => 'French Fries',
                'description' => 'Kentang goreng renyah dengan saus',
                'price' => 15000,
                'type' => 'food',
                'is_recommended' => false,
                'rating' => 4.2,
                'total_reviews' => 85,
                'total_sold' => 300,
            ],
            [
                'category_id' => 2,
                'name' => 'Chicken Wings (5 pcs)',
                'description' => 'Sayap ayam goreng crispy',
                'price' => 22000,
                'type' => 'food',
                'is_recommended' => true,
                'rating' => 4.5,
                'total_reviews' => 110,
                'total_sold' => 250,
            ],
            [
                'category_id' => 2,
                'name' => 'Onion Rings',
                'description' => 'Bawang bombay goreng tepung',
                'price' => 18000,
                'type' => 'food',
                'is_recommended' => false,
                'rating' => 4.0,
                'total_reviews' => 45,
                'total_sold' => 150,
            ],

            // Minuman Dingin
            [
                'category_id' => 3,
                'name' => 'Es Teh Manis',
                'description' => 'Teh manis dingin segar',
                'price' => 8000,
                'type' => 'drink',
                'is_recommended' => false,
                'rating' => 4.1,
                'total_reviews' => 200,
                'total_sold' => 800,
            ],
            [
                'category_id' => 3,
                'name' => 'Es Jeruk',
                'description' => 'Jus jeruk segar dingin',
                'price' => 12000,
                'type' => 'drink',
                'is_recommended' => true,
                'rating' => 4.4,
                'total_reviews' => 150,
                'total_sold' => 600,
            ],
            [
                'category_id' => 3,
                'name' => 'Thai Tea',
                'description' => 'Teh Thailand creamy',
                'price' => 15000,
                'type' => 'drink',
                'is_recommended' => true,
                'rating' => 4.6,
                'total_reviews' => 180,
                'total_sold' => 520,
            ],
            [
                'category_id' => 3,
                'name' => 'Milkshake Coklat',
                'description' => 'Milkshake coklat creamy',
                'price' => 20000,
                'type' => 'drink',
                'is_recommended' => false,
                'rating' => 4.3,
                'total_reviews' => 90,
                'total_sold' => 280,
            ],

            // Minuman Panas
            [
                'category_id' => 4,
                'name' => 'Kopi Hitam',
                'description' => 'Kopi hitam original',
                'price' => 10000,
                'type' => 'drink',
                'is_recommended' => false,
                'rating' => 4.2,
                'total_reviews' => 130,
                'total_sold' => 400,
            ],
            [
                'category_id' => 4,
                'name' => 'Cappuccino',
                'description' => 'Kopi cappuccino dengan foam susu',
                'price' => 18000,
                'type' => 'drink',
                'is_recommended' => true,
                'rating' => 4.5,
                'total_reviews' => 160,
                'total_sold' => 480,
            ],
            [
                'category_id' => 4,
                'name' => 'Teh Tarik',
                'description' => 'Teh susu tarik khas Malaysia',
                'price' => 12000,
                'type' => 'drink',
                'is_recommended' => false,
                'rating' => 4.3,
                'total_reviews' => 100,
                'total_sold' => 350,
            ],

            // Dessert
            [
                'category_id' => 5,
                'name' => 'Es Krim Vanilla',
                'description' => 'Es krim vanilla premium',
                'price' => 15000,
                'type' => 'food',
                'is_recommended' => false,
                'rating' => 4.4,
                'total_reviews' => 75,
                'total_sold' => 220,
            ],
            [
                'category_id' => 5,
                'name' => 'Brownies Coklat',
                'description' => 'Brownies coklat lembut dengan ice cream',
                'price' => 22000,
                'type' => 'food',
                'is_recommended' => true,
                'rating' => 4.7,
                'total_reviews' => 120,
                'total_sold' => 380,
            ],
            [
                'category_id' => 5,
                'name' => 'Pancake Madu',
                'description' => 'Pancake lembut dengan madu dan butter',
                'price' => 25000,
                'type' => 'food',
                'is_recommended' => true,
                'rating' => 4.6,
                'total_reviews' => 95,
                'total_sold' => 290,
            ],
        ];

        foreach ($menus as $menu) {
            Menu::create($menu);
        }
    }
}