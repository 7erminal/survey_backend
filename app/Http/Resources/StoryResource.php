<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Story */
class StoryResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'summary' => $this->summary,
            'cover_url' => $this->coverUrl,
            'rating' => (string) $this->rating,
            'rating_votes_count' => $this->rating_votes_count,
            'author' => $this->whenLoaded('author', fn (): array => [
                'id' => $this->author->id,
                'name' => $this->author->name,
                'username' => $this->author->username,
            ]),
            'published_at' => $this->published_at?->toJSON(),
            'pages' => StoryPageResource::collection($this->whenLoaded('pages')),
        ];
    }
}
