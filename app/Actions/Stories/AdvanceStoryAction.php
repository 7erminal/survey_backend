<?php

namespace App\Actions\Stories;

use App\Models\Story;
use App\Models\StoryChoice;
use App\Models\StoryPage;
use App\Models\StoryPlay;
use App\Models\User;
use App\Support\AuditLogger;
use Illuminate\Validation\ValidationException;

class AdvanceStoryAction
{
    public function __construct(private readonly AuditLogger $auditLogger) {}

    public function handle(Story $story, StoryPage $currentPage, StoryChoice $choice, User $user): StoryPage
    {
        if ($currentPage->story_id !== $story->id || $choice->page_id !== $currentPage->id) {
            throw ValidationException::withMessages([
                'choice_id' => 'That choice does not belong to the current story page.',
            ]);
        }

        $link = $choice->link()->with('toPage.choices.link.toPage')->first();

        if ($link === null || $link->toPage === null) {
            throw ValidationException::withMessages([
                'choice_id' => 'This choice has no outcome page yet.',
            ]);
        }

        StoryPlay::create([
            'story_id' => $story->id,
            'page_id' => $currentPage->id,
            'choice_id' => $choice->id,
            'user_id' => $user->id,
        ]);

        $this->auditLogger->log('story.choice', $user, $story, [
            'page_id' => $currentPage->id,
            'choice_id' => $choice->id,
        ]);

        return $link->toPage;
    }
}
