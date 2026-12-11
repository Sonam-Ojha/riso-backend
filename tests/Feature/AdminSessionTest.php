<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_an_admin_can_sign_in_and_end_the_session(): void
    {
        $member = User::factory()->create();
        $admin = User::factory()->create(['is_admin' => true]);

        $this->postJson('/api/admin/login', ['email' => $member->email, 'password' => 'password'])
            ->assertUnauthorized();
        $this->assertGuest();

        $this->postJson('/api/admin/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertOk()
            ->assertJsonPath('user.email', $admin->email);
        $this->assertAuthenticatedAs($admin);

        $this->getJson('/api/admin/session')->assertJsonPath('user.email', $admin->email);
        $this->postJson('/api/admin/logout')->assertOk()->assertJsonPath('user', null);
        $this->assertGuest();
    }

    public function test_repeated_invalid_credentials_are_throttled(): void
    {
        $credentials = ['email' => 'unknown@example.com', 'password' => 'incorrect'];

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson('/api/admin/login', $credentials)->assertUnauthorized();
        }

        $this->postJson('/api/admin/login', $credentials)->assertTooManyRequests();
    }
}
