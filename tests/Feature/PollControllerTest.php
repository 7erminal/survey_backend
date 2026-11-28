<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Question;
use App\Models\QuestionDismissal;
use App\Models\QuestionOption;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PollControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_reader_cannot_open_the_poll_creation_form(): void
    {
        $response = $this->actingAs(User::factory()->create())->get(route('polls.create'));

        $response->assertForbidden();
    }

    public function test_reader_cannot_create_a_poll(): void
    {
        $category = Category::factory()->create();

        $response = $this->actingAs(User::factory()->create())->post(route('polls.store'), [
            'question' => 'Reader poll?',
            'category_id' => $category->id,
            'options' => ['Yes', 'No'],
        ]);

        $response->assertForbidden();
        $this->assertDatabaseMissing('questions', ['question' => 'Reader poll?']);
    }

    public function test_author_can_create_a_poll_with_its_options(): void
    {
        $author = User::factory()->author()->create();
        $category = Category::factory()->create();

        $response = $this->actingAs($author)->post(route('polls.store'), [
            'question' => 'Best framework?',
            'category_id' => $category->id,
            'is_active' => true,
            'options' => ['Laravel', 'Something else'],
        ]);

        $question = Question::query()->where('question', 'Best framework?')->firstOrFail();
        $response->assertRedirect(route('polls.show', $question));
        $this->assertDatabaseHas('questions', [
            'id' => $question->id,
            'asker_id' => $author->id,
            'category_id' => $category->id,
        ]);
        $this->assertSame(['Laravel', 'Something else'], $question->options()->pluck('label')->all());
    }

    public function test_feed_excludes_voted_dismissed_authored_and_inactive_polls(): void
    {
        $viewer = User::factory()->create();
        $other = User::factory()->create();

        $available = Question::factory()->for($other, 'asker')->create(['question' => 'Available poll']);
        $voted = Question::factory()->for($other, 'asker')->create(['question' => 'Voted poll']);
        $dismissed = Question::factory()->for($other, 'asker')->create(['question' => 'Dismissed poll']);
        Question::factory()->for($viewer, 'asker')->create(['question' => 'Authored poll']);
        Question::factory()->for($other, 'asker')->create(['question' => 'Inactive poll', 'is_active' => false]);

        $votedOption = QuestionOption::factory()->for($voted)->create();
        Vote::factory()->create([
            'question_id' => $voted->id,
            'option_id' => $votedOption->id,
            'user_id' => $viewer->id,
        ]);
        QuestionDismissal::create(['question_id' => $dismissed->id, 'user_id' => $viewer->id]);

        $response = $this->actingAs($viewer)->get(route('polls.index'));

        $response
            ->assertOk()
            ->assertSee('Available poll')
            ->assertDontSee('Voted poll')
            ->assertDontSee('Dismissed poll')
            ->assertDontSee('Authored poll')
            ->assertDontSee('Inactive poll');
        $this->assertSame([$available->id], $response->viewData('polls')->pluck('id')->all());
    }

    public function test_inactive_poll_is_hidden_from_other_users(): void
    {
        $question = Question::factory()->create(['is_active' => false]);

        $response = $this->actingAs(User::factory()->create())->get(route('polls.show', $question));

        $response->assertForbidden();
    }

    public function test_author_can_view_their_inactive_poll(): void
    {
        $author = User::factory()->author()->create();
        $question = Question::factory()->for($author, 'asker')->create(['is_active' => false]);

        $response = $this->actingAs($author)->get(route('polls.show', $question));

        $response->assertOk();
    }
}
