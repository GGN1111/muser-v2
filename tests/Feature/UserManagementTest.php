<?php

namespace Tests\Feature;

use App\Models\Album;
use App\Models\Artist;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs($this->admin = User::factory()->admin()->create());
    }

    public function test_admins_can_add_users(): void
    {
        $this->get('/admin/users/create')->assertOk();
        $this->post('/admin/users', ['name' => 'Ana', 'username' => 'ana', 'email' => 'ana@example.com', 'password' => 'password', 'is_admin' => 1])
            ->assertRedirect('/admin/users');

        $ana = User::firstWhere('email', 'ana@example.com');
        $this->assertTrue($ana->is_admin);
        $this->assertTrue(Hash::check('password', $ana->password));
        $this->get('/admin/users')->assertSee('ana@example.com')->assertDontSee($ana->password);
    }

    public function test_admins_can_edit_users_and_an_empty_password_keeps_the_old_one(): void
    {
        $user = User::factory()->create();
        $this->get("/admin/users/{$user->id}/edit")->assertOk()->assertSee($user->email);

        $this->put("/admin/users/{$user->id}", ['name' => 'Renamed', 'username' => 'renamed', 'email' => $user->email, 'password' => ''])->assertSessionHasNoErrors();
        $this->assertSame('Renamed', $user->fresh()->name);
        $this->assertTrue(Hash::check('password', $user->fresh()->password));

        $this->put("/admin/users/{$user->id}", ['name' => 'Renamed', 'username' => 'renamed', 'email' => $user->email, 'password' => 'brand-new-one']);
        $this->assertTrue(Hash::check('brand-new-one', $user->fresh()->password));
    }

    public function test_invalid_users_are_rejected(): void
    {
        $this->post('/admin/users', ['name' => '', 'email' => $this->admin->email, 'password' => 'short'])
            ->assertSessionHasErrors(['name', 'email', 'password']);
        $this->post('/admin/users', ['name' => 'X', 'username' => 'xxx', 'email' => 'x@example.com'])->assertSessionHasErrors('password');
        $this->assertDatabaseCount('users', 1);
    }

    public function test_disabled_users_are_logged_out_and_cannot_log_in_but_keep_their_reviews(): void
    {
        $user = User::factory()->create();
        $album = Album::create(['title' => 'Blonde', 'artist_id' => Artist::named('Frank Ocean')->id, 'release_year' => 2016]);
        $user->reviews()->create(['album_id' => $album->id, 'rating' => 5, 'content' => 'Still here']);
        $data = ['name' => $user->name, 'username' => $user->username, 'email' => $user->email];

        $this->put("/admin/users/{$user->id}", $data + ['disabled' => 1]);
        $this->get('/admin/users')->assertSee('Disabled');

        $this->actingAs($user->fresh())->get('/dashboard')->assertRedirect('/login');
        $this->assertGuest();
        $this->followingRedirects()->post('/login', ['email' => $user->email, 'password' => 'password'])->assertSee('This account has been disabled.');
        $this->assertGuest();
        $this->get("/albums/{$album->id}")->assertSee('Still here');

        $this->actingAs($this->admin)->put("/admin/users/{$user->id}", $data);
        $this->actingAs($user->fresh())->get('/dashboard')->assertOk();
    }

    public function test_admins_cannot_lock_themselves_out(): void
    {
        $this->put("/admin/users/{$this->admin->id}", ['name' => 'Boss', 'username' => 'boss', 'email' => $this->admin->email, 'disabled' => 1])
            ->assertSessionHasNoErrors();

        $admin = $this->admin->fresh();
        $this->assertSame('Boss', $admin->name);
        $this->assertTrue($admin->is_admin);
        $this->assertNull($admin->disabled_at);
    }

    public function test_regular_users_cannot_manage_users(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->get('/admin/users')->assertForbidden();
        $this->post('/admin/users', [])->assertForbidden();
        $this->put("/admin/users/{$user->id}", ['name' => 'X', 'email' => $user->email, 'is_admin' => 1])->assertForbidden();
        $this->assertFalse($user->fresh()->is_admin);
    }
}
