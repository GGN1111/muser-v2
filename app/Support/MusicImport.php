<?php

namespace App\Support;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Genre;
use App\Models\Song;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Adds a song from the music catalogue to Muser, with its artist, album and
 * cover. What is already here is reused and never overwritten.
 */
class MusicImport
{
    private ?Collection $artists = null;

    public function __construct(private MusicCatalogue $catalogue) {}

    /**
     * What Muser has of a found song: the song or null, and whether an import
     * would still add an album or a cover to it.
     */
    public function status(array $found): array
    {
        $song = $this->song($found);
        $album = $song?->album;
        $canHaveAlbum = $found['album'] && $found['year'];

        return [$song, $song && ($album
            ? $found['cover'] && ! $this->hasPicture($album) && $this->sameAlbum($album, $found)
            : $canHaveAlbum)];
    }

    /**
     * @return array{Song, bool} The song, and whether its cover is missing because it could not be fetched
     */
    public function add(array $found): array
    {
        [$song, $album] = DB::transaction(function () use ($found) {
            $song = $this->song($found) ?? new Song([
                'title' => $found['title'],
                'duration' => $found['duration'],
                'artist_id' => $this->artist($found['artist'], create: true)->id,
            ]);

            if (! $song->album_id && $found['album'] && $found['year']) {
                $song->album()->associate($this->album($found));
            }
            $song->save();

            return [$song, $song->album];
        });

        if (! $album || ! $found['cover'] || $this->hasPicture($album) || ! $this->sameAlbum($album, $found)) {
            return [$song, false];
        }

        $cover = $this->catalogue->cover($found);
        if ($cover) {
            $album->saveImage(...$cover);
        }

        return [$song, ! $cover];
    }

    private function song(array $found): ?Song
    {
        $artist = $this->artist($found['artist']);

        return $artist?->songs()->with('album')->get()
            ->first(fn (Song $song) => $this->key($song->title) === $this->key($found['title']));
    }

    private function album(array $found): Album
    {
        $artist = $this->artist($found['album_artist'], create: true);
        $album = $artist->albums()->get()->first(fn (Album $album) => $this->sameAlbum($album, $found));

        if (! $album) {
            $album = $artist->albums()->create(['title' => $found['album'], 'release_year' => $found['year']]);
            $album->genres()->sync(array_map(fn ($name) => Genre::named($name)->id, $found['genres']));
        }

        return $album;
    }

    /**
     * One letter may differ in the same year: "Blonde" is called "Blond" in MusicBrainz.
     */
    private function sameAlbum(Album $album, array $found): bool
    {
        [$mine, $theirs] = [$this->key($album->title), $this->key($found['album'] ?? '')];

        return $mine === $theirs || ($album->release_year == $found['year'] && ! preg_match('/\d/', $mine.$theirs)
            && strlen($mine) > 4 && levenshtein($mine, $theirs) === 1);
    }

    private function artist(string $name, bool $create = false): ?Artist
    {
        $this->artists ??= Artist::all();
        $artist = $this->artists->first(fn (Artist $artist) => $this->key($artist->name) === $this->key($name));

        if (! $artist && $create) {
            $this->artists->push($artist = Artist::create(['name' => $name]));
        }

        return $artist;
    }

    private function hasPicture(Album $album): bool
    {
        return $album->image_path || $album->cover_image_url;
    }

    /**
     * Only the letters and digits, so "Tyler the Creator" is "Tyler, The
     * Creator". Guests in the title do not count.
     */
    private function key(string $name): string
    {
        $name = mb_strtolower(preg_replace('/\s*[(\[](?:feat|ft)\b.*?[)\]]/iu', '', $name));
        $plain = preg_replace('/\p{Mn}/u', '', \Normalizer::normalize($name, \Normalizer::FORM_D) ?: $name);

        return preg_replace('/[^\p{L}\p{N}]/u', '', $plain) ?: Str::squish($name);
    }
}
