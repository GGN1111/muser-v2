<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Genre;
use App\Models\Song;
use App\Models\User;
use App\Support\ListeningStats;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StatsTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    private int $made = 0;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    private function album(string $artist, array $genres = []): Album
    {
        $album = Album::create(['title' => 'Album '.++$this->made, 'artist_id' => Artist::named($artist)->id, 'release_year' => 2020]);
        $album->genres()->sync(array_map(fn ($name) => Genre::named($name)->id, $genres));

        return $album;
    }

    private function review(Album $album, int $rating, string $date, ?User $user = null): void
    {
        $this->travelTo($date);
        ($user ?? $this->user)->reviews()->create(['album_id' => $album->id, 'rating' => $rating, 'content' => 'x']);
        $this->travelBack();
    }

    private function rateSong(string $artist, int $rating, string $date, ?Album $album = null): void
    {
        $song = Song::create(['title' => 'Song', 'artist_id' => Artist::named($artist)->id, 'duration' => '3:00', 'album_id' => $album?->id]);
        $this->travelTo($date);
        $this->user->songRatings()->create(['song_id' => $song->id, 'rating' => $rating]);
        $this->travelBack();
    }

    /**
     * 2025: one album. 2026: two albums and two songs.
     */
    private function rateThings(): void
    {
        $nectar = $this->album('Joji', ['R&B', 'Pop']);
        $this->review($this->album('NIKI', ['Pop']), 1, '2025-12-31 12:00');
        $this->review($nectar, 5, '2026-01-10 12:00');
        $this->review($this->album('Frank Ocean', ['R&B']), 4, '2026-03-05 12:00');
        $this->rateSong('Joji', 5, '2026-03-20 12:00', $nectar);
        $this->rateSong('Joji', 2, '2026-03-21 12:00');
    }

    public function test_totals_and_scores_cover_the_chosen_year(): void
    {
        $this->rateThings();
        $stats = new ListeningStats($this->user);

        $this->assertSame([2026, 2025], $stats->years);
        $this->assertSame([2026, 2, 2, 4.0], [$stats->year, $stats->albumCount(), $stats->songCount(), $stats->average()]);
        $this->assertSame(['5 / 5' => 2, '4 / 5' => 1, '2 / 5' => 1], $stats->scores()->pluck('count', 'label')->filter()->all());
        $this->assertSame(['5 / 5', '4.5 / 5', '0.5 / 5'], [$stats->scores()[0]['label'], $stats->scores()[1]['label'], $stats->scores()[9]['label']]);

        $all = new ListeningStats($this->user, 'all');
        $this->assertSame([null, 3, 2, 3.4], [$all->year, $all->albumCount(), $all->songCount(), $all->average()]);
    }

    public function test_top_artists_and_genres_are_counted(): void
    {
        $this->rateThings();
        $stats = new ListeningStats($this->user, '2026');

        $this->assertSame(['Joji' => 3, 'Frank Ocean' => 1], $stats->topArtists()->pluck('count', 'label')->all());
        $this->assertSame([1, 2], [$stats->topArtists()[0]['albums'], $stats->topArtists()[0]['songs']]);
        // The song on Nectar counts for both of its genres. The song with no album has none.
        $this->assertSame(['R&B' => 3, 'Pop' => 2], $stats->topGenres()->pluck('count', 'label')->all());
    }

    public function test_the_timeline_is_by_month_or_by_year(): void
    {
        $this->rateThings();

        $months = (new ListeningStats($this->user, '2026'))->timeline();
        $this->assertSame([1, 0, 3, 0, 0, 0, 0, 0, 0, 0, 0, 0], $months->pluck('count')->all());
        $this->assertSame(['Jan', 'Dec'], [$months->first()['label'], $months->last()['label']]);

        $this->assertSame([2025 => 1, 2026 => 4], (new ListeningStats($this->user, 'all'))->timeline()->pluck('count', 'label')->all());
    }

    public function test_axis_marks_are_whole_numbers_that_reach_the_top(): void
    {
        foreach ([0, 1, 3, 4, 5, 9, 17, 41, 137, 5000] as $highest) {
            $ticks = ListeningStats::ticks($highest);
            $this->assertSame(0, $ticks[0]);
            $this->assertGreaterThanOrEqual($highest, end($ticks));
            $this->assertGreaterThan(0, end($ticks));
            $this->assertLessThanOrEqual(5, count($ticks));
        }
    }

    public function test_the_page_shows_the_stats_and_ignores_bad_years(): void
    {
        $this->rateThings();
        $this->actingAs($this->user);

        $this->get('/stats')->assertOk()->assertSee('Ratings by month in 2026')->assertSee('4.0 / 5')->assertSee('Joji')->assertDontSee('NIKI');
        $this->get('/stats?year=2025')->assertSee('Ratings by month in 2025')->assertSee('NIKI');
        $this->get('/stats?year=all')->assertSee('Ratings by year')->assertSee('NIKI')->assertSee('Frank Ocean');
        foreach (['year=1999', 'year=abc', 'year[]=1'] as $query) {
            $this->get("/stats?{$query}")->assertOk()->assertSee('Ratings by month in 2026');
        }
        $this->get('/dashboard')->assertSee('href="/stats"', false);
    }

    public function test_stats_are_private_to_each_user(): void
    {
        $this->rateThings();
        auth()->logout();
        $this->get('/stats')->assertRedirect('/login');

        $this->actingAs(User::factory()->create())->get('/stats')->assertOk()->assertSee('Nothing to show yet')->assertDontSee('Joji');
    }
}
