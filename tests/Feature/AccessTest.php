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
        foreach (['/', '/albums', '/songs', '/songs?sort=top', '/artists', '/genres', '/lists', '/about', '/team', '/contact', '/login', '/register', '/forgot-password'] as $page) {
            $this->get($page)->assertOk();
        }
    }

    public function test_account_pages_use_the_muser_layout(): void
    {
        $pages = ['/login' => 'Log in', '/register' => 'Sign up', '/forgot-password' => 'Forgot password', '/reset-password/token' => 'Reset password'];
        foreach ($pages as $page => $title) {
            $this->get($page)->assertOk()->assertSee("<title>Muser - {$title}</title>", false)->assertSee('href="/albums"', false);
        }

        $this->actingAs(User::factory()->unverified()->create());
        foreach (['/profile' => 'Profile', '/confirm-password' => 'Confirm password', '/verify-email' => 'Verify your email'] as $page => $title) {
            $this->get($page)->assertOk()->assertSee("<title>Muser - {$title}</title>", false)->assertSee('href="/albums"', false);
        }
    }

    public function test_services_are_part_of_the_home_page(): void
    {
        $this->get('/services')->assertRedirect('/#services');
        $this->get('/')->assertSee('id="services"', false)->assertDontSee('href="/services"', false)
            ->assertSeeInOrder(['Muser lets you', 'Popular Songs'])
            ->assertSee('Collect albums into lists')->assertDontSee('laylist')->assertDontSee('iscussion');
        $this->actingAs(User::factory()->create())->get('/')->assertSeeInOrder(['Popular Songs', 'Muser lets you']);
    }

    public function test_guests_are_sent_to_login(): void
    {
        foreach (['/dashboard', '/profile', '/admin', '/admin/albums', '/admin/songs'] as $page) {
            $this->get($page)->assertRedirect('/login');
        }
    }

    public function test_navigation_links_to_login_and_account(): void
    {
        $this->get('/')->assertSee('href="/login"', false)->assertDontSee('Sign up');
        $this->get('/login')->assertSee('New to Muser?')->assertSee('href="'.route('register').'"', false);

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
            'username' => 'sneaky',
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
