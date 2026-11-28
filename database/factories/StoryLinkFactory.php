<?php

namespace Database\Factories;

use App\Models\StoryChoice;
use App\Models\StoryLink;
use App\Models\StoryPage;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<StoryLink>
 */
class StoryLinkFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'choice_id' => StoryChoice::factory(),
            'from_page_id' => fn (array $attributes): int => StoryChoice::findOrFail($attributes['choice_id'])->page_id,
            'to_page_id' => fn (array $attributes): int => StoryPage::factory()->create([
                'story_id' => StoryChoice::findOrFail($attributes['choice_id'])->page->story_id,
            ])->id,
        ];
    }
}
