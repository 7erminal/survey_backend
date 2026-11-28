<?php

namespace App\Actions\Polls;

use App\Models\Question;
use App\Models\QuestionOption;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CastVoteAction
{
    /**
     * Cast one immutable vote per user per question and return the revealed results.
     *
     * @return array{total: int, results: Collection<int, QuestionOption>, already_voted: bool}
     */
    public function handle(Question $question, User $user, int $optionId): array
    {
        if (! $question->options()->whereKey($optionId)->exists()) {
            throw ValidationException::withMessages([
                'option_id' => 'The selected answer does not belong to this question.',
            ]);
        }

        $alreadyVoted = false;

        try {
            DB::transaction(function () use ($question, $user, $optionId, &$alreadyVoted): void {
                $vote = Vote::firstOrCreate(
                    ['question_id' => $question->id, 'user_id' => $user->id],
                    ['option_id' => $optionId],
                );

                $alreadyVoted = ! $vote->wasRecentlyCreated;
            });
        } catch (UniqueConstraintViolationException) {
            $alreadyVoted = true;
        }

        return [...$question->results(), 'already_voted' => $alreadyVoted];
    }
}
