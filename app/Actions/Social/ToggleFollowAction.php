<?php

namespace App\Actions\Social;

use App\Models\Follow;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ToggleFollowAction
{
    /** @return array{following: bool, followers_count: int} */
    public function handle(User $actor, User $target): array
    {
        if ($actor->is($target)) {
            throw ValidationException::withMessages(['user' => 'You cannot follow yourself.']);
        }

        $following = DB::transaction(function () use ($actor, $target): bool {
            $existing = Follow::where('follower_id', $actor->id)
                ->where('following_id', $target->id)
                ->first();

            if ($existing) {
                $existing->delete();

                return false;
            }

            Follow::create(['follower_id' => $actor->id, 'following_id' => $target->id]);

            return true;
        });

        return [
            'following' => $following,
            'followers_count' => $target->followers()->count(),
        ];
    }
}
