<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Song;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogueTest extends TestCase
{
    use RefreshDatabase;

    private array $album = ['title' => 'Nectar', 'artist' => 'Joji', 'release_year' => 2020];

    private array $song = ['title' => 'Run', 'artist' => 'Joji', 'duration' => '3:15'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_albums_can_be_created_and_edited(): void
    {
        $this->get('/admin/albums/create')->assertOk();
        $this->post('/admin/albums', $this->album)->assertRedirect('/admin/albums');
        $album = Album::sole();

        $this->get("/admin/albums/{$album->id}/edit")->assertOk()->assertSee('Nectar');
        $this->put("/admin/albums/{$album->id}", ['title' => 'Smithereens'] + $this->album)->assertRedirect('/admin/albums');
        $this->assertSame('Smithereens', $album->fresh()->title);
        $this->get("/albums/{$album->id}")->assertOk()->assertSee('Smithereens');
    }

    public function test_the_album_delete_button_deletes_the_album(): void
    {
        $album = Album::create(['artist_id' => Artist::named('Joji')->id] + $this->album);
        preg_match('/<form [^>]*action="([^"]+)" method="POST"\s+onsubmit/', $this->get('/admin/albums')->getContent(), $form);

        $this->delete($form[1])->assertRedirect('/admin/albums');
        $this->assertModelMissing($album);
    }

    public function test_songs_can_be_created_edited_and_deleted(): void
    {
        $album = Album::create(['artist_id' => Artist::named('Joji')->id] + $this->album);
        $this->get('/admin/songs/create')->assertOk();
        $this->post('/admin/songs', $this->song + ['album_id' => $album->id])->assertRedirect('/admin/songs');
        $song = Song::sole();
        $this->get("/albums/{$album->id}")->assertSee('Run');

        $this->get("/admin/songs/{$song->id}/edit")->assertOk();
        $this->put("/admin/songs/{$song->id}", ['title' => 'Gimme Love', 'album_id' => ''] + $this->song)->assertRedirect('/admin/songs');
        $this->assertNull($song->fresh()->album_id);

        $this->delete("/admin/songs/{$song->id}")->assertRedirect('/admin/songs');
        $this->assertModelMissing($song);
    }

    public function test_invalid_album_shows_an_error_and_keeps_the_input(): void
    {
        $this->from('/admin/albums/create')->followingRedirects()
            ->post('/admin/albums', ['cover_image_url' => 'not-a-link'] + $this->album)
            ->assertSee('The cover image url field must be a valid URL.')
            ->assertSee('value="Nectar"', false);

        $this->assertDatabaseCount('albums', 0);
    }

    public function test_invalid_edits_show_an_error_and_keep_the_input(): void
    {
        $album = Album::create(['artist_id' => Artist::named('Joji')->id] + $this->album);
        $this->from("/admin/albums/{$album->id}/edit")->followingRedirects()
            ->put("/admin/albums/{$album->id}", ['title' => 'Changed', 'release_year' => 12] + $this->album)
            ->assertSee('The release year field must be')
            ->assertSee('value="Changed"', false);

        $song = Song::create(['artist_id' => Artist::named('Joji')->id] + $this->song);
        $this->from("/admin/songs/{$song->id}/edit")->followingRedirects()
            ->put("/admin/songs/{$song->id}", ['title' => 'Changed', 'duration' => 'long'] + $this->song)
            ->assertSee('The duration field format is invalid.')
            ->assertSee('value="Changed"', false);
    }

    public function test_invalid_song_shows_an_error_and_keeps_the_input(): void
    {
        $this->from('/admin/songs/create')->followingRedirects()
            ->post('/admin/songs', ['duration' => 'three minutes'] + $this->song)
            ->assertSee('value="Joji"', false);

        $this->assertDatabaseCount('songs', 0);
    }
}
