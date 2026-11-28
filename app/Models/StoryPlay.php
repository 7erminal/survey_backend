<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['story_id', 'page_id', 'choice_id', 'user_id'])]
class StoryPlay extends Model
{
    public function story(): BelongsTo
    {
        return $this->belongsTo(Story::class);
    }

    public function page(): BelongsTo
    {
        return $this->belongsTo(StoryPage::class, 'page_id');
    }

    public function choice(): BelongsTo
    {
        return $this->belongsTo(StoryChoice::class, 'choice_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
