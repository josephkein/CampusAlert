<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Incident;
use App\Models\IncidentType;
use App\Models\Reporter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class IncidentTypeManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_admin_list_is_paginated_without_report_counts_and_public_dropdown_keeps_all_types(): void
    {
        for ($index = 1; $index <= 9; $index++) {
            IncidentType::create(['name' => 'Category ' . $index]);
        }
        $type = IncidentType::latest('id')->firstOrFail();

        $this->getJson('/incidentTypes')->assertOk()->assertJsonCount(9)->assertJsonMissingPath('data');
        $this->actingAs($this->createUser('admin'));
        $this->get('/admin/incident-types')->assertOk()
            ->assertSee('id="add-incident-type-form"', false)
            ->assertSee('id="edit-incident-type-form"', false)
            ->assertDontSee('Linked reports');
        $this->getJson('/admin/incident-types')->assertOk()->assertJsonPath('total', 9)
            ->assertJsonPath('data.0.id', $type->id)->assertJsonMissingPath('data.0.incidents_count')
            ->assertJsonCount(8, 'data');
        $this->getJson('/admin/incident-types?page=2')->assertOk()->assertJsonPath('current_page', 2)
            ->assertJsonCount(1, 'data');
        $this->assertDatabaseCount('activity_logs', 0);
    }

    public function test_admin_can_add_and_edit_a_category_without_losing_linked_incidents(): void
    {
        $admin = $this->createUser('admin');
        $this->actingAs($admin)->postJson('/admin/incident-types', ['name' => "Student's Safety"])
            ->assertCreated()->assertJsonPath('success', true);
        $type = IncidentType::firstOrFail();
        $incident = $this->createIncident($type);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id, 'action' => 'Type Created',
            'description' => "New incident type created: Student's Safety",
        ]);

        $this->post('/admin/incident-types/' . $type->id, [
            '_method' => 'PATCH', 'name' => 'Safety Concern',
        ], ['Accept' => 'application/json'])->assertOk()->assertJsonPath('success', true);

        $this->assertSame('Safety Concern', $type->fresh()->name);
        $this->assertSame($type->id, $incident->fresh()->incident_type_id);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $admin->id, 'action' => 'Type Updated',
            'description' => 'Updated incident type #' . $type->id . ': Safety Concern',
        ]);
        $this->patchJson('/admin/incident-types/' . $type->id, ['name' => 'Safety Concern'])->assertOk();
        $this->assertDatabaseCount('activity_logs', 2);
    }

    public function test_empty_long_and_duplicate_category_names_are_rejected(): void
    {
        $type = IncidentType::create(['name' => 'Medical Emergency']);
        IncidentType::create(['name' => 'Fire or Smoke']);
        $this->actingAs($this->createUser('admin'));

        foreach ([' ', str_repeat('A', 256), 'Medical Emergency'] as $name) {
            $this->postJson('/admin/incident-types', ['name' => $name])->assertUnprocessable()
                ->assertJsonValidationErrors('name');
        }
        $this->patchJson('/admin/incident-types/' . $type->id, ['name' => 'Fire or Smoke'])
            ->assertUnprocessable()->assertJsonValidationErrors('name');
        $this->assertSame('Medical Emergency', $type->fresh()->name);
        $this->assertDatabaseCount('incident_types', 2);
        $this->assertDatabaseCount('activity_logs', 0);
    }

    public function test_admin_permissions_are_required_and_missing_categories_return_404(): void
    {
        $type = IncidentType::create(['name' => 'Medical Emergency']);
        $url = '/admin/incident-types/' . $type->id;
        $this->getJson('/admin/incident-types')->assertUnauthorized();
        $this->postJson('/admin/incident-types', ['name' => 'Fire'])->assertUnauthorized();
        $this->patchJson($url, ['name' => 'Updated'])->assertUnauthorized();

        $this->actingAs($this->createUser('responder'));
        $this->getJson('/admin/incident-types')->assertForbidden();
        $this->postJson('/admin/incident-types', ['name' => 'Fire'])->assertForbidden();
        $this->patchJson($url, ['name' => 'Updated'])->assertForbidden();

        $this->actingAs($this->createUser('admin'));
        $this->patchJson('/admin/incident-types/99999', ['name' => 'Updated'])->assertNotFound();
        $this->assertDatabaseCount('activity_logs', 0);
    }

    public function test_category_changes_roll_back_if_logging_fails(): void
    {
        $type = IncidentType::create(['name' => 'Medical Emergency']);
        $this->actingAs($this->createUser('admin'));
        $transactionLevel = DB::transactionLevel();
        ActivityLog::creating(function () {
            throw new \RuntimeException('Simulated audit failure');
        });

        try {
            $this->postJson('/admin/incident-types', ['name' => 'Fire'])->assertStatus(500);
            $this->patchJson('/admin/incident-types/' . $type->id, ['name' => 'Updated'])->assertStatus(500);
            $this->assertSame('Medical Emergency', $type->fresh()->name);
            $this->assertDatabaseCount('incident_types', 1);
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

    private function createIncident(IncidentType $type): Incident
    {
        return Incident::create([
            'incident_type_id' => $type->id,
            'reporter_id' => Reporter::create(['reporter_type' => 'student'])->id,
            'description' => 'A student requested assistance.',
        ]);
    }
}
