<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\Artist;
use App\Models\Song;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PublicProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_show_the_username_and_never_the_name(): void
    {
        $user = User::factory()->create(['name' => 'Private Person', 'username' => 'night_owl']);
        $artist = Artist::named('Joji');
        $album = Album::create(['title' => 'Nectar', 'artist_id' => $artist->id, 'release_year' => 2020]);
        $song = Song::create(['title' => 'Run', 'artist_id' => $artist->id, 'album_id' => $album->id, 'duration' => '3:15']);
        $album->reviews()->create(['user_id' => $user->id, 'rating' => 4, 'content' => 'Good']);
        $song->ratings()->create(['user_id' => $user->id, 'rating' => 5, 'content' => 'Great']);
        $list = $user->songLists()->create(['title' => 'Mix']);

        $pages = ['/', "/songs/{$song->id}", "/albums/{$album->id}", '/lists', "/lists/{$list->id}", '/users/night_owl'];
        foreach ($pages as $page) {
            $this->get($page)->assertSee('@night_owl')->assertDontSee('Private Person');
        }
        foreach ([...$pages, '/dashboard', '/stats'] as $page) {
            $this->actingAs($user)->get($page)->assertSee('@night_owl')->assertDontSee('Private Person');
        }
    }

    public function test_anyone_can_see_a_profile_but_not_the_email(): void
    {
        $user = User::factory()->create(['name' => 'Ana', 'username' => 'ana_b', 'bio' => 'I like <b>vinyl</b>.']);
        $album = Album::create(['title' => 'Blonde', 'artist_id' => Artist::named('Frank Ocean')->id, 'release_year' => 2016]);
        $user->reviews()->create(['album_id' => $album->id, 'rating' => 5, 'content' => 'A classic']);
        $user->songLists()->create(['title' => 'Favourites']);

        $this->get('/users/ana_b')->assertOk()
            ->assertDontSee('Ana')->assertSee('@ana_b')->assertSee('I like <b>vinyl</b>.')->assertDontSee('<b>vinyl</b>', false)
            ->assertSee('A classic')->assertSee('Favourites')
            ->assertDontSee($user->email)->assertDontSee('Edit profile');
        $this->get('/users/ANA_B')->assertOk();
        $this->get('/users/nobody')->assertNotFound();
        $this->get("/albums/{$album->id}")->assertSee('href="/users/ana_b"', false);
        $this->actingAs($user)->get('/users/ana_b')->assertSee('Edit profile');
    }

    public function test_the_header_shows_the_username(): void
    {
        $user = User::factory()->create(['name' => 'Ana Real Name', 'username' => 'ana_b']);

        $this->actingAs($user)->get('/albums')->assertSee('@ana_b')->assertDontSee('Ana Real Name');
    }

    public function test_a_disabled_user_keeps_reviews_but_not_the_bio(): void
    {
        $user = User::factory()->create(['bio' => 'Buy my stuff']);
        $user->forceFill(['disabled_at' => now()])->save();

        $this->get("/users/{$user->username}")->assertOk()->assertDontSee('Buy my stuff');
    }

    public function test_users_can_change_their_username_and_bio(): void
    {
        User::factory()->create(['username' => 'taken']);
        $user = User::factory()->create(['username' => 'before']);
        $save = fn (array $data) => $this->actingAs($user)->patch('/profile', $data + ['name' => 'Ana', 'email' => $user->email, 'username' => 'before']);

        $save(['username' => ' @New_Name1 ', 'bio' => "Line one\nLine two"])->assertSessionHasNoErrors();
        $this->assertSame(['new_name1', "Line one\nLine two"], [$user->fresh()->username, $user->fresh()->bio]);

        // Saving your own username again is fine, and an empty bio clears it.
        $save(['username' => 'new_name1', 'bio' => ''])->assertSessionHasNoErrors();
        $this->assertNull($user->fresh()->bio);

        foreach (['', 'ab', str_repeat('a', 31), 'has space', 'dash-ed', 'émile', 'TAKEN', ['x']] as $bad) {
            $save(['username' => $bad])->assertSessionHasErrors('username');
        }
        $save(['bio' => str_repeat('a', 501)])->assertSessionHasErrors('bio');
        $this->assertSame('new_name1', $user->fresh()->username);
    }

    public function test_sign_up_needs_a_free_username(): void
    {
        User::factory()->create(['username' => 'taken']);
        $data = ['name' => 'Ana', 'email' => 'ana@example.com', 'password' => 'password', 'password_confirmation' => 'password'];

        $this->post('/register', $data)->assertSessionHasErrors('username');
        $this->post('/register', $data + ['username' => 'Taken'])->assertSessionHasErrors('username');
        $this->post('/register', $data + ['username' => 'Ana_B'])->assertSessionHasNoErrors();
        $this->assertSame('ana_b', User::firstWhere('email', 'ana@example.com')->username);
    }

    public function test_admins_can_edit_a_username_and_bio(): void
    {
        $user = User::factory()->create(['bio' => 'Rude']);
        $this->actingAs(User::factory()->admin()->create())
            ->put("/admin/users/{$user->id}", ['name' => 'Ana', 'username' => 'ana', 'bio' => '', 'email' => $user->email])
            ->assertSessionHasNoErrors();

        $this->assertSame(['ana', null], [$user->fresh()->username, $user->fresh()->bio]);
        $this->get('/admin/users')->assertSee('@ana');
    }

    public function test_usernames_are_made_from_names_without_clashes(): void
    {
        $make = fn (string $name, int $n) => User::create(['name' => $name, 'email' => "u{$n}@example.com", 'password' => 'password'])->username;

        $this->assertSame(['glenn_n', 'glenn_n2', 'user', 'user2'], [$make('Glenn N', 1), $make('Glenn N', 2), $make('G', 3), $make('!!', 4)]);
        $this->assertLessThanOrEqual(30, strlen($make(str_repeat('long name ', 20), 5)));
    }

    public function test_the_migration_gives_existing_accounts_a_username(): void
    {
        $migration = require database_path('migrations/2026_12_28_000009_add_username_and_bio_to_users_table.php');
        $migration->down();
        foreach (['Ana B', 'Ana B', '李'] as $i => $name) {
            DB::table('users')->insert(['name' => $name, 'email' => "old{$i}@example.com", 'password' => 'x']);
        }
        $migration->up();

        $names = User::orderBy('id')->pluck('username')->all();
        $this->assertSame(['ana_b', 'ana_b2'], array_slice($names, 0, 2));
        $this->assertGreaterThanOrEqual(2, strlen($names[2]));
        $this->assertCount(3, array_unique($names));
    }
}
