<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        $name = fake()->unique()->randomElement([
            'General', 'Animals', 'Entertainment', 'Environment', 'Food',
            'Politics', 'Science', 'Social', 'Sports', 'Technology',
        ]);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'image_path' => null,
        ];
    }
}
