<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Song;
use App\Models\SongList;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class SongListTest extends TestCase
{
    use RefreshDatabase;

    private User $owner;

    /** @var array<int, int> */
    private array $ids;

    protected function setUp(): void
    {
        parent::setUp();
        $this->owner = User::factory()->create();
        foreach (['Alpha', 'Beta', 'Gamma'] as $title) {
            $this->ids[] = Song::create(['title' => $title, 'artist_id' => Artist::named('X')->id, 'duration' => '3:00'])->id;
        }
    }

    private function makeList(array $ids = []): SongList
    {
        $list = $this->owner->songLists()->create(['title' => 'Rainy days', 'description' => 'Slow ones']);
        $list->setSongs($ids);

        return $list;
    }

    public function test_a_user_creates_a_list_that_anyone_can_view(): void
    {
        $this->actingAs($this->owner)->get('/lists/create')->assertOk()->assertSee('Alpha');
        $this->post('/lists', ['title' => 'Favourites', 'songs' => [$this->ids[2], $this->ids[0]]]);
        $list = SongList::sole();
        $this->get('/dashboard')->assertSee('Favourites');

        auth()->logout();
        $this->get('/lists')->assertSee('Favourites')->assertSee('@'.$this->owner->username)->assertSee('2 songs')->assertDontSee('Rainy Day Rotation');
        $this->get("/lists/{$list->id}")->assertOk()->assertSeeInOrder(['Gamma', 'Alpha'])->assertDontSee('Edit list')->assertDontSee('Delete list');
    }

    public function test_empty_lists_page_loads(): void
    {
        $this->get('/lists')->assertOk()->assertSee('No lists yet');
    }

    public function test_editing_keeps_the_order_and_adds_new_songs_last(): void
    {
        [$a, $b, $c] = $this->ids;
        $list = $this->makeList([$c, $a]);

        $this->actingAs($this->owner)->get("/lists/{$list->id}/edit")->assertOk()->assertSee('value="Rainy days"', false);
        $this->put("/lists/{$list->id}", ['title' => 'Sunny days', 'songs' => [$a, $b, $c]])->assertRedirect("/lists/{$list->id}");
        $this->assertSame([$c, $a, $b], $list->songIds());
        $this->assertSame('Sunny days', $list->fresh()->title);

        $this->put("/lists/{$list->id}", ['title' => 'Sunny days']);
        $this->assertSame([], $list->songIds());
    }

    public function test_the_owner_can_reorder_the_songs(): void
    {
        [$a, $b, $c] = $this->ids;
        $list = $this->makeList([$a, $b]);
        $this->actingAs($this->owner)->get("/lists/{$list->id}")->assertSee('data-handle', false)->assertSee('sort-list.js', false);

        $this->putJson("/lists/{$list->id}/order", ['songs' => [$b, $a]])->assertNoContent();
        $this->assertSame([$b, $a], $list->songIds());

        // Songs that are not in the list are left out, and ones missing from the request stay.
        $list->setSongs([$a, $b, $c]);
        $this->putJson("/lists/{$list->id}/order", ['songs' => [$c, 999, $c, $a]])->assertNoContent();
        $this->assertSame([$c, $a, $b], $list->songIds());
        $this->putJson("/lists/{$list->id}/order", ['songs' => 'x'])->assertUnprocessable();
    }

    public function test_handles_are_only_for_the_owner_of_a_list_with_several_songs(): void
    {
        [$a, $b] = $this->ids;
        $list = $this->makeList([$a, $b]);
        $this->get("/lists/{$list->id}")->assertDontSee('data-handle', false);
        $this->actingAs(User::factory()->admin()->create())->get("/lists/{$list->id}")->assertDontSee('data-handle', false);
        $list->setSongs([$a]);
        $this->actingAs($this->owner)->get("/lists/{$list->id}")->assertDontSee('data-handle', false);
    }

    public function test_a_song_can_be_added_from_its_page_once(): void
    {
        [$a, $b] = $this->ids;
        $list = $this->makeList([$a]);

        $this->actingAs($this->owner)->get("/songs/{$b}")->assertSee('Add to list')->assertSee('Rainy days');
        $this->post("/songs/{$b}/lists", ['list_id' => $list->id]);
        $this->post("/songs/{$b}/lists", ['list_id' => $list->id])->assertRedirect("/lists/{$list->id}");
        $this->assertSame([$a, $b], $list->songIds());
    }

    public function test_other_users_cannot_change_a_list(): void
    {
        [$a, $b] = $this->ids;
        $list = $this->makeList([$a, $b]);
        $this->actingAs(User::factory()->create());

        $this->get("/lists/{$list->id}/edit")->assertForbidden();
        $this->put("/lists/{$list->id}", ['title' => 'Mine'])->assertForbidden();
        $this->delete("/lists/{$list->id}")->assertForbidden();
        $this->putJson("/lists/{$list->id}/order", ['songs' => [$b, $a]])->assertForbidden();
        $this->post("/songs/{$b}/lists", ['list_id' => $list->id])->assertForbidden();
        $this->assertSame([$a, $b], $list->songIds());
    }

    public function test_guests_cannot_create_or_change_lists(): void
    {
        $list = $this->makeList();

        $this->get('/lists/create')->assertRedirect('/login');
        $this->post('/lists', ['title' => 'X'])->assertRedirect('/login');
        $this->delete("/lists/{$list->id}")->assertRedirect('/login');
        $this->assertDatabaseCount('song_lists', 1);
    }

    public function test_owners_and_admins_can_delete_lists(): void
    {
        foreach ([$this->owner, User::factory()->admin()->create()] as $user) {
            $list = $this->makeList($this->ids);
            $this->actingAs($user)->delete("/lists/{$list->id}")->assertRedirect('/lists');
            $this->assertModelMissing($list);
        }
        $this->assertDatabaseCount('song_list_items', 0);
        $this->assertDatabaseCount('songs', 3);
    }

    public function test_deleting_an_song_removes_it_from_lists(): void
    {
        [$a, $b, $c] = $this->ids;
        $list = $this->makeList([$a, $b, $c]);
        Song::find($b)->delete();

        $this->assertSame([$a, $c], $list->songIds());
    }

    public function test_old_album_lists_become_song_lists(): void
    {
        $migration = require database_path('migrations/2026_12_29_000004_make_lists_hold_songs.php');
        $migration->down();
        [$a, $b, $c] = $this->ids;
        $albums = array_map(fn ($title) => Album::create(['title' => $title, 'artist_id' => Artist::named('X')->id, 'release_year' => 2020])->id, ['One', 'Two']);
        Song::whereKey([$a, $c])->update(['album_id' => $albums[0]]);
        Song::whereKey($b)->update(['album_id' => $albums[1]]);
        Song::whereKey($a)->update(['track_number' => 2]);
        Song::whereKey($c)->update(['track_number' => 1]);
        DB::table('album_lists')->insert(['id' => 7, 'user_id' => $this->owner->id, 'title' => 'Old']);
        DB::table('album_list_items')->insert([
            ['album_list_id' => 7, 'album_id' => $albums[0], 'position' => 2],
            ['album_list_id' => 7, 'album_id' => $albums[1], 'position' => 1],
        ]);

        $migration->up();
        $this->assertSame([$b, $c, $a], SongList::sole()->songIds());
        $this->assertSame('Old', SongList::sole()->title);
    }

    public function test_album_pages_do_not_offer_lists(): void
    {
        $this->makeList();
        $album = Album::create(['title' => 'One', 'artist_id' => Artist::named('X')->id, 'release_year' => 2020]);
        $this->actingAs($this->owner)->get("/albums/{$album->id}")->assertOk()->assertDontSee('Add to list');
    }

    public function test_invalid_lists_show_errors_and_keep_the_input(): void
    {
        $this->actingAs($this->owner)->from('/lists/create')->followingRedirects()
            ->post('/lists', ['title' => '', 'description' => 'Keep me', 'songs' => [$this->ids[1]]])
            ->assertSee('The title field is required.')
            ->assertSee('Keep me')
            ->assertSee('checked', false);

        $this->post('/lists', ['title' => 'X', 'songs' => [999]])->assertSessionHasErrors('songs.0');
        $this->assertDatabaseCount('song_lists', 0);
    }
}
