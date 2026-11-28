<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Enums\StoryStatus;
use App\Http\Requests\StoreStoryRequest;
use App\Http\Requests\UpdateStoryRequest;
use App\Models\Story;
use App\Models\StoryVote;
use App\Support\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StoryController extends Controller
{
    public function __construct(private readonly AuditLogger $auditLogger) {}

    public function index(Request $request): View
    {
        return view('stories.index', [
            'stories' => Story::query()
                ->published()
                ->with('author:id,name,username')
                ->withCount('votes')
                ->latest('published_at')
                ->paginate(12),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Story::class);

        return view('stories.create');
    }

    public function store(StoreStoryRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $data = Arr::except($validated, ['cover_image']);
        $data['author_id'] = $request->user()->id;
        $data['slug'] = $this->uniqueSlug($validated['title']);
        $data['status'] = StoryStatus::Draft;

        if ($request->hasFile('cover_image')) {
            $data['cover_path'] = $request->file('cover_image')->store('story-covers', 'public');
        }

        $story = Story::create($data);

        $this->auditLogger->log('story.created', $request->user(), $story);

        return redirect()->route('stories.edit', $story)->with('status', 'story-created');
    }

    public function show(Request $request, Story $story): View
    {
        Gate::authorize('view', $story);

        $story->load([
            'author:id,name,username,avatar_path',
            'pages' => fn ($query) => $query->select('id', 'story_id', 'page_number', 'is_start'),
        ]);

        return view('stories.show', [
            'story' => $story,
            'userRating' => $request->user()
                ? StoryVote::where('story_id', $story->id)->where('user_id', $request->user()->id)->value('rating')
                : null,
        ]);
    }

    public function edit(Story $story): View
    {
        Gate::authorize('update', $story);

        return view('stories.edit', [
            'story' => $story->load('pages.choices.link.toPage'),
        ]);
    }

    public function update(UpdateStoryRequest $request, Story $story): RedirectResponse
    {
        $validated = $request->validated();
        $data = Arr::except($validated, ['cover_image']);

        if ($request->hasFile('cover_image')) {
            $this->deleteCover($story->cover_path);
            $data['cover_path'] = $request->file('cover_image')->store('story-covers', 'public');
        }

        $story->update($data);

        return redirect()->route('stories.edit', $story)->with('status', 'story-updated');
    }

    public function destroy(Request $request, Story $story): RedirectResponse
    {
        Gate::authorize('delete', $story);

        $this->deleteCover($story->cover_path);
        $this->auditLogger->log('story.deleted', $request->user(), $story);
        $story->delete();

        return redirect()->route('stories.index')->with('status', 'story-deleted');
    }

    public function publish(Request $request, Story $story): RedirectResponse
    {
        Gate::authorize('publish', $story);

        $story->update([
            'status' => StoryStatus::Published,
            'published_at' => $story->published_at ?? now(),
        ]);

        $this->auditLogger->log('story.published', $request->user(), $story);

        return back()->with('status', 'story-published');
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title) ?: 'story';
        $slug = $base;
        $counter = 1;

        while (Story::where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter++;
        }

        return $slug;
    }

    private function deleteCover(?string $path): void
    {
        if ($path && ! Str::startsWith($path, ['http://', 'https://', '/', 'pics/'])) {
            Storage::disk('public')->delete($path);
        }
    }
}
