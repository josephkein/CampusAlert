<?php

namespace Tests\Feature;

use App\Http\Controllers\IncidentController;
use App\Models\Incident;
use App\Models\IncidentStatusLog;
use App\Models\IncidentType;
use App\Models\Notification;
use App\Models\Reporter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ResponderWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private User $responder;
    private User $otherResponder;
    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->responder = $this->createUser('responder');
        $this->otherResponder = $this->createUser('responder');
        $this->admin = $this->createUser('admin');
    }

    public function test_a_new_report_creates_one_notification_for_each_responder(): void
    {
        $type = IncidentType::create(['name' => 'Medical Emergency']);

        $this->postJson('/incident', [
            'incident_type' => $type->id,
            'reporter_type' => 'student',
            'description' => 'A student requested medical assistance.',
            'latitude' => 10.3920483,
            'longitude' => 124.9799425,
        ])->assertOk()->assertJsonPath('success', true);

        $incident = Incident::firstOrFail();
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => null,
            'action' => 'Submitted Incident',
            'description' => 'A public reporter submitted an incident.',
        ]);
        $this->assertDatabaseCount('notifications', 2);
        $this->assertDatabaseHas('notifications', ['incident_id' => $incident->id, 'user_id' => $this->responder->id, 'is_read' => false]);
        $this->assertDatabaseHas('notifications', ['incident_id' => $incident->id, 'user_id' => $this->otherResponder->id, 'is_read' => false]);
        $this->assertDatabaseMissing('notifications', ['user_id' => $this->admin->id]);

        $this->actingAs($this->responder)->patchJson('/responder/active-incidents/' . $incident->id . '/status', ['status' => 'accepted'])->assertOk();
        $this->assertDatabaseCount('notifications', 2);
    }

    public function test_notification_creation_failure_rolls_back_the_entire_report(): void
    {
        $type = IncidentType::create(['name' => 'Medical Emergency']);
        $otherId = $this->otherResponder->id;
        Notification::creating(function($notification) use ($otherId) {
            if ($notification->user_id === $otherId) {
                throw new \RuntimeException('Test notification failure');
            }
        });

        try {
            $this->postJson('/incident', [
                'incident_type' => $type->id,
                'reporter_type' => 'student',
                'description' => 'A new report.',
                'latitude' => 10.3920483,
                'longitude' => 124.9799425,
            ])->assertStatus(500)->assertJsonPath('success', false);
        } finally {
            Notification::flushEventListeners();
        }

        $this->assertDatabaseCount('incidents', 0);
        $this->assertDatabaseCount('reporters', 0);
        $this->assertDatabaseCount('incident_status_logs', 0);
        $this->assertDatabaseCount('notifications', 0);
        $this->assertDatabaseCount('activity_logs', 0);
    }

    public function test_responder_can_accept_respond_and_resolve_with_a_saved_timeline(): void
    {
        $incident = $this->createIncident();
        $url = '/responder/active-incidents/' . $incident->id;
        $this->actingAs($this->responder);

        $this->get($url)->assertOk()->assertSee('value="accepted"', false)->assertDontSee('value="responding"', false);
        $this->patchJson($url . '/status', ['status' => 'accepted'])->assertOk()->assertJsonPath('success', true);
        $this->get($url)->assertOk()->assertSee('value="responding"', false)->assertDontSee('value="accepted"', false);
        $this->patchJson($url . '/status', ['status' => 'responding'])->assertOk();
        $this->get($url)->assertOk()->assertSee('value="resolved"', false)->assertDontSee('value="responding"', false);
        $this->patchJson($url . '/status', ['status' => 'resolved'])
            ->assertOk()->assertJsonPath('redirect', route('responder.incident-history-details', $incident->id));

        $this->assertSame(['reported', 'accepted', 'responding', 'resolved'], $incident->statusLogs()->orderBy('id')->pluck('status')->all());
        $this->assertSame(3, $incident->statusLogs()->where('user_id', $this->responder->id)->count());
        foreach (['accepted' => 'Incident Accepted', 'responding' => 'Response Started', 'resolved' => 'Incident Resolved'] as $status => $action) {
            $this->assertDatabaseHas('activity_logs', [
                'user_id' => $this->responder->id,
                'action' => $action,
                'description' => 'Marked incident ' . $incident->reference_code . ' as ' . $status . '.',
            ]);
        }
        $this->assertDatabaseCount('activity_logs', 3);
        $this->get($url)->assertRedirect(route('responder.incident-history-details', $incident->id));
        $this->get(route('responder.incident-history-details', $incident->id))->assertOk()->assertSee('Responder User');
        $this->getJson('/responder/active-incidents')->assertJsonPath('incidents.total', 0);
        $this->getJson('/responder/incident-history')->assertJsonPath('incidents.total', 1);

        $counts = (new IncidentController())->getIncidentCount();
        $this->assertSame(0, $counts['reported']);
        $this->assertSame(0, $counts['accepted']);
        $this->assertSame(0, $counts['responding']);
        $this->assertSame(1, $counts['resolved']);
    }

    public function test_duplicate_accepts_and_another_responders_progress_updates_are_rejected(): void
    {
        $incident = $this->createIncident();
        $url = '/responder/active-incidents/' . $incident->id;
        $this->actingAs($this->responder)->patchJson($url . '/status', ['status' => 'accepted'])->assertOk();
        $this->patchJson($url . '/status', ['status' => 'accepted'])->assertStatus(409);
        $this->actingAs($this->otherResponder)->patchJson($url . '/status', ['status' => 'accepted'])->assertStatus(409);
        $this->patchJson($url . '/status', ['status' => 'responding'])->assertForbidden();
        $this->get($url)->assertOk()->assertSee('Another responder is handling')->assertDontSee('value="responding"', false);
        $this->assertSame(2, $incident->statusLogs()->count());
        $this->actingAs($this->responder)->patchJson($url . '/status', ['status' => 'responding'])->assertOk();
        $this->actingAs($this->otherResponder)->patchJson($url . '/status', ['status' => 'resolved'])->assertForbidden();
        $this->assertSame('responding', $incident->fresh()->latestStatusLogs->status);
        $this->assertDatabaseCount('activity_logs', 2);
        $this->assertDatabaseMissing('activity_logs', ['user_id' => $this->otherResponder->id]);
    }

    public function test_cancel_and_invalid_close_reported_incidents_and_terminal_states_stay_closed(): void
    {
        $this->actingAs($this->responder);

        foreach (['cancelled', 'invalid'] as $status) {
            $incident = $this->createIncident();
            $url = '/responder/active-incidents/' . $incident->id . '/status';
            $this->patchJson($url, ['status' => 'resolved'])->assertStatus(409);
            $this->patchJson($url, ['status' => $status])->assertOk();
            $this->patchJson($url, ['status' => 'accepted'])->assertStatus(409);
            $this->assertSame(2, $incident->statusLogs()->count());
            $this->assertSame($status, $incident->fresh()->latestStatusLogs->status);
            $this->assertDatabaseHas('activity_logs', [
                'user_id' => $this->responder->id,
                'action' => $status === 'cancelled' ? 'Incident Cancelled' : 'Incident Invalidated',
                'description' => 'Marked incident ' . $incident->reference_code . ' as ' . $status . '.',
            ]);
        }

        $this->patchJson('/responder/active-incidents/99999/status', ['status' => 'accepted'])->assertNotFound();
        $this->patchJson('/responder/active-incidents/1/status', ['status' => 'invented'])->assertUnprocessable();
        $this->assertDatabaseCount('activity_logs', 2);
    }

    public function test_password_change_verifies_current_password_and_saves_a_login_ready_hash(): void
    {
        $this->actingAs($this->responder);
        $url = '/responder/profile/' . $this->responder->id;
        $this->get($url)->assertOk()->assertSee('id="updatePassword"', false)->assertSee($url . '/password');

        // Match the browser's POST form with Laravel's PATCH method field.
        $this->post($url . '/password', [
            '_method' => 'PATCH',
            'current_password' => 'old-password',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ], ['Accept' => 'application/json'])->assertOk()->assertJsonPath('success', true);

        $hash = $this->responder->fresh()->password;
        $this->assertTrue(Hash::check('new-password-123', $hash));
        $this->assertFalse(Hash::check('old-password', $hash));
        $this->assertNotSame('new-password-123', $hash);
        $this->assertNotEmpty($this->responder->fresh()->remember_token);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->responder->id,
            'action' => 'Password Changed',
            'description' => 'Changed their password.',
        ]);
        $this->assertDatabaseCount('activity_logs', 1);
    }

    public function test_invalid_password_requests_and_other_users_profiles_are_rejected(): void
    {
        $this->actingAs($this->responder);
        $url = '/responder/profile/' . $this->responder->id . '/password';

        $this->patchJson($url, ['current_password' => 'wrong', 'password' => 'new-password', 'password_confirmation' => 'new-password'])->assertUnprocessable();
        $this->patchJson($url, ['current_password' => 'old-password', 'password' => 'short', 'password_confirmation' => 'short'])->assertUnprocessable();
        $this->patchJson($url, ['current_password' => 'old-password', 'password' => 'new-password', 'password_confirmation' => 'different'])->assertUnprocessable();
        $this->patchJson($url, ['current_password' => 'old-password', 'password' => 'old-password', 'password_confirmation' => 'old-password'])->assertUnprocessable();
        $this->patchJson('/responder/profile/' . $this->otherResponder->id . '/password', [
            'current_password' => 'old-password', 'password' => 'new-password', 'password_confirmation' => 'new-password',
        ])->assertForbidden();
        $this->get('/responder/profile/' . $this->otherResponder->id)->assertForbidden();
        $this->assertTrue(Hash::check('old-password', $this->responder->fresh()->password));
        $this->assertTrue(Hash::check('old-password', $this->otherResponder->fresh()->password));
        $this->assertDatabaseCount('activity_logs', 0);
    }

    public function test_notifications_are_scoped_paginated_and_filtered_with_real_incident_details(): void
    {
        $incident = $this->createIncident();
        for ($i = 0; $i < 9; $i++) {
            Notification::create(['user_id' => $this->responder->id, 'incident_id' => $incident->id, 'is_read' => $i === 0]);
        }
        Notification::create(['user_id' => $this->otherResponder->id, 'incident_id' => $incident->id]);
        $this->actingAs($this->responder);

        $this->getJson('/responder/notifications/data')
            ->assertOk()->assertJsonPath('unread_count', 8)->assertJsonPath('notifications.total', 9)
            ->assertJsonPath('notifications.data.0.incident.reference_code', $incident->reference_code)
            ->assertJsonPath('notifications.data.0.is_read', false)->assertJsonCount(7, 'notifications.data');
        $this->getJson('/responder/notifications/data?page=2')->assertOk()->assertJsonCount(2, 'notifications.data');
        $this->getJson('/responder/notifications/data?filter=unread')->assertOk()->assertJsonPath('notifications.total', 8);
        $this->getJson('/responder/notifications/data?filter=read')->assertOk()->assertJsonPath('notifications.total', 1);
        $this->getJson('/responder/notifications/data?filter=wrong')->assertUnprocessable();
        $this->getJson('/responder/notifications/data?page=0')->assertUnprocessable();
        $this->get('/responder/notifications')->assertOk()->assertSee('id="notifications-page"', false)->assertDontSee('CA-2026-0005');
    }

    public function test_mark_read_is_idempotent_and_cannot_change_another_users_notification(): void
    {
        $incident = $this->createIncident();
        $mine = Notification::create(['user_id' => $this->responder->id, 'incident_id' => $incident->id]);
        $other = Notification::create(['user_id' => $this->otherResponder->id, 'incident_id' => $incident->id]);
        $this->actingAs($this->responder);

        $this->patchJson('/responder/notifications/' . $mine->id . '/read')->assertOk()->assertJsonPath('unread_count', 0);
        $this->patchJson('/responder/notifications/' . $mine->id . '/read')->assertOk();
        $this->patchJson('/responder/notifications/' . $other->id . '/read')->assertNotFound();
        $this->assertTrue($mine->fresh()->is_read);
        $this->assertFalse($other->fresh()->is_read);
        $this->assertDatabaseCount('activity_logs', 1);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->responder->id,
            'action' => 'Notification Read',
            'description' => 'Marked notification #' . $mine->id . ' as read.',
        ]);
    }

    public function test_mark_all_and_delete_only_affect_the_logged_in_users_notifications(): void
    {
        $incident = $this->createIncident();
        $mine = Notification::create(['user_id' => $this->responder->id, 'incident_id' => $incident->id]);
        Notification::create(['user_id' => $this->responder->id, 'incident_id' => $incident->id]);
        $other = Notification::create(['user_id' => $this->otherResponder->id, 'incident_id' => $incident->id]);
        $this->actingAs($this->responder);

        $this->patchJson('/responder/notifications/read-all')->assertOk()->assertJsonPath('updated', 2);
        $this->patchJson('/responder/notifications/read-all')->assertOk()->assertJsonPath('updated', 0);
        $this->assertFalse($other->fresh()->is_read);
        $this->deleteJson('/responder/notifications/' . $mine->id)->assertOk()->assertJsonPath('unread_count', 0);
        $this->deleteJson('/responder/notifications/' . $other->id)->assertNotFound();
        $this->assertDatabaseMissing('notifications', ['id' => $mine->id]);
        $this->assertDatabaseHas('incidents', ['id' => $incident->id]);
        $this->assertDatabaseCount('activity_logs', 2);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->responder->id,
            'action' => 'Notifications Read',
            'description' => 'Marked all unread notifications as read (2 total).',
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $this->responder->id,
            'action' => 'Notification Deleted',
            'description' => 'Deleted notification #' . $mine->id . '.',
        ]);
    }

    public function test_new_endpoints_require_a_responder_session(): void
    {
        $this->patchJson('/responder/active-incidents/1/status', ['status' => 'accepted'])->assertUnauthorized();
        $this->getJson('/responder/notifications/data')->assertUnauthorized();
        $this->patchJson('/responder/profile/1/password')->assertUnauthorized();
        $this->actingAs($this->admin);
        $this->patchJson('/responder/active-incidents/1/status', ['status' => 'accepted'])->assertForbidden();
        $this->getJson('/responder/notifications/data')->assertForbidden();
        $this->patchJson('/responder/profile/1/password')->assertForbidden();
    }

    private function createUser(string $role): User
    {
        return User::create([
            'first_name' => ucfirst($role), 'last_name' => 'User',
            'email' => $role . User::count() . '@example.com',
            'role' => $role, 'password' => 'old-password',
        ]);
    }

    private function createIncident(): Incident
    {
        $incident = Incident::create([
            'incident_type_id' => IncidentType::firstOrCreate(['name' => 'Medical Emergency'])->id,
            'reporter_id' => Reporter::create(['reporter_type' => 'student'])->id,
            'description' => 'A student requested assistance.',
        ]);
        $incident->update(['reference_code' => 'CA-2026-' . str_pad($incident->id, 4, '0', STR_PAD_LEFT)]);
        IncidentStatusLog::create(['incident_id' => $incident->id, 'status' => 'reported']);
        return $incident;
    }
}
