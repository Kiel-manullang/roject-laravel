<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Makanan Berat',
                'slug' => 'makanan-berat',
                'description' => 'Menu makanan berat dan mengenyangkan',
                'icon' => '🍽️',
                'is_active' => true,
                'order' => 1,
            ],
            [
                'name' => 'Makanan Ringan',
                'slug' => 'makanan-ringan',
                'description' => 'Camilan dan makanan ringan',
                'icon' => '🍟',
                'is_active' => true,
                'order' => 2,
            ],
            [
                'name' => 'Minuman Dingin',
                'slug' => 'minuman-dingin',
                'description' => 'Minuman segar dan dingin',
                'icon' => '🥤',
                'is_active' => true,
                'order' => 3,
            ],
            [
                'name' => 'Minuman Panas',
                'slug' => 'minuman-panas',
                'description' => 'Minuman hangat dan panas',
                'icon' => '☕',
                'is_active' => true,
                'order' => 4,
            ],
            [
                'name' => 'Dessert',
                'slug' => 'dessert',
                'description' => 'Hidangan penutup dan dessert',
                'icon' => '🍰',
                'is_active' => true,
                'order' => 5,
            ],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}