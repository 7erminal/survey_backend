<?php

namespace App\Models;

use Database\Factories\StoryLinkFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['choice_id', 'from_page_id', 'to_page_id'])]
class StoryLink extends Model
{
    /** @use HasFactory<StoryLinkFactory> */
    use HasFactory;

    public function choice(): BelongsTo
    {
        return $this->belongsTo(StoryChoice::class, 'choice_id');
    }

    public function fromPage(): BelongsTo
    {
        return $this->belongsTo(StoryPage::class, 'from_page_id');
    }

    public function toPage(): BelongsTo
    {
        return $this->belongsTo(StoryPage::class, 'to_page_id');
    }
}
