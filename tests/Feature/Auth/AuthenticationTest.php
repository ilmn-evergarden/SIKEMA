<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }

    public function test_users_can_authenticate_using_the_login_screen(): void
    {
        // Test Admin redirect
        $admin = User::factory()->create(['role' => 'admin']);
        $response1 = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);
        $this->assertAuthenticatedAs($admin);
        $response1->assertRedirect(route('admin.dashboard', absolute: false));

        // Logout
        $this->post('/logout');
        $this->assertGuest();

        // Test Owner redirect
        $owner = User::factory()->create(['role' => 'owner']);
        $response2 = $this->post('/login', [
            'email' => $owner->email,
            'password' => 'password',
        ]);
        $this->assertAuthenticatedAs($owner);
        $response2->assertRedirect(route('owner.dashboard', absolute: false));
    }

    public function test_users_can_not_authenticate_with_invalid_password(): void
    {
        $user = User::factory()->create();

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_users_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $this->assertGuest();
        $response->assertRedirect('/');
    }
}
