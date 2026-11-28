<?php

declare(strict_types=1);

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Story;
use App\Models\User;

class StoryPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Story $story): bool
    {
        return $story->isPublished()
            || $user !== null && ($user->role === UserRole::Admin || $story->author_id === $user->id);
    }

    public function create(User $user): bool
    {
        return $user->role->canAuthorStories();
    }

    public function update(User $user, Story $story): bool
    {
        return $this->ownsOrIsAdmin($user, $story);
    }

    public function delete(User $user, Story $story): bool
    {
        return $this->ownsOrIsAdmin($user, $story);
    }

    public function publish(User $user, Story $story): bool
    {
        return $this->ownsOrIsAdmin($user, $story);
    }

    public function rate(User $user, Story $story): bool
    {
        return $story->isPublished() && $story->author_id !== $user->id;
    }

    private function ownsOrIsAdmin(User $user, Story $story): bool
    {
        return $user->role === UserRole::Admin || $story->author_id === $user->id;
    }
}
