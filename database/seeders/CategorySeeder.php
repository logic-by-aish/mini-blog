<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Technology',
                'description' => 'Latest tech news, gadgets, and software updates',
            ],
            [
                'name' => 'Lifestyle',
                'description' => 'Tips and ideas for a better lifestyle',
            ],
            [
                'name' => 'Travel',
                'description' => 'Travel guides, tips, and destination reviews',
            ],
            [
                'name' => 'Food & Recipes',
                'description' => 'Delicious recipes and food-related content',
            ],
            [
                'name' => 'Health & Fitness',
                'description' => 'Health tips, workout routines, and wellness advice',
            ],
            [
                'name' => 'Business',
                'description' => 'Business news, entrepreneurship, and career advice',
            ],
            [
                'name' => 'Education',
                'description' => 'Learning resources and educational content',
            ],
            [
                'name' => 'Entertainment',
                'description' => 'Movies, music, games, and pop culture',
            ],
        ];

        foreach ($categories as $category) {
            Category::create([
                'name' => $category['name'],
                'slug' => Str::slug($category['name']),
                'description' => $category['description'],
            ]);
        }
    }
}
