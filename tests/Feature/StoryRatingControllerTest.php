<?php

namespace Tests\Feature;

use App\Models\Story;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class StoryRatingControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_unauthenticated_rating_redirects_to_login(): void
    {
        $story = Story::factory()->create();

        $response = $this->post(route('stories.rating.store', $story), ['rating' => 4]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseCount('story_votes', 0);
    }

    public function test_rating_is_recorded_and_the_aggregate_is_updated(): void
    {
        $reader = User::factory()->create();
        $story = Story::factory()->create();

        $response = $this->actingAs($reader)
            ->from(route('stories.show', $story))
            ->post(route('stories.rating.store', $story), ['rating' => 4]);

        $response
            ->assertRedirect(route('stories.show', $story))
            ->assertSessionHas('status', 'story-rated');
        $this->assertDatabaseHas('story_votes', [
            'story_id' => $story->id,
            'user_id' => $reader->id,
            'rating' => 4,
        ]);
        $this->assertSame('4.00', $story->fresh()->rating);
        $this->assertSame(1, $story->fresh()->rating_votes_count);
    }

    public function test_changing_a_rating_replaces_the_previous_vote(): void
    {
        $reader = User::factory()->create();
        $story = Story::factory()->create();

        $this->actingAs($reader)->post(route('stories.rating.store', $story), ['rating' => 2]);
        $response = $this->actingAs($reader)->post(route('stories.rating.store', $story), ['rating' => 5]);

        $response->assertSessionHasNoErrors();
        $this->assertSame(1, $story->votes()->where('user_id', $reader->id)->count());
        $this->assertDatabaseHas('story_votes', [
            'story_id' => $story->id,
            'user_id' => $reader->id,
            'rating' => 5,
        ]);
        $this->assertSame('5.00', $story->fresh()->rating);
        $this->assertSame(1, $story->fresh()->rating_votes_count);
    }

    public function test_author_cannot_rate_their_own_story(): void
    {
        $author = User::factory()->author()->create();
        $story = Story::factory()->for($author, 'author')->create();

        $response = $this->actingAs($author)->post(route('stories.rating.store', $story), ['rating' => 5]);

        $response->assertForbidden();
        $this->assertDatabaseCount('story_votes', 0);
    }

    public function test_draft_story_cannot_be_rated(): void
    {
        $reader = User::factory()->create();
        $story = Story::factory()->draft()->create();

        $response = $this->actingAs($reader)->post(route('stories.rating.store', $story), ['rating' => 5]);

        $response->assertForbidden();
        $this->assertDatabaseCount('story_votes', 0);
    }

    public function test_rating_outside_one_to_five_is_rejected(): void
    {
        $reader = User::factory()->create();
        $story = Story::factory()->create();

        $response = $this->actingAs($reader)->post(route('stories.rating.store', $story), ['rating' => 6]);

        $response->assertSessionHasErrors('rating');
        $this->assertDatabaseCount('story_votes', 0);
    }
}
