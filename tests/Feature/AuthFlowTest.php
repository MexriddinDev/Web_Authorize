<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_opens(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_registered_user_can_login(): void
    {
        $user = User::factory()->create([
            'password' => bcrypt('secret123'),
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        $this->post('/login', [
            'email' => $user->email,
            'password' => 'secret123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticated();
    }
}
