<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SearchController extends Controller
{
    /**
     * @throws ValidationException
     */
    public function index(Request $request): View
    {
        $term = $request->validate(['q' => ['nullable', 'string', 'max:100']])['q'] ?? '';

        $polls = [];
        $stories = [];

        if ($term !== '') {
            $polls = Question::query()
                ->active()
                ->where('question', 'like', "%{$term}%")
                ->with('category:id,name')
                ->latest()
                ->take(20)
                ->get(['id', 'question', 'category_id', 'created_at']);

            $stories = Story::query()
                ->published()
                ->where(fn ($query) => $query
                    ->where('title', 'like', "%{$term}%")
                    ->orWhere('summary', 'like', "%{$term}%"))
                ->with('author:id,name,username')
                ->latest('published_at')
                ->take(20)
                ->get(['id', 'author_id', 'title', 'slug', 'summary', 'published_at']);
        }

        return view('search.index', [
            'term' => $term,
            'polls' => $polls,
            'stories' => $stories,
        ]);
    }
}
