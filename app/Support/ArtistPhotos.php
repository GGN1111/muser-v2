<?php

namespace App\Support;

use App\Models\Artist;
use Illuminate\Http\Client\HttpClientException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Gives artists without a picture a free photo from Wikimedia Commons.
 */
class ArtistPhotos
{
    public function __construct(private MusicCatalogue $catalogue) {}

    /**
     * Artists that have no picture and were not looked for in vain lately.
     */
    public function missing(): Collection
    {
        return Artist::whereNull('image_path')->orderBy('name')->get()
            ->reject(fn (Artist $artist) => Cache::has($this->key($artist)))->values();
    }

    /**
     * Find out who the artist is, then add their photo. False if there is none.
     *
     * @throws HttpClientException
     */
    public function find(Artist $artist): bool
    {
        return $this->add($artist, $this->identify($artist));
    }

    /**
     * Add the photo of a known artist. False if there is none.
     *
     * @throws HttpClientException
     */
    public function add(Artist $artist, ?string $wikidata): bool
    {
        if ($artist->image_path) {
            return true;
        }

        $photo = $wikidata ? $this->catalogue->photo($wikidata) : null;
        if (! $photo) {
            Cache::put($this->key($artist), true, now()->addMonth());

            return false;
        }

        [$bytes, $extension, $credit] = $photo;
        $artist->image_credit = $credit;
        $artist->saveImage($bytes, $extension);

        return true;
    }

    /**
     * Many artists share a name, so look for one of this artist's own songs or
     * albums. Without a match, the name only counts if it can mean one artist.
     */
    private function identify(Artist $artist): ?string
    {
        $songs = $artist->songs()->oldest('id')->take(2)->pluck('title');
        $titles = $songs->concat($artist->albums()->oldest('id')->take(2)->pluck('title'));
        $mine = $titles->map(MusicImport::key(...))->all();
        $namesakes = [];

        foreach ($titles->take(3) as $title) {
            foreach ($this->catalogue->search("{$artist->name} {$title}") as $found) {
                if (MusicImport::key($found['artist']) !== MusicImport::key($artist->name) || ! ($found['artist_wikidata'] ?? null)) {
                    continue;
                }
                if (array_intersect([MusicImport::key($found['title']), MusicImport::key($found['album'] ?? '')], $mine)) {
                    return $found['artist_wikidata'];
                }
                $namesakes[$found['artist_wikidata']] = true;
            }
        }

        return count($namesakes) === 1 ? array_key_first($namesakes) : null;
    }

    private function key(Artist $artist): string
    {
        return "music.no-photo.{$artist->id}";
    }
}
