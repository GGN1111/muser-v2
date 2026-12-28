<?php

namespace App\Http\Controllers;

use App\Support\MusicCatalogue;
use App\Support\MusicImport;
use Illuminate\Http\Client\HttpClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Admins find real songs online and add them with their covers.
 */
class MusicController extends Controller
{
    public function index(Request $request, MusicCatalogue $catalogue, MusicImport $import)
    {
        $text = $request->query('q');
        $text = is_string($text) ? Str::limit(trim($text), 100, '') : '';
        $offline = false;

        try {
            $found = $catalogue->search($text);
        } catch (HttpClientException $problem) {
            report($problem);
            [$found, $offline] = [[], true];
        }

        return view('admin-music', [
            'text' => $text,
            'offline' => $offline,
            'results' => array_map(fn ($song) => [$song, ...$import->status($song)], $found),
        ]);
    }

    public function store(Request $request, MusicCatalogue $catalogue, MusicImport $import)
    {
        $validated = $request->validate(['id' => 'required|uuid', 'q' => 'nullable|string|max:100']);
        $back = redirect('/admin/music?'.http_build_query(['q' => $validated['q'] ?? '']));

        try {
            $found = $catalogue->find(strtolower($validated['id']));
        } catch (HttpClientException $problem) {
            report($problem);

            return $back->withErrors('The music database did not answer. Try again in a moment.');
        }

        if (! $found) {
            return $back->withErrors('This song is no longer in the music database.');
        }

        [$song, $coverMissing] = $import->add($found);

        return $back->with('added', $song->id)->with('status', $coverMissing
            ? "{$song->title} is on Muser, but its cover could not be downloaded. Try again with the button next to it."
            : "{$song->title} is on Muser.");
    }
}
