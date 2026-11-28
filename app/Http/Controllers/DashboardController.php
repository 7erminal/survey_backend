<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Story;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        return view('dashboard', [
            'polls' => Question::query()
                ->visibleInFeedFor($user)
                ->with(['category:id,name,slug', 'asker:id,name,username'])
                ->withCount('options')
                ->latest()
                ->take(6)
                ->get(),
            'stories' => Story::query()
                ->published()
                ->with('author:id,name,username')
                ->withCount('votes')
                ->latest('published_at')
                ->take(6)
                ->get(),
        ]);
    }
}
