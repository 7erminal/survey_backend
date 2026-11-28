<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\Social\ToggleFollowAction;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    public function store(Request $request, ToggleFollowAction $action, User $user): RedirectResponse
    {
        $action->handle($request->user(), $user);

        return back()->with('status', 'follow-updated');
    }
}
