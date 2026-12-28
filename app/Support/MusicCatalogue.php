<?php

namespace App\Support;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

/**
 * Looks up real songs in MusicBrainz, the open music encyclopedia. It asks
 * ListenBrainz, its sister site, which answers more reliably. Covers come
 * from the Cover Art Archive, artist photos from Wikimedia. None of them needs an account or a key.
 */
class MusicCatalogue
{
    private const SEARCH = 'https://labs.api.listenbrainz.org/recording-search/json';

    private const DETAILS = 'https://api.listenbrainz.org/1/metadata/recording/';

    private const ALBUMS = 'https://api.listenbrainz.org/1/metadata/release_group/';

    private const WIKIDATA = 'https://www.wikidata.org/w/api.php';

    private const COMMONS = 'https://commons.wikimedia.org/w/api.php';

    private const COVERS = 'https://coverartarchive.org/release/';

    /**
     * Songs matching a title, an artist or both, best match first. Each has:
     * id, title, artist, artist_wikidata, album, album_id, album_artist, year, duration, genres, cover, thumbnail.
     *
     * @throws ConnectionException|RequestException
     */
    public function search(string $text): array
    {
        $text = Str::squish($text);
        if ($text === '') {
            return [];
        }

        // Now and then the answer is empty by mistake, so ask twice and never remember nothing.
        $key = 'music.2.search.'.md5(mb_strtolower($text));
        $songs = Cache::get($key) ?? ($this->lookUp($text) ?: $this->lookUp($text));
        if ($songs) {
            Cache::put($key, $songs, now()->addDay());
        }

        return $songs;
    }

    private function lookUp(string $text): array
    {
        $ids = collect($this->http()->get(self::SEARCH, ['query' => $text])->throw()->json())
            ->pluck('recording_mbid')->filter(fn ($id) => Str::isUuid($id))->unique()->values()->all();

        return $ids ? $this->details($ids) : [];
    }

    /**
     * One song by its MusicBrainz id, or null if there is none.
     *
     * @throws ConnectionException|RequestException
     */
    public function find(string $id): ?array
    {
        $song = Cache::get("music.2.song.{$id}") ?? $this->details([$id])[0] ?? null;

        return $song ? $this->withAlbumYear($song) : null;
    }

    /**
     * A song can come out a year before its album, so use the album's own year if it was looked up.
     */
    public function withAlbumYear(array $song): array
    {
        $album = $song['album_id'] ? Cache::get("music.2.album.{$song['album_id']}") : null;

        return $album ? ['year' => $album['year']] + $song : $song;
    }

    /**
     * Whole albums by their ids, as id => album. Each has: id, album,
     * album_artist, artist_wikidata, year, genres, cover, and songs in order with
     * title, artist, duration and track_number.
     *
     * @throws ConnectionException|RequestException
     */
    public function albums(array $ids): array
    {
        $ids = array_values(array_unique(array_filter($ids, fn ($id) => Str::isUuid($id))));
        $albums = array_filter(array_combine($ids, array_map(fn ($id) => Cache::get("music.2.album.{$id}"), $ids)));

        if ($missing = array_values(array_diff($ids, array_keys($albums)))) {
            $found = $this->http()->retry(2, 500)
                ->get(self::ALBUMS, ['release_group_mbids' => implode(',', $missing), 'inc' => 'artist tag release recording'])
                ->throw()->json();

            foreach ($missing as $id) {
                if ($album = $this->readAlbum($id, $found[$id] ?? [])) {
                    Cache::put("music.2.album.{$id}", $album, now()->addDay());
                    $albums[$id] = $album;
                }
            }
        }

        return $albums;
    }

    /**
     * The cover as [bytes, extension], or null if it cannot be fetched.
     */
    public function cover(array $song): ?array
    {
        if (! $song['cover']) {
            return null;
        }

        try {
            return $this->picture($song['cover']);
        } catch (Throwable $problem) {
            report($problem);

            return null;
        }
    }

    /**
     * An artist's photo from Wikimedia Commons, which only has free ones, as
     * [bytes, extension, credit], or null if there is none.
     *
     * @throws ConnectionException|RequestException
     */
    public function photo(string $wikidata): ?array
    {
        $claims = $this->http()->get(self::WIKIDATA, [
            'action' => 'wbgetclaims', 'entity' => $wikidata, 'property' => 'P18', 'format' => 'json',
        ])->throw()->json('claims.P18') ?? [];
        $file = collect($claims)->sortByDesc(fn ($claim) => ($claim['rank'] ?? '') === 'preferred')
            ->value('mainsnak.datavalue.value');
        if (! is_string($file)) {
            return null;
        }

        $about = $this->http()->get(self::COMMONS, [
            'action' => 'query', 'titles' => "File:{$file}", 'prop' => 'imageinfo', 'iiprop' => 'url|extmetadata', 'iiurlwidth' => 500,
            'iiextmetadatafilter' => 'Artist|LicenseShortName|LicenseUrl', 'format' => 'json', 'formatversion' => 2,
        ])->throw()->json('query.pages.0.imageinfo.0') ?? [];
        $detail = fn (string $name) => Str::limit(Str::squish(html_entity_decode(strip_tags($about['extmetadata'][$name]['value'] ?? ''), ENT_QUOTES | ENT_HTML5)), 200);
        $web = fn (?string $url) => $url && preg_match('~\Ahttps?://~', $url) ? $url : null;

        // Without a license or a page to point at, the photo cannot be credited.
        $source = $web($about['descriptionurl'] ?? null);
        if (empty($about['thumburl']) || ! $source || ! $detail('LicenseShortName')) {
            return null;
        }

        $picture = $this->picture($about['thumburl']);

        return $picture ? [...$picture, [
            'author' => $detail('Artist') ?: 'Unknown photographer',
            'license' => $detail('LicenseShortName'),
            'license_url' => $web($detail('LicenseUrl')),
            'source' => $source,
        ]] : null;
    }

    /**
     * @return ?array{string, string} The bytes and the extension, or null if it is not a picture
     */
    private function picture(string $url): ?array
    {
        $bytes = $this->http()->timeout(12)->get($url)->throw()->body();
        $type = strlen($bytes) <= 5 * 1024 * 1024 ? (@getimagesizefromstring($bytes)[2] ?? null) : null;
        $extension = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'][$type] ?? null;

        return $extension ? [$bytes, $extension] : null;
    }

    private function details(array $ids): array
    {
        $found = $this->http()->retry(2, 500)
            ->get(self::DETAILS, ['recording_mbids' => implode(',', $ids), 'inc' => 'artist release tag'])
            ->throw()->json();

        // The answer is not in the order that was asked for.
        $songs = collect($ids)->filter(fn ($id) => isset($found[$id]['recording']['name'], $found[$id]['artist']['name']))
            ->map(fn ($id) => $this->read($id, $found[$id]))->values()->all();

        foreach ($songs as $song) {
            Cache::put("music.2.song.{$song['id']}", $song, now()->addDay());
        }

        return $songs;
    }

    private function read(string $id, array $found): array
    {
        $release = $found['release'] ?? [];
        // Guests go into the title, so "SZA feat. Doja Cat" is not a new artist.
        [$artist, $guests] = $this->splitGuests($found['artist']['name']);

        // The listed release may be a reissue, so the song's own year can be earlier.
        $years = array_filter([$release['year'] ?? null, (int) substr($found['recording']['first_release_date'] ?? '', 0, 4)]);

        $cover = $this->coverAddress($release);

        return [
            'id' => $id,
            'title' => $this->title($found['recording']['name'], $guests),
            'artist' => $artist,
            'artist_wikidata' => $this->wikidata($found['artist'], $artist),
            'album' => isset($release['name']) ? Str::limit($this->tidy($release['name']), 250) : null,
            'album_id' => $release['release_group_mbid'] ?? null,
            'album_artist' => $this->splitGuests($release['album_artist_name'] ?? $artist)[0],
            'year' => $years ? min($years) : null,
            'duration' => $this->duration($found['recording']['length'] ?? null),
            'genres' => $this->genres($found['tag'] ?? []),
            'cover' => $cover ? "{$cover}-500.jpg" : null,
            'thumbnail' => $cover ? "{$cover}-250.jpg" : null,
        ];
    }

    private function readAlbum(string $id, array $found): ?array
    {
        $about = $found['release_group'] ?? [];
        $year = (int) substr($about['date'] ?? '', 0, 4);
        if (empty($about['name']) || empty($found['artist']['name']) || ! $year) {
            return null;
        }

        $songs = [];
        foreach ($found['recording']['mediums'] ?? [] as $disc) {
            foreach ($disc['tracks'] ?? [] as $track) {
                $credit = implode('', array_map(fn ($artist) => $artist['artist_credit_name'].$artist['join_phrase'], $track['artists'] ?? []));
                [$artist, $guests] = $this->splitGuests($credit ?: $found['artist']['name']);
                $songs[] = [
                    'title' => $this->title($track['name'], $guests),
                    'artist' => $artist,
                    'duration' => $this->duration($track['length'] ?? null),
                    'track_number' => count($songs) + 1, // Goes on counting on a second disc
                ];
            }
        }

        $cover = $this->coverAddress($about);

        return $songs ? [
            'id' => $id,
            'album' => Str::limit($this->tidy($about['name']), 250),
            'album_artist' => $artist = $this->splitGuests($found['artist']['name'])[0],
            'artist_wikidata' => $this->wikidata($found['artist'], $artist),
            'year' => $year,
            'genres' => $this->genres($found['tag'] ?? []),
            'cover' => $cover ? "{$cover}-500.jpg" : null,
            'songs' => $songs,
        ] : null;
    }

    /**
     * The Wikidata id of a credited artist. In "A & B" nobody is called that, so it has none.
     */
    private function wikidata(array $credit, string $name): ?string
    {
        $artist = collect($credit['artists'] ?? [])->first(fn ($artist) => $this->tidy($artist['name'] ?? '') === $name);

        return preg_match('~/(Q\d+)\z~', $artist['rels']['wikidata'] ?? '', $match) ? $match[1] : null;
    }

    private function title(string $name, ?string $guests): string
    {
        return Str::limit($this->tidy($name).($guests ? " (feat. {$guests})" : ''), 250);
    }

    private function duration(?int $milliseconds): ?string
    {
        $seconds = (int) round($milliseconds / 1000);
        if (! $seconds) {
            return null;
        }

        return $seconds >= 3600 ? gmdate('G:i:s', $seconds) : intdiv($seconds, 60).gmdate(':s', $seconds);
    }

    private function coverAddress(array $release): ?string
    {
        return Str::isUuid($release['caa_release_mbid'] ?? null) && is_int($release['caa_id'] ?? null)
            ? self::COVERS."{$release['caa_release_mbid']}/{$release['caa_id']}"
            : null;
    }

    /**
     * "SZA feat. Doja Cat" as ["SZA", "Doja Cat"].
     */
    private function splitGuests(string $credit): array
    {
        $parts = preg_split('/\s+(?:feat\.?|ft\.?|featuring)\s+/iu', $this->tidy($credit), 2);

        return [Str::limit($parts[0], 250), $parts[1] ?? null];
    }

    /**
     * The two genres with the most votes for the artist, the song and the album together.
     */
    private function genres(array $tags): array
    {
        return collect(['artist', 'recording', 'release_group'])
            ->flatMap(fn ($kind) => $tags[$kind] ?? [])
            ->filter(fn ($tag) => ! empty($tag['genre_mbid']))
            ->groupBy('tag')->map->sum('count')
            ->sortDesc()->take(2)->keys()
            ->map(fn ($name) => in_array($name, ['opm', 'edm', 'idm', 'ebm']) ? Str::upper($name) : Str::title($name))->all();
    }

    /**
     * MusicBrainz uses typographic hyphens and quotes that nobody types in a search.
     */
    private function tidy(string $text): string
    {
        return Str::squish(strtr($text, ['‐' => '-', '’' => "'", '‘' => "'", '“' => '"', '”' => '"']));
    }

    private function http(): PendingRequest
    {
        return Http::withUserAgent(config('services.music.user_agent'))
            ->withOptions(['allow_redirects' => ['max' => 5, 'protocols' => ['https']]])
            ->connectTimeout(5)->timeout(8);
    }
}
