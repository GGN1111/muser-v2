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

    /**
     * A song nobody has rated.
     */
    private function song(string $title, string $artist, ?Album $album = null): Song
    {
        return Song::create(['title' => $title, 'artist_id' => Artist::named($artist)->id, 'duration' => '3:00', 'album_id' => $album?->id]);
    }

    private function recommended(User $user): array
    {
        return (new Recommendations($user))->songs()->pluck('reason', 'title')->all();
    }

    public function test_songs_come_from_liked_artists_then_liked_genres(): void
    {
        $user = User::factory()->create();
        $nectar = $this->album('Nectar', 'Joji', ['R&B']);
        $this->rateSong($user, 'Joji', 5, $nectar);
        $this->song('Nights', 'Frank Ocean', $this->album('Blonde', 'Frank Ocean', ['R&B']));
        $this->song('Slow Dancing', 'Joji');
        $this->song('One', 'Metallica', $this->album('Justice', 'Metallica', ['Metal']));

        // Not the song called Song: it is already rated.
        $this->assertSame(['Slow Dancing' => 'Because you like Joji', 'Nights' => 'Because you like R&B'], $this->recommended($user));
    }

    public function test_disliked_and_middling_music_is_not_recommended(): void
    {
        $user = User::factory()->create();
        $this->review($user, $this->album('Bad', 'NIKI', ['Pop']), 1);
        $this->review($user, $this->album('Fine', 'Daniel Caesar', ['Soul']), 3);
        $this->review($user, $this->album('Great', 'Joji', ['R&B']), 4);
        $this->song('More NIKI', 'NIKI', $this->album('A', 'NIKI', ['R&B']));
        $this->song('More Daniel', 'Daniel Caesar', $this->album('B', 'Daniel Caesar', ['Soul']));

        $this->assertSame([], $this->recommended($user));
    }

    public function test_album_reviews_count_too(): void
    {
        $user = User::factory()->create();
        $nectar = $this->album('Nectar', 'Joji');
        $this->review($user, $nectar, 5);
        $this->song('Run', 'Joji', $nectar);

        $this->assertSame(['Run' => 'Because you like Joji'], $this->recommended($user));
    }

    public function test_one_artist_does_not_fill_the_row(): void
    {
        $user = User::factory()->create();
        $this->rateSong($user, 'Joji', 5);
        $this->rateSong($user, 'NIKI', 4);
        foreach (range(1, 7) as $n) {
            $this->song("Joji {$n}", 'Joji');
        }
        $this->song('Buzz', 'NIKI');

        $this->assertSame(['Joji 1', 'Joji 2', 'Buzz', 'Joji 3', 'Joji 4', 'Joji 5'], array_keys($this->recommended($user)));
    }

    public function test_the_home_page_recommends_only_to_signed_in_users(): void
    {
        $user = User::factory()->create();
        $this->get('/')->assertOk()->assertDontSee('Recommended for you');
        $this->actingAs($user)->get('/')->assertSee('Recommended for you')->assertSee('Nothing to suggest yet');

        $this->rateSong($user, 'Joji', 5);
        $this->song('Run', 'Joji');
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

    public function test_music_without_a_picture_gets_a_drawn_cover(): void
    {
        $album = $this->album('Nectar', 'Joji');
        $single = $this->song('Single', 'Joji');

        $this->assertStringStartsWith('data:image/svg+xml;base64,', $album->coverUrl());
        $this->assertSame($album->coverUrl(), $this->song('Run', 'Joji', $album)->coverUrl());
        $this->assertNotSame($album->coverUrl(), $single->coverUrl());
        $this->assertSame($single->coverUrl(), $single->fresh()->coverUrl());
        foreach (['/', '/songs', '/albums', "/albums/{$album->id}", "/songs/{$single->id}", '/artists'] as $page) {
            $this->get($page)->assertOk()->assertSee('data:image/svg+xml;base64,')->assertDontSee('placehold.co');
        }
    }

    public function test_pages_use_the_logo(): void
    {
        $this->get('/')->assertSee('/images/muser-mark.svg')->assertSee('/images/muser-logo.png');
        $this->actingAs(User::factory()->admin()->create())->get('/admin')->assertSee('/images/muser-mark.svg');
        $this->assertFileExists(public_path('images/muser-mark.svg'));
        $this->assertFileExists(public_path('images/muser-logo.png'));
    }
}
