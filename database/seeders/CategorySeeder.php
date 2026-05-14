<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Home Cleaning', 'slug' => 'home-cleaning', 'icon' => 'bi-house-door'],
            ['name' => 'Plumbing', 'slug' => 'plumbing', 'icon' => 'bi-droplet'],
            ['name' => 'Electrical', 'slug' => 'electrical', 'icon' => 'bi-lightning'],
            ['name' => 'Painting', 'slug' => 'painting', 'icon' => 'bi-brush'],
            ['name' => 'Carpentry', 'slug' => 'carpentry', 'icon' => 'bi-tools'],
            ['name' => 'Moving & Shifting', 'slug' => 'moving-shifting', 'icon' => 'bi-truck'],
            ['name' => 'Beauty & Spa', 'slug' => 'beauty-spa', 'icon' => 'bi-heart'],
            ['name' => 'Pest Control', 'slug' => 'pest-control', 'icon' => 'bi-bug'],
            ['name' => 'Photography', 'slug' => 'photography', 'icon' => 'bi-camera'],
            ['name' => 'AC Repair', 'slug' => 'ac-repair', 'icon' => 'bi-snow'],
            ['name' => 'Gardening', 'slug' => 'gardening', 'icon' => 'bi-flower1'],
            ['name' => 'Cooking', 'slug' => 'cooking', 'icon' => 'bi-egg-fried'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
