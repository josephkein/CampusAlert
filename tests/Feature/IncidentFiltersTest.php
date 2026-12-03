<?php

namespace Tests\Feature;

use App\Models\Incident;
use App\Models\IncidentStatusLog;
use App\Models\IncidentType;
use App\Models\Reporter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IncidentFiltersTest extends TestCase
{
    use RefreshDatabase;

    private IncidentType $medical;
    private IncidentType $fire;
    private Reporter $reporter;

    protected function setUp(): void
    {
        parent::setUp();

        $this->medical = IncidentType::create(['name' => 'Medical Emergency']);
        $this->fire = IncidentType::create(['name' => 'Fire or Smoke']);
        $this->reporter = Reporter::create(['reporter_type' => 'student']);

        $this->actingAs(User::create([
            'first_name' => 'Jamie',
            'last_name' => 'Cruz',
            'email' => 'jamie@example.com',
            'password' => 'password',
            'role' => 'responder',
        ]));
    }

    public function test_status_filters_use_the_latest_log_and_all_keeps_each_page_in_its_group(): void
    {
        $incidents = [];

        foreach (['reported', 'accepted', 'responding', 'resolved', 'cancelled', 'invalid'] as $status) {
            $incidents[$status] = $this->createIncident($status, $this->medical->id);
        }

        $pages = [
            '/responder/active-incidents/data' => ['reported', 'accepted', 'responding'],
            '/responder/incident-history' => ['resolved', 'cancelled', 'invalid'],
        ];

        foreach ($pages as $url => $statuses) {
            foreach ($statuses as $status) {
                $this->getJson($url . '?' . http_build_query(['status' => $status]))
                    ->assertOk()
                    ->assertJsonPath('incidents.total', 1)
                    ->assertJsonPath('incidents.data.0.id', $incidents[$status]->id);
            }

            $this->getJson($url . '?status=&incident_type=&search=')
                ->assertOk()
                ->assertJsonPath('incidents.total', 3);
        }
    }

    public function test_combined_filters_are_preserved_across_pages_with_consistent_ordering(): void
    {
        $pages = [
            '/responder/active-incidents/data' => 'accepted',
            '/responder/incident-history' => 'resolved',
        ];

        foreach ($pages as $url => $status) {
            $matchingIds = [];

            for ($i = 0; $i < 8; $i++) {
                $matchingIds[] = $this->createIncident($status, $this->medical->id)->id;
            }

            $this->createIncident($status, $this->fire->id);
            $this->createIncident($status === 'accepted' ? 'responding' : 'cancelled', $this->medical->id);
            $this->createIncident($status, $this->medical->id)->update(['reference_code' => 'OTHER-' . $status]);

            $filters = ['search' => 'CA-2026-', 'status' => $status, 'incident_type' => $this->medical->id];
            $response = $this->getJson($url . '?' . http_build_query($filters))
                ->assertOk()
                ->assertJsonPath('incidents.total', 8)
                ->assertJsonPath('incidents.last_page', 2)
                ->assertJsonCount(7, 'incidents.data');

            $this->assertSame(array_slice(array_reverse($matchingIds), 0, 7), array_column($response->json('incidents.data'), 'id'));

            parse_str(parse_url($response->json('incidents.next_page_url'), PHP_URL_QUERY), $nextPage);
            $this->assertEquals($filters + ['page' => 2], $nextPage);

            $this->getJson($url . '?' . http_build_query($filters + ['page' => 2]))
                ->assertOk()
                ->assertJsonPath('incidents.from', 8)
                ->assertJsonPath('incidents.to', 8)
                ->assertJsonPath('incidents.data.0.id', $matchingIds[0])
                ->assertJsonCount(1, 'incidents.data');
        }
    }

    public function test_type_filter_works_alone_and_combined_filters_can_return_no_records(): void
    {
        foreach (['reported', 'resolved'] as $status) {
            $this->createIncident($status, $this->medical->id);
            $this->createIncident($status, $this->fire->id);
        }

        foreach (['/responder/active-incidents/data', '/responder/incident-history'] as $url) {
            $this->getJson($url . '?' . http_build_query(['incident_type' => $this->fire->id]))
                ->assertOk()
                ->assertJsonPath('incidents.total', 1)
                ->assertJsonPath('incidents.data.0.incident_type.id', $this->fire->id);

            $this->getJson($url . '?' . http_build_query(['incident_type' => $this->medical->id, 'search' => 'MISSING']))
                ->assertOk()
                ->assertJsonPath('incidents.total', 0)
                ->assertJsonPath('incidents.from', null)
                ->assertJsonCount(0, 'incidents.data');
        }
    }

    public function test_invalid_statuses_and_type_ids_are_rejected(): void
    {
        $pages = [
            '/responder/active-incidents/data' => 'resolved',
            '/responder/incident-history' => 'accepted',
        ];

        foreach ($pages as $url => $wrongStatus) {
            $this->getJson($url . '?' . http_build_query(['status' => $wrongStatus]))
                ->assertUnprocessable()
                ->assertJsonValidationErrors('status');

            foreach (['not-an-id', 99999] as $type) {
                $this->getJson($url . '?' . http_build_query(['incident_type' => $type]))
                    ->assertUnprocessable()
                    ->assertJsonValidationErrors('incident_type');
            }
        }
    }

    private function createIncident(string $status, int $typeId): Incident
    {
        $incident = Incident::create([
            'incident_type_id' => $typeId,
            'reporter_id' => $this->reporter->id,
            'description' => 'A campus incident was reported.',
        ]);
        $incident->forceFill([
            'reference_code' => 'CA-2026-' . str_pad($incident->id, 4, '0', STR_PAD_LEFT),
            'created_at' => '2026-11-30 01:00:00',
        ])->save();

        IncidentStatusLog::create(['incident_id' => $incident->id, 'status' => 'reported']);

        if ($status !== 'reported') {
            IncidentStatusLog::create(['incident_id' => $incident->id, 'status' => $status]);
        }

        return $incident;
    }
}
