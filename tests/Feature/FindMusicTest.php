<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Song;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FindMusicTest extends TestCase
{
    use RefreshDatabase;

    private const ID = 'f6191987-586d-4356-8f78-b5937ac3da83';

    private const RELEASE = '92abd49f-0a1a-46dc-a1f8-65593b9e7123';

    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

    /** The answers of the music database. Tests may change them. */
    private array $song = [
        'artist' => ['name' => 'Joji'],
        'recording' => ['name' => 'Run', 'length' => 195000, 'first_release_date' => '2020-02-06'],
        'release' => ['name' => 'Nectar', 'album_artist_name' => 'Joji', 'year' => 2021, 'caa_id' => 27350458268, 'caa_release_mbid' => self::RELEASE],
        'tag' => [
            'artist' => [['tag' => 'r&b', 'count' => 3, 'genre_mbid' => 'x'], ['tag' => 'opm', 'count' => 2, 'genre_mbid' => 'x'], ['tag' => 'american', 'count' => 9]],
            'release_group' => [['tag' => 'pop', 'count' => 1, 'genre_mbid' => 'x'], ['tag' => 'rock', 'count' => 1, 'genre_mbid' => 'x']],
        ],
    ];

    private const ALBUM = 'ee1588f0-ff93-429f-8e6a-7c350e02c52b';

    private ?array $album = null;

    private int $coverStatus = 200;

    private ?string $coverBody = null;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Http::preventStrayRequests();
        Http::fake([
            'labs.api.listenbrainz.org/*' => fn () => Http::response([['recording_mbid' => self::ID], ['recording_mbid' => 'not-an-id']]),
            'api.listenbrainz.org/1/metadata/release_group/*' => fn () => $this->album === [] ? Http::response('busy', 503) : Http::response([self::ALBUM => $this->album]),
            'api.listenbrainz.org/*' => fn () => Http::response([self::ID => $this->song]),
            'coverartarchive.org/*' => fn () => Http::response($this->coverBody ?? base64_decode(self::PNG), $this->coverStatus),
        ]);
        $this->actingAs(User::factory()->admin()->create());
    }

    private function add()
    {
        return $this->post('/admin/music', ['id' => self::ID, 'q' => 'joji run']);
    }

    /**
     * An album of two discs. Its second song has a guest.
     */
    private function useAlbum(): void
    {
        $track = fn (string $name, ...$credits) => ['name' => $name, 'length' => 60000, 'artists' => array_map(
            fn ($credit) => ['artist_credit_name' => $credit[0], 'join_phrase' => $credit[1] ?? ''], $credits)];
        $this->song['release']['release_group_mbid'] = self::ALBUM;
        $this->album = [
            'artist' => ['name' => 'Joji'],
            'release_group' => ['name' => 'Nectar', 'date' => '2020-09-25', 'caa_id' => 5, 'caa_release_mbid' => self::RELEASE],
            'tag' => $this->song['tag'],
            'recording' => ['mediums' => [
                ['tracks' => [$track('Ew', ['Joji']), $track('Pretty Boy', ['Joji', ' feat. '], ['Lil Yachty'])]],
                ['tracks' => [$track('Run', ['Joji'])]],
            ]],
        ];
    }

    private function addAlbum()
    {
        return $this->post('/admin/music/albums', ['id' => self::ALBUM, 'q' => 'joji run']);
    }

    public function test_a_whole_album_is_added_in_order(): void
    {
        $this->useAlbum();
        $this->get('/admin/music?q=joji+run')->assertSee('Add song')->assertSee('Add whole album (3 songs)');
        $this->addAlbum()->assertRedirect('/admin/music?q=joji+run')->assertSessionHas('status', 'Nectar is on Muser with 3 new songs.');

        $album = Album::sole();
        $this->assertSame(['Ew', 'Pretty Boy (feat. Lil Yachty)', 'Run'], $album->songs()->orderBy('track_number')->pluck('title')->all());
        $this->assertSame([1, 'Joji', 2020, 2], [Artist::count(), $album->artist->name, (int) $album->release_year, $album->genres()->count()]);
        Storage::disk('public')->assertExists($album->image_path);

        $this->get('/admin/music?q=joji+run')->assertSee('On Muser')->assertDontSee('Add whole album')->assertDontSee('more from album');
        $this->addAlbum()->assertSessionHas('status', 'Nectar is on Muser with 0 new songs.');
        $this->assertDatabaseCount('songs', 3);
        $this->assertCount(1, Storage::disk('public')->allFiles());
    }

    public function test_a_song_that_came_out_before_its_album_gets_the_album_year(): void
    {
        $this->useAlbum();
        $this->song['recording']['first_release_date'] = '2019-11-01';
        $this->get('/admin/music?q=joji+run')->assertSee('Nectar, 2020');
        $this->add();
        $this->assertSame(2020, (int) Album::sole()->release_year);
    }

    public function test_an_album_takes_in_songs_that_are_here_already(): void
    {
        $this->useAlbum();
        $this->add();
        $mix = Album::create(['title' => 'My Mix', 'artist_id' => Artist::sole()->id, 'release_year' => 2020]);
        $ew = Song::create(['title' => 'EW', 'artist_id' => Artist::sole()->id, 'duration' => '3:27', 'album_id' => $mix->id]);

        $this->get('/admin/music?q=joji+run')->assertSee('Add 1 more from album');
        $this->addAlbum()->assertSessionHas('status', 'Nectar is on Muser with 1 new song.');

        $nectar = Album::firstWhere('title', 'Nectar');
        $this->assertSame([$mix->id, 3, 2], [$ew->fresh()->album_id, Song::count(), Album::count()]);
        // Run was added first but is the last track.
        $this->get("/albums/{$nectar->id}")->assertSeeInOrder(['Tracklist', 'Pretty Boy', 'Run'])->assertDontSee('EW');

        $run = Song::firstWhere('title', 'Run');
        $run->update(['album_id' => $mix->id]);
        $this->assertNull($run->fresh()->track_number);
    }

    public function test_songs_can_be_added_without_track_lists(): void
    {
        $this->useAlbum();
        $this->album = [];
        $this->get('/admin/music?q=joji+run')->assertOk()->assertSee('Add song')->assertDontSee('Add whole album');
        $this->addAlbum()->assertSessionHasErrors();
        $this->album = ['artist' => ['name' => 'Joji']];
        $this->addAlbum()->assertSessionHasErrors();
        $this->assertDatabaseCount('albums', 0);
        $this->actingAs(User::factory()->create());
        $this->addAlbum()->assertForbidden();
    }

    public function test_only_admins_can_find_music(): void
    {
        $this->actingAs(User::factory()->create());
        $this->get('/admin/music?q=joji')->assertForbidden();
        $this->add()->assertForbidden();
        Http::assertNothingSent();
    }

    public function test_a_search_shows_real_songs(): void
    {
        $this->get('/admin/music')->assertOk()->assertDontSee('No songs found');
        Http::assertNothingSent();

        $this->get('/admin/music?q=joji+run')->assertOk()
            ->assertSeeInOrder(['Run', 'Joji', 'Nectar, 2020, 3:15, R&B, OPM', 'Add song'])
            ->assertSee('coverartarchive.org/release/'.self::RELEASE.'/27350458268-250.jpg', false)
            ->assertDontSee('On Muser');
        $this->get('/admin/music?q=Joji++RUN')->assertOk();
        Http::assertSentCount(2); // The second search was remembered
        $this->get('/admin/music?q[]=x')->assertOk();
    }

    public function test_an_empty_answer_is_asked_again_and_not_remembered(): void
    {
        $answers = [[], [], [], [['recording_mbid' => self::ID]]];
        Http::swap(new \Illuminate\Http\Client\Factory);
        Http::fake([
            'labs.api.listenbrainz.org/*' => function () use (&$answers) {
                return Http::response(array_shift($answers));
            },
            'api.listenbrainz.org/*' => fn () => Http::response([self::ID => $this->song]),
        ]);

        $this->get('/admin/music?q=run')->assertSee('No songs found');
        $this->get('/admin/music?q=run')->assertSee('Add song');
    }

    public function test_adding_a_song_brings_its_artist_album_genres_and_cover(): void
    {
        $this->add()->assertRedirect('/admin/music?q=joji+run')->assertSessionHas('status', 'Run is on Muser.');

        $song = Song::sole();
        $this->assertSame(['Run', 'Joji', '3:15', 'Nectar'], [$song->title, $song->artist->name, $song->duration, $song->album->title]);
        $this->assertSame([2020, ['OPM', 'R&B']], [(int) $song->album->release_year, $song->album->genres->pluck('name')->all()]);
        Storage::disk('public')->assertExists($song->album->image_path);
        $this->assertStringEndsWith('.png', $song->album->image_path);
        $this->get('/songs')->assertSee($song->album->image_path, false);
        $this->get('/admin/music?q=joji+run')->assertSee('On Muser')->assertDontSee('Add song')->assertDontSee('Add cover');

        $this->add();
        $this->assertDatabaseCount('songs', 1);
        $this->assertCount(1, Storage::disk('public')->allFiles());
    }

    public function test_music_that_is_here_already_is_reused(): void
    {
        $this->song['artist']['name'] = $this->song['release']['album_artist_name'] = 'Tyler, the Creator';
        $this->song['release']['name'] = 'Blond';
        $artist = Artist::named('Tyler The Creator');
        $song = Song::create(['title' => 'RUN', 'artist_id' => $artist->id, 'duration' => '9:99']);
        $album = Album::create(['title' => 'Blonde', 'artist_id' => $artist->id, 'release_year' => 2020, 'cover_image_url' => 'https://example.com/mine.jpg']);

        $this->get('/admin/music?q=run')->assertSee('On Muser')->assertSee('Add album and cover');
        $this->add();

        $this->assertSame([1, 1, 1], [Artist::count(), Album::count(), Song::count()]);
        $this->assertSame([$album->id, '9:99'], [$song->fresh()->album_id, $song->fresh()->duration]);
        $this->assertNull($album->fresh()->image_path); // It had a cover
    }

    public function test_a_song_in_another_album_stays_there(): void
    {
        $artist = Artist::named('Joji');
        $album = Album::create(['title' => 'My Mix', 'artist_id' => $artist->id, 'release_year' => 2020]);
        $song = Song::create(['title' => 'Run', 'artist_id' => $artist->id, 'duration' => '3:00', 'album_id' => $album->id]);

        $this->get('/admin/music?q=run')->assertSee('On Muser')->assertDontSee('Add cover')->assertDontSee('Add album');
        $this->add();
        $this->assertSame($album->id, $song->fresh()->album_id);
        $this->assertNull($album->fresh()->image_path);
    }

    public function test_guests_go_into_the_title(): void
    {
        $this->song['artist']['name'] = 'Daniel Caesar feat. H.E.R.';
        $this->add();

        $this->assertSame(['Run (feat. H.E.R.)', 'Daniel Caesar'], [Song::sole()->title, Song::sole()->artist->name]);
        $this->assertSame('Joji', Album::sole()->artist->name);
    }

    public function test_a_song_without_an_album_can_be_added(): void
    {
        $this->song['release'] = null;
        $this->song['recording'] = ['name' => 'Run', 'length' => 3725000];
        $this->get('/admin/music?q=run')->assertSee('No album')->assertSee('No cover');
        $this->add()->assertSessionHas('status', 'Run is on Muser.');

        $this->assertSame([null, '1:02:05'], [Song::sole()->album_id, Song::sole()->duration]);
        $this->get('/songs/'.Song::sole()->id)->assertOk();
    }

    public function test_a_failed_cover_can_be_tried_again(): void
    {
        $this->coverStatus = 500;
        $this->add();
        $this->assertStringContainsString('could not be downloaded', session('status'));
        [$this->coverStatus, $this->coverBody] = [200, '<html>not a picture</html>'];
        $this->add();
        $this->assertNull(Album::sole()->image_path);
        $this->assertSame([], Storage::disk('public')->allFiles());

        $this->coverBody = null;
        $this->get('/admin/music?q=joji')->assertSee('Add cover');
        $this->add()->assertSessionHas('status', 'Run is on Muser.');
        $this->assertNotNull(Album::sole()->image_path);
    }

    public function test_problems_with_the_music_database_are_explained(): void
    {
        $this->post('/admin/music', ['id' => 'x'])->assertSessionHasErrors('id');
        $this->song = [];
        $this->add()->assertSessionHasErrors();
        $this->get('/admin/music?q=nothing')->assertSee('No songs found');

        Http::swap(new \Illuminate\Http\Client\Factory);
        Http::fake(['*' => Http::response('busy', 503)]);
        $this->get('/admin/music?q=other')->assertOk()->assertSee('did not answer');
        $this->add()->assertSessionHasErrors();
        $this->assertDatabaseCount('songs', 0);
    }
}
