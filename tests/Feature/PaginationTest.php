<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\AlbumList;
use App\Models\Artist;
use App\Models\Genre;
use App\Models\Song;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaginationTest extends TestCase
{
    use RefreshDatabase;

    private function songs(int $count): Artist
    {
        $artist = Artist::named('Joji');
        foreach (range(1, $count) as $i) {
            Song::create(['title' => "Song {$i}.", 'artist_id' => $artist->id, 'duration' => '3:00']);
        }

        return $artist;
    }

    public function test_songs_have_25_on_a_page_and_none_is_lost_or_repeated(): void
    {
        $this->freezeTime(); // Songs of one album are added in the same second
        $this->songs(60);

        $seen = collect([1, 2, 3])->flatMap(fn ($page) => $this->get("/songs?page={$page}")->viewData('songs')->pluck('id'));
        $this->assertSame([60, 60], [$seen->count(), $seen->unique()->count()]);
        $this->get('/songs')->assertSee('Song 25.')->assertDontSee('Song 26.')->assertSee('Page 1 of 3')->assertSee('page=2', false);
    }

    public function test_pages_keep_the_filters_and_go_on_counting_ranks(): void
    {
        $artist = $this->songs(30);
        $user = User::factory()->create();
        Song::all()->each(fn ($song) => $song->ratings()->create(['user_id' => $user->id, 'rating' => 4]));

        $this->get("/songs?sort=top&artist={$artist->id}")
            ->assertSee("sort=top&amp;artist={$artist->id}&amp;page=2", false)->assertSee('30 songs');
        $this->get('/songs?sort=top&page=2')->assertSeeInOrder(['>26<', '>30<'], false)->assertDontSee('>1</span>', false);
    }

    public function test_a_page_past_the_end_shows_the_last_page(): void
    {
        $this->songs(30);
        $this->get('/songs?page=99')->assertOk()->assertSee('Page 2 of 2')->assertSee('Song 30.');
        $this->get('/songs?page=abc')->assertOk()->assertSee('Page 1 of 2');
    }

    public function test_albums_artists_and_lists_have_24_on_a_page(): void
    {
        $user = User::factory()->create();
        foreach (range(10, 34) as $i) {
            $artist = Artist::named("Name {$i}");
            Album::create(['title' => "Name {$i}", 'artist_id' => $artist->id, 'release_year' => 2020]);
            AlbumList::forceCreate(['title' => "Name {$i}", 'user_id' => $user->id]);
        }

        foreach (['albums' => ['Name 10', 'Name 34'], 'artists' => ['Name 10', 'Name 34'], 'lists' => ['Name 34', 'Name 10']] as $page => [$first, $last]) {
            $this->get("/{$page}")->assertSee($first)->assertDontSee($last)->assertSee('Page 1 of 2');
            $this->get("/{$page}?page=2")->assertSee($last)->assertDontSee($first);
        }
    }

    public function test_admin_lists_have_50_on_a_page(): void
    {
        $this->freezeTime();
        $this->actingAs(User::factory()->admin()->create(['name' => 'Aaa']));
        User::factory(50)->create();
        foreach (range(1, 51) as $i) {
            $artist = Artist::named("Name {$i}.");
            Genre::named("Name {$i}.");
            Song::create(['title' => "Name {$i}.", 'artist_id' => $artist->id, 'duration' => '3:00']);
            Album::create(['title' => "Name {$i}.", 'artist_id' => $artist->id, 'release_year' => 2020]);
        }

        foreach (['songs' => 'songs', 'albums' => 'albums', 'artists' => 'items', 'genres' => 'items', 'users' => 'users'] as $page => $list) {
            $seen = collect([1, 2])->map(fn ($number) => $this->get("/admin/{$page}?page={$number}")->assertSee("Page {$number} of 2")->viewData($list)->pluck('id'));
            $this->assertSame([50, 1], $seen->map->count()->all(), $page);
            $this->assertCount(51, $seen->flatten()->unique(), $page);
        }
        $this->get('/admin/albums')->assertSee('Name 51.'); // The newest is on the first page
    }

    public function test_deleting_keeps_the_admin_on_the_same_page(): void
    {
        $this->songs(52);
        $genre = Genre::named('Pop');
        $album = Album::create(['title' => 'Nectar', 'artist_id' => Artist::sole()->id, 'release_year' => 2020]);
        $this->actingAs(User::factory()->admin()->create());

        foreach (['songs' => Song::latest('id')->first(), 'albums' => $album, 'genres' => $genre] as $page => $item) {
            $this->from("/admin/{$page}?page=2")->delete("/admin/{$page}/{$item->id}")->assertRedirect("/admin/{$page}?page=2");
            $this->assertModelMissing($item);
        }
    }

    public function test_a_short_list_has_no_page_links(): void
    {
        $this->songs(25);
        $this->get('/songs')->assertDontSee('aria-label="Pages"', false);
    }
}
