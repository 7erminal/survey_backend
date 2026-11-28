<?php

namespace App\Actions\Stories;

use App\Models\Story;
use App\Models\StoryChoice;
use App\Models\StoryLink;
use App\Models\StoryPage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SyncStoryGraphAction
{
    /**
     * Replace a story's page/choice/branch graph atomically.
     *
     * @param  array<int, array{key: string, id?: int|null, page_number: int, body: string, is_start?: bool, choices: array<int, array{key: string, id?: int|null, label: string, position: int, target_key?: string|null}>}>  $pages
     */
    public function handle(Story $story, array $pages): Story
    {
        $this->validateGraph($pages);

        $existingPages = $story->pages()->get()->keyBy('id');
        $existingChoiceIds = StoryChoice::whereIn('page_id', $existingPages->keys())->pluck('id')->all();

        DB::transaction(function () use ($story, $pages, $existingPages, $existingChoiceIds): void {
            // Free the natural keys before reassigning them; both columns are unique.
            foreach ($existingPages->values() as $index => $page) {
                $page->update(['page_number' => 100000000 + $index]);
            }

            foreach (StoryChoice::whereIn('id', $existingChoiceIds)->get() as $index => $choice) {
                $choice->update(['position' => 200 + $index]);
            }

            $pageIdsByKey = [];
            $keptPageIds = [];
            $choicePayloads = [];

            foreach ($pages as $pagePayload) {
                $pageId = $pagePayload['id'] ?? null;
                $page = $pageId && $existingPages->has($pageId)
                    ? $existingPages->get($pageId)
                    : new StoryPage(['story_id' => $story->id]);

                $page->fill([
                    'page_number' => $pagePayload['page_number'],
                    'body' => $pagePayload['body'],
                    'is_start' => (bool) ($pagePayload['is_start'] ?? false),
                ])->save();

                $pageIdsByKey[$pagePayload['key']] = $page->id;
                $keptPageIds[] = $page->id;

                foreach ($pagePayload['choices'] as $choicePayload) {
                    $choicePayloads[] = [...$choicePayload, 'page_key' => $pagePayload['key']];
                }
            }

            if (! collect($pages)->contains(fn (array $page): bool => (bool) ($page['is_start'] ?? false)) && $pages !== []) {
                $story->pages()->where('id', $pageIdsByKey[$pages[0]['key']])->update(['is_start' => true]);
            }

            $existingChoices = StoryChoice::whereIn('id', $existingChoiceIds)->get()->keyBy('id');
            $choiceIdsByKey = [];
            $keptChoiceIds = [];

            foreach ($choicePayloads as $choicePayload) {
                $choiceId = $choicePayload['id'] ?? null;
                $choice = $choiceId && $existingChoices->has($choiceId)
                    ? $existingChoices->get($choiceId)
                    : new StoryChoice;

                $choice->fill([
                    'page_id' => $pageIdsByKey[$choicePayload['page_key']],
                    'label' => $choicePayload['label'],
                    'position' => $choicePayload['position'],
                ])->save();

                $choiceIdsByKey[$choicePayload['key']] = $choice->id;
                $keptChoiceIds[] = $choice->id;
            }

            StoryChoice::whereIn('id', $existingChoiceIds)->whereNotIn('id', $keptChoiceIds)->delete();
            $story->pages()->whereNotIn('id', $keptPageIds)->delete();

            foreach ($choicePayloads as $choicePayload) {
                $choiceId = $choiceIdsByKey[$choicePayload['key']];
                $targetKey = $choicePayload['target_key'] ?? null;

                if ($targetKey === null) {
                    StoryLink::where('choice_id', $choiceId)->delete();

                    continue;
                }

                StoryLink::updateOrCreate(
                    ['choice_id' => $choiceId],
                    [
                        'from_page_id' => $pageIdsByKey[$choicePayload['page_key']],
                        'to_page_id' => $pageIdsByKey[$targetKey],
                    ],
                );
            }
        });

        return $story->load('pages.choices.link.toPage');
    }

    /**
     * @param  array<int, array{key: string, page_number: int, body: string, is_start?: bool, choices: array<int, array{key: string, label: string, position: int, target_key?: string|null}>}>  $pages
     */
    private function validateGraph(array $pages): void
    {
        if ($pages === []) {
            throw ValidationException::withMessages(['pages' => 'A story needs at least one page.']);
        }

        $pageKeys = [];
        $pageNumbers = [];

        foreach ($pages as $page) {
            $key = (string) ($page['key'] ?? '');
            $number = (int) ($page['page_number'] ?? 0);

            if ($key === '' || isset($pageKeys[$key])) {
                throw ValidationException::withMessages(['pages' => 'Every page needs a unique key.']);
            }

            if ($number < 1 || isset($pageNumbers[$number])) {
                throw ValidationException::withMessages(['pages' => 'Page numbers must be positive and unique.']);
            }

            $pageKeys[$key] = true;
            $pageNumbers[$number] = true;
        }

        $choiceKeys = [];
        $startCount = 0;
        $adjacency = [];

        foreach ($pages as $page) {
            $key = (string) ($page['key'] ?? '');
            $startCount += (bool) ($page['is_start'] ?? false) ? 1 : 0;
            $adjacency[$key] = [];
            $positions = [];

            foreach ($page['choices'] as $choice) {
                $choiceKey = (string) ($choice['key'] ?? '');
                $position = (int) ($choice['position'] ?? 0);

                if ($choiceKey === '' || isset($choiceKeys[$choiceKey])) {
                    throw ValidationException::withMessages(['pages' => 'Every choice needs a unique key.']);
                }

                if ($position < 1 || $position > 50 || isset($positions[$position])) {
                    throw ValidationException::withMessages(['pages' => 'Choice positions must be unique and between 1 and 50.']);
                }

                $choiceKeys[$choiceKey] = true;
                $positions[$position] = true;

                $targetKey = $choice['target_key'] ?? null;

                if ($targetKey !== null && ! isset($pageKeys[$targetKey])) {
                    throw ValidationException::withMessages(['pages' => 'A choice points to a page that is not part of this story.']);
                }

                if ($targetKey !== null) {
                    $adjacency[$key][] = $targetKey;
                }
            }
        }

        if ($startCount > 1) {
            throw ValidationException::withMessages(['pages' => 'A story can only have one starting page.']);
        }

        $this->assertAcyclic($adjacency);
    }

    /** @param array<string, array<int, string>> $adjacency */
    private function assertAcyclic(array $adjacency): void
    {
        $state = [];

        $visit = function (string $node) use (&$visit, &$state, $adjacency): void {
            if (($state[$node] ?? 0) === 1) {
                throw ValidationException::withMessages(['pages' => 'Story branches cannot form a loop.']);
            }

            if (($state[$node] ?? 0) === 2) {
                return;
            }

            $state[$node] = 1;

            foreach ($adjacency[$node] ?? [] as $next) {
                $visit($next);
            }

            $state[$node] = 2;
        };

        foreach (array_keys($adjacency) as $node) {
            $visit($node);
        }
    }
}
