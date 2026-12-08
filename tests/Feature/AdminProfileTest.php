<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminProfileTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->admin = $this->createUser('admin');
        $this->actingAs($this->admin);
    }

    public function test_profile_displays_the_authenticated_admin_and_real_form_actions(): void
    {
        $this->admin->forceFill(['created_at' => '2026-12-05 02:00:00'])->save();
        $this->get('/admin/profile/' . $this->admin->id)->assertOk()
            ->assertSee($this->admin->first_name . ' ' . $this->admin->last_name)
            ->assertSee($this->admin->email)->assertSee('December 5, 2026')
            ->assertSee(route('admin.profile.update', $this->admin->id), false)
            ->assertSee(route('admin.profile.password', $this->admin->id), false)
            ->assertSee('id="admin-profile-form"', false)->assertSee('id="admin-password-form"', false)
            ->assertDontSee('admin@campusalert.edu');
    }

    public function test_profile_saves_only_personal_fields_and_logs_real_changes(): void
    {
        $values = ['first_name' => 'Updated', 'last_name' => 'Admin', 'email' => 'updated@example.com'];
        $url = '/admin/profile/' . $this->admin->id;
        $this->post($url, $values + ['_method' => 'PATCH', 'role' => 'responder', 'password' => 'unrequested-password'], [
            'Accept' => 'application/json',
        ])->assertOk();

        $this->assertDatabaseHas('users', ['id' => $this->admin->id, 'role' => 'admin'] + $values);
        $this->assertTrue(Hash::check('old-password', $this->admin->fresh()->password));
        $this->assertDatabaseHas('activity_logs', ['user_id' => $this->admin->id, 'action' => 'Profile Updated']);
        $this->patchJson($url, $values)->assertOk();
        $this->assertDatabaseCount('activity_logs', 1);
        // Simulate a new browser request loading the saved authenticated account.
        $this->actingAs($this->admin->fresh())->get('/admin/profile/' . $this->admin->id)->assertOk()
            ->assertSee('Updated Admin')->assertSee('updated@example.com');
    }

    public function test_profile_rejects_invalid_or_duplicate_email_and_edits_to_other_accounts(): void
    {
        $other = $this->createUser('admin');
        $values = ['first_name' => 'Updated', 'last_name' => 'Admin', 'email' => $other->email];
        $url = '/admin/profile/' . $this->admin->id;
        $this->patchJson($url, $values)->assertUnprocessable()->assertJsonValidationErrors('email');
        $values['email'] = 'not-an-email';
        $this->patchJson($url, $values)->assertUnprocessable()->assertJsonValidationErrors('email');
        $values['email'] = 'another@example.com';
        $this->patchJson('/admin/profile/' . $other->id, $values)->assertForbidden();
        $this->assertDatabaseCount('activity_logs', 0);
    }

    public function test_admin_password_change_checks_current_password_and_confirmation_then_hashes_and_logs(): void
    {
        $url = '/admin/profile/' . $this->admin->id . '/password';
        $values = ['current_password' => 'wrong-password', 'password' => 'new-password', 'password_confirmation' => 'new-password'];
        $this->patchJson($url, $values)->assertUnprocessable();
        $values['current_password'] = 'old-password';
        $values['password_confirmation'] = 'different-password';
        $this->patchJson($url, $values)->assertUnprocessable()->assertJsonValidationErrors('password');
        $this->assertTrue(Hash::check('old-password', $this->admin->fresh()->password));

        $values['password_confirmation'] = 'new-password';
        $this->post($url, $values + ['_method' => 'PATCH'], ['Accept' => 'application/json'])
            ->assertOk()->assertJsonPath('success', true);
        $this->assertTrue(Hash::check('new-password', $this->admin->fresh()->password));
        $this->assertNotNull($this->admin->fresh()->remember_token);
        $this->assertDatabaseHas('activity_logs', ['user_id' => $this->admin->id, 'action' => 'Password Changed']);
        $this->assertStringNotContainsString('new-password', ActivityLog::all()->toJson());
        $this->get('/admin/profile/' . $this->admin->id)->assertOk();
    }

    public function test_guests_and_responders_cannot_access_admin_profile_and_other_passwords_are_protected(): void
    {
        $other = $this->createUser('admin');
        $this->patchJson('/admin/profile/' . $other->id . '/password', [
            'current_password' => 'old-password', 'password' => 'new-password', 'password_confirmation' => 'new-password',
        ])->assertForbidden();

        auth()->forgetGuards();
        $this->getJson('/admin/profile/' . $this->admin->id)->assertUnauthorized();
        $this->patchJson('/admin/profile/' . $this->admin->id, [])->assertUnauthorized();
        $this->patchJson('/admin/profile/' . $this->admin->id . '/password', [])->assertUnauthorized();

        $this->actingAs($this->createUser('responder'));
        $this->get('/admin/profile/' . $this->admin->id)->assertForbidden();
        $this->patchJson('/admin/profile/' . $this->admin->id, [])->assertForbidden();
        $this->patchJson('/admin/profile/' . $this->admin->id . '/password', [])->assertForbidden();
        $this->assertDatabaseCount('activity_logs', 0);
    }

    public function test_profile_and_password_changes_roll_back_when_logging_fails(): void
    {
        $transactionLevel = DB::transactionLevel();
        ActivityLog::creating(function () {
            throw new \RuntimeException('Simulated audit failure');
        });

        try {
            $this->patchJson('/admin/profile/' . $this->admin->id, [
                'first_name' => 'Updated', 'last_name' => 'Admin', 'email' => 'updated@example.com',
            ])->assertStatus(500);
            $this->patchJson('/admin/profile/' . $this->admin->id . '/password', [
                'current_password' => 'old-password', 'password' => 'new-password', 'password_confirmation' => 'new-password',
            ])->assertStatus(500);
            $this->assertSame('Jamie', $this->admin->fresh()->first_name);
            $this->assertTrue(Hash::check('old-password', $this->admin->fresh()->password));
            $this->assertNull($this->admin->fresh()->remember_token);
            $this->assertDatabaseCount('activity_logs', 0);
            $this->assertSame($transactionLevel, DB::transactionLevel());
        }
        finally {
            ActivityLog::flushEventListeners();
        }
    }

    private function createUser(string $role): User
    {
        return User::create([
            'first_name' => 'Jamie', 'last_name' => ucfirst($role) . User::count(),
            'email' => $role . User::count() . '@example.com', 'role' => $role, 'password' => 'old-password',
        ]);
    }
}
