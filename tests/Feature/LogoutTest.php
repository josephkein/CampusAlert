<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LogoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_logout_succeeds_when_activity_logging_fails(): void
    {
        $user = $this->createUser('admin');

        ActivityLog::creating(function () {
            throw new \RuntimeException('Simulated activity log failure.');
        });

        try {
            $this->actingAs($user)
                ->post('/logout')
                ->assertRedirect('/login');

            $this->assertGuest();
            $this->assertDatabaseCount('activity_logs', 0);
        }
        finally {
            ActivityLog::flushEventListeners();
        }
    }

    public function test_responder_can_log_out(): void
    {
        $user = $this->createUser('responder');

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'action' => 'Logged Out',
            'description' => 'Logged out of the system.',
        ]);
    }

    public function test_admin_can_log_out(): void
    {
        $user = $this->createUser('admin');

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'action' => 'Logged Out',
            'description' => 'Logged out of the system.',
        ]);
    }

    private function createUser(string $role): User
    {
        return User::create([
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => $role . '@example.com',
            'role' => $role,
            'password' => 'test-password',
        ]);
    }
}
