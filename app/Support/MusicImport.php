<?php

namespace App\Support;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Genre;
use App\Models\Song;
use Illuminate\Http\Client\HttpClientException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Adds songs and albums from the music catalogue to Muser, with their artists
 * and covers. What is already here is reused and never overwritten.
 */
class MusicImport
{
    /** Artists by the key of their name. */
    private ?Collection $artists = null;

    /** @var array<int, Collection> Each artist's songs by the key of their title */
    private array $songs = [];

    public function __construct(private MusicCatalogue $catalogue, private ArtistPhotos $photos) {}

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
            $song = $this->song($found) ?? $this->newSong($found);

            if (! $song->album_id && $found['album'] && $found['year']) {
                $song->album()->associate($this->album($found));
            }
            $song->save();

            return [$song, $song->album];
        });
        $this->addPhoto($song->artist, $found['artist_wikidata'] ?? null);

        return [$song, $album && $this->sameAlbum($album, $found) && ! $this->addCover($album, $found)];
    }

    /**
     * How many songs of a found album are not in an album on Muser yet.
     */
    public function missing(array $found): int
    {
        return count(array_filter($found['songs'], fn ($track) => ! $this->song($track)?->album_id));
    }

    /**
     * Add an album with all its songs. Songs that are in another album stay there.
     *
     * @return array{Album, int, bool} The album, how many songs it gained, and whether its cover is missing because it could not be fetched
     */
    public function addAlbum(array $found): array
    {
        [$album, $gained] = DB::transaction(function () use ($found) {
            $album = $this->album($found);
            $gained = 0;

            foreach ($found['songs'] as $track) {
                $song = $this->song($track) ?? $this->newSong($track);
                if (! $song->album_id) {
                    $song->album()->associate($album);
                    $gained++;
                }
                if ($song->album_id === $album->id) {
                    $song->track_number ??= $track['track_number'];
                    $song->save();
                }
            }

            return [$album, $gained];
        });
        $this->addPhoto($album->artist, $found['artist_wikidata'] ?? null);

        return [$album, $gained, ! $this->addCover($album, $found)];
    }

    /**
     * Give an album its cover. False if there is one but it could not be fetched.
     */
    private function addCover(Album $album, array $found): bool
    {
        if (! $found['cover'] || $this->hasPicture($album)) {
            return true;
        }

        $cover = $this->catalogue->cover($found);
        if ($cover) {
            $album->saveImage(...$cover);
        }

        return (bool) $cover;
    }

    /**
     * Give an artist a photo. An import does not fail without one: admins can look for it later.
     */
    private function addPhoto(Artist $artist, ?string $wikidata): void
    {
        try {
            if ($wikidata) {
                $this->photos->add($artist, $wikidata);
            }
        } catch (HttpClientException $problem) {
            report($problem);
        }
    }

    private function song(array $found): ?Song
    {
        $artist = $this->artist($found['artist']);

        return $artist ? $this->songsOf($artist)->get(self::key($found['title'])) : null;
    }

    private function newSong(array $found): Song
    {
        $artist = $this->artist($found['artist'], create: true);
        $song = new Song(['title' => $found['title'], 'duration' => $found['duration'], 'artist_id' => $artist->id]);
        $this->songsOf($artist)->put(self::key($found['title']), $song);

        return $song;
    }

    private function songsOf(Artist $artist): Collection
    {
        // Backwards, so that the oldest of two songs with one name wins.
        return $this->songs[$artist->id] ??= $artist->songs()->with('album')->orderByDesc('id')->get()->toBase()
            ->keyBy(fn (Song $song) => self::key($song->title));
    }

    private function album(array $found): Album
    {
        $artist = $this->artist($found['album_artist'], create: true);
        $album = $artist->albums()->get()->first(fn (Album $album) => $this->sameAlbum($album, $found));

        if (! $album) {
            $album = $artist->albums()->create(['title' => $found['album'], 'release_year' => $found['year']]);
        }
        if ($album->genres()->doesntExist()) {
            $album->genres()->sync(array_map(fn ($name) => Genre::named($name)->id, $found['genres']));
        }

        return $album;
    }

    /**
     * One letter may differ in the same year: "Blonde" is called "Blond" in MusicBrainz.
     */
    private function sameAlbum(Album $album, array $found): bool
    {
        [$mine, $theirs] = [self::key($album->title), self::key($found['album'] ?? '')];

        return $mine === $theirs || ($album->release_year == $found['year'] && ! preg_match('/\d/', $mine.$theirs)
            && strlen($mine) > 4 && levenshtein($mine, $theirs) === 1);
    }

    private function artist(string $name, bool $create = false): ?Artist
    {
        $this->artists ??= Artist::orderByDesc('id')->get()->toBase()->keyBy(fn (Artist $artist) => self::key($artist->name));
        $artist = $this->artists->get(self::key($name));

        if (! $artist && $create) {
            $this->artists->put(self::key($name), $artist = Artist::create(['name' => $name]));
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
    public static function key(string $name): string
    {
        $name = mb_strtolower(preg_replace('/\s*[(\[](?:feat|ft)\b.*?[)\]]/iu', '', $name));
        $plain = preg_replace('/\p{Mn}/u', '', \Normalizer::normalize($name, \Normalizer::FORM_D) ?: $name);

        return preg_replace('/[^\p{L}\p{N}]/u', '', $plain) ?: Str::squish($name);
    }
}
