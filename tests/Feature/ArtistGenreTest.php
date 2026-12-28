<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Genre;
use App\Models\Song;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArtistGenreTest extends TestCase
{
    use RefreshDatabase;

    private array $album = ['title' => 'Nectar', 'artist' => 'Joji', 'release_year' => 2020];

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::factory()->admin()->create());
    }

    public function test_saving_music_reuses_or_creates_the_artist(): void
    {
        $this->post('/admin/albums', $this->album);
        $this->post('/admin/songs', ['title' => 'Run', 'artist' => 'JOJI', 'duration' => '3:15']);
        $artist = Artist::sole();
        $this->assertSame('Joji', $artist->name);
        $this->get('/artists')->assertSee('Joji');
        $this->get("/artists/{$artist->id}")->assertOk()->assertSee('Nectar')->assertSee('Run');
        $this->get('/admin/albums/create')->assertSee('<option value="Joji">', false);

        $this->put('/admin/albums/'.Album::sole()->id, ['artist' => 'NIKI'] + $this->album);
        $this->assertSame('NIKI', Album::sole()->artist->name);
    }

    public function test_artists_and_genres_can_be_managed(): void
    {
        foreach (['artists' => Artist::class, 'genres' => Genre::class] as $path => $model) {
            $this->get("/admin/{$path}/create")->assertOk();
            $this->post("/admin/{$path}", ['name' => 'Soul', 'description' => 'Warm'])->assertRedirect("/admin/{$path}");
            $id = $model::sole()->id;
            $this->get("/admin/{$path}")->assertSee('Soul');
            $this->get("/{$path}/{$id}")->assertOk()->assertSee('Warm');

            $this->from("/admin/{$path}/create")->followingRedirects()->post("/admin/{$path}", ['name' => 'SOUL'])
                ->assertSee('There is already an entry with that name.')->assertSee('value="SOUL"', false);

            $this->get("/admin/{$path}/{$id}/edit")->assertOk()->assertSee('Warm');
            $this->put("/admin/{$path}/{$id}", ['name' => 'soul'])->assertSessionHasNoErrors();
            $this->assertSame('soul', $model::sole()->name);
            $this->delete("/admin/{$path}/{$id}")->assertRedirect("/admin/{$path}");
            $this->assertSame(0, $model::count());
        }
    }

    public function test_an_artist_in_use_cannot_be_deleted(): void
    {
        $this->post('/admin/albums', $this->album);
        $this->from('/admin/artists')->followingRedirects()->delete('/admin/artists/'.Artist::sole()->id)
            ->assertSee('Joji still has albums or songs.');
        $this->assertDatabaseCount('artists', 1);
        $this->assertDatabaseCount('albums', 1);
    }

    public function test_albums_can_have_genres(): void
    {
        $soul = Genre::create(['name' => 'Soul']);
        $jazz = Genre::create(['name' => 'Jazz']);

        $this->post('/admin/albums', $this->album + ['genres' => [$soul->id, $jazz->id]]);
        $album = Album::sole();
        $this->get("/albums/{$album->id}")->assertSeeInOrder(['Jazz', 'Soul']);
        $this->get("/genres/{$soul->id}")->assertSee('Nectar');
        $this->assertSame(2, substr_count($this->get("/admin/albums/{$album->id}/edit")->getContent(), ' checked'));

        $this->put("/admin/albums/{$album->id}", $this->album + ['genres' => [$jazz->id]]);
        $this->assertSame(['Jazz'], $album->fresh()->genres->pluck('name')->all());
        $this->post('/admin/albums', $this->album + ['genres' => [999]])->assertSessionHasErrors('genres.0');

        $jazz->delete();
        $this->assertModelExists($album);
    }

    public function test_genres_cannot_be_rated(): void
    {
        $genre = Genre::create(['name' => 'Soul']);

        $this->get("/genres/{$genre->id}")->assertDontSee('name="rating"', false)->assertDontSee('/ 5');
        $this->post("/genres/{$genre->id}/ratings", ['rating' => 5])->assertNotFound();
        $this->post("/genres/{$genre->id}/reviews", ['rating' => 5])->assertNotFound();
    }

    public function test_regular_users_cannot_manage_artists_or_genres(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/admin/artists', ['name' => 'X'])->assertForbidden();
        $this->post('/admin/genres', ['name' => 'X'])->assertForbidden();
    }

    public function test_admin_dashboard_counts_everything(): void
    {
        Song::create(['title' => 'Run', 'artist_id' => Artist::named('Joji')->id, 'duration' => '3:15']);

        $this->get('/admin')->assertOk()->assertSee('Artists')->assertSee('Song ratings');
    }
}
