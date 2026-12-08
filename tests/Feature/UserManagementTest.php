<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\FcmDevice;
use App\Models\Incident;
use App\Models\IncidentStatusLog;
use App\Models\IncidentType;
use App\Models\Notification;
use App\Models\Reporter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $responder;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->admin = $this->createUser('admin');
        $this->responder = $this->createUser('responder');
        $this->actingAs($this->admin);
    }

    public function test_admin_can_open_the_page_and_search_without_bypassing_the_role_filter(): void
    {
        $this->get('/admin/users')->assertOk()->assertSee('id="add-user-modal"', false)
            ->assertSee('id="edit-user-modal"', false)->assertSee('id="admin-user-next"', false);

        $this->getJson('/admin/users?role=responder&search=example.com')->assertOk()
            ->assertJsonPath('total', 1)->assertJsonPath('data.0.id', $this->responder->id)
            ->assertJsonMissingPath('data.0.password')->assertJsonMissingPath('data.0.remember_token');
        $this->getJson('/admin/users?role=&search=')->assertOk()->assertJsonPath('total', 2);
        $this->getJson('/admin/users?role=invalid')->assertUnprocessable();

        for ($index = 0; $index < 8; $index++) {
            $this->createUser('responder');
        }
        $this->getJson('/admin/users?page=2')->assertOk()->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 2)->assertJsonCount(2, 'data');
    }

    public function test_admin_can_create_accounts_with_hashed_passwords_and_activity_logs(): void
    {
        foreach (['responder', 'admin'] as $role) {
            $values = $this->values('new-' . $role . '@example.com');
            $values['role'] = $role;
            $values['password'] = 'new-password';
            $values['password_confirmation'] = 'new-password';
            $this->postJson('/admin/users', $values)->assertCreated()->assertJsonPath('success', true);

            $user = User::where('email', $values['email'])->firstOrFail();
            $this->assertTrue(Hash::check('new-password', $user->password));
            $this->assertDatabaseHas('activity_logs', [
                'user_id' => $this->admin->id, 'action' => 'User Created',
                'description' => 'Created user #' . $user->id . ' (' . $role . ').',
            ]);
        }
        $this->assertStringNotContainsString('new-password', ActivityLog::all()->toJson());
    }

    public function test_invalid_or_duplicate_accounts_are_rejected_without_writes(): void
    {
        $values = $this->values($this->responder->email);
        $values['role'] = 'owner';
        $values['password'] = 'short';
        $values['password_confirmation'] = 'different';
        $this->postJson('/admin/users', $values)->assertUnprocessable()
            ->assertJsonValidationErrors(['email', 'role', 'password']);
        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseCount('activity_logs', 0);
    }

    public function test_editing_keeps_a_blank_password_and_supports_a_confirmed_password_change(): void
    {
        $url = '/admin/users/' . $this->responder->id;
        $oldHash = $this->responder->password;
        $values = $this->values($this->responder->email);
        $values['password'] = '';
        $values['password_confirmation'] = '';
        $this->patchJson($url, $values)->assertOk();
        $this->assertSame($oldHash, $this->responder->fresh()->password);
        $this->assertSame('Updated', $this->responder->fresh()->first_name);

        $values['password'] = 'replacement-password';
        $values['password_confirmation'] = 'wrong-confirmation';
        $this->patchJson($url, $values)->assertUnprocessable()->assertJsonValidationErrors('password');
        $this->assertSame($oldHash, $this->responder->fresh()->password);

        $values['password_confirmation'] = $values['password'];
        $this->patchJson($url, $values)->assertOk();
        $this->assertTrue(Hash::check('replacement-password', $this->responder->fresh()->password));
        $this->assertNotNull($this->responder->fresh()->remember_token);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->admin->id, 'action' => 'Password Changed',
            'description' => 'Changed the password for user #' . $this->responder->id . '.',
        ]);
        $this->assertStringNotContainsString('replacement-password', ActivityLog::all()->toJson());

        $values['password'] = '';
        $values['password_confirmation'] = 'confirmation-only';
        $this->patchJson($url, $values)->assertUnprocessable()->assertJsonValidationErrors('password');
        $values = $this->values($this->admin->email);
        $this->patchJson($url, $values)->assertUnprocessable()->assertJsonValidationErrors('email');
    }

    public function test_guests_and_responders_cannot_manage_accounts_and_admin_cannot_delete_or_demote_self(): void
    {
        $url = '/admin/users/' . $this->responder->id;
        auth()->forgetGuards();
        $this->getJson('/admin/users')->assertUnauthorized();
        $this->postJson('/admin/users', [])->assertUnauthorized();
        $this->patchJson($url, [])->assertUnauthorized();
        $this->deleteJson($url)->assertUnauthorized();

        $this->actingAs($this->responder);
        $this->getJson('/admin/users')->assertForbidden();
        $this->postJson('/admin/users', [])->assertForbidden();
        $this->patchJson($url, [])->assertForbidden();
        $this->deleteJson($url)->assertForbidden();

        $this->actingAs($this->admin);
        $this->deleteJson('/admin/users/' . $this->admin->id)->assertForbidden();
        $this->patchJson('/admin/users/' . $this->admin->id, $this->values($this->admin->email))->assertStatus(409);
        $this->deleteJson('/admin/users/99999')->assertNotFound();
        $this->patchJson('/admin/users/99999', [])->assertNotFound();
        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseCount('activity_logs', 0);
    }

    public function test_deleting_an_account_removes_devices_notifications_and_sessions_but_preserves_history(): void
    {
        $incident = $this->createIncident();
        $status = IncidentStatusLog::create([
            'incident_id' => $incident->id, 'user_id' => $this->responder->id, 'status' => 'resolved',
        ]);
        ActivityLog::create(['user_id' => $this->responder->id, 'action' => 'Logged In']);
        Notification::create(['user_id' => $this->responder->id, 'incident_id' => $incident->id]);
        FcmDevice::create(['user_id' => $this->responder->id, 'registration_id' => 'test-browser-registration']);
        DB::table('sessions')->insert([
            'id' => 'test-session', 'user_id' => $this->responder->id,
            'payload' => 'test', 'last_activity' => time(),
        ]);

        $this->deleteJson('/admin/users/' . $this->responder->id)->assertOk()->assertJsonPath('success', true);
        $this->assertDatabaseMissing('users', ['id' => $this->responder->id]);
        $this->assertDatabaseCount('notifications', 0);
        $this->assertDatabaseCount('fcm_devices', 0);
        $this->assertDatabaseMissing('sessions', ['id' => 'test-session']);
        $this->assertDatabaseHas('incidents', ['id' => $incident->id]);
        $this->assertNull($status->fresh()->user_id);
        $this->assertDatabaseHas('activity_logs', ['action' => 'Logged In', 'user_id' => null]);
        $this->assertDatabaseHas('activity_logs', [
            'action' => 'User Deleted', 'user_id' => $this->admin->id,
            'description' => 'Deleted user #' . $this->responder->id . '.',
        ]);
    }

    public function test_users_handling_active_incidents_cannot_be_deleted_or_moved_to_another_role(): void
    {
        $incident = $this->createIncident();
        $url = '/admin/users/' . $this->responder->id;
        $values = $this->values($this->responder->email);
        $values['role'] = 'admin';

        foreach (['accepted', 'responding'] as $status) {
            IncidentStatusLog::create(['incident_id' => $incident->id, 'user_id' => $this->responder->id, 'status' => $status]);
            $this->deleteJson($url)->assertStatus(409);
            $this->patchJson($url, $values)->assertStatus(409);
        }
        IncidentStatusLog::create(['incident_id' => $incident->id, 'user_id' => $this->responder->id, 'status' => 'resolved']);
        $this->patchJson($url, $values)->assertOk();
        $this->assertSame('admin', $this->responder->fresh()->role);
    }

    public function test_account_changes_roll_back_if_the_activity_log_cannot_be_saved(): void
    {
        $transactionLevel = DB::transactionLevel();
        $oldPassword = $this->responder->password;
        ActivityLog::creating(function () {
            throw new \RuntimeException('Simulated audit failure');
        });

        try {
            $values = $this->values('new@example.com');
            $values['password'] = 'new-password';
            $values['password_confirmation'] = 'new-password';
            $this->postJson('/admin/users', $values)->assertStatus(500);
            $this->assertDatabaseCount('users', 2);

            $this->patchJson('/admin/users/' . $this->responder->id, $values)->assertStatus(500);
            $this->assertSame($oldPassword, $this->responder->fresh()->password);
            $this->assertSame('Responder', $this->responder->fresh()->first_name);

            $this->deleteJson('/admin/users/' . $this->responder->id)->assertStatus(500);
            $this->assertDatabaseHas('users', ['id' => $this->responder->id]);
            $this->assertDatabaseCount('activity_logs', 0);
            $this->assertSame($transactionLevel, DB::transactionLevel());
        }
        finally {
            ActivityLog::flushEventListeners();
        }
    }

    private function values(string $email): array
    {
        return ['first_name' => 'Updated', 'last_name' => 'User', 'email' => $email, 'role' => 'responder'];
    }

    private function createUser(string $role): User
    {
        return User::create([
            'first_name' => ucfirst($role), 'last_name' => 'User',
            'email' => $role . User::count() . '@example.com', 'role' => $role, 'password' => 'old-password',
        ]);
    }

    private function createIncident(): Incident
    {
        return Incident::create([
            'incident_type_id' => IncidentType::firstOrCreate(['name' => 'Medical Emergency'])->id,
            'reporter_id' => Reporter::create(['reporter_type' => 'student'])->id,
            'description' => 'A student requested assistance.',
        ]);
    }
}
