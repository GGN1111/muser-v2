<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_load(): void
    {
        foreach (['/', '/albums', '/songs', '/songs?sort=top', '/artists', '/genres', '/lists', '/about', '/services', '/team', '/contact', '/login', '/register', '/forgot-password'] as $page) {
            $this->get($page)->assertOk();
        }
    }

    public function test_guests_are_sent_to_login(): void
    {
        foreach (['/dashboard', '/profile', '/admin', '/admin/albums', '/admin/songs'] as $page) {
            $this->get($page)->assertRedirect('/login');
        }
    }

    public function test_navigation_links_to_login_and_account(): void
    {
        $this->get('/')->assertSee('href="/login"', false)->assertSee('href="/register"', false);

        $this->actingAs(User::factory()->create())->get('/')
            ->assertSee('href="/dashboard"', false)
            ->assertSee('action="/logout"', false)
            ->assertDontSee('href="/admin"', false);
    }

    public function test_regular_users_cannot_use_the_admin_area(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (['/admin', '/admin/albums', '/admin/songs', '/admin/artists', '/admin/genres'] as $page) {
            $this->get($page)->assertForbidden();
        }
        $this->post('/admin/albums', ['title' => 'X', 'artist' => 'Y', 'release_year' => 2020])->assertForbidden();
        $this->assertDatabaseCount('albums', 0);
    }

    public function test_registering_cannot_grant_admin(): void
    {
        $this->post('/register', [
            'name' => 'Sneaky',
            'email' => 'sneaky@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'is_admin' => 1,
        ]);

        $this->assertFalse(User::firstWhere('email', 'sneaky@example.com')->is_admin);
    }

    public function test_admins_land_on_the_admin_dashboard_after_login(): void
    {
        $admin = User::factory()->admin()->create();

        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])->assertRedirect('/admin');
        $this->get('/admin')->assertOk();
    }

    public function test_make_admin_command_promotes_a_user(): void
    {
        $user = User::factory()->create();

        $this->artisan('muser:make-admin', ['email' => $user->email])->assertSuccessful();
        $this->assertTrue($user->fresh()->is_admin);
        $this->artisan('muser:make-admin', ['email' => 'nobody@example.com'])->assertFailed();
    }
}
