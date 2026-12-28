<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Review;
use App\Models\Song;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * The signed-in user's own page.
     */
    public function index(Request $request)
    {
        return view('dashboard', [
            'reviews' => $request->user()->reviews()->with('album')->latest('updated_at')->get(),
            'lists' => $request->user()->albumLists()->withCount('albums')->latest('id')->get(),
        ]);
    }

    /**
     * Admin overview.
     */
    public function admin()
    {
        return view('admin-dashboard', [
            'stats' => [
                'Albums' => Album::count(),
                'Songs' => Song::count(),
                'Reviews' => Review::count(),
                'Users' => User::count(),
            ],
        ]);
    }
}
