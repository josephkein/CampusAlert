<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthenticationRateLimitTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $email): User
    {
        return User::create([
            'first_name' => 'Test', 'last_name' => 'Responder',
            'email' => $email, 'role' => 'responder', 'password' => 'test-password',
        ]);
    }

    public function test_array_passwords_are_rejected_for_existing_and_missing_accounts(): void
    {
        $user = $this->user('responder@example.com');

        foreach ([$user->email, 'missing@example.com'] as $email) {
            $this->postJson('/login', [
                'email' => $email,
                'password' => ['test-password'],
            ])->assertUnprocessable()->assertJsonValidationErrors('password');

            $this->assertGuest();
        }

        $this->assertDatabaseCount('activity_logs', 0);
    }

    public function test_login_fields_must_be_strings_within_the_length_limit(): void
    {
        $user = $this->user('responder@example.com');

        $this->postJson('/login', [
            'email' => [$user->email],
            'password' => 12345678,
        ])->assertUnprocessable()->assertJsonValidationErrors(['email', 'password']);

        $this->postJson('/login', [
            'email' => str_repeat('a', 256) . '@example.com',
            'password' => str_repeat('a', 256),
        ])->assertUnprocessable()->assertJsonValidationErrors(['email', 'password']);

        $this->assertGuest();
    }

    public function test_login_succeeds_when_activity_logging_fails(): void
    {
        $user = $this->user('responder@example.com');

        ActivityLog::creating(function () {
            throw new \RuntimeException('Simulated activity log failure.');
        });

        try {
            $this->postJson('/login', [
                'email' => $user->email,
                'password' => 'test-password',
            ])->assertOk()
                ->assertJsonPath('success', true)
                ->assertJsonPath('redirect', route('responder.dashboard'));

            $this->assertAuthenticatedAs($user);
            $this->assertDatabaseCount('activity_logs', 0);
        }
        finally {
            ActivityLog::flushEventListeners();
        }
    }

    public function test_successful_login_clears_the_account_failure_counter(): void
    {
        $user = $this->user('responder@example.com');
        $wrong = ['email' => $user->email, 'password' => 'wrong-password'];
        $this->postJson('/login', $wrong)->assertUnprocessable();
        $this->postJson('/login', $wrong)->assertUnprocessable();

        $this->postJson('/login', ['email' => $user->email, 'password' => 'test-password'])
            ->assertOk()->assertJsonPath('success', true);
        $this->assertSame(0, RateLimiter::attempts('login:responder@example.com|127.0.0.1'));
    }

    public function test_one_locked_account_does_not_block_another_account_on_the_same_ip(): void
    {
        $first = $this->user('first@example.com');
        $second = $this->user('second@example.com');

        for ($attempt = 0; $attempt < 3; $attempt++){
            $this->postJson('/login', ['email' => $first->email, 'password' => 'wrong-password'])->assertUnprocessable();
        }

        $this->postJson('/login', ['email' => strtoupper($first->email), 'password' => 'test-password'])
            ->assertStatus(429)->assertJsonPath('success', false);
        $this->postJson('/login', ['email' => $second->email, 'password' => 'test-password'])
            ->assertOk()->assertJsonPath('success', true);
    }

    public function test_a_broader_ip_limit_blocks_attempts_across_many_account_names(): void
    {
        $user = $this->user('real@example.com');

        for ($attempt = 0; $attempt < 30; $attempt++){
            $this->postJson('/login', [
                'email' => 'missing' . $attempt . '@example.com',
                'password' => 'wrong-password',
            ])->assertUnprocessable();
        }

        $this->postJson('/login', ['email' => $user->email, 'password' => 'test-password'])
            ->assertStatus(429)->assertJsonPath('success', false);
    }
}
