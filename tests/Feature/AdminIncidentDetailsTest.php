<?php

namespace Tests\Feature;

use App\Models\Incident;
use App\Models\IncidentStatusLog;
use App\Models\IncidentType;
use App\Models\Location;
use App\Models\Reporter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminIncidentDetailsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    public function test_admin_can_view_every_incident_status_without_response_controls(): void
    {
        $admin = $this->createUser('admin');
        $responder = $this->createUser('responder');
        $this->actingAs($admin);

        foreach (['reported', 'accepted', 'responding', 'resolved', 'cancelled', 'invalid'] as $status) {
            $incident = $this->createIncident();
            IncidentStatusLog::create([
                'incident_id' => $incident->id,
                'status' => 'reported',
            ])->forceFill(['created_at' => '2026-12-05 02:00:00'])->save();

            if ($status !== 'reported') {
                IncidentStatusLog::create([
                    'incident_id' => $incident->id, 'user_id' => $responder->id,
                    'status' => $status,
                ])->forceFill(['created_at' => '2026-12-05 03:30:00'])->save();
            }

            $response = $this->get(route('admin.incident-details', $incident->id));
            $response->assertOk()->assertViewIs('admin.incident-details')
                ->assertSee('Admin workspace')->assertSee('Back to all incidents')
                ->assertSee(route('admin.all-incidents'), false)
                ->assertSee($incident->reference_code)->assertSee(ucfirst($status))
                ->assertSee('Medical Emergency')->assertSee('Dec 5, 2026 - 10:00 AM')
                ->assertSee('Response summary')->assertSee('Response timeline')
                ->assertSee('No photo attached')->assertSee('No map coordinates recorded')
                ->assertDontSee('incident-response-form')->assertDontSee('Response actions');

            if ($status !== 'reported') {
                $response->assertSee('Responder User')->assertSee('Dec 5, 2026 - 11:30 AM');
                $this->assertSame(['reported', $status], $response->viewData('incident')->statusLogs->pluck('status')->all());
            }
        }

        $this->assertDatabaseCount('activity_logs', 0);
    }

    public function test_details_show_reporter_photo_and_location_coordinates_and_prefer_an_incident_pin(): void
    {
        $this->actingAs($this->createUser('admin'));
        $location = Location::create(['name' => 'Library', 'latitude' => 10.391712, 'longitude' => 124.980549]);
        $incident = $this->createIncident();
        $incident->reporter->update([
            'first_name' => 'Jamie', 'last_name' => 'Cruz', 'contact_number' => '09000000000',
        ]);
        $incident->update(['location_id' => $location->id, 'image_path' => 'incidents/example.jpg']);

        $this->get(route('admin.incident-details', $incident->id))->assertOk()
            ->assertSee('Library')->assertSee('Jamie Cruz')->assertSee('09000000000')
            ->assertSee('storage/incidents/example.jpg', false)
            ->assertSee('id="incident_detail_map"', false)
            ->assertSee('id="incident-detail-latitude" value="10.391712"', false)
            ->assertSee('id="incident-detail-longitude" value="124.980549"', false)
            ->assertDontSee('No map coordinates recorded');

        $incident->update(['latitude' => 0, 'longitude' => 0]);
        $this->get(route('admin.incident-details', $incident->id))->assertOk()
            ->assertSee('id="incident-detail-latitude" value="0"', false)
            ->assertSee('id="incident-detail-longitude" value="0"', false);
    }

    public function test_missing_status_and_optional_details_render_safely_and_report_text_is_escaped(): void
    {
        $this->actingAs($this->createUser('admin'));
        $incident = $this->createIncident();
        $description = '<script>alert("report")</script>';
        $incident->update(['description' => $description]);

        $this->get(route('admin.incident-details', $incident->id))->assertOk()
            ->assertSee('Not recorded')->assertSee('Unknown')->assertDontSee('Name not provided')->assertDontSee('Not provided')
            ->assertSee('No status changes recorded.')->assertSee('No photo attached')
            ->assertSee('No map coordinates recorded')->assertDontSee('id="incident_detail_map"', false)
            ->assertSee($description)->assertDontSee($description, false);
    }

    public function test_details_require_an_admin_and_missing_incidents_return_404(): void
    {
        $incident = $this->createIncident();
        $url = route('admin.incident-details', $incident->id);
        $this->getJson($url)->assertUnauthorized();
        $this->actingAs($this->createUser('responder'))->get($url)->assertForbidden();
        $this->actingAs($this->createUser('admin'))->get($url)->assertOk();
        $this->get(route('admin.incident-details', 99999))->assertNotFound();
    }

    private function createIncident(): Incident
    {
        $incident = Incident::create([
            'incident_type_id' => IncidentType::firstOrCreate(['name' => 'Medical Emergency'])->id,
            'reporter_id' => Reporter::create(['reporter_type' => 'student'])->id,
            'description' => 'A student requested assistance.',
        ]);
        $incident->forceFill([
            'reference_code' => 'CA-2026-' . str_pad($incident->id, 4, '0', STR_PAD_LEFT),
            'created_at' => '2026-12-05 02:00:00',
        ])->save();

        return $incident;
    }

    private function createUser(string $role): User
    {
        return User::create([
            'first_name' => ucfirst($role), 'last_name' => 'User',
            'email' => $role . User::count() . '@example.com', 'role' => $role, 'password' => 'test-password',
        ]);
    }
}
