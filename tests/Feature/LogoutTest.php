<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class LogoutTest extends TestCase
{
    public function test_responder_can_log_out(): void
    {
        $this->actingAs(User::make(['role' => 'responder']))
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
    }

    public function test_admin_can_log_out(): void
    {
        $this->actingAs(User::make(['role' => 'admin']))
            ->post('/logout')
            ->assertRedirect('/login');

        $this->assertGuest();
    }
}
