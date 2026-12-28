<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\AlbumList;
use App\Models\Artist;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AlbumListTest extends TestCase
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
            $this->ids[] = Album::create(['title' => $title, 'artist_id' => Artist::named('X')->id, 'release_year' => 2020])->id;
        }
    }

    private function makeList(array $ids = []): AlbumList
    {
        $list = $this->owner->albumLists()->create(['title' => 'Rainy days', 'description' => 'Slow ones']);
        $list->setAlbums($ids);

        return $list;
    }

    public function test_a_user_creates_a_list_that_anyone_can_view(): void
    {
        $this->actingAs($this->owner)->get('/lists/create')->assertOk()->assertSee('Alpha');
        $this->post('/lists', ['title' => 'Favourites', 'albums' => [$this->ids[2], $this->ids[0]]]);
        $list = AlbumList::sole();
        $this->get('/dashboard')->assertSee('Favourites');

        auth()->logout();
        $this->get('/lists')->assertSee('Favourites')->assertSee($this->owner->name)->assertSee('2 albums')->assertDontSee('Rainy Day Rotation');
        $this->get("/lists/{$list->id}")->assertOk()->assertSeeInOrder(['Gamma', 'Alpha'])->assertDontSee('Edit list')->assertDontSee('Delete list');
    }

    public function test_empty_lists_page_loads(): void
    {
        $this->get('/lists')->assertOk()->assertSee('No lists yet');
    }

    public function test_editing_keeps_the_order_and_adds_new_albums_last(): void
    {
        [$a, $b, $c] = $this->ids;
        $list = $this->makeList([$c, $a]);

        $this->actingAs($this->owner)->get("/lists/{$list->id}/edit")->assertOk()->assertSee('value="Rainy days"', false);
        $this->put("/lists/{$list->id}", ['title' => 'Sunny days', 'albums' => [$a, $b, $c]])->assertRedirect("/lists/{$list->id}");
        $this->assertSame([$c, $a, $b], $list->albumIds());
        $this->assertSame('Sunny days', $list->fresh()->title);

        $this->put("/lists/{$list->id}", ['title' => 'Sunny days']);
        $this->assertSame([], $list->albumIds());
    }

    public function test_albums_can_be_moved_up(): void
    {
        [$a, $b, $c] = $this->ids;
        $list = $this->makeList([$a, $b]);
        $this->actingAs($this->owner);

        $this->post("/lists/{$list->id}/albums/{$b}/up")->assertRedirect();
        $this->assertSame([$b, $a], $list->albumIds());
        $this->post("/lists/{$list->id}/albums/{$b}/up")->assertRedirect();
        $this->assertSame([$b, $a], $list->albumIds());
        $this->post("/lists/{$list->id}/albums/{$c}/up")->assertNotFound();
    }

    public function test_an_album_can_be_added_from_its_page_once(): void
    {
        [$a, $b] = $this->ids;
        $list = $this->makeList([$a]);

        $this->actingAs($this->owner)->get("/albums/{$b}")->assertSee('Add to list')->assertSee('Rainy days');
        $this->post("/albums/{$b}/lists", ['list_id' => $list->id]);
        $this->post("/albums/{$b}/lists", ['list_id' => $list->id])->assertRedirect("/lists/{$list->id}");
        $this->assertSame([$a, $b], $list->albumIds());
    }

    public function test_other_users_cannot_change_a_list(): void
    {
        [$a, $b] = $this->ids;
        $list = $this->makeList([$a, $b]);
        $this->actingAs(User::factory()->create());

        $this->get("/lists/{$list->id}/edit")->assertForbidden();
        $this->put("/lists/{$list->id}", ['title' => 'Mine'])->assertForbidden();
        $this->delete("/lists/{$list->id}")->assertForbidden();
        $this->post("/lists/{$list->id}/albums/{$b}/up")->assertForbidden();
        $this->post("/albums/{$b}/lists", ['list_id' => $list->id])->assertForbidden();
        $this->assertSame([$a, $b], $list->albumIds());
    }

    public function test_guests_cannot_create_or_change_lists(): void
    {
        $list = $this->makeList();

        $this->get('/lists/create')->assertRedirect('/login');
        $this->post('/lists', ['title' => 'X'])->assertRedirect('/login');
        $this->delete("/lists/{$list->id}")->assertRedirect('/login');
        $this->assertDatabaseCount('album_lists', 1);
    }

    public function test_owners_and_admins_can_delete_lists(): void
    {
        foreach ([$this->owner, User::factory()->admin()->create()] as $user) {
            $list = $this->makeList($this->ids);
            $this->actingAs($user)->delete("/lists/{$list->id}")->assertRedirect('/lists');
            $this->assertModelMissing($list);
        }
        $this->assertDatabaseCount('album_list_items', 0);
        $this->assertDatabaseCount('albums', 3);
    }

    public function test_deleting_an_album_removes_it_from_lists(): void
    {
        [$a, $b, $c] = $this->ids;
        $list = $this->makeList([$a, $b, $c]);
        Album::find($b)->delete();

        $this->assertSame([$a, $c], $list->albumIds());
    }

    public function test_invalid_lists_show_errors_and_keep_the_input(): void
    {
        $this->actingAs($this->owner)->from('/lists/create')->followingRedirects()
            ->post('/lists', ['title' => '', 'description' => 'Keep me', 'albums' => [$this->ids[1]]])
            ->assertSee('The title field is required.')
            ->assertSee('Keep me')
            ->assertSee('checked', false);

        $this->post('/lists', ['title' => 'X', 'albums' => [999]])->assertSessionHasErrors('albums.0');
        $this->assertDatabaseCount('album_lists', 0);
    }
}
