<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    /** @var array<int, array{name: string, image: string}> */
    private const CATEGORIES = [
        ['name' => 'General', 'image' => 'images/categories/general.jpg'],
        ['name' => 'Animals', 'image' => 'images/categories/animals.png'],
        ['name' => 'Entertainment', 'image' => 'images/categories/entertainment.png'],
        ['name' => 'Environment', 'image' => 'images/categories/environment.png'],
        ['name' => 'Food', 'image' => 'images/categories/food.png'],
        ['name' => 'Politics', 'image' => 'images/categories/politics.png'],
        ['name' => 'Science', 'image' => 'images/categories/science.jpg'],
        ['name' => 'Social', 'image' => 'images/categories/social.png'],
        ['name' => 'Sports', 'image' => 'images/categories/sports.png'],
        ['name' => 'Technology', 'image' => 'images/categories/technology.jpg'],
    ];

    public function run(): void
    {
        foreach (self::CATEGORIES as $category) {
            Category::firstOrCreate(
                ['slug' => Str::slug($category['name'])],
                ['name' => $category['name'], 'image_path' => $category['image']],
            );
        }
    }
}
