<?php

namespace Database\Factories;

use App\Models\StoryChoice;
use App\Models\StoryPage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StoryChoice>
 */
class StoryChoiceFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'page_id' => StoryPage::factory(),
            'label' => fake()->sentence(4),
            'position' => 1,
        ];
    }
}
