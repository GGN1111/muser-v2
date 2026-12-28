<?php

namespace Tests\Feature;

use App\Models\Artist;
use App\Models\Song;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProfileExtrasTest extends TestCase
{
    use RefreshDatabase;

    private function png(): UploadedFile
    {
        return UploadedFile::fake()->createWithContent('me.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg=='));
    }

    private function songs(string ...$titles): array
    {
        return array_map(fn ($title) => Song::create(['title' => $title, 'artist_id' => Artist::named('Joji')->id, 'duration' => '3:00'])->id, $titles);
    }

    public function test_users_can_add_replace_and_remove_a_picture(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['username' => 'ana_b']);
        $save = fn (array $data = []) => $this->actingAs($user)->patch('/profile', $data + ['name' => 'Ana', 'username' => 'ana_b', 'email' => $user->email]);

        $this->actingAs($user)->get('/profile')->assertSee('multipart/form-data', false);
        $save(['image' => $this->png()])->assertSessionHasNoErrors();
        $first = $user->fresh()->image_path;
        Storage::disk('public')->assertExists($first);
        $this->get('/users/ana_b')->assertSee("storage/{$first}", false);

        $save()->assertSessionHasNoErrors();
        $this->assertSame($first, $user->fresh()->image_path);

        $save(['image' => $this->png()]);
        Storage::disk('public')->assertMissing($first);
        $save(['image' => UploadedFile::fake()->create('x.pdf', 5)])->assertSessionHasErrors('image');
        $this->assertNotNull($user->fresh()->image_path);

        $save(['remove_image' => 1]);
        $this->assertNull($user->fresh()->image_path);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_the_picture_goes_with_the_account(): void
    {
        Storage::fake('public');
        $user = User::factory()->create(['username' => 'ana_b']);
        [$song] = $this->songs('Run');
        $user->songRatings()->create(['song_id' => $song, 'rating' => 4]);
        $this->actingAs(User::factory()->admin()->create())
            ->put("/admin/users/{$user->id}", ['name' => 'Ana', 'username' => 'ana_b', 'email' => $user->email, 'image' => $this->png()])
            ->assertSessionHasNoErrors();
        $path = $user->fresh()->image_path;
        $this->get("/songs/{$song}")->assertSee($path, false);

        $user->fresh()->forceFill(['disabled_at' => now()])->save();
        foreach (["/songs/{$song}", '/users/ana_b'] as $page) {
            $this->get($page)->assertOk()->assertDontSee($path, false);
        }

        $user->fresh()->forceFill(['disabled_at' => null])->save();
        $this->actingAs($user->fresh())->delete('/profile', ['password' => 'password'])->assertRedirect('/');
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_favorite_songs_show_in_order_on_the_profile(): void
    {
        $user = User::factory()->create(['username' => 'ana_b']);
        [$run, $gimme, $daylight] = $this->songs('Run', 'Gimme Love', 'Daylight');
        $this->get('/users/ana_b')->assertDontSee('Favorite songs');
        $this->actingAs($user)->get('/users/ana_b')->assertSee('Pick up to four songs');

        $this->put('/profile/favorites', ['favorites' => [$daylight, '', $run, '']])->assertSessionHasNoErrors()->assertRedirect('/profile#favorites');
        $this->get('/users/ana_b')->assertSeeInOrder(['Favorite songs', 'Daylight', 'Run'])->assertDontSee('Gimme Love');
        $this->get('/profile')->assertSee("<option value=\"{$daylight}\" selected", false);

        $this->put('/profile/favorites', ['favorites' => [$run, $gimme]]);
        $this->assertSame(['Run', 'Gimme Love'], $user->favoriteSongs()->pluck('title')->all());

        Song::find($run)->delete();
        $this->assertSame(['Gimme Love'], $user->favoriteSongs()->pluck('title')->all());
        $this->put('/profile/favorites', ['favorites' => ['', '', '', '']])->assertSessionHasNoErrors();
        $this->assertDatabaseCount('favorite_songs', 0);
    }

    public function test_bad_favorites_are_refused(): void
    {
        $ids = $this->songs('A', 'B', 'C', 'D', 'E');
        $this->put('/profile/favorites', ['favorites' => $ids])->assertRedirect('/login');

        $this->actingAs(User::factory()->create());
        $this->put('/profile/favorites', ['favorites' => $ids])->assertSessionHasErrors('favorites');
        $this->put('/profile/favorites', ['favorites' => [$ids[0], $ids[0]]])->assertSessionHasErrors('favorites.1');
        $this->put('/profile/favorites', ['favorites' => [999]])->assertSessionHasErrors('favorites.0');
        $this->get('/profile')->assertOk();
        $this->put('/profile/favorites', ['favorites' => [[1]]])->assertSessionHasErrors('favorites.0');
        $this->get('/profile')->assertOk();
        $this->put('/profile/favorites')->assertSessionHasErrors('favorites');
        $this->assertDatabaseCount('favorite_songs', 0);
    }
}
