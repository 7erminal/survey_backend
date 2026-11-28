<?php

namespace App\Models;

use Database\Factories\StoryPageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['story_id', 'page_number', 'body', 'is_start'])]
class StoryPage extends Model
{
    /** @use HasFactory<StoryPageFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return ['is_start' => 'boolean'];
    }

    public function story(): BelongsTo
    {
        return $this->belongsTo(Story::class);
    }

    /** @return HasMany<StoryChoice, $this> */
    public function choices(): HasMany
    {
        return $this->hasMany(StoryChoice::class, 'page_id')->orderBy('position');
    }

    public function isEnding(): bool
    {
        return ! $this->choices()->whereHas('link')->exists();
    }
}
