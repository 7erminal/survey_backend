<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Story */
class LegacyStoryResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'storyid' => $this->id,
            'title' => $this->title,
            'summary' => $this->summary,
            'storyCoverPic' => $this->coverUrl,
            'rating' => (string) $this->rating,
            'totalratevotes' => $this->rating_votes_count,
            'username' => $this->whenLoaded('author', fn (): string => $this->author->username),
            'datecreated' => $this->created_at?->format('Y-m-d H:i:s'),
        ];
    }
}
