<?php

namespace App\Http\Controllers;

use App\Support\MusicCatalogue;
use App\Support\MusicImport;
use Illuminate\Http\Client\HttpClientException;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/**
 * Admins find real songs online and add them, or their whole album, with covers.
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

        // Without the track lists, songs can still be added one by one.
        try {
            $albums = $catalogue->albums(array_column($found, 'album_id'));
        } catch (HttpClientException $problem) {
            report($problem);
            $albums = [];
        }
        $found = array_map($catalogue->withAlbumYear(...), $found);

        return view('admin-music', [
            'text' => $text,
            'offline' => $offline,
            'results' => array_map(fn ($song) => [$song, ...$import->status($song), $albums[$song['album_id']] ?? null], $found),
            'missing' => array_map($import->missing(...), $albums),
        ]);
    }

    public function store(Request $request, MusicCatalogue $catalogue, MusicImport $import)
    {
        return $this->add($request, $catalogue->find(...), function (array $found) use ($import) {
            [$song, $coverMissing] = $import->add($found);

            return ["/songs/{$song->id}", "{$song->title} is on Muser", $coverMissing];
        });
    }

    public function storeAlbum(Request $request, MusicCatalogue $catalogue, MusicImport $import)
    {
        return $this->add($request, fn ($id) => $catalogue->albums([$id])[$id] ?? null, function (array $found) use ($import) {
            [$album, $gained, $coverMissing] = $import->addAlbum($found);

            return ["/albums/{$album->id}", "{$album->title} is on Muser with {$gained} new ".Str::plural('song', $gained), $coverMissing];
        });
    }

    /**
     * Look something up by the id in the request, add it, and go back to the search.
     */
    private function add(Request $request, callable $find, callable $import)
    {
        $validated = $request->validate(['id' => 'required|uuid', 'q' => 'nullable|string|max:100']);
        $back = redirect('/admin/music?'.http_build_query(['q' => $validated['q'] ?? '']));

        try {
            $found = $find(strtolower($validated['id']));
        } catch (HttpClientException $problem) {
            report($problem);

            return $back->withErrors('The music database did not answer. Try again in a moment.');
        }

        if (! $found) {
            return $back->withErrors('This is no longer in the music database.');
        }

        [$url, $message, $coverMissing] = $import($found);

        return $back->with('added', $url)->with('status', $message.($coverMissing
            ? ', but the cover could not be downloaded. Try again with the Add cover button.'
            : '.'));
    }
}
