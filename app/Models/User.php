<?php

namespace App\Models;

use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'name',
    'username',
    'email',
    'password',
    'role',
    'first_name',
    'last_name',
    'phone',
    'gender',
    'date_of_birth',
    'avatar_path',
    'bio',
    'last_login_at',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'date_of_birth' => 'date',
            'last_login_at' => 'datetime',
            'role' => UserRole::class,
        ];
    }

    protected function avatarUrl(): Attribute
    {
        return Attribute::get(fn (): string => $this->avatar_path
            ? Storage::url($this->avatar_path)
            : asset('images/default-avatar.svg'));
    }

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class, 'asker_id');
    }

    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function stories(): HasMany
    {
        return $this->hasMany(Story::class, 'author_id');
    }

    public function storyVotes(): HasMany
    {
        return $this->hasMany(StoryVote::class);
    }

    public function following(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'follows', 'follower_id', 'following_id')->withTimestamps();
    }

    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'follows', 'following_id', 'follower_id')->withTimestamps();
    }

    /** @return BelongsToMany<Question, $this> */
    public function dismissedQuestions(): BelongsToMany
    {
        return $this->belongsToMany(Question::class, 'question_dismissals')->withTimestamps();
    }

    /** @return BelongsToMany<Question, $this> */
    public function viewedQuestions(): BelongsToMany
    {
        return $this->belongsToMany(Question::class, 'question_views')->withTimestamps();
    }

    public function isFollowing(self $user): bool
    {
        return $this->following()->whereKey($user->getKey())->exists();
    }

    public function canAuthorStories(): bool
    {
        return $this->role->canAuthorStories();
    }
}
