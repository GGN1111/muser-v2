<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Genre;
use App\Models\Song;
use Illuminate\Http\Request;

class SongController extends Controller
{
    /**
     * Public listing of all songs. Genre and decade come from a song's album.
     */
    public function index(Request $request)
    {
        $top = $request->query('sort') === 'top';
        $filters = array_filter(array_map(
            fn ($value) => is_string($value) && preg_match('/\A\d{1,9}\z/', $value) ? (int) $value : null,
            $request->only(['genre', 'artist', 'decade']),
        ));

        $songs = Song::with('album')->withAvg('ratings', 'rating')
            ->withCount('ratings')
            ->when($filters['artist'] ?? null, fn ($query, $artist) => $query->where('artist_id', $artist))
            ->when($filters['genre'] ?? null, fn ($query, $genre) => $query
                ->whereHas('album.genres', fn ($genres) => $genres->whereKey($genre)))
            ->when($filters['decade'] ?? null, fn ($query, $decade) => $query
                ->whereHas('album', fn ($albums) => $albums->whereBetween('release_year', [$decade, $decade + 9])))
            ->when($top, fn ($query) => $query->has('ratings')
                ->orderByDesc('ratings_avg_rating')
                ->orderByDesc('ratings_count'))
            ->latest()
            ->orderBy('id'); // Songs of one album are added together, in track order

        return view('songs', [
            'songs' => $this->pages($songs, 25),
            'top' => $top,
            'filters' => $filters,
            // Only choices that have songs
            'choices' => [
                'genre' => ['Genre', Genre::whereHas('albums.songs')->orderBy('name')->pluck('name', 'id')],
                'artist' => ['Artist', Artist::has('songs')->orderBy('name')->pluck('name', 'id')],
                'decade' => ['Decade', Album::has('songs')->pluck('release_year')
                    ->map(fn ($year) => intdiv($year, 10) * 10)->unique()->sortDesc()
                    ->mapWithKeys(fn ($decade) => [$decade => "{$decade}s"])],
            ],
        ]);
    }

    /**
     * One song with its ratings.
     */
    public function show(Song $song)
    {
        $song->load(['album', 'ratings' => fn ($query) => $query->latest('updated_at'), 'ratings.user']);

        return view('show-song', [
            'song' => $song,
            'myLists' => auth()->user()?->songLists()->orderBy('title')->get() ?? collect(),
        ]);
    }

    /**
     * Admin listing of all songs.
     */
    public function adminIndex()
    {
        $songs = $this->pages(Song::latest()->orderBy('id'), 50);

        return view('admin-songs', ['songs' => $songs]);
    }

    /**
     * Show the form to create a new song.
     */
    public function create()
    {
        $albums = Album::all();

        return view('create-song', ['albums' => $albums]);
    }

    /**
     * Store a newly created song.
     */
    public function store(Request $request)
    {
        $validated = $this->validated($request);

        Song::create($validated);

        return redirect('/admin/songs');
    }

    /**
     * Show the form to edit an existing song.
     */
    public function edit(Song $song)
    {
        $albums = Album::all();

        return view('edit-song', ['song' => $song, 'albums' => $albums]);
    }

    /**
     * Update an existing song.
     */
    public function update(Request $request, Song $song)
    {
        $validated = $this->validated($request);

        $song->update($validated);

        return redirect('/admin/songs');
    }

    /**
     * Delete a song.
     */
    public function destroy(Song $song)
    {
        $song->delete();

        return $this->toList('/admin/songs');
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'duration' => ['required', 'regex:/^\d{1,3}(:[0-5]\d){1,2}$/'], // 3:45 or 1:02:30
            'album_id' => 'nullable|exists:albums,id',
        ]);

        // The form takes a name. Use that artist, or create it if it is new.
        return ['artist_id' => Artist::named($validated['artist'])->id] + $validated;
    }
}
