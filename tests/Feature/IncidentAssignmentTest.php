<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Incident;
use App\Models\IncidentStatusLog;
use App\Models\IncidentType;
use App\Models\Notification;
use App\Models\Reporter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class IncidentAssignmentTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $first;
    private User $second;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Http::preventStrayRequests();
        $this->admin = $this->user('Admin', 'admin');
        $this->first = $this->user('First', 'responder');
        $this->second = $this->user('Second', 'responder');
    }

    public function test_assignment_filter_combines_with_search_status_type_and_pagination(): void
    {
        $ids = [];
        for ($i = 0; $i < 8; $i++) {
            $incident = $this->incident('accepted', $this->first);
            IncidentStatusLog::create([
                'incident_id' => $incident->id, 'status' => 'accepted', 'user_id' => $this->second->id,
            ]);
            $ids[] = $incident->id;
        }

        $this->incident('accepted', $this->first);
        $this->incident('reported');
        $this->incident('resolved', $this->second);
        $this->incident('responding', $this->second);

        $filters = [
            'assignment' => 'mine', 'status' => 'accepted',
            'incident_type' => $incident->incident_type_id, 'search' => 'CA-2026-',
        ];

        $this->actingAs($this->second);
        $response = $this->getJson('/responder/active-incidents?' . http_build_query($filters))
            ->assertOk()->assertJsonPath('incidents.total', 8)->assertJsonCount(7, 'incidents.data');
        $this->assertSame(array_slice(array_reverse($ids), 0, 7), array_column($response->json('incidents.data'), 'id'));

        parse_str(parse_url($response->json('incidents.next_page_url'), PHP_URL_QUERY), $nextPage);
        $this->assertEquals($filters + ['page' => 2], $nextPage);
        $this->getJson('/responder/active-incidents?' . http_build_query($nextPage))
            ->assertOk()->assertJsonCount(1, 'incidents.data');

        $this->getJson('/responder/active-incidents?assignment=mine')->assertJsonPath('incidents.total', 9);
        $this->actingAs($this->first)->getJson('/responder/active-incidents?assignment=mine')
            ->assertOk()->assertJsonPath('incidents.total', 1);
        $this->getJson('/responder/active-incidents?assignment=unassigned')
            ->assertOk()->assertJsonPath('incidents.total', 1)
            ->assertJsonPath('incidents.data.0.latest_status_logs.status', 'reported');
        $this->getJson('/responder/active-incidents?assignment=unassigned&status=accepted')
            ->assertOk()->assertJsonPath('incidents.total', 0);
        $this->getJson('/responder/active-incidents?assignment=someone-else')
            ->assertUnprocessable()->assertJsonValidationErrors('assignment');
    }

    public function test_admin_modal_excludes_the_current_responder_and_admin_accounts(): void
    {
        $this->actingAs($this->admin);
        $incident = $this->incident('accepted', $this->first);

        $response = $this->get(route('admin.incident-details', $incident->id))
            ->assertOk()->assertSee('Assigned responder')->assertSee('First Responder')
            ->assertSee('id="reassign-responder-modal"', false)->assertSee('Reason for reassignment');
        $this->assertSame([$this->second->id], $response->viewData('responders')->pluck('id')->all());

        foreach (['reported', 'resolved', 'cancelled', 'invalid'] as $status) {
            $other = $this->incident($status);
            $this->get(route('admin.incident-details', $other->id))->assertOk()
                ->assertDontSee('id="reassign-responder-button"', false)
                ->assertDontSee('id="reassign-responder-modal"', false);
        }

        $this->second->delete();
        $this->get(route('admin.incident-details', $incident->id))->assertOk()
            ->assertSee('No other responder accounts are available.');
    }

    public function test_reassignment_preserves_old_logs_and_transfers_status_update_access(): void
    {
        foreach (['accepted', 'responding'] as $status) {
            $incident = $this->incident($status, $this->first);
            $history = $incident->statusLogs()->orderBy('id')->get()->toArray();
            $this->actingAs($this->admin)->patchJson($this->url($incident), $this->payload($incident))
                ->assertOk()->assertJsonPath('success', true);

            $logs = $incident->statusLogs()->orderBy('id')->get()->toArray();
            $this->assertCount(count($history) + 1, $logs);
            $this->assertSame($history, array_slice($logs, 0, count($history)));
            $this->assertSame($status, $incident->fresh()->latestStatusLogs->status);
            $this->assertSame($this->second->id, $incident->fresh()->latestStatusLogs->user_id);
            $this->assertDatabaseHas('activity_logs', [
                'user_id' => $this->admin->id, 'action' => 'Reassigned Incident',
                'description' => 'Reassigned ' . $incident->reference_code . ' from #' . $this->first->id .
                    ' to #' . $this->second->id . '. Reason: The first responder is unavailable.',
            ]);

            $next = $status === 'accepted' ? 'responding' : 'resolved';
            $statusUrl = '/responder/active-incidents/' . $incident->id . '/status';
            $this->actingAs($this->first)->patchJson($statusUrl, ['status' => $next])->assertForbidden();
            $this->get('/responder/active-incidents/' . $incident->id)->assertOk()
                ->assertSee('Another responder is handling')->assertDontSee('value="' . $next . '"', false);
            $oldList = $this->getJson('/responder/active-incidents?assignment=mine')->assertOk();
            $this->assertNotContains($incident->id, array_column($oldList->json('incidents.data'), 'id'));

            $this->actingAs($this->second)->get('/responder/active-incidents/' . $incident->id)
                ->assertOk()->assertSee('value="' . $next . '"', false)->assertDontSee('>Reassigned<', false);
            $newList = $this->getJson('/responder/active-incidents?assignment=mine')->assertOk();
            $this->assertContains($incident->id, array_column($newList->json('incidents.data'), 'id'));
            $this->patchJson($statusUrl, ['status' => $next])->assertOk();
        }
    }

    public function test_reassignment_does_not_create_modify_or_send_notifications(): void
    {
        $incident = $this->incident('accepted', $this->first);
        Notification::create(['incident_id' => $incident->id, 'user_id' => $this->first->id, 'is_read' => false]);
        Notification::create(['incident_id' => $incident->id, 'user_id' => $this->second->id, 'is_read' => true]);
        $before = Notification::orderBy('id')->get()->toArray();

        $this->actingAs($this->admin)->patchJson($this->url($incident), $this->payload($incident))->assertOk();
        $this->assertSame($before, Notification::orderBy('id')->get()->toArray());
        Http::assertNothingSent();
    }

    public function test_reassignment_requires_an_admin_and_valid_inputs(): void
    {
        $incident = $this->incident('accepted', $this->first);
        $payload = $this->payload($incident);
        $this->patchJson($this->url($incident), $payload)->assertUnauthorized();
        $this->actingAs($this->first)->patchJson($this->url($incident), $payload)->assertForbidden();
        $this->actingAs($this->admin);

        foreach (['', '   ', ['array'], str_repeat('a', 141)] as $reason) {
            $this->patchJson($this->url($incident), array_replace($payload, ['reason' => $reason]))
                ->assertUnprocessable()->assertJsonValidationErrors('reason');
        }

        foreach ([$this->admin->id, 999999, 'not-an-id'] as $id) {
            $this->patchJson($this->url($incident), array_replace($payload, ['responder_id' => $id]))
                ->assertUnprocessable()->assertJsonValidationErrors('responder_id');
        }

        $this->patchJson($this->url($incident), array_replace($payload, ['responder_id' => $this->first->id]))
            ->assertStatus(409);
        $this->patchJson($this->url($incident), array_replace($payload, ['status_log_id' => null]))
            ->assertUnprocessable()->assertJsonValidationErrors('status_log_id');
        $this->patchJson('/admin/all-incidents/99999/reassign', $payload)->assertNotFound();
        $this->assertDatabaseCount('activity_logs', 0);
        $this->assertDatabaseCount('notifications', 0);
        $this->assertSame($this->first->id, $incident->fresh()->latestStatusLogs->user_id);
    }

    public function test_reported_closed_and_missing_status_incidents_cannot_be_reassigned(): void
    {
        $this->actingAs($this->admin);

        foreach (['reported', 'resolved', 'cancelled', 'invalid'] as $status) {
            $incident = $this->incident($status, $this->first);
            $this->patchJson($this->url($incident), $this->payload($incident))->assertStatus(409);
        }

        $incident = $this->incident('reported');
        $payload = $this->payload($incident);
        $incident->statusLogs()->delete();
        $this->patchJson($this->url($incident), $payload)->assertStatus(409);
        $this->assertDatabaseCount('activity_logs', 0);
    }

    public function test_stale_forms_cannot_overwrite_a_new_assignment_or_progress_change(): void
    {
        $this->actingAs($this->admin);
        $incident = $this->incident('accepted', $this->first);
        $payload = $this->payload($incident);
        $this->patchJson($this->url($incident), $payload)->assertOk();
        $this->patchJson($this->url($incident), $payload)->assertStatus(409);
        $this->assertSame(3, $incident->statusLogs()->count());

        $other = $this->incident('accepted', $this->first);
        $stale = $this->payload($other);
        IncidentStatusLog::create(['incident_id' => $other->id, 'user_id' => $this->first->id, 'status' => 'responding']);
        $this->patchJson($this->url($other), $stale)->assertStatus(409);
        $this->assertSame($this->first->id, $other->fresh()->latestStatusLogs->user_id);
        $this->assertDatabaseCount('activity_logs', 1);
    }

    public function test_a_failed_activity_write_rolls_back_the_new_status_log(): void
    {
        $incident = $this->incident('accepted', $this->first);
        $count = $incident->statusLogs()->count();
        $transactionLevel = DB::transactionLevel();
        ActivityLog::creating(function () {
            throw new \RuntimeException('Simulated audit failure.');
        });

        try {
            $this->actingAs($this->admin)->patchJson($this->url($incident), $this->payload($incident))
                ->assertStatus(500)->assertJsonPath('success', false)->assertJsonMissingPath('error');
            $this->assertSame($count, $incident->statusLogs()->count());
            $this->assertSame($this->first->id, $incident->fresh()->latestStatusLogs->user_id);
            $this->assertDatabaseCount('activity_logs', 0);
            $this->assertSame($transactionLevel, DB::transactionLevel());
        }
        finally {
            ActivityLog::flushEventListeners();
        }
    }

    public function test_account_restrictions_follow_the_latest_responder(): void
    {
        $this->actingAs($this->admin);
        $incident = $this->incident('accepted', $this->first);
        $this->patchJson($this->url($incident), $this->payload($incident))->assertOk();

        $this->deleteJson('/admin/users/' . $this->second->id)->assertStatus(409);
        $this->patchJson('/admin/users/' . $this->second->id, [
            'first_name' => 'Second', 'last_name' => 'Responder', 'email' => $this->second->email, 'role' => 'admin',
        ])->assertStatus(409);

        $this->deleteJson('/admin/users/' . $this->first->id)->assertOk();
        $this->assertSame($this->second->id, $incident->fresh()->latestStatusLogs->user_id);
        $this->actingAs($this->second)->patchJson('/responder/active-incidents/' . $incident->id . '/status', [
            'status' => 'responding',
        ])->assertOk();
    }

    public function test_reason_fits_the_existing_activity_column_even_with_long_names(): void
    {
        $this->first->update(['first_name' => str_repeat('a', 255), 'last_name' => str_repeat('b', 255)]);
        $incident = $this->incident('accepted', $this->first);
        $payload = $this->payload($incident);
        $payload['reason'] = str_repeat('a', 140);

        $this->actingAs($this->admin)->patchJson($this->url($incident), $payload)->assertOk();
        $description = ActivityLog::firstOrFail()->description;
        $this->assertStringEndsWith($payload['reason'], $description);
        $this->assertLessThanOrEqual(255, mb_strlen($description));
    }

    private function user(string $name, string $role): User
    {
        return User::create([
            'first_name' => $name, 'last_name' => ucfirst($role),
            'email' => strtolower($name) . '@example.com', 'role' => $role, 'password' => 'test-password',
        ]);
    }

    private function incident(string $status, ?User $owner = null): Incident
    {
        $incident = Incident::create([
            'incident_type_id' => IncidentType::firstOrCreate(['name' => 'Medical Emergency'])->id,
            'reporter_id' => Reporter::create(['reporter_type' => 'student'])->id,
            'description' => 'A student requested assistance.',
        ]);
        $incident->reference_code = 'CA-2026-' . str_pad($incident->id, 4, '0', STR_PAD_LEFT);
        $incident->save();
        IncidentStatusLog::create(['incident_id' => $incident->id, 'status' => 'reported']);

        if ($status !== 'reported') {
            IncidentStatusLog::create(['incident_id' => $incident->id, 'status' => $status, 'user_id' => $owner?->id]);
        }

        return $incident;
    }

    private function payload(Incident $incident): array
    {
        $incident->refresh();

        return [
            'responder_id' => $this->second->id,
            'reason' => 'The first responder is unavailable.',
            'status_log_id' => $incident->latestStatusLogs->id,
        ];
    }

    private function url(Incident $incident): string
    {
        return '/admin/all-incidents/' . $incident->id . '/reassign';
    }
}
