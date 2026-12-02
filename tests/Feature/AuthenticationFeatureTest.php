<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_log_in_and_reaches_the_protected_dashboard(): void
    {
        $admin = User::factory()->create([
            'role' => 'admin',
            'password' => 'test-login-password',
        ]);

        $this->post(route('login'), [
            'login' => $admin->email,
            'password' => 'test-login-password',
        ])
            ->assertRedirectToRoute('admin.dashboard');

        $this->assertAuthenticatedAs($admin);
    }
}
