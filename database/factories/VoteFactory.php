<?php

namespace Database\Factories;

use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Vote>
 */
class VoteFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'question_id' => Question::factory(),
            'option_id' => fn (array $attributes): int => QuestionOption::factory()->create([
                'question_id' => $attributes['question_id'],
            ])->id,
            'user_id' => User::factory(),
        ];
    }
}
