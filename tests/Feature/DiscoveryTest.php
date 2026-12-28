<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Genre;
use App\Models\Song;
use App\Models\User;
use App\Support\Recommendations;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DiscoveryTest extends TestCase
{
    use RefreshDatabase;

    private function album(string $title, string $artist, array $genres = []): Album
    {
        $album = Album::create(['title' => $title, 'artist_id' => Artist::named($artist)->id, 'release_year' => 2020]);
        $album->genres()->sync(array_map(fn ($name) => Genre::named($name)->id, $genres));

        return $album;
    }

    private function review(User $user, Album $album, int $rating): void
    {
        $user->reviews()->create(['album_id' => $album->id, 'rating' => $rating, 'content' => 'x']);
    }

    private function rateSong(User $user, string $artist, int $rating, ?Album $album = null): void
    {
        $song = Song::create(['title' => 'Song', 'artist_id' => Artist::named($artist)->id, 'duration' => '3:00', 'album_id' => $album?->id]);
        $user->songRatings()->create(['song_id' => $song->id, 'rating' => $rating]);
    }

    private function recommended(User $user): array
    {
        return (new Recommendations($user))->albums()->pluck('reason', 'title')->all();
    }

    public function test_albums_come_from_liked_artists_then_liked_genres(): void
    {
        $user = User::factory()->create();
        $this->review($user, $this->album('Nectar', 'Joji', ['R&B']), 5);
        $this->album('Blonde', 'Frank Ocean', ['R&B']);
        $this->album('Ballads 1', 'Joji');
        $this->album('Unrelated', 'Metallica', ['Metal']);

        // Not Nectar: it is already reviewed.
        $this->assertSame(['Ballads 1' => 'Because you like Joji', 'Blonde' => 'Because you like R&B'], $this->recommended($user));
    }

    public function test_disliked_and_middling_music_is_not_recommended(): void
    {
        $user = User::factory()->create();
        $this->review($user, $this->album('Bad', 'NIKI', ['Pop']), 1);
        $this->review($user, $this->album('Fine', 'Daniel Caesar', ['Soul']), 3);
        $this->review($user, $this->album('Great', 'Joji', ['R&B']), 4);
        $this->album('More NIKI', 'NIKI', ['R&B']);
        $this->album('More Daniel', 'Daniel Caesar', ['Soul']);

        $this->assertSame([], $this->recommended($user));
    }

    public function test_song_ratings_count_too(): void
    {
        $user = User::factory()->create();
        $nectar = $this->album('Nectar', 'Joji', ['R&B']);
        $this->rateSong($user, 'Joji', 5, $nectar);
        $this->rateSong($user, 'NIKI', 4);
        $this->album('Moonchild', 'NIKI');

        $this->assertSame(['Nectar' => 'Because you like Joji', 'Moonchild' => 'Because you like NIKI'], $this->recommended($user));
    }

    public function test_the_home_page_recommends_only_to_signed_in_users(): void
    {
        $user = User::factory()->create();
        $this->get('/')->assertOk()->assertDontSee('Recommended for you');
        $this->actingAs($user)->get('/')->assertSee('Recommended for you')->assertSee('Nothing to suggest yet');

        $this->review($user, $this->album('Nectar', 'Joji'), 5);
        $this->album('Ballads 1', 'Joji');
        $this->get('/')->assertSee('Because you like Joji')->assertDontSee('Nothing to suggest yet');
        $this->actingAs(User::factory()->create())->get('/')->assertDontSee('Because you like Joji');
    }

    public function test_trending_counts_people_first_and_only_recent_ratings(): void
    {
        [$one, $two] = User::factory()->count(2)->create();

        $this->travel(-31)->days();
        $this->review($one, $this->album('Old', 'Frank Ocean'), 5);
        $this->travelBack();

        // Three ratings from one person rank below two from different people.
        foreach (range(1, 3) as $ignored) {
            $this->rateSong($one, 'Joji', 5);
        }
        $this->review($one, $this->album('Moonchild', 'NIKI'), 4);
        $this->rateSong($two, 'NIKI', 2);

        $this->assertSame(['NIKI', 'Joji'], Artist::trending()->pluck('name')->all());
        $this->assertSame(['NIKI'], Artist::trending(limit: 1)->pluck('name')->all());
        $this->get('/artists')->assertOk()->assertSee('2 ratings from 2 people')->assertSee('3 ratings from 1 person');
    }

    public function test_trending_is_hidden_when_nothing_was_rated(): void
    {
        $this->album('Nectar', 'Joji');
        $this->get('/artists')->assertOk()->assertSee('Joji')->assertDontSee('Trending');
    }

    public function test_pages_use_the_logo(): void
    {
        $this->get('/')->assertSee('/images/muser-mark.svg')->assertSee('/images/muser-logo.png');
        $this->actingAs(User::factory()->admin()->create())->get('/admin')->assertSee('/images/muser-mark.svg');
        $this->assertFileExists(public_path('images/muser-mark.svg'));
        $this->assertFileExists(public_path('images/muser-logo.png'));
    }
}
