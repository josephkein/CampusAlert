<?php

namespace Tests\Feature;

use App\Models\ActivityLog;
use App\Models\Incident;
use App\Models\IncidentStatusLog;
use App\Models\IncidentType;
use App\Models\Location;
use App\Models\Reporter;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->travelTo(now()->setDate(2026, 12, 6)->setTime(0, 0));
    }

    public function test_dashboard_uses_real_counts_latest_statuses_and_recent_records(): void
    {
        $admin = $this->user('admin');
        $this->user('responder');
        Location::create(['name' => 'Library', 'latitude' => 10.39, 'longitude' => 124.98]);

        foreach (['reported', 'accepted', 'responding', 'resolved', 'cancelled', 'invalid'] as $status) {
            $this->incident($status, '2026-12-06 00:00:00');
        }

        ActivityLog::create([
            'user_id' => $admin->id,
            'action' => 'Type Created',
            'description' => 'Created a campus report category.',
        ]);

        $response = $this->actingAs($admin)->get('/admin/dashboard')->assertOk()
            ->assertSee('Created a campus report category.')->assertSee('CA-TEST-6')
            ->assertDontSee('CA-2026-0128')->assertSee('href="/admin/users"', false)
            ->assertSee('id="admin-reports-chart"', false)
            ->assertSee('https://cdn.jsdelivr.net/npm/chart.js@4.5.1/dist/chart.umd.min.js', false);
        $data = $response->viewData('incident');

        $this->assertSame(6, $data['total']);
        $this->assertSame(3, $data['active']);
        $this->assertSame(1, $data['resolved']);
        $this->assertSame(1, $data['responders']);
        $this->assertSame(1, $data['typeCount']);
        $this->assertSame(1, $data['locationCount']);
        $this->assertSame(6, $data['weeklyTotal']);
        $this->assertEquals(0.9, $data['dailyAverage']);
        $this->assertEquals(16.7, $data['resolvedPercentage']);
        $this->assertSame(5, $data['recentIncidents']->count());
        $this->assertSame([6, 5, 4, 3, 2], $data['recentIncidents']->pluck('id')->all());

        foreach ($data['statusCounts'] as $count) {
            $this->assertSame(1, $count);
        }
    }

    public function test_chart_counts_seven_manila_calendar_days_with_zero_days(): void
    {
        $this->incident('reported', '2026-11-29 15:59:59');
        $this->incident('reported', '2026-11-29 16:00:00');
        $this->incident('reported', '2026-12-06 15:59:59');
        $this->incident('reported', '2026-12-06 16:00:00');

        $data = $this->actingAs($this->user('admin'))->get('/admin/dashboard')
            ->assertOk()->viewData('incident');

        $this->assertSame(2, $data['weeklyTotal']);
        $this->assertSame(['30 Nov', '01 Dec', '02 Dec', '03 Dec', '04 Dec', '05 Dec', '06 Dec'], $data['chartData']['labels']);
        $this->assertSame([1, 0, 0, 0, 0, 0, 1], $data['chartData']['counts']);
    }

    public function test_empty_dashboard_and_missing_relationships_render_safely(): void
    {
        $this->actingAs($this->user('admin'))->get('/admin/dashboard')->assertOk()
            ->assertSee('No reports in the last seven days.')
            ->assertSee('No incidents reported yet.')
            ->assertSee('No activity recorded yet.');

        $incident = $this->incident('reported', '2026-12-06 00:00:00');
        $incident->statusLogs()->delete();
        ActivityLog::create(['action' => 'Submitted Incident', 'description' => '<script>alert(1)</script>']);

        $response = $this->get('/admin/dashboard')->assertOk()
            ->assertSee('Not recorded')->assertSee('Unknown actor')
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
        $this->assertSame(1, $response->viewData('incident')['statusCounts']['unrecorded']);
    }

    public function test_dashboard_requires_an_administrator(): void
    {
        $this->getJson('/admin/dashboard')->assertUnauthorized();
        $this->actingAs($this->user('responder'))->get('/admin/dashboard')->assertForbidden();
    }

    private function incident(string $status, string $createdAt): Incident
    {
        $type = IncidentType::firstOrCreate(['name' => 'Medical Emergency']);
        $reporter = Reporter::create(['reporter_type' => 'student']);
        $incident = Incident::create([
            'incident_type_id' => $type->id,
            'reporter_id' => $reporter->id,
            'description' => 'A campus report.',
        ]);
        $incident->forceFill([
            'reference_code' => 'CA-TEST-' . $incident->id,
            'created_at' => $createdAt,
        ])->save();
        IncidentStatusLog::create(['incident_id' => $incident->id, 'status' => 'reported']);

        if ($status !== 'reported') {
            IncidentStatusLog::create(['incident_id' => $incident->id, 'status' => $status]);
        }

        return $incident;
    }

    private function user(string $role): User
    {
        return User::create([
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => $role . User::count() . '@example.com',
            'password' => 'test-password',
            'role' => $role,
        ]);
    }
}
