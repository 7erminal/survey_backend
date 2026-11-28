<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Polls\CastVoteAction;
use App\Http\Requests\VoteRequest;
use App\Models\Question;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;

class VoteController extends Controller
{
    public function store(VoteRequest $request, CastVoteAction $action, Question $question): RedirectResponse
    {
        Gate::authorize('view', $question);

        $result = $action->handle(
            $question,
            $request->user(),
            $request->integer('option_id'),
        );

        $status = $result['already_voted'] ? 'poll-already-voted' : 'poll-voted';

        return redirect()->route('polls.show', $question)->with('status', $status);
    }
}
