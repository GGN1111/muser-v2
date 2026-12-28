<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Song;
use App\Models\User;
use App\Support\ListeningStats;
use App\Support\Rating;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class HalfRatingTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private Album $album;

    private Song $song;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
        $artist = Artist::named('Joji')->id;
        $this->album = Album::create(['title' => 'Nectar', 'artist_id' => $artist, 'release_year' => 2020]);
        $this->song = Song::create(['title' => 'Run', 'artist_id' => $artist, 'album_id' => $this->album->id, 'duration' => '3:15']);
    }

    public function test_every_half_step_can_be_given_to_albums_and_songs(): void
    {
        $this->actingAs($this->user);
        $this->assertCount(10, Rating::WORDS);

        foreach (range(0.5, 5, 0.5) as $score) {
            $this->post("/albums/{$this->album->id}/reviews", ['rating' => (string) $score, 'content' => 'x'])->assertSessionHasNoErrors();
            $this->post("/songs/{$this->song->id}/ratings", ['rating' => (string) $score])->assertSessionHasNoErrors();
            $this->assertSame([$score, $score], [$this->user->reviews()->sole()->rating, $this->user->songRatings()->sole()->rating]);
        }
    }

    public function test_other_scores_are_refused(): void
    {
        $this->actingAs($this->user);

        foreach (['', 0, 0.25, 4.7, 5.5, -1, 'abc', [4]] as $score) {
            $this->post("/albums/{$this->album->id}/reviews", ['rating' => $score, 'content' => 'x'])->assertSessionHasErrors('rating');
            $this->post("/songs/{$this->song->id}/ratings", ['rating' => $score])->assertSessionHasErrors('rating');
        }
        $this->assertSame([0, 0], [$this->user->reviews()->count(), $this->user->songRatings()->count()]);
    }

    public function test_halves_show_on_pages_averages_and_stats(): void
    {
        $this->user->reviews()->create(['album_id' => $this->album->id, 'rating' => 4.5, 'content' => 'x']);
        $this->user->songRatings()->create(['song_id' => $this->song->id, 'rating' => 5]);

        $this->get("/albums/{$this->album->id}")->assertSee('4.5 / 5');
        $this->get("/users/{$this->user->username}")->assertSee('4.5 / 5')->assertSee('5 / 5')->assertDontSee('5.0 / 5');
        $this->assertSame(['5 / 5' => 1, '4.5 / 5' => 1], (new ListeningStats($this->user))->scores()->pluck('count', 'label')->filter()->all());
    }

    public function test_the_form_uses_the_record_and_starts_at_your_rating(): void
    {
        $this->get("/albums/{$this->album->id}")->assertDontSee('id="record"', false);

        $this->actingAs($this->user);
        $this->get("/albums/{$this->album->id}")->assertSee('id="record"', false)->assertSee('step="0.5" value="0"', false)->assertDontSee('<select id="rating"', false);

        $this->user->songRatings()->create(['song_id' => $this->song->id, 'rating' => 3.5]);
        $this->get("/songs/{$this->song->id}")->assertSee('step="0.5" value="3.5"', false);
    }

    public function test_the_migration_keeps_ratings_and_the_one_per_person_rule(): void
    {
        $migration = require database_path('migrations/2026_12_28_000010_allow_half_ratings.php');
        $this->user->reviews()->create(['album_id' => $this->album->id, 'rating' => 4, 'content' => 'Kept']);
        $migration->down();
        $migration->up();

        $this->assertSame([4.0, 'Kept'], [$this->user->reviews()->sole()->rating, $this->user->reviews()->sole()->content]);
        $this->assertTrue(Schema::hasIndex('reviews', ['user_id', 'album_id'], 'unique'));
        $this->assertTrue(Schema::hasIndex('song_ratings', ['user_id', 'song_id'], 'unique'));
        $this->assertCount(2, Schema::getForeignKeys('reviews'));
        $this->assertSame([], DB::select('PRAGMA foreign_key_check'));
    }
}
