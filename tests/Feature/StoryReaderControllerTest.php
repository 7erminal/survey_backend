<?php

namespace Tests\Feature;

use App\Models\Story;
use App\Models\StoryChoice;
use App\Models\StoryLink;
use App\Models\StoryPage;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class StoryReaderControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_unauthenticated_reader_is_redirected_to_login(): void
    {
        $story = Story::factory()->create();

        $response = $this->get(route('stories.play.start', $story));

        $response->assertRedirect(route('login'));
        $this->assertDatabaseCount('story_plays', 0);
    }

    public function test_start_records_a_play_and_redirects_to_the_start_page(): void
    {
        $reader = User::factory()->create();
        [$story, $startPage] = $this->storyWithLinkedChoice();

        $response = $this->actingAs($reader)->get(route('stories.play.start', $story));

        $response->assertRedirect(route('stories.play', ['story' => $story, 'page' => $startPage]));
        $this->assertDatabaseHas('story_plays', [
            'story_id' => $story->id,
            'page_id' => $startPage->id,
            'user_id' => $reader->id,
            'choice_id' => null,
        ]);
    }

    public function test_page_from_a_different_story_returns_404(): void
    {
        [$story] = $this->storyWithLinkedChoice();
        $otherPage = StoryPage::factory()->create();

        $response = $this->actingAs(User::factory()->create())->get(
            route('stories.play', ['story' => $story, 'page' => $otherPage]),
        );

        $response->assertNotFound();
    }

    public function test_draft_story_is_hidden_from_other_readers(): void
    {
        $story = Story::factory()->draft()->create();
        $page = StoryPage::factory()->for($story)->start()->create();

        $response = $this->actingAs(User::factory()->create())->get(
            route('stories.play', ['story' => $story, 'page' => $page]),
        );

        $response->assertForbidden();
    }

    public function test_advance_follows_the_link_and_records_the_choice(): void
    {
        $reader = User::factory()->create();
        [$story, $startPage, $outcomePage, $choice] = $this->storyWithLinkedChoice();

        $response = $this->actingAs($reader)->post(
            route('stories.play.advance', ['story' => $story, 'page' => $startPage]),
            ['choice_id' => $choice->id],
        );

        $response->assertRedirect(route('stories.play', ['story' => $story, 'page' => $outcomePage]));
        $this->assertDatabaseHas('story_plays', [
            'story_id' => $story->id,
            'page_id' => $startPage->id,
            'choice_id' => $choice->id,
            'user_id' => $reader->id,
        ]);
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $reader->id,
            'action' => 'story.choice',
            'subject_type' => $story->getMorphClass(),
            'subject_id' => $story->id,
        ]);
    }

    public function test_advance_rejects_a_choice_from_another_page(): void
    {
        [$story, $startPage, $outcomePage] = $this->storyWithLinkedChoice();
        $unrelatedChoice = StoryChoice::factory()->for($outcomePage, 'page')->create(['position' => 2]);

        $response = $this->actingAs(User::factory()->create())->post(
            route('stories.play.advance', ['story' => $story, 'page' => $startPage]),
            ['choice_id' => $unrelatedChoice->id],
        );

        $response->assertSessionHasErrors('choice_id');
        $this->assertDatabaseCount('story_plays', 0);
    }

    public function test_advance_rejects_a_choice_without_an_outcome_page(): void
    {
        [$story, $startPage] = $this->storyWithLinkedChoice();
        $unlinkedChoice = StoryChoice::factory()->for($startPage, 'page')->create(['position' => 2]);

        $response = $this->actingAs(User::factory()->create())->post(
            route('stories.play.advance', ['story' => $story, 'page' => $startPage]),
            ['choice_id' => $unlinkedChoice->id],
        );

        $response->assertSessionHasErrors('choice_id');
        $this->assertDatabaseCount('story_plays', 0);
    }

    /**
     * @return array{0: Story, 1: StoryPage, 2: StoryPage, 3: StoryChoice}
     */
    private function storyWithLinkedChoice(): array
    {
        $story = Story::factory()->create();
        $startPage = StoryPage::factory()->for($story)->start()->create(['page_number' => 1, 'body' => 'A dark corridor.']);
        $outcomePage = StoryPage::factory()->for($story)->create(['page_number' => 2, 'body' => 'A teal doorway.']);
        $choice = StoryChoice::factory()->for($startPage, 'page')->create(['label' => 'Open the door', 'position' => 1]);

        StoryLink::create([
            'choice_id' => $choice->id,
            'from_page_id' => $startPage->id,
            'to_page_id' => $outcomePage->id,
        ]);

        return [$story, $startPage, $outcomePage, $choice];
    }
}
