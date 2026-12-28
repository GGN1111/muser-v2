<?php

namespace Tests\Feature;

use App\Models\Artist;
use App\Models\Song;
use App\Models\SongRating;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SongRatingTest extends TestCase
{
    use RefreshDatabase;

    private Song $song;

    protected function setUp(): void
    {
        parent::setUp();
        $this->song = $this->song('Get You');
    }

    private function song(string $title): Song
    {
        return Song::create(['title' => $title, 'artist_id' => Artist::named('Daniel Caesar')->id, 'duration' => '4:38']);
    }

    public function test_guests_must_log_in_to_rate(): void
    {
        $this->get("/songs/{$this->song->id}")->assertOk()->assertSee('Log in to rate')->assertSee('review this song');
        $this->post("/songs/{$this->song->id}/ratings", ['rating' => 5])->assertRedirect('/login');
    }

    public function test_a_rating_needs_no_comment_and_can_be_updated(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post("/songs/{$this->song->id}/ratings", ['rating' => 3])->assertRedirect("/songs/{$this->song->id}#reviews");
        $this->post("/songs/{$this->song->id}/ratings", ['rating' => 5, 'content' => 'On repeat']);

        $this->assertSame(5.0, SongRating::sole()->rating);
        $this->get("/songs/{$this->song->id}")->assertSee('5.0 / 5')->assertSee('On repeat');
        $this->get('/dashboard')->assertSee('Get You')->assertSee('On repeat');

        $this->post("/songs/{$this->song->id}/ratings", ['rating' => 4]);
        $this->assertNull(SongRating::sole()->content);
    }

    public function test_bad_ratings_are_rejected(): void
    {
        $this->actingAs(User::factory()->create());

        foreach ([0, 6, 'great', null] as $rating) {
            $this->post("/songs/{$this->song->id}/ratings", ['rating' => $rating])->assertSessionHasErrors('rating');
        }
        $this->assertDatabaseCount('song_ratings', 0);
    }

    public function test_top_rated_songs_are_ordered_and_leave_out_unrated_ones(): void
    {
        $best = $this->song('Best Part');
        $this->song('Unrated Song');
        $user = User::factory()->create();
        $this->song->ratings()->create(['user_id' => $user->id, 'rating' => 3]);
        $best->ratings()->create(['user_id' => $user->id, 'rating' => 5]);

        $this->get('/songs?sort=top')->assertSeeInOrder(['Best Part', '5.0 / 5', 'Get You', '3.0 / 5'])->assertDontSee('Unrated Song');
        $this->get('/songs')->assertSee('Unrated Song');
    }

    public function test_only_the_author_or_an_admin_can_delete_a_rating(): void
    {
        $author = User::factory()->create();

        foreach ([$author, User::factory()->admin()->create()] as $user) {
            $rating = $this->song->ratings()->create(['user_id' => $author->id, 'rating' => 4]);
            $this->actingAs(User::factory()->create())->delete("/song-ratings/{$rating->id}")->assertForbidden();
            $this->actingAs($user)->delete("/song-ratings/{$rating->id}")->assertRedirect();
            $this->assertModelMissing($rating);
        }
    }
}
