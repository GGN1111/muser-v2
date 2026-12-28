<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_popular_albums_come_from_real_reviews(): void
    {
        $plain = Album::create(['title' => 'Unrated One', 'artist' => 'A', 'release_year' => 2020]);
        $loved = Album::create(['title' => 'Loved One', 'artist' => 'B', 'release_year' => 2020]);
        Review::create(['user_id' => User::factory()->create()->id, 'album_id' => $loved->id, 'rating' => 5, 'content' => 'Yes']);

        $this->get('/')
            ->assertSeeInOrder(['Loved One', '5.0 / 5', 'Unrated One'])
            ->assertSee("/albums/{$plain->id}", false)
            ->assertDontSee('Midnight Static');
    }

    public function test_home_loads_without_albums(): void
    {
        $this->get('/')->assertOk()->assertSee('No albums yet');
    }

    public function test_lists_show_the_curator_name(): void
    {
        $this->get('/lists')->assertSee('by @mara_r')->assertDontSee('$list[', false);
    }
}
