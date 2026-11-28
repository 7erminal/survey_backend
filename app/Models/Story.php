<?php

namespace App\Models;

use App\Enums\StoryStatus;
use Database\Factories\StoryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable(['author_id', 'title', 'slug', 'summary', 'cover_path', 'status', 'published_at', 'rating', 'rating_votes_count'])]
class Story extends Model
{
    /** @use HasFactory<StoryFactory> */
    use HasFactory;

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected function casts(): array
    {
        return [
            'status' => StoryStatus::class,
            'published_at' => 'datetime',
            'rating' => 'decimal:2',
        ];
    }

    protected function coverUrl(): Attribute
    {
        return Attribute::get(function (): string {
            if (! $this->cover_path) {
                return asset('images/default-story-cover.svg');
            }

            if (Str::startsWith($this->cover_path, ['http://', 'https://', '/'])) {
                return $this->cover_path;
            }

            if (Str::startsWith($this->cover_path, ['pics/', 'images/'])) {
                return asset($this->cover_path);
            }

            return Storage::url($this->cover_path);
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /** @return HasMany<StoryPage, $this> */
    public function pages(): HasMany
    {
        return $this->hasMany(StoryPage::class)->orderBy('page_number');
    }

    /** @return HasMany<StoryVote, $this> */
    public function votes(): HasMany
    {
        return $this->hasMany(StoryVote::class);
    }

    public function plays(): HasMany
    {
        return $this->hasMany(StoryPlay::class);
    }

    public function coverImages(): HasMany
    {
        return $this->hasMany(StoryCoverImage::class)->latest();
    }

    #[Scope]
    protected function published(Builder $query): Builder
    {
        return $query->where('status', StoryStatus::Published)
            ->where(fn (Builder $inner): Builder => $inner->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }

    public function startPage(): ?StoryPage
    {
        return $this->pages()->where('is_start', true)->first()
            ?? $this->pages()->where('page_number', 1)->first();
    }

    public function isPublished(): bool
    {
        return $this->status === StoryStatus::Published;
    }
}
