<?php

namespace App\Models;

use Database\Factories\StoryChoiceFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['page_id', 'label', 'position'])]
class StoryChoice extends Model
{
    /** @use HasFactory<StoryChoiceFactory> */
    use HasFactory;

    public function page(): BelongsTo
    {
        return $this->belongsTo(StoryPage::class, 'page_id');
    }

    public function link(): HasOne
    {
        return $this->hasOne(StoryLink::class, 'choice_id');
    }

    public function nextPage(): ?StoryPage
    {
        return $this->link?->toPage;
    }
}
