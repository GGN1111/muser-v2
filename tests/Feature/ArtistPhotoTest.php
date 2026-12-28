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

class ArtistPhotoTest extends TestCase
{
    use RefreshDatabase;

    private const PNG = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';

    /** Found songs as [title, artist, Wikidata id] */
    private array $found = [['Run', 'Joji', 'Q1']];

    private array $claims = ['P18' => [['rank' => 'normal', 'mainsnak' => ['datavalue' => ['value' => 'Joji live.png']]]]];

    private array $details = [
        'Artist' => ['value' => '<a href="https://example.com">Sam &amp; Co</a><script>'],
        'LicenseShortName' => ['value' => 'CC BY 2.0'],
        'LicenseUrl' => ['value' => 'https://creativecommons.org/licenses/by/2.0'],
    ];

    private int $wikidataStatus = 200;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Http::preventStrayRequests();
        $id = fn (int $i) => "f6191987-586d-4356-8f78-b5937ac3da8{$i}";
        Http::fake([
            'labs.api.listenbrainz.org/*' => fn () => Http::response(array_map(fn ($i) => ['recording_mbid' => $id($i)], array_keys($this->found))),
            'api.listenbrainz.org/*' => fn () => Http::response(collect($this->found)->mapWithKeys(fn ($song, $i) => [$id($i) => [
                'recording' => ['name' => $song[0], 'length' => 60000],
                'artist' => ['name' => $song[1], 'artists' => [['name' => $song[1], 'rels' => ['wikidata' => "https://www.wikidata.org/wiki/{$song[2]}"]]]],
            ]])->all()),
            'www.wikidata.org/*' => fn () => Http::response(['claims' => $this->claims], $this->wikidataStatus),
            'commons.wikimedia.org/*' => fn () => Http::response(['query' => ['pages' => [['imageinfo' => [[
                'thumburl' => 'https://upload.wikimedia.org/joji.png', 'descriptionurl' => 'https://commons.wikimedia.org/wiki/File:Joji_live.png',
                'extmetadata' => $this->details,
            ]]]]]]),
            'upload.wikimedia.org/*' => fn () => Http::response(base64_decode(self::PNG)),
        ]);
        $this->actingAs(User::factory()->admin()->create());
    }

    private function joji(string $song = 'Run'): Artist
    {
        $artist = Artist::named('Joji');
        Song::create(['title' => $song, 'artist_id' => $artist->id, 'duration' => '3:00']);

        return $artist;
    }

    private function find()
    {
        return $this->post('/admin/artists/pictures')->assertRedirect('/admin/artists');
    }

    public function test_admins_find_missing_photos_with_their_credit(): void
    {
        $artist = $this->joji();
        $this->get('/admin/artists')->assertSee('Find missing pictures (1)');
        $this->find()->assertSessionHas('status', '1 picture added.');

        Storage::disk('public')->assertExists($artist->refresh()->image_path);
        $this->get("/artists/{$artist->id}")->assertSee('Sam &amp; Co', false)->assertSee('CC BY 2.0')
            ->assertSee('https://commons.wikimedia.org/wiki/File:Joji_live.png', false);
        $this->get('/admin/artists')->assertDontSee('Find missing pictures');
    }

    public function test_adding_a_song_also_adds_the_photo(): void
    {
        $this->post('/admin/music', ['id' => 'f6191987-586d-4356-8f78-b5937ac3da80'])->assertSessionHas('added');
        $this->assertNotNull(Artist::sole()->image_path);
    }

    public function test_a_song_is_added_even_if_the_photo_service_is_down(): void
    {
        $this->wikidataStatus = 503;
        $this->post('/admin/music', ['id' => 'f6191987-586d-4356-8f78-b5937ac3da80'])->assertSessionHas('added');
        $this->assertNull(Artist::sole()->image_path);
        $this->get('/admin/artists')->assertSee('Find missing pictures (1)');
        $this->find()->assertSessionHasErrors();
    }

    public function test_an_artist_with_the_same_name_is_told_apart_by_their_song(): void
    {
        $this->found = [['Other', 'Joji', 'Q2'], ['Run', 'Joji', 'Q1']];
        $this->joji();
        $this->find();
        Http::assertSent(fn ($request) => str_contains($request->url(), 'entity=Q1'));
        Http::assertNotSent(fn ($request) => str_contains($request->url(), 'entity=Q2'));
    }

    public function test_no_photo_is_guessed_when_the_name_could_mean_two_artists(): void
    {
        $this->found = [['Other', 'Joji', 'Q2'], ['Another', 'Joji', 'Q1']];
        $artist = $this->joji('Unknown');
        $this->find()->assertSessionHas('status', '0 pictures added. No free photo was found for Joji.');
        $this->assertNull($artist->refresh()->image_path);
        $this->get('/admin/artists')->assertDontSee('Find missing pictures'); // Not asked again for a while
    }

    public function test_a_photo_without_a_license_is_not_used(): void
    {
        unset($this->details['LicenseShortName']);
        $artist = $this->joji();
        $this->find();
        $this->assertNull($artist->refresh()->image_path);
    }

    public function test_an_own_picture_is_kept_and_a_new_one_drops_the_credit(): void
    {
        $artist = $this->joji();
        $this->find();
        $this->assertNotNull($artist->refresh()->image_credit);
        $artist->saveImage('mine', 'png');
        $this->assertNull($artist->refresh()->image_credit);

        $mine = $artist->image_path;
        $this->find();
        $this->assertSame($mine, $artist->refresh()->image_path);
    }

    public function test_only_admins_can_look_for_photos(): void
    {
        $this->actingAs(User::factory()->create())->post('/admin/artists/pictures')->assertForbidden();
        Http::assertNothingSent();
    }
}
