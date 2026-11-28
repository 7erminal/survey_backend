<?php

namespace Database\Factories;

use App\Models\Story;
use App\Models\StoryPage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StoryPage>
 */
class StoryPageFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'story_id' => Story::factory(),
            'page_number' => fake()->unique()->numberBetween(1, 1000),
            'body' => fake()->paragraph(),
            'is_start' => false,
        ];
    }

    public function start(): static
    {
        return $this->state(fn (array $attributes): array => [
            'page_number' => 1,
            'is_start' => true,
        ]);
    }
}
