<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class UserController extends Controller
{
    public function show(Request $request, User $user): View
    {
        $viewer = $request->user();

        $user->loadCount([
            'questions',
            'stories',
            'followers',
            'following',
        ]);

        return view('users.show', [
            'user' => $user,
            'isFollowing' => $viewer->isFollowing($user),
        ]);
    }
}
