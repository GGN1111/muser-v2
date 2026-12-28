<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Song;
use App\Support\Search;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SearchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach (['Nectar' => 'Joji', 'Blonde' => 'Frank Ocean', 'Superclean' => 'The Marías', '100% Real' => 'Björk'] as $title => $artist) {
            $album = Album::create(['title' => $title, 'artist_id' => Artist::named($artist)->id, 'release_year' => 2020]);
            Song::create(['title' => "{$title} Song", 'artist_id' => $album->artist_id, 'album_id' => $album->id, 'duration' => '3:00']);
        }
    }

    private function albums(string $text): array
    {
        return (new Search($text))->albums()->pluck('title')->all();
    }

    public function test_titles_and_artists_match_in_any_order(): void
    {
        $this->assertSame(['Nectar'], $this->albums('NECT'));
        $this->assertSame(['Nectar'], $this->albums('nectar  joji'));
        $this->assertSame(['Nectar'], $this->albums('joji nectar'));
        $this->assertSame([], $this->albums('joji blonde'));
        $this->assertSame(['Joji'], (new Search('joji'))->artists()->pluck('name')->all());
        $this->assertSame(['Blonde Song'], (new Search('ocean'))->songs()->pluck('title')->all());
    }

    public function test_accents_do_not_matter_and_symbols_are_plain_text(): void
    {
        $this->assertSame(['Superclean'], $this->albums('marias'));
        $this->assertSame(['Superclean'], $this->albums('MARÍAS'));
        $this->assertSame(['100% Real'], $this->albums('bjork'));
        $this->assertSame(['100% Real'], $this->albums('%'));
        $this->assertSame([], $this->albums('_'));
    }

    public function test_names_that_start_with_the_search_come_first(): void
    {
        $id = Artist::named('Joji')->id;
        Album::create(['title' => 'A Blonde Day', 'artist_id' => $id, 'release_year' => 2020]);

        $this->assertSame(['Blonde', 'A Blonde Day'], $this->albums('blonde'));
    }

    public function test_the_page_handles_results_nothing_and_odd_input(): void
    {
        $this->get('/search?q=joji')->assertOk()->assertSee('Artists (1)')->assertSee('Albums (1)')->assertSee('Songs (1)')->assertDontSee('Blonde');
        $this->get('/search?q=zzz')->assertOk()->assertSee('Nothing found for');
        $this->get('/search?q='.urlencode('<script>x</script>'))->assertOk()->assertDontSee('<script>x</script>', false);
        foreach (['', '?q=', '?q=%20', '?q[]=a'] as $query) {
            $this->get("/search{$query}")->assertOk()->assertSee('Type the name of')->assertDontSee('Nectar');
        }
        $this->get('/')->assertSee('action="/search"', false);
    }

    public function test_long_results_are_cut_with_a_note(): void
    {
        $id = Artist::named('Joji')->id;
        foreach (range(10, 30) as $n) {
            Album::create(['title' => "Many {$n}", 'artist_id' => $id, 'release_year' => 2020]);
        }

        $this->get('/search?q=many')->assertSee('Albums (21)')->assertSee('Many 29')->assertDontSee('Many 30')->assertSee('Only the first 20');
    }
}
