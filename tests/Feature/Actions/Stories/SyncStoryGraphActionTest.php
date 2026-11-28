<?php

namespace Tests\Feature\Actions\Stories;

use App\Actions\Stories\SyncStoryGraphAction;
use App\Models\Story;
use App\Models\StoryChoice;
use App\Models\StoryLink;
use App\Models\StoryPage;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class SyncStoryGraphActionTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_valid_graph_creates_pages_choices_and_links(): void
    {
        $story = Story::factory()->create();

        $synced = (new SyncStoryGraphAction)->handle($story, $this->validGraph());

        $this->assertDatabaseCount('story_pages', 3);
        $this->assertDatabaseCount('story_choices', 2);
        $this->assertDatabaseCount('story_links', 2);
        $this->assertSame('The door opens.', $story->startPage()->body);
        $this->assertCount(3, $synced->pages);
        $this->assertSame(2, (int) $synced->pages[0]->choices[0]->link->toPage->page_number);
    }

    public function test_cyclic_graph_is_rejected_without_changes(): void
    {
        $story = Story::factory()->create();
        $pages = $this->validGraph();
        $pages[1]['choices'][] = [
            'key' => 'return',
            'label' => 'Go back',
            'position' => 1,
            'target_key' => 'start',
        ];

        try {
            (new SyncStoryGraphAction)->handle($story, $pages);
            $this->fail('A cyclic graph should be rejected.');
        } catch (ValidationException $exception) {
            $this->assertStringContainsString('loop', implode(' ', $exception->errors()['pages'] ?? []));
        }

        $this->assertDatabaseCount('story_pages', 0);
        $this->assertDatabaseCount('story_links', 0);
    }

    public function test_duplicate_page_keys_are_rejected(): void
    {
        $story = Story::factory()->create();
        $pages = $this->validGraph();
        $pages[1]['key'] = 'start';
        $pages[1]['choices'] = [];

        try {
            (new SyncStoryGraphAction)->handle($story, $pages);
            $this->fail('Duplicate page keys should be rejected.');
        } catch (ValidationException $exception) {
            $this->assertStringContainsString('unique key', implode(' ', $exception->errors()['pages'] ?? []));
        }

        $this->assertDatabaseCount('story_pages', 0);
    }

    public function test_choice_target_must_belong_to_the_story(): void
    {
        $story = Story::factory()->create();
        $pages = $this->validGraph();
        $pages[0]['choices'][0]['target_key'] = 'missing-room';

        try {
            (new SyncStoryGraphAction)->handle($story, $pages);
            $this->fail('A missing target page should be rejected.');
        } catch (ValidationException $exception) {
            $this->assertStringContainsString('not part of this story', implode(' ', $exception->errors()['pages'] ?? []));
        }

        $this->assertDatabaseCount('story_pages', 0);
    }

    public function test_replacing_the_graph_keeps_known_ids_and_removes_orphans(): void
    {
        $story = Story::factory()->create();
        (new SyncStoryGraphAction)->handle($story, $this->validGraph());

        $startPage = $story->pages()->where('page_number', 1)->firstOrFail();
        $secondPage = $story->pages()->where('page_number', 2)->firstOrFail();
        $removedPage = $story->pages()->where('page_number', 3)->firstOrFail();
        $keptChoice = $startPage->choices()->firstOrFail();

        $pages = $this->validGraph();
        $pages[0]['id'] = $startPage->id;
        $pages[0]['body'] = 'The door creaks open.';
        $pages[0]['choices'] = [[
            'key' => 'left',
            'id' => $keptChoice->id,
            'label' => 'Enter the teal room',
            'position' => 1,
            'target_key' => 'left-room',
        ]];
        $pages[1]['id'] = $secondPage->id;
        unset($pages[2]);

        (new SyncStoryGraphAction)->handle($story, $pages);

        $this->assertDatabaseCount('story_pages', 2);
        $this->assertDatabaseCount('story_choices', 1);
        $this->assertDatabaseCount('story_links', 1);
        $this->assertDatabaseHas('story_pages', ['id' => $startPage->id, 'body' => 'The door creaks open.']);
        $this->assertDatabaseHas('story_pages', ['id' => $secondPage->id]);
        $this->assertNull(StoryPage::find($removedPage->id));
        $this->assertDatabaseHas('story_choices', ['id' => $keptChoice->id, 'label' => 'Enter the teal room']);
        $this->assertSame($secondPage->id, StoryChoice::findOrFail($keptChoice->id)->link->toPage->id);
        $this->assertSame(1, StoryLink::query()->count());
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
                'body' => 'The door opens.',
                'is_start' => true,
                'choices' => [
                    ['key' => 'left', 'label' => 'Go left', 'position' => 1, 'target_key' => 'left-room'],
                    ['key' => 'right', 'label' => 'Go right', 'position' => 2, 'target_key' => 'right-room'],
                ],
            ],
            [
                'key' => 'left-room',
                'page_number' => 2,
                'body' => 'A teal room.',
                'choices' => [],
            ],
            [
                'key' => 'right-room',
                'page_number' => 3,
                'body' => 'A cyan room.',
                'choices' => [],
            ],
        ];
    }
}
