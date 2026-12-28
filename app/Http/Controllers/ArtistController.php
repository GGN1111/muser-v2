<?php

namespace App\Http\Controllers;

use App\Models\Artist;

class ArtistController extends NamedItemController
{
    protected string $model = Artist::class;

    protected string $noun = 'artist';

    protected array $counts = ['albums', 'songs'];

    protected bool $hasImage = true;

    public function index()
    {
        return view('artists', [
            'trending' => Artist::trending(),
            'artists' => Artist::withCount(['albums', 'songs'])->orderBy('name')->get(),
        ]);
    }

    public function show(Artist $artist)
    {
        return view('show-artist', [
            'artist' => $artist,
            'albums' => $artist->albums()->withAvg('reviews', 'rating')->orderByDesc('release_year')->get(),
            'songs' => $artist->songs()->with('album')->withAvg('ratings', 'rating')->orderBy('title')->get(),
        ]);
    }

    /**
     * Every album and song needs an artist, so one that is in use stays.
     */
    public function destroy(int $id)
    {
        $artist = Artist::withCount(['albums', 'songs'])->findOrFail($id);

        if ($artist->albums_count || $artist->songs_count) {
            return redirect('/admin/artists')
                ->withErrors("{$artist->name} still has albums or songs. Delete those or give them another artist first.");
        }

        return parent::destroy($id);
    }
}
