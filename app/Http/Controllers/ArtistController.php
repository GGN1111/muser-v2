<?php

namespace App\Http\Controllers;

use App\Models\Artist;
use App\Support\ArtistPhotos;
use Illuminate\Http\Client\HttpClientException;
use Illuminate\Support\Str;

class ArtistController extends NamedItemController
{
    protected string $model = Artist::class;

    protected string $noun = 'artist';

    protected array $counts = ['albums', 'songs'];

    protected bool $hasImage = true;

    public function index()
    {
        $artists = $this->pages(Artist::withCount(['albums', 'songs'])->orderBy('name')->orderBy('id'), 24);

        return view('artists', [
            'trending' => $artists->onFirstPage() ? Artist::trending() : collect(),
            'artists' => $artists,
        ]);
    }

    public function adminIndex()
    {
        return parent::adminIndex()->with('missingPictures', app(ArtistPhotos::class)->missing()->count());
    }

    /**
     * Look for free photos of the artists that have no picture. It takes some
     * seconds for each, so stop after a while and let the admin go on.
     */
    public function findPictures(ArtistPhotos $photos)
    {
        $stop = now()->addSeconds(20);
        $missing = $photos->missing();
        [$added, $none, $problem] = [0, [], null];

        while ($missing->isNotEmpty() && now()->lt($stop) && ! $problem) {
            $artist = $missing->first();
            try {
                $photos->find($artist) ? $added++ : $none[] = $artist->name;
                $missing->shift();
            } catch (HttpClientException $problem) {
                report($problem);
            }
        }

        $status = "{$added} ".Str::plural('picture', $added).' added.'
            .($none ? ' No free photo was found for '.collect($none)->join(', ', ' and ').'.' : '')
            .($missing->isNotEmpty() && ! $problem ? " {$missing->count()} more to look up. Press the button again to go on." : '');
        $back = redirect('/admin/artists')->with('status', $status);

        return $problem ? $back->withErrors('The photo service did not answer. Try again in a moment.') : $back;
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
            return $this->toList('/admin/artists')
                ->withErrors("{$artist->name} still has albums or songs. Delete those or give them another artist first.");
        }

        return parent::destroy($id);
    }
}
