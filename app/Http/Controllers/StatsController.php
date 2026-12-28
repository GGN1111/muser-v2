<?php

namespace App\Http\Controllers;

use App\Support\ListeningStats;
use Illuminate\Http\Request;

class StatsController extends Controller
{
    /**
     * The signed-in user's own stats. Nobody else can see them.
     */
    public function __invoke(Request $request)
    {
        $year = $request->query('year');

        return view('stats', ['stats' => new ListeningStats($request->user(), is_string($year) ? $year : null)]);
    }
}
