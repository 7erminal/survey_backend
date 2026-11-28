<?php

namespace App\Models;

use Database\Factories\QuestionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable(['category_id', 'asker_id', 'parent_question_id', 'question', 'is_active'])]
class Question extends Model
{
    /** @use HasFactory<QuestionFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    protected function excerpt(): Attribute
    {
        return Attribute::get(fn (): string => Str::limit($this->question, 140));
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function asker(): BelongsTo
    {
        return $this->belongsTo(User::class, 'asker_id');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_question_id');
    }

    public function replies(): HasMany
    {
        return $this->hasMany(self::class, 'parent_question_id');
    }

    /** @return HasMany<QuestionOption, $this> */
    public function options(): HasMany
    {
        return $this->hasMany(QuestionOption::class)->orderBy('position');
    }

    /** @return HasMany<Vote, $this> */
    public function votes(): HasMany
    {
        return $this->hasMany(Vote::class);
    }

    /** @return HasMany<Comment, $this> */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class)->latest();
    }

    public function views(): HasMany
    {
        return $this->hasMany(QuestionView::class);
    }

    public function dismissals(): HasMany
    {
        return $this->hasMany(QuestionDismissal::class);
    }

    #[Scope]
    protected function active(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Feed rule: active, top-level polls the viewer has not voted on, dismissed, or authored.
     */
    #[Scope]
    protected function visibleInFeedFor(Builder $query, User $user): Builder
    {
        return $query->active()
            ->whereNull('parent_question_id')
            ->where('asker_id', '!=', $user->id)
            ->whereDoesntHave('votes', fn (Builder $query): Builder => $query->where('user_id', $user->id))
            ->whereDoesntHave('dismissals', fn (Builder $query): Builder => $query->where('user_id', $user->id));
    }

    public function hasVoteFrom(User $user): bool
    {
        return $this->votes()->where('user_id', $user->id)->exists();
    }

    /**
     * @return array{total: int, results: Collection<int, QuestionOption>}
     */
    public function results(): array
    {
        $results = $this->options()->withCount('votes')->get();
        $total = $results->sum('votes_count');

        return ['total' => $total, 'results' => $results];
    }
}
