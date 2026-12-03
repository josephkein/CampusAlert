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

class IncidentHistoryDetailsTest extends TestCase
{
    use RefreshDatabase;

    public function test_responder_can_view_each_closed_status_and_its_history_link(): void
    {
        $this->withoutVite();
        $this->actingAs($this->createResponder());

        foreach (['resolved', 'cancelled', 'invalid'] as $status) {
            $incident = $this->createIncident($status);
            $url = route('responder.incident-history-details', $incident->id);

            $this->get($url)
                ->assertOk()
                ->assertSee($incident->reference_code)
                ->assertSee(ucfirst($status))
                ->assertSee('No photo attached')
                ->assertSee('No map coordinates recorded')
                ->assertSee('Name not provided')
                ->assertSeeInOrder(['Response timeline', 'Reported', ucfirst($status)])
                ->assertDontSee('Response actions');

            $this->get(route('responder.incident-history'))
                ->assertOk()
                ->assertSee($url);
        }
    }

    public function test_details_show_saved_reporter_photo_coordinates_and_responder(): void
    {
        $this->withoutVite();
        $user = $this->createResponder();
        $incident = $this->createIncident('resolved');
        $incident->reporter->update(['first_name' => 'Alex', 'last_name' => 'Reyes', 'contact_number' => '09170000000']);
        $incident->update([
            'location_id' => Location::create(['name' => 'Library', 'latitude' => 10.39, 'longitude' => 124.98])->id,
            'image_path' => 'incident_images/report.jpg',
        ]);
        $incident->latestStatusLogs->forceFill(['user_id' => $user->id, 'created_at' => '2026-11-29 05:00:00'])->save();

        $this->actingAs($user)
            ->get(route('responder.incident-history-details', $incident->id))
            ->assertOk()
            ->assertSee('Alex Reyes')
            ->assertSee('Jamie Cruz')
            ->assertSee('09170000000')
            ->assertSee('Library')
            ->assertSee('storage/incident_images/report.jpg')
            ->assertSee('incident_history_map')
            ->assertSee('Nov 29, 2026 · 1:00 PM');
    }

    public function test_active_and_missing_incidents_do_not_open_as_history(): void
    {
        $this->actingAs($this->createResponder());

        foreach (['reported', 'accepted', 'responding'] as $status) {
            $incident = $this->createIncident($status);
            $this->get(route('responder.incident-history-details', $incident->id))->assertNotFound();
        }

        $incident = $this->createIncident('resolved');
        IncidentStatusLog::create(['incident_id' => $incident->id, 'status' => 'responding']);
        $this->get(route('responder.incident-history-details', $incident->id))->assertNotFound();
        $this->get(route('responder.incident-history-details', 99999))->assertNotFound();
    }

    public function test_history_details_require_a_responder(): void
    {
        $url = route('responder.incident-history-details', 1);
        $this->get($url)->assertRedirect('/login');
        $this->actingAs(User::make(['id' => 1, 'role' => 'admin']))->get($url)->assertForbidden();
    }

    public function test_history_fetch_returns_paginated_closed_incidents_only(): void
    {
        $this->actingAs($this->createResponder());

        for ($i = 0; $i < 8; $i++) {
            $this->createIncident(['resolved', 'cancelled', 'invalid'][$i % 3]);
        }

        foreach (['reported', 'accepted', 'responding'] as $status) {
            $this->createIncident($status);
        }

        $reopened = $this->createIncident('resolved');
        IncidentStatusLog::create(['incident_id' => $reopened->id, 'status' => 'responding']);

        $this->getJson(route('responder.incident-history'))
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('incidents.total', 8)
            ->assertJsonPath('incidents.per_page', 7)
            ->assertJsonPath('incidents.last_page', 2)
            ->assertJsonCount(7, 'incidents.data')
            ->assertJsonStructure(['incidents' => ['data' => [['incident_type', 'location', 'latest_status_logs']]]]);

        $this->getJson(route('responder.incident-history', ['page' => 2]))
            ->assertOk()
            ->assertJsonPath('incidents.current_page', 2)
            ->assertJsonPath('incidents.from', 8)
            ->assertJsonCount(1, 'incidents.data');
    }

    public function test_history_fetch_searches_references_and_validates_search(): void
    {
        $this->actingAs($this->createResponder());
        $target = $this->createIncident('cancelled');
        $this->createIncident('resolved');
        $active = $this->createIncident('reported');

        $this->getJson(route('responder.incident-history', ['search' => $target->reference_code]))
            ->assertOk()
            ->assertJsonPath('incidents.total', 1)
            ->assertJsonPath('incidents.data.0.id', $target->id);

        $this->getJson(route('responder.incident-history', ['search' => $active->reference_code]))
            ->assertOk()
            ->assertJsonPath('incidents.total', 0)
            ->assertJsonCount(0, 'incidents.data');

        $this->getJson(route('responder.incident-history', ['search' => str_repeat('a', 256)]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('search');
    }

    private function createIncident(string $status): Incident
    {
        $incident = Incident::create([
            'incident_type_id' => IncidentType::create(['name' => 'Medical Emergency'])->id,
            'reporter_id' => Reporter::create(['reporter_type' => 'student'])->id,
            'description' => 'A student requested assistance.',
        ]);
        $incident->update(['reference_code' => 'CA-2026-' . str_pad($incident->id, 4, '0', STR_PAD_LEFT)]);
        IncidentStatusLog::create(['incident_id' => $incident->id, 'status' => 'reported'])
            ->forceFill(['created_at' => '2026-11-29 04:00:00'])->save();
        IncidentStatusLog::create(['incident_id' => $incident->id, 'status' => $status]);

        return $incident;
    }

    private function createResponder(): User
    {
        return User::create([
            'first_name' => 'Jamie',
            'last_name' => 'Cruz',
            'email' => 'jamie@example.com',
            'password' => 'password',
            'role' => 'responder',
        ]);
    }
}
