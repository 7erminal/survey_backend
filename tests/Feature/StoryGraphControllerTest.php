<?php

namespace Tests\Feature;

use App\Models\Story;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class StoryGraphControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_unauthenticated_graph_update_redirects_to_login(): void
    {
        $story = Story::factory()->create();

        $response = $this->put(route('stories.graph.update', $story), ['pages' => $this->validGraph()]);

        $response->assertRedirect(route('login'));
        $this->assertDatabaseCount('story_pages', 0);
    }

    public function test_author_can_save_the_story_graph(): void
    {
        $author = User::factory()->author()->create();
        $story = Story::factory()->for($author, 'author')->create();

        $response = $this->actingAs($author)->put(route('stories.graph.update', $story), [
            'pages' => $this->validGraph(),
        ]);

        $response
            ->assertRedirect(route('stories.edit', $story))
            ->assertSessionHas('status', 'story-graph-saved');
        $this->assertDatabaseCount('story_pages', 2);
        $this->assertDatabaseCount('story_choices', 1);
        $this->assertDatabaseCount('story_links', 1);
    }

    public function test_reader_cannot_update_the_story_graph(): void
    {
        $story = Story::factory()->create();

        $response = $this->actingAs(User::factory()->create())->put(
            route('stories.graph.update', $story),
            ['pages' => $this->validGraph()],
        );

        $response->assertForbidden();
        $this->assertDatabaseCount('story_pages', 0);
    }

    public function test_cyclic_graph_returns_a_validation_error(): void
    {
        $author = User::factory()->author()->create();
        $story = Story::factory()->for($author, 'author')->create();
        $pages = $this->validGraph();
        $pages[0]['choices'][0]['target_key'] = 'ending';

        $response = $this->actingAs($author)->put(route('stories.graph.update', $story), [
            'pages' => [
                $pages[0],
                [
                    'key' => 'ending',
                    'page_number' => 2,
                    'body' => 'The end.',
                    'choices' => [[
                        'key' => 'again',
                        'label' => 'Start over',
                        'position' => 1,
                        'target_key' => 'start',
                    ]],
                ],
            ],
        ]);

        $response->assertSessionHasErrors('pages');
        $this->assertDatabaseCount('story_pages', 0);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function validGraph(): array
    {
        return [
            [
                'key' => 'start',
                'page_number' => 1,
                'body' => 'You wake up in a teal room.',
                'is_start' => true,
                'choices' => [
                    ['key' => 'leave', 'label' => 'Leave the room', 'position' => 1, 'target_key' => 'outside'],
                ],
            ],
            [
                'key' => 'outside',
                'page_number' => 2,
                'body' => 'You are outside.',
                'choices' => [],
            ],
        ];
    }
}
