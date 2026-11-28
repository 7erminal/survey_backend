<?php

namespace Tests\Feature;

use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class VoteControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_unauthenticated_vote_redirects_to_login(): void
    {
        [$question, $options] = $this->pollWithOptions(User::factory()->create());

        $response = $this->post(route('polls.vote', $question), [
            'option_id' => $options->first()->id,
        ]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseCount('votes', 0);
    }

    public function test_first_vote_is_recorded_and_unlocks_results(): void
    {
        $voter = User::factory()->create();
        [$question, $options] = $this->pollWithOptions(User::factory()->create());

        $response = $this->actingAs($voter)->post(route('polls.vote', $question), [
            'option_id' => $options->first()->id,
        ]);

        $response
            ->assertRedirect(route('polls.show', $question))
            ->assertSessionHas('status', 'poll-voted');
        $this->assertDatabaseHas('votes', [
            'question_id' => $question->id,
            'user_id' => $voter->id,
            'option_id' => $options->first()->id,
        ]);

        $resultsPage = $this->actingAs($voter)->get(route('polls.show', $question));

        $resultsPage
            ->assertOk()
            ->assertSee('Results')
            ->assertSee('100%')
            ->assertSee('Thanks for voting');
    }

    public function test_results_are_hidden_before_the_user_votes(): void
    {
        $viewer = User::factory()->create();
        [$question, $options] = $this->pollWithOptions(User::factory()->create());
        Vote::factory()->create([
            'question_id' => $question->id,
            'option_id' => $options->first()->id,
        ]);

        $response = $this->actingAs($viewer)->get(route('polls.show', $question));

        $response
            ->assertOk()
            ->assertSee('Cast your vote')
            ->assertDontSee('Results</h3>')
            ->assertDontSee('100%')
            ->assertDontSee('Thanks for voting');
    }

    public function test_a_second_vote_keeps_the_original_choice(): void
    {
        $voter = User::factory()->create();
        [$question, $options] = $this->pollWithOptions(User::factory()->create());

        $this->actingAs($voter)->post(route('polls.vote', $question), [
            'option_id' => $options->first()->id,
        ])->assertRedirect(route('polls.show', $question));

        $response = $this->actingAs($voter)->post(route('polls.vote', $question), [
            'option_id' => $options->last()->id,
        ]);

        $response
            ->assertRedirect(route('polls.show', $question))
            ->assertSessionHas('status', 'poll-already-voted');
        $this->assertSame(1, Vote::query()->where('question_id', $question->id)->where('user_id', $voter->id)->count());
        $this->assertDatabaseHas('votes', [
            'question_id' => $question->id,
            'user_id' => $voter->id,
            'option_id' => $options->first()->id,
        ]);
    }

    public function test_vote_rejects_an_option_from_a_different_poll(): void
    {
        $voter = User::factory()->create();
        [$question] = $this->pollWithOptions(User::factory()->create());
        $otherOption = QuestionOption::factory()->create();

        $response = $this->actingAs($voter)->post(route('polls.vote', $question), [
            'option_id' => $otherOption->id,
        ]);

        $response->assertSessionHasErrors('option_id');
        $this->assertDatabaseCount('votes', 0);
    }

    public function test_vote_for_an_inactive_poll_is_forbidden(): void
    {
        $voter = User::factory()->create();
        [$question, $options] = $this->pollWithOptions(User::factory()->create(), ['is_active' => false]);

        $response = $this->actingAs($voter)->post(route('polls.vote', $question), [
            'option_id' => $options->first()->id,
        ]);

        $response->assertForbidden();
        $this->assertDatabaseCount('votes', 0);
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @return array{0: Question, 1: Collection<int, QuestionOption>}
     */
    private function pollWithOptions(User $asker, array $attributes = []): array
    {
        $question = Question::factory()->for($asker, 'asker')->create($attributes + ['question' => 'Which colour do you prefer?']);

        $options = QuestionOption::factory()
            ->count(2)
            ->sequence(
                ['label' => 'Teal', 'position' => 1],
                ['label' => 'Cyan', 'position' => 2],
            )
            ->for($question)
            ->create();

        return [$question, $options];
    }
}
