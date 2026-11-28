<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\LegacyStoryResource;
use App\Models\Story;
use App\Models\StoryPage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LegacyStoryApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $this->authorizeLegacyKey($request);

        $stories = Story::query()
            ->published()
            ->with('author:id,username')
            ->latest('created_at')
            ->get();

        return response()->json([
            'status' => 'successful',
            'stories' => LegacyStoryResource::collection($stories)->resolve(),
        ]);
    }

    public function page(Request $request, Story $story, StoryPage $page): JsonResponse
    {
        $this->authorizeLegacyKey($request);
        abort_unless($story->isPublished() && $page->story_id === $story->id, 404);

        $page->load('choices.link.toPage');

        $options = $page->choices
            ->map(fn ($choice): array => [
                $choice->id,
                $choice->label,
                $choice->link?->toPage?->id,
            ])
            ->all();

        return response()->json([
            'story' => [
                'content' => $page->body,
                'page_id' => $page->id,
            ],
            'options' => $options,
            'optionLength' => count($options),
        ]);
    }

    private function authorizeLegacyKey(Request $request): void
    {
        $expected = config('legacy.api_key');

        if (! is_string($expected) || $expected === '') {
            return;
        }

        $provided = $request->header('X-API-Key') ?? $request->query('key');

        abort_unless(
            is_string($provided) && hash_equals($expected, $provided),
            401,
            'Invalid legacy API key.',
        );
    }
}
