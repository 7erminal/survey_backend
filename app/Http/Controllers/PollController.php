<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Http\Requests\StoreQuestionRequest;
use App\Models\Category;
use App\Models\Question;
use App\Support\AuditLogger;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PollController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger) {}

    public function index(Request $request): View
    {
        return view('polls.index', [
            'polls' => Question::query()
                ->visibleInFeedFor($request->user())
                ->with(['category:id,name,slug', 'asker:id,name,username'])
                ->withCount('options')
                ->latest()
                ->paginate(12),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Question::class);

        return view('polls.create', [
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function store(StoreQuestionRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $options = $validated['options'];
        unset($validated['options']);

        $question = Question::create($validated + ['asker_id' => $request->user()->id]);

        foreach (array_values($options) as $position => $label) {
            $question->options()->create([
                'label' => $label,
                'position' => $position + 1,
            ]);
        }

        $this->auditLogger->log('poll.created', $request->user(), $question);

        return redirect()->route('polls.show', $question)->with('status', 'poll-created');
    }

    public function show(Request $request, Question $question): View
    {
        Gate::authorize('view', $question);

        $user = $request->user();
        $hasVoted = $question->hasVoteFrom($user);

        $question->load(['category:id,name,slug', 'asker:id,name,username,avatar_path']);

        return view('polls.show', [
            'question' => $question,
            'options' => $question->options()->get(),
            'hasVoted' => $hasVoted,
            'results' => $hasVoted ? $question->results() : null,
            'comments' => $question->comments()
                ->active()
                ->with('user:id,name,username,avatar_path')
                ->latest()
                ->get(),
        ]);
    }

    /**
     * @throws AuthorizationException
     */
    public function edit(Question $question): View
    {
        Gate::authorize('update', $question);

        return view('polls.edit', [
            'question' => $question->load('options'),
            'categories' => Category::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function update(StoreQuestionRequest $request, Question $question): RedirectResponse
    {
        Gate::authorize('update', $question);

        $validated = $request->validated();
        $options = $validated['options'];
        unset($validated['options']);

        $question->update($validated);

        // Answers are immutable once votes exist so historical votes keep their meaning.
        if (! $question->votes()->exists()) {
            $this->syncOptions($question, $options);
        }

        return redirect()->route('polls.show', $question)->with('status', 'poll-updated');
    }

    public function destroy(Request $request, Question $question): RedirectResponse
    {
        Gate::authorize('delete', $question);

        $this->auditLogger->log('poll.deleted', $request->user(), $question);
        $question->delete();

        return redirect()->route('polls.index')->with('status', 'poll-deleted');
    }

    /** @param array<int, string> $options */
    private function syncOptions(Question $question, array $options): void
    {
        $existing = $question->options()->get()->keyBy('position');
        $positions = [];

        foreach (array_values($options) as $index => $label) {
            $position = $index + 1;
            $positions[] = $position;
            $option = $existing->get($position);

            if ($option) {
                $option->update(['label' => $label]);
            } else {
                $question->options()->create(['label' => $label, 'position' => $position]);
            }
        }

        $question->options()
            ->whereNotIn('position', $positions)
            ->delete();
    }
}
