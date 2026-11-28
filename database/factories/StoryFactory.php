<?php

namespace Database\Factories;

use App\Enums\StoryStatus;
use App\Models\Story;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Story>
 */
class StoryFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);

        return [
            'author_id' => User::factory()->author(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numberBetween(1, 99999),
            'summary' => fake()->sentence(16),
            'cover_path' => null,
            'status' => StoryStatus::Published,
            'published_at' => now(),
            'rating' => 0,
            'rating_votes_count' => 0,
        ];
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => StoryStatus::Draft,
            'published_at' => null,
        ]);
    }
}
