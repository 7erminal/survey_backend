<?php

namespace Tests\Feature\Api\V1;

use App\Models\Story;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class LegacyStoryApiControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_index_returns_the_legacy_envelope_and_field_names(): void
    {
        $story = Story::factory()->create(['title' => 'Legacy tale']);

        $response = $this->getJson(route('api.v1.legacy.stories.index'));

        $response
            ->assertOk()
            ->assertJsonPath('status', 'successful')
            ->assertJsonCount(1, 'stories')
            ->assertJsonPath('stories.0.storyid', $story->id)
            ->assertJsonPath('stories.0.title', 'Legacy tale')
            ->assertJsonPath('stories.0.username', $story->author->username);
        $response->assertJsonStructure([
            'status',
            'stories' => [[
                'storyid',
                'title',
                'summary',
                'storyCoverPic',
                'rating',
                'totalratevotes',
                'username',
                'datecreated',
            ]],
        ]);
    }

    public function test_page_returns_legacy_content_and_options(): void
    {
        $story = Story::factory()->create();
        $start = $story->pages()->create(['page_number' => 11, 'body' => 'A dark hallway.', 'is_start' => true]);
        $outcome = $story->pages()->create(['page_number' => 22, 'body' => 'A bright room.', 'is_start' => false]);
        $choice = $start->choices()->create(['label' => 'Go forward', 'position' => 1]);
        $choice->link()->create(['from_page_id' => $start->id, 'to_page_id' => $outcome->id]);

        $response = $this->getJson(route('api.v1.legacy.stories.pages.show', ['story' => $story, 'page' => $start]));

        $response
            ->assertOk()
            ->assertJsonPath('story.content', 'A dark hallway.')
            ->assertJsonPath('story.page_id', $start->id)
            ->assertJsonCount(1, 'options')
            ->assertJsonPath('options.0.0', $choice->id)
            ->assertJsonPath('options.0.1', 'Go forward')
            ->assertJsonPath('options.0.2', $outcome->id)
            ->assertJsonPath('optionLength', 1);
    }

    public function test_draft_story_page_returns_404(): void
    {
        $story = Story::factory()->draft()->create();
        $page = $story->pages()->create(['page_number' => 1, 'body' => 'Hidden.', 'is_start' => true]);

        $response = $this->getJson(route('api.v1.legacy.stories.pages.show', ['story' => $story, 'page' => $page]));

        $response->assertNotFound();
    }

    public function test_index_returns_401_when_the_legacy_key_is_missing(): void
    {
        Config::set('legacy.api_key', 'secret-key');
        Story::factory()->create();

        $response = $this->getJson(route('api.v1.legacy.stories.index'));

        $response->assertUnauthorized();
    }

    public function test_index_accepts_a_valid_legacy_key_header(): void
    {
        Config::set('legacy.api_key', 'secret-key');
        Story::factory()->create();

        $response = $this->withHeader('X-API-Key', 'secret-key')->getJson(route('api.v1.legacy.stories.index'));

        $response->assertOk()->assertJsonPath('status', 'successful');
    }
}
