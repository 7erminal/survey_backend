<?php

declare(strict_types=1);

namespace App\Http\Resources;

use App\Models\StoryPage;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin StoryPage */
class StoryPageResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'page_number' => $this->page_number,
            'body' => $this->body,
            'is_start' => $this->is_start,
            'is_ending' => $this->whenLoaded(
                'choices',
                fn (): bool => $this->choices->every(fn ($choice): bool => $choice->link === null),
                fn (): bool => $this->isEnding(),
            ),
            'choices' => $this->whenLoaded('choices', fn (): array => $this->choices->map(fn ($choice): array => [
                'id' => $choice->id,
                'label' => $choice->label,
                'position' => $choice->position,
                'next_page_number' => $choice->link?->toPage?->page_number,
            ])->all()),
        ];
    }
}
