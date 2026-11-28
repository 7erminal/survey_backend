<?php

namespace App\Actions\Stories;

use App\Models\Story;
use App\Models\StoryVote;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RateStoryAction
{
    /** @return array{rating: string, totalRates: int} */
    public function handle(Story $story, User $user, int $rating): array
    {
        if ($rating < 1 || $rating > 5) {
            throw ValidationException::withMessages(['rating' => 'Rating must be between 1 and 5.']);
        }

        $aggregate = DB::transaction(function () use ($story, $user, $rating): array {
            StoryVote::updateOrCreate(
                ['story_id' => $story->id, 'user_id' => $user->id],
                ['rating' => $rating],
            );

            $aggregate = StoryVote::where('story_id', $story->id)
                ->selectRaw('COUNT(*) as votes_count, AVG(rating) as average_rating')
                ->firstOrFail();

            $story->update([
                'rating' => round((float) $aggregate->average_rating, 2),
                'rating_votes_count' => (int) $aggregate->votes_count,
            ]);

            return [
                'rating' => number_format((float) $aggregate->average_rating, 2, '.', ''),
                'totalRates' => (int) $aggregate->votes_count,
            ];
        });

        return $aggregate;
    }
}
