<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Stories\AdvanceStoryAction;
use App\Http\Requests\AdvanceStoryRequest;
use App\Models\Story;
use App\Models\StoryChoice;
use App\Models\StoryPage;
use App\Models\StoryPlay;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class StoryReaderController extends Controller
{
    public function start(Request $request, Story $story): RedirectResponse
    {
        Gate::authorize('view', $story);

        $startPage = $story->startPage();

        abort_if($startPage === null, 404, 'This story does not have a starting page yet.');

        StoryPlay::create([
            'story_id' => $story->id,
            'page_id' => $startPage->id,
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('stories.play', ['story' => $story, 'page' => $startPage]);
    }

    public function show(Story $story, StoryPage $page): View
    {
        Gate::authorize('view', $story);
        $this->assertPageBelongsToStory($story, $page);

        return view('stories.play', [
            'story' => $story,
            'page' => $page->load('choices.link.toPage'),
        ]);
    }

    public function advance(
        AdvanceStoryRequest $request,
        AdvanceStoryAction $action,
        Story $story,
        StoryPage $page,
    ): RedirectResponse {
        Gate::authorize('view', $story);
        $this->assertPageBelongsToStory($story, $page);

        $choice = StoryChoice::findOrFail($request->integer('choice_id'));
        $nextPage = $action->handle($story, $page, $choice, $request->user());

        return redirect()->route('stories.play', ['story' => $story, 'page' => $nextPage]);
    }

    private function assertPageBelongsToStory(Story $story, StoryPage $page): void
    {
        abort_if($page->story_id !== $story->id, 404);
    }
}
