<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Genre;
use App\Models\Song;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SongFilterTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        foreach ([['Run', 'Joji', 2020, 'R&B'], ['Nights', 'Frank Ocean', 2016, 'R&B'], ['One', 'Metallica', 1989, 'Metal']] as [$title, $artist, $year, $genre]) {
            $album = Album::create(['title' => "{$title} LP", 'artist_id' => Artist::named($artist)->id, 'release_year' => $year]);
            $album->genres()->attach(Genre::named($genre));
            Song::create(['title' => $title, 'artist_id' => $album->artist_id, 'duration' => '3:00', 'album_id' => $album->id]);
        }
        Song::create(['title' => 'Loose', 'artist_id' => Artist::named('Joji')->id, 'duration' => '3:00']);
        Genre::named('Unused');
    }

    private function titles(string $query): array
    {
        return $this->get("/songs?{$query}")->assertOk()->viewData('songs')->pluck('title')->sort()->values()->all();
    }

    public function test_songs_can_be_filtered_by_genre_artist_and_decade(): void
    {
        $rnb = Genre::named('R&B')->id;
        $joji = Artist::named('Joji')->id;

        $this->assertSame(['Nights', 'Run'], $this->titles("genre={$rnb}"));
        $this->assertSame(['Loose', 'Run'], $this->titles("artist={$joji}"));
        $this->assertSame(['One'], $this->titles('decade=1980'));
        $this->assertSame(['Nights'], $this->titles("genre={$rnb}&decade=2010"));
        $this->assertSame([], $this->titles("artist={$joji}&decade=1980"));
        $this->get('/songs')->assertSee('1980s')->assertDontSee('Unused')->assertDontSee('Clear</a>', false);
    }

    public function test_filters_and_sorting_work_together(): void
    {
        $rnb = Genre::named('R&B')->id;
        foreach (['Nights' => 5, 'Run' => 3, 'One' => 4] as $title => $rating) {
            Song::firstWhere('title', $title)->ratings()->create(['user_id' => User::factory()->create()->id, 'rating' => $rating]);
        }

        $page = $this->get("/songs?sort=top&genre={$rnb}")->assertSee("?sort=top&amp;genre={$rnb}", false)->assertSee("href=\"/songs?genre={$rnb}\"", false)->assertSee('2 songs');
        $this->assertSame(['Nights', 'Run'], $page->viewData('songs')->pluck('title')->all());
    }

    public function test_nonsense_filters_are_ignored(): void
    {
        foreach (['genre=abc', 'genre[]=1', 'decade=-5', 'artist=', 'decade=99999999999999999999'] as $query) {
            $this->assertCount(4, $this->titles($query));
        }
    }
}
