<?php

use App\Http\Controllers\Api\V1\LegacyStoryApiController;
use App\Http\Controllers\Api\V1\StoryApiController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:60,1')->prefix('v1')->group(function (): void {
    Route::get('/stories', [StoryApiController::class, 'index'])->name('api.v1.stories.index');
    Route::get('/stories/{story}', [StoryApiController::class, 'show'])->name('api.v1.stories.show');

    Route::prefix('legacy')->group(function (): void {
        Route::get('/stories', [LegacyStoryApiController::class, 'index'])->name('api.v1.legacy.stories.index');
        Route::get('/stories/{story}/pages/{page}', [LegacyStoryApiController::class, 'page'])
            ->scopeBindings()
            ->name('api.v1.legacy.stories.pages.show');
    });
});
