<?php

namespace App\Http\Controllers;

use App\Models\Genre;

class GenreController extends NamedItemController
{
    protected string $model = Genre::class;

    protected string $noun = 'genre';

    protected array $counts = ['albums'];

    public function index()
    {
        return view('genres', ['genres' => Genre::withCount('albums')->orderBy('name')->get()]);
    }

    public function show(Genre $genre)
    {
        return view('show-genre', [
            'genre' => $genre,
            'albums' => $genre->albums()->withAvg('reviews', 'rating')->orderBy('title')->get(),
        ]);
    }
}
