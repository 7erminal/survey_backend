<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Question;
use App\Models\User;

class QuestionPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(?User $user, Question $question): bool
    {
        return $user !== null && ($question->is_active || $user->role === UserRole::Admin || $question->asker_id === $user->id);
    }

    public function create(User $user): bool
    {
        return $user->role->canAuthorStories();
    }

    public function update(User $user, Question $question): bool
    {
        return $this->ownsOrIsAdmin($user, $question);
    }

    public function delete(User $user, Question $question): bool
    {
        return $this->ownsOrIsAdmin($user, $question);
    }

    private function ownsOrIsAdmin(User $user, Question $question): bool
    {
        return $user->role === UserRole::Admin || $question->asker_id === $user->id;
    }
}
