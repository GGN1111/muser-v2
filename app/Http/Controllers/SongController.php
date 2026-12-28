<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Song;
use Illuminate\Http\Request;

class SongController extends Controller
{
    /**
     * Public listing of all songs.
     */
    public function index()
    {
        $songs = Song::latest()->get();

        return view('songs', ['songs' => $songs]);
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
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'duration' => ['required', 'regex:/^\d{1,3}(:[0-5]\d){1,2}$/'], // 3:45 or 1:02:30
            'album_id' => 'nullable|exists:albums,id',
        ]);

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
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'duration' => ['required', 'regex:/^\d{1,3}(:[0-5]\d){1,2}$/'], // 3:45 or 1:02:30
            'album_id' => 'nullable|exists:albums,id',
        ]);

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
}
