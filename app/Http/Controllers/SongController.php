<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Song;
use Illuminate\Http\Request;

class SongController extends Controller
{
    /**
     * Public listing of all songs.
     */
    public function index(Request $request)
    {
        $top = $request->query('sort') === 'top';

        $songs = Song::with('album')->withAvg('ratings', 'rating')
            ->withCount('ratings')
            ->when($top, fn ($query) => $query->has('ratings')
                ->orderByDesc('ratings_avg_rating')
                ->orderByDesc('ratings_count'))
            ->latest()
            ->get();

        return view('songs', ['songs' => $songs, 'top' => $top]);
    }

    /**
     * One song with its ratings.
     */
    public function show(Song $song)
    {
        $song->load(['album', 'ratings' => fn ($query) => $query->latest('updated_at'), 'ratings.user']);

        return view('show-song', ['song' => $song]);
    }

    /**
     * Admin listing of all songs.
     */
    public function adminIndex()
    {
        $songs = Song::latest()->get();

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

        return redirect('/admin/songs');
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
