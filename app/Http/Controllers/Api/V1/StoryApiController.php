<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\StoryResource;
use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class StoryApiController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $stories = Story::query()
            ->published()
            ->with('author:id,name,username')
            ->latest('published_at')
            ->paginate(20);

        return StoryResource::collection($stories);
    }

    public function show(Story $story): StoryResource
    {
        abort_unless($story->isPublished(), 404);

        return new StoryResource($story->load([
            'author:id,name,username',
            'pages.choices.link.toPage',
        ]));
    }
}
