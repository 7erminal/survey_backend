<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Stories\RateStoryAction;
use App\Http\Requests\RateStoryRequest;
use App\Models\Story;
use Illuminate\Http\RedirectResponse;

class StoryRatingController extends Controller
{
    public function store(RateStoryRequest $request, RateStoryAction $action, Story $story): RedirectResponse
    {
        $action->handle($story, $request->user(), $request->integer('rating'));

        return back()->with('status', 'story-rated');
    }
}
