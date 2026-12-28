<?php

namespace App\Http\Controllers;

use App\Support\Search;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SearchController extends Controller
{
    /** The most results shown per section. */
    public const LIMIT = 20;

    public function __invoke(Request $request)
    {
        $text = $request->query('q');
        $search = new Search(is_string($text) ? Str::limit(trim($text), 100, '') : '');

        return view('search', [
            'search' => $search,
            'limit' => self::LIMIT,
            'artists' => $search->artists(),
            'albums' => $search->albums(),
            'songs' => $search->songs(),
        ]);
    }
}
