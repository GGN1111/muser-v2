<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Review;
use App\Models\Song;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_popular_albums_come_from_real_reviews(): void
    {
        $plain = Album::create(['title' => 'Unrated One', 'artist_id' => Artist::named('A')->id, 'release_year' => 2020]);
        $loved = Album::create(['title' => 'Loved One', 'artist_id' => Artist::named('B')->id, 'release_year' => 2020]);
        Review::create(['user_id' => User::factory()->create()->id, 'album_id' => $loved->id, 'rating' => 5, 'content' => 'Yes']);

        $this->get('/')
            ->assertSeeInOrder(['Loved One', '5.0 / 5', 'Unrated One'])
            ->assertSee("/albums/{$plain->id}", false)
            ->assertDontSee('Midnight Static');
    }

    public function test_home_loads_without_albums(): void
    {
        $this->get('/')->assertOk()->assertSee('No songs yet')->assertSee('No albums yet')->assertSee('Browse Songs')->assertDontSee('Browse Albums');
    }

    public function test_popular_songs_are_ordered_by_ratings_and_songs_lead_the_menu(): void
    {
        $artist = Artist::named('Joji')->id;
        [$quiet, $loved] = array_map(fn ($title) => Song::create(['title' => $title, 'artist_id' => $artist, 'duration' => '3:00']), ['Quiet One', 'Loved One']);
        $loved->ratings()->create(['user_id' => User::factory()->create()->id, 'rating' => 4.5]);

        $this->get('/')->assertOk()
            ->assertSeeInOrder(['>Songs</a>', '>Albums</a>'], false)
            ->assertSeeInOrder(['Popular Songs', 'Loved One', '4.5 / 5', 'Quiet One', 'Popular Albums'])
            ->assertSee("href=\"/songs/{$quiet->id}\"", false);
    }

    public function test_the_featured_song_is_the_best_of_the_week(): void
    {
        $artist = Artist::named('Joji')->id;
        [$old, $week, $unrated] = array_map(fn ($title) => Song::create(['title' => $title, 'artist_id' => $artist, 'duration' => '3:00']), ['Old Favourite', 'This Week', 'Never Rated']);
        $user = User::factory()->create();
        $this->get('/')->assertSeeInOrder(['Just added', 'Rate this song']);

        $this->travel(-30)->days();
        $old->ratings()->create(['user_id' => $user->id, 'rating' => 5]);
        $this->travelBack();
        $this->get('/')->assertSeeInOrder(['Top rated so far', 'Old Favourite', 'Rate this song']);

        $week->ratings()->create(['user_id' => $user->id, 'rating' => 4]);
        $this->get('/')->assertSeeInOrder(['Top rated this week', 'This Week', 'Rate this song', 'Log. Rate. Review.']);
        $this->actingAs($user)->get('/')->assertDontSee('Log. Rate. Review.');
    }

    public function test_fresh_reviews_show_the_newest_written_ones(): void
    {
        $user = User::factory()->create();
        $artist = Artist::named('Joji')->id;
        $album = Album::create(['title' => 'Nectar', 'artist_id' => $artist, 'release_year' => 2020]);
        [$run, $quiet] = array_map(fn ($title) => Song::create(['title' => $title, 'artist_id' => $artist, 'duration' => '3:00']), ['Run', 'Quiet']);
        $this->get('/')->assertSee('No written reviews yet');

        Review::create(['user_id' => $user->id, 'album_id' => $album->id, 'rating' => 4, 'content' => 'Album words']);
        $quiet->ratings()->create(['user_id' => $user->id, 'rating' => 3]);
        $this->travel(1)->minutes();
        $run->ratings()->create(['user_id' => $user->id, 'rating' => 5, 'content' => 'Song <b>words</b>']);

        $this->get('/')->assertSeeInOrder(['Fresh reviews', 'Song <b>words</b>', 'Album words'])->assertDontSee('<b>words</b>', false);
    }

    public function test_only_the_home_header_is_see_through(): void
    {
        $this->get('/')->assertDontSee('bg-night border-b', false);
        $this->get('/songs')->assertSee('bg-night border-b', false);
    }

    public function test_the_home_footer_is_the_same_as_on_other_pages(): void
    {
        $footer = fn (string $page) => preg_match('/<footer.*?<\/footer>/s', $this->get($page)->getContent(), $found) ? $found[0] : null;
        $this->assertStringContainsString('belong to their respective owners', $footer('/'));
        $this->assertSame($footer('/songs'), $footer('/'));
    }

    public function test_a_song_page_shows_how_people_voted(): void
    {
        $song = Song::create(['title' => 'Run', 'artist_id' => Artist::named('Joji')->id, 'duration' => '3:00']);
        $this->get("/songs/{$song->id}")->assertOk()->assertDontSee('Votes:');
        foreach ([5, 5, 3.5] as $rating) {
            $song->ratings()->create(['user_id' => User::factory()->create()->id, 'rating' => $rating]);
        }

        $this->get("/songs/{$song->id}")->assertSee('Votes: 1 for 3.5, 2 for 5')->assertSee('from 3 ratings');
    }
}
