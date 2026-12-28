<?php

namespace App\Http\Controllers;

use App\Models\User;

class PublicProfileController extends Controller
{
    /**
     * What anyone can see about a user. Never their email.
     */
    public function __invoke(string $username)
    {
        $user = User::where('username', User::cleanUsername($username))->firstOrFail();

        return view('show-user', [
            'user' => $user,
            'favorites' => $user->favoriteSongs()->with('album')->get(),
            'reviews' => $user->reviews()->with('album')->latest('updated_at')->take(10)->get(),
            'songRatings' => $user->songRatings()->with('song')->latest('updated_at')->take(10)->get(),
            'lists' => $user->albumLists()->withCount('albums')->latest('id')->take(10)->get(),
            'totals' => [
                'Album reviews' => $user->reviews()->count(),
                'Song ratings' => $user->songRatings()->count(),
                'Lists' => $user->albumLists()->count(),
            ],
        ]);
    }
}
