<?php

namespace Tests\Feature\Api\V1;

use App\Models\Story;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class StoryApiControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_index_lists_only_published_stories(): void
    {
        $published = Story::factory()->create(['title' => 'Published tale']);
        Story::factory()->draft()->create(['title' => 'Draft tale']);

        $response = $this->getJson(route('api.v1.stories.index'));

        $response
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $published->id)
            ->assertJsonPath('data.0.title', 'Published tale')
            ->assertJsonMissing(['title' => 'Draft tale']);
        $response->assertJsonStructure([
            'data' => [[
                'id',
                'title',
                'slug',
                'summary',
                'cover_url',
                'rating',
                'rating_votes_count',
                'author' => ['id', 'name', 'username'],
                'published_at',
            ]],
            'links',
            'meta',
        ]);
    }

    public function test_show_returns_the_full_branching_graph(): void
    {
        $story = Story::factory()->create(['title' => 'Choose your path']);
        $start = $story->pages()->create([
            'page_number' => 1,
            'body' => 'The corridor splits.',
            'is_start' => true,
        ]);
        $outcome = $story->pages()->create([
            'page_number' => 2,
            'body' => 'You found the teal door.',
            'is_start' => false,
        ]);
        $choice = $start->choices()->create(['label' => 'Take the left door', 'position' => 1]);
        $choice->link()->create([
            'from_page_id' => $start->id,
            'to_page_id' => $outcome->id,
        ]);

        $response = $this->getJson(route('api.v1.stories.show', $story));

        $response
            ->assertOk()
            ->assertJsonPath('data.slug', $story->slug)
            ->assertJsonCount(2, 'data.pages')
            ->assertJsonPath('data.pages.0.page_number', 1)
            ->assertJsonPath('data.pages.0.is_start', true)
            ->assertJsonPath('data.pages.0.choices.0.label', 'Take the left door')
            ->assertJsonPath('data.pages.0.choices.0.next_page_number', 2)
            ->assertJsonPath('data.pages.1.is_ending', true);
    }

    public function test_draft_story_returns_404(): void
    {
        $story = Story::factory()->draft()->create();

        $response = $this->getJson(route('api.v1.stories.show', $story));

        $response->assertNotFound();
    }
}
