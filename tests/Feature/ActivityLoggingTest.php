<?php

namespace Tests\Feature;

use App\Http\Controllers\LocationController;
use App\Models\ActivityLog;
use App\Models\IncidentType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class ActivityLoggingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_successful_logins_record_the_user_and_role_but_failed_logins_do_not(): void
    {
        foreach (['admin', 'responder'] as $role) {
            $user = $this->createUser($role);

            $this->postJson('/login', ['email' => $user->email, 'password' => 'wrong-password'])
                ->assertUnprocessable();
            $this->assertDatabaseMissing('activity_logs', ['user_id' => $user->id]);

            $this->postJson('/login', ['email' => $user->email, 'password' => 'test-password'])
                ->assertOk()->assertJsonPath('success', true);
            $this->assertDatabaseHas('activity_logs', [
                'user_id' => $user->id,
                'action' => 'Logged In',
                'description' => 'Logged in to the ' . $role . ' dashboard.',
            ]);

            $this->post('/logout')->assertRedirect('/login');
        }

        $this->assertDatabaseCount('activity_logs', 4);
    }

    public function test_profile_updates_log_real_changes_without_storing_personal_fields(): void
    {
        $user = $this->createUser('responder');
        $other = $this->createUser('responder');
        $url = '/responder/profile/' . $user->id;
        $values = ['first_name' => 'Updated', 'last_name' => 'Name', 'email' => 'updated@example.com'];
        $this->actingAs($user);

        $this->patchJson($url, ['email' => 'not-an-email'])->assertUnprocessable();
        $this->patchJson('/responder/profile/' . $other->id, $values)->assertForbidden();
        $this->assertDatabaseCount('activity_logs', 0);

        $this->patchJson($url, $values)->assertOk();
        $this->patchJson($url, $values)->assertOk();
        $this->assertDatabaseCount('activity_logs', 1);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $user->id,
            'action' => 'Profile Updated',
            'description' => 'Updated their profile information.',
        ]);
    }

    public function test_location_creation_records_its_actor_and_a_bounded_description(): void
    {
        $admin = $this->createUser('admin');
        $this->actingAs($admin);
        // The controller records the authenticated administrator as the actor.
        $controller = new LocationController();
        $request = Request::create('/locations', 'POST', [
            'name' => 'Library', 'latitude' => 10.39, 'longitude' => 124.98,
        ]);

        $this->assertSame(201, $controller->store($request)->getStatusCode());
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id,
            'action' => 'Location Created',
            'description' => 'New location created: Library',
        ]);

        $longName = str_repeat('A', 255);
        $request = Request::create('/locations', 'POST', [
            'name' => $longName, 'latitude' => 10.39, 'longitude' => 124.98,
        ]);
        $this->assertSame(201, $controller->store($request)->getStatusCode());
        $this->assertDatabaseHas('locations', ['name' => $longName]);
        $this->assertLessThanOrEqual(255, mb_strlen(ActivityLog::latest('id')->firstOrFail()->description));
    }

    public function test_a_failed_activity_insert_rolls_back_the_public_report(): void
    {
        $type = IncidentType::create(['name' => 'Medical Emergency']);
        $this->createUser('responder');
        ActivityLog::creating(function() {
            throw new \RuntimeException('Test activity failure');
        });

        try {
            $this->postJson('/incident', [
                'incident_type' => $type->id,
                'reporter_type' => 'student',
                'description' => 'A student needs assistance.',
                'latitude' => 10.3920483,
                'longitude' => 124.9799425,
            ])->assertStatus(500)->assertJsonPath('success', false)->assertJsonMissingPath('error');
        } finally {
            ActivityLog::flushEventListeners();
        }

        foreach (['reporters', 'incidents', 'incident_status_logs', 'notifications', 'activity_logs'] as $table) {
            $this->assertDatabaseCount($table, 0);
        }
    }

    public function test_read_only_requests_do_not_create_activity_records(): void
    {
        $user = $this->createUser('responder');
        $this->getJson('/locations')->assertOk();
        $this->getJson('/incidentTypes')->assertOk();
        $this->actingAs($user)->getJson('/responder/notifications/unread-count')->assertOk();
        $this->getJson('/responder/active-incidents')->assertOk();
        $this->getJson('/responder/incident-history')->assertOk();

        $this->assertDatabaseCount('activity_logs', 0);
    }

    private function createUser(string $role): User
    {
        return User::create([
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => $role . User::count() . '@example.com',
            'role' => $role,
            'password' => 'test-password',
        ]);
    }
}
