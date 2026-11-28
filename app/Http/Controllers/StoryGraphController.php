<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Stories\SyncStoryGraphAction;
use App\Http\Requests\SyncStoryGraphRequest;
use App\Models\Story;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class StoryGraphController extends Controller
{
    public function update(
        SyncStoryGraphRequest $request,
        SyncStoryGraphAction $action,
        Story $story,
    ): RedirectResponse {
        Gate::authorize('update', $story);

        $action->handle($story, $request->validated('pages'));

        return redirect()->route('stories.edit', $story)->with('status', 'story-graph-saved');
    }
}
