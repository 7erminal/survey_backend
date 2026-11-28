<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DismissController;
use App\Http\Controllers\FollowController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PollController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\StoryController;
use App\Http\Controllers\StoryGraphController;
use App\Http\Controllers\StoryRatingController;
use App\Http\Controllers\StoryReaderController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VoteController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');

Route::middleware(['auth', 'verified'])->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/search', [SearchController::class, 'index'])->name('search.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::post('/users/{user}/follow', [FollowController::class, 'store'])->name('follows.store');

    Route::post('/polls/{question}/vote', [VoteController::class, 'store'])->name('polls.vote');
    Route::post('/polls/{question}/dismiss', [DismissController::class, 'store'])->name('polls.dismiss');
    Route::post('/polls/{question}/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::patch('/comments/{comment}', [CommentController::class, 'update'])->name('comments.update');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    Route::resource('polls', PollController::class)->parameters(['polls' => 'question']);

    Route::post('/stories/{story}/publish', [StoryController::class, 'publish'])->name('stories.publish');
    Route::post('/stories/{story}/rating', [StoryRatingController::class, 'store'])->name('stories.rating.store');
    Route::put('/stories/{story}/graph', [StoryGraphController::class, 'update'])->name('stories.graph.update');
    Route::get('/stories/{story}/play', [StoryReaderController::class, 'start'])->name('stories.play.start');
    Route::get('/stories/{story}/play/{page}', [StoryReaderController::class, 'show'])
        ->scopeBindings()
        ->name('stories.play');
    Route::post('/stories/{story}/play/{page}/advance', [StoryReaderController::class, 'advance'])
        ->scopeBindings()
        ->name('stories.play.advance');

    Route::resource('stories', StoryController::class);
});

Route::middleware('auth')->group(function (): void {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
