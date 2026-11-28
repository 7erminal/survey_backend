<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\QuestionDismissal;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class DismissController extends Controller
{
    public function store(Request $request, Question $question): RedirectResponse
    {
        Gate::authorize('view', $question);

        QuestionDismissal::firstOrCreate([
            'question_id' => $question->id,
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('polls.index')->with('status', 'poll-dismissed');
    }
}
