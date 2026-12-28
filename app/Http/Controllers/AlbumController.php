<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Album;
use App\Models\Artist;
use App\Models\Song;
use App\Support\Recommendations;

class AlbumController extends Controller
{
    /**
     * Home page, with the most rated songs and albums first.
     */
    public function home(Request $request)
    {
        $albums = Album::withCount('reviews')
            ->withAvg('reviews', 'rating')
            ->orderByDesc('reviews_count')
            ->orderByDesc('reviews_avg_rating')
            ->latest()
            ->take(6)
            ->get();

        $songs = Song::with('album')
            ->withCount('ratings')
            ->withAvg('ratings', 'rating')
            ->orderByDesc('ratings_count')
            ->orderByDesc('ratings_avg_rating')
            ->latest()
            ->take(6)
            ->get();

        return view('home', [
            'albums' => $albums,
            'songs' => $songs,
            'recommended' => $request->user() ? (new Recommendations($request->user()))->songs() : null,
        ]);
    }

    public function index()
    {
        // Fetch all albums from the database, with their average rating
        $albums = Album::withAvg('reviews', 'rating')->get();
        
        // Pass the albums to the view
        return view('albums', ['albums' => $albums]);
    }
    public function adminIndex()
    {
    // Fetch the albums for the admin table
    $albums = Album::all();
    
    // Return the new admin view
    return view('admin-albums', ['albums' => $albums]);
    }
    public function create()
    {
        // This just shows the blank HTML form
        return view('create-album');
    }

    public function store(Request $request)
    {
        // This validates the data and saves it to the database
        $validated = $this->validated($request);

        $album = Album::create($validated);
        $album->saveImageFrom($request);
        $album->genres()->sync($validated['genres'] ?? []);

        // Send the user back to the albums grid after saving
        return redirect('/admin/albums');
    }
    public function destroy(Album $album)
    {
    // Delete the album from the database
    $album->delete();

    // Send the user back to the updated grid
    return redirect('/admin/albums');
    }
    public function edit(Album $album)
    {
        // Show the edit form with the album data
        return view('edit-album', ['album' => $album]);
    }

    public function update(Request $request, Album $album)
    {
        // Validate the incoming data
        $validated = $this->validated($request);

        // Update the album in the database
        $album->update($validated);
        $album->saveImageFrom($request);
        $album->genres()->sync($validated['genres'] ?? []);

        // Send the user back to the admin grid
        return redirect('/admin/albums');
    }
    public function show(Album $album)
    {
        $album->load(['songs', 'genres', 'reviews' => fn ($query) => $query->latest('updated_at'), 'reviews.user']);
        return view('show-album', [
            'album' => $album,
            'myLists' => auth()->user()?->albumLists()->orderBy('title')->get() ?? collect(),
        ]);
    }

    private function validated(Request $request): array
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'artist' => 'required|string|max:255',
            'release_year' => 'required|integer|between:1900,'.(date('Y') + 1),
            'cover_image_url' => 'nullable|url:http,https|max:255',
            'genres' => 'nullable|array',
            'genres.*' => 'integer|exists:genres,id',
            ...Album::IMAGE_RULES,
        ]);

        // The form takes a name. Use that artist, or create it if it is new.
        return ['artist_id' => Artist::named($validated['artist'])->id] + $validated;
    }
}
