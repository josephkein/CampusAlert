<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Incident;
use App\Models\IncidentType;
use App\Models\Location;
use App\Models\Reporter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LocationManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_public_dropdown_receives_all_locations_while_admin_list_is_paginated(): void
    {
        for ($index = 1; $index <= 8; $index++) {
            Location::create(['name' => 'Location ' . $index, 'latitude' => 10.39, 'longitude' => 124.98]);
        }

        $this->getJson('/locations')->assertOk()->assertJsonCount(8)
            ->assertJsonPath('0.name', 'Location 1')->assertJsonMissingPath('data');

        $this->actingAs($this->createUser('admin'));
        $this->get('/admin/locations')->assertOk()
            ->assertSee('id="add-location-form"', false)
            ->assertSee('id="edit-location-form"', false)
            ->assertSee('id="location-map-modal"', false);
        $this->getJson('/admin/locations')->assertOk()->assertJsonPath('total', 8)
            ->assertJsonPath('data.0.name', 'Location 8')->assertJsonCount(6, 'data');
        $this->getJson('/admin/locations?page=2')->assertOk()
            ->assertJsonPath('current_page', 2)->assertJsonCount(2, 'data');
        $this->assertDatabaseCount('activity_logs', 0);
    }

    public function test_admin_can_add_a_location_with_an_activity_log(): void
    {
        $admin = $this->createUser('admin');
        $this->actingAs($admin)->postJson('/admin/locations', [
            'name' => "Student's Center", 'latitude' => 10.391712, 'longitude' => 124.980549,
        ])->assertCreated()->assertJsonPath('success', true);

        $this->assertDatabaseHas('locations', ['name' => "Student's Center"]);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id, 'action' => 'Location Created',
            'description' => "New location created: Student's Center",
        ]);

        $this->postJson('/admin/locations', ['name' => 'Zero pin', 'latitude' => 0, 'longitude' => 0])
            ->assertCreated();
        $this->assertDatabaseHas('locations', ['name' => 'Zero pin', 'latitude' => 0, 'longitude' => 0]);
    }

    public function test_update_keeps_the_location_id_and_linked_incidents_and_skips_unchanged_logs(): void
    {
        $admin = $this->createUser('admin');
        $location = Location::create(['name' => 'Library', 'latitude' => 10.39, 'longitude' => 124.98]);
        $incident = Incident::create([
            'location_id' => $location->id,
            'incident_type_id' => IncidentType::create(['name' => 'Medical Emergency'])->id,
            'reporter_id' => Reporter::create(['reporter_type' => 'student'])->id,
            'description' => 'A student requested assistance.',
        ]);

        $values = ['name' => 'Main Library', 'latitude' => 0, 'longitude' => 0];
        $this->actingAs($admin);
        // Match the browser's POST form with Laravel's PATCH method field.
        $this->post('/admin/locations/' . $location->id, $values + ['_method' => 'PATCH'], [
            'Accept' => 'application/json',
        ])->assertOk()->assertJsonPath('success', true);

        $this->assertDatabaseHas('locations', ['id' => $location->id] + $values);
        $this->assertSame($location->id, $incident->fresh()->location_id);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id, 'action' => 'Location Updated',
            'description' => 'Updated location #' . $location->id . ': Main Library',
        ]);

        $this->patchJson('/admin/locations/' . $location->id, $values)->assertOk();
        $this->assertDatabaseCount('activity_logs', 1);
    }

    public function test_invalid_coordinates_and_duplicate_names_are_rejected(): void
    {
        $location = Location::create(['name' => 'Library', 'latitude' => 10.39, 'longitude' => 124.98]);
        $other = Location::create(['name' => 'Main Gate', 'latitude' => 10.39, 'longitude' => 124.98]);
        $this->actingAs($this->createUser('admin'));

        $this->postJson('/admin/locations', ['name' => 'Library', 'latitude' => 91, 'longitude' => -181])
            ->assertUnprocessable()->assertJsonValidationErrors(['name', 'latitude', 'longitude']);
        $this->postJson('/admin/locations', ['name' => ' ', 'latitude' => '', 'longitude' => 'not-a-number'])
            ->assertUnprocessable()->assertJsonValidationErrors(['name', 'latitude', 'longitude']);
        $this->patchJson('/admin/locations/' . $location->id, [
            'name' => $other->name, 'latitude' => -91, 'longitude' => 181,
        ])->assertUnprocessable()->assertJsonValidationErrors(['name', 'latitude', 'longitude']);

        $this->assertDatabaseHas('locations', ['id' => $location->id, 'name' => 'Library']);
        $this->assertDatabaseCount('locations', 2);
        $this->assertDatabaseCount('activity_logs', 0);
    }

    public function test_only_admins_can_add_or_update_locations_and_missing_ids_return_404(): void
    {
        $location = Location::create(['name' => 'Library', 'latitude' => 10.39, 'longitude' => 124.98]);
        $url = '/admin/locations/' . $location->id;
        $values = ['name' => 'Main Library', 'latitude' => 10.39, 'longitude' => 124.98];

        $this->getJson('/admin/locations')->assertUnauthorized();
        $this->postJson('/admin/locations', $values)->assertUnauthorized();
        $this->patchJson($url, $values)->assertUnauthorized();

        $this->actingAs($this->createUser('responder'));
        $this->getJson('/admin/locations')->assertForbidden();
        $this->postJson('/admin/locations', $values)->assertForbidden();
        $this->patchJson($url, $values)->assertForbidden();

        $this->actingAs($this->createUser('admin'));
        $this->patchJson('/admin/locations/99999', $values)->assertNotFound();
        $this->assertDatabaseCount('locations', 1);
        $this->assertDatabaseCount('activity_logs', 0);
    }

    public function test_add_and_update_roll_back_when_activity_logging_fails(): void
    {
        $location = Location::create(['name' => 'Library', 'latitude' => 10.39, 'longitude' => 124.98]);
        $this->actingAs($this->createUser('admin'));
        $transactionLevel = DB::transactionLevel();
        ActivityLog::creating(function () {
            throw new \RuntimeException('Simulated audit failure');
        });

        try {
            $values = ['name' => 'Main Gate', 'latitude' => 0, 'longitude' => 0];
            $this->postJson('/admin/locations', $values)->assertStatus(500)->assertJsonPath('success', false);
            $this->patchJson('/admin/locations/' . $location->id, $values)->assertStatus(500)
                ->assertJsonPath('success', false);
            $this->assertDatabaseCount('locations', 1);
            $this->assertDatabaseHas('locations', ['id' => $location->id, 'name' => 'Library', 'latitude' => 10.39]);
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
            'first_name' => ucfirst($role), 'last_name' => 'User',
            'email' => $role . User::count() . '@example.com', 'role' => $role, 'password' => 'test-password',
        ]);
    }
}
