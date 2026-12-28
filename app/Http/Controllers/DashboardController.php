<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Song;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * The signed-in user's own page.
     */
    public function index()
    {
        return view('dashboard');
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
                'Users' => User::count(),
            ],
        ]);
    }
}
