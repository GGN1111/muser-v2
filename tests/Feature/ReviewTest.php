<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReviewTest extends TestCase
{
    use RefreshDatabase;

    private Album $album;

    protected function setUp(): void
    {
        parent::setUp();
        $this->album = Album::create(['title' => 'Blonde', 'artist_id' => Artist::named('Frank Ocean')->id, 'release_year' => 2016]);
    }

    private function review(User $user, int $rating = 4, string $content = 'Lovely record'): Review
    {
        return Review::create(['user_id' => $user->id, 'album_id' => $this->album->id, 'rating' => $rating, 'content' => $content]);
    }

    public function test_guests_must_log_in_to_review(): void
    {
        $this->post("/albums/{$this->album->id}/reviews", ['rating' => 5, 'content' => 'Hi'])->assertRedirect('/login');
        $this->get("/albums/{$this->album->id}")->assertSee('Log in to rate');
    }

    public function test_rate_and_review_buttons_lead_to_the_form(): void
    {
        $this->get('/albums')->assertSee("/albums/{$this->album->id}#review", false);
        $this->actingAs(User::factory()->create())->get("/albums/{$this->album->id}")
            ->assertSee('id="review"', false)
            ->assertSee("action=\"/albums/{$this->album->id}/reviews\"", false);
    }

    public function test_a_review_is_saved_shown_and_averaged(): void
    {
        $this->review(User::factory()->create(), 2);
        $user = User::factory()->create();

        $this->actingAs($user)->post("/albums/{$this->album->id}/reviews", ['rating' => 5, 'content' => 'A classic'])
            ->assertRedirect("/albums/{$this->album->id}#reviews");

        $this->get("/albums/{$this->album->id}")->assertSee('A classic')->assertSee('@'.$user->username)->assertSee('3.5 / 5');
        $this->get('/dashboard')->assertSee('Blonde')->assertSee('A classic');
    }

    public function test_reviewing_again_updates_the_same_review(): void
    {
        $this->actingAs($user = User::factory()->create());
        $this->review($user, 2);

        $this->post("/albums/{$this->album->id}/reviews", ['rating' => 5, 'content' => 'It grew on me']);

        $this->assertSame([5.0, 'It grew on me'], [Review::sole()->rating, Review::sole()->content]);
    }

    public function test_an_album_can_be_rated_without_a_review(): void
    {
        $this->actingAs($user = User::factory()->create());
        $url = "/albums/{$this->album->id}";

        $this->post("{$url}/reviews", ['rating' => 4.5])->assertSessionHasNoErrors();
        $this->assertSame([4.5, null], [Review::sole()->rating, Review::sole()->content]);
        foreach ([$url, '/dashboard', "/users/{$user->username}"] as $page) {
            $this->get($page)->assertOk()->assertSee('4.5 / 5');
        }

        // A review can be added later, and taken away again.
        $this->post("{$url}/reviews", ['rating' => 4.5, 'content' => 'Now with words']);
        $this->assertSame('Now with words', Review::sole()->content);
        $this->post("{$url}/reviews", ['rating' => 4.5, 'content' => '']);
        $this->assertNull(Review::sole()->content);
        $this->post("{$url}/reviews", ['rating' => 4, 'content' => str_repeat('a', 2001)])->assertSessionHasErrors('content');
    }

    public function test_bad_ratings_are_rejected(): void
    {
        $this->actingAs(User::factory()->create());

        foreach ([0, 6, 'great', null] as $rating) {
            $this->post("/albums/{$this->album->id}/reviews", ['rating' => $rating, 'content' => 'Hi'])->assertSessionHasErrors('rating');
        }
        $this->assertDatabaseCount('reviews', 0);
    }

    public function test_only_the_author_or_an_admin_can_delete_a_review(): void
    {
        $author = User::factory()->create();
        $review = $this->review($author);

        $this->actingAs(User::factory()->create())->delete("/reviews/{$review->id}")->assertForbidden();
        $this->actingAs($author)->delete("/reviews/{$review->id}")->assertRedirect();
        $this->assertModelMissing($review);

        $review = $this->review($author);
        $this->actingAs(User::factory()->admin()->create())->delete("/reviews/{$review->id}")->assertRedirect();
        $this->assertModelMissing($review);
    }

    public function test_review_text_is_escaped(): void
    {
        $this->review(User::factory()->create(), 3, '<script>alert(1)</script>');

        $this->get("/albums/{$this->album->id}")->assertDontSee('<script>alert(1)</script>', false);
    }
}
