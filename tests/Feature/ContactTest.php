<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_message_is_saved_and_admins_can_read_and_delete_it(): void
    {
        $this->from('/contact')->followingRedirects()
            ->post('/contact', ['name' => 'Ana', 'email' => 'ana@example.com', 'message' => 'Add more jazz'])
            ->assertSee('Thanks, your message was sent.');

        $this->actingAs(User::factory()->create())->get('/admin/messages')->assertForbidden();
        $this->actingAs(User::factory()->admin()->create())->get('/admin/messages')->assertSee('Add more jazz');
        $this->delete('/admin/messages/1')->assertRedirect('/admin/messages');
        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_an_incomplete_message_shows_errors_and_keeps_the_input(): void
    {
        $this->from('/contact')->followingRedirects()
            ->post('/contact', ['name' => 'Ana', 'email' => 'nope', 'message' => ''])
            ->assertSee('The message field is required.')
            ->assertSee('value="Ana"', false);
    }

    public function test_messages_are_rate_limited(): void
    {
        $message = ['name' => 'Ana', 'email' => 'ana@example.com', 'message' => 'Hi'];
        for ($i = 0; $i < 5; $i++) {
            $this->post('/contact', $message)->assertRedirect();
        }
        $this->post('/contact', $message)->assertTooManyRequests();
    }
}
