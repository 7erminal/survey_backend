<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Question;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Question>
 */
class QuestionFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'asker_id' => User::factory(),
            'parent_question_id' => null,
            'question' => fake()->sentence(12),
            'is_active' => true,
        ];
    }

    public function reply(): static
    {
        return $this->state(fn (array $attributes): array => [
            'parent_question_id' => Question::factory(),
        ]);
    }
}
