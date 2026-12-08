<?php

namespace Tests\Feature;

use App\Models\Incident;
use App\Models\IncidentStatusLog;
use App\Models\IncidentType;
use App\Models\Location;
use App\Models\Reporter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PublicIncidentReportingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Http::preventStrayRequests();
    }

    private function reportData(): array
    {
        $type = IncidentType::firstOrCreate(['name' => 'Fire or Smoke']);

        return [
            'incident_type' => $type->id,
            'reporter_type' => 'student',
            'description' => 'Smoke was seen near the building.',
            'locations' => '',
            'latitude' => 10.3920483,
            'longitude' => 124.9799425,
        ];
    }

    public function test_failed_photo_storage_rolls_back_the_report(): void
    {
        $disk = \Mockery::mock();
        $disk->shouldReceive('putFileAs')->once()->andReturn(false);
        Storage::shouldReceive('disk')->with('public')->andReturn($disk);

        $data = $this->reportData();
        $data['photo'] = UploadedFile::fake()->createWithContent('photo.png', base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jZ7kAAAAASUVORK5CYII='
        ));

        $this->postJson('/incident', $data)->assertStatus(500)
            ->assertJsonPath('success', false)->assertJsonMissingPath('error');

        $this->assertDatabaseCount('reporters', 0);
        $this->assertDatabaseCount('incidents', 0);
        $this->assertDatabaseCount('incident_status_logs', 0);
        $this->assertDatabaseCount('notifications', 0);
        $this->assertDatabaseCount('activity_logs', 0);
        Http::assertNothingSent();
    }

    public function test_successful_photo_storage_keeps_the_attachment(): void
    {
        Storage::fake('public');

        $data = $this->reportData();
        $data['photo'] = UploadedFile::fake()->createWithContent('photo.png', base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jZ7kAAAAASUVORK5CYII='
        ));

        $this->postJson('/incident', $data)->assertOk()->assertJsonPath('success', true);

        $incident = Incident::firstOrFail();
        $this->assertNotEmpty($incident->image_path);
        Storage::disk('public')->assertExists($incident->image_path);
    }

    public function test_public_map_report_returns_a_reference_and_working_tracking_link(): void
    {
        $response = $this->postJson('/incident', $this->reportData())
            ->assertOk()->assertJsonPath('success', true);

        $incident = Incident::firstOrFail();
        $this->assertSame($incident->reference_code, $response->json('reference_code'));
        $this->assertSame(route('tracking', $incident->reference_code), $response->json('tracking_url'));
        $this->assertDatabaseHas('activity_logs', ['user_id' => null, 'action' => 'Submitted Incident']);
        $this->get($response->json('tracking_url'))->assertOk()->assertSee($incident->reference_code);
    }

    public function test_predefined_location_does_not_require_a_map_pin(): void
    {
        $location = Location::create(['name' => 'Library', 'latitude' => 10.39, 'longitude' => 124.98]);
        $data = $this->reportData();
        $data['locations'] = $location->id;
        unset($data['latitude'], $data['longitude']);

        $this->postJson('/incident', $data)->assertOk()->assertJsonPath('success', true);
        $this->assertDatabaseHas('incidents', ['location_id' => $location->id, 'latitude' => null, 'longitude' => null]);
    }

    public function test_required_report_fields_are_rejected_before_database_writes(): void
    {
        $data = $this->reportData();
        unset($data['description'], $data['reporter_type']);

        $this->postJson('/incident', $data)->assertUnprocessable()
            ->assertJsonValidationErrors(['description', 'reporter_type']);
        $this->assertDatabaseCount('reporters', 0);
        $this->assertDatabaseCount('incidents', 0);
    }

    public function test_location_is_required_and_map_coordinates_must_be_complete_and_in_range(): void
    {
        $data = $this->reportData();
        unset($data['latitude'], $data['longitude']);
        $this->postJson('/incident', $data)->assertUnprocessable()
            ->assertJsonValidationErrors(['latitude', 'longitude']);

        $data['latitude'] = 10.39;
        $this->postJson('/incident', $data)->assertUnprocessable()->assertJsonValidationErrors('longitude');

        $data['latitude'] = 999;
        $data['longitude'] = 999;
        $this->postJson('/incident', $data)->assertUnprocessable()
            ->assertJsonValidationErrors(['latitude', 'longitude']);
        $this->assertDatabaseCount('incidents', 0);
    }

    public function test_unknown_locations_and_oversized_descriptions_are_validation_errors(): void
    {
        $data = $this->reportData();
        $data['locations'] = 999999;
        $data['description'] = str_repeat('a', 256);

        $this->postJson('/incident', $data)->assertUnprocessable()
            ->assertJsonValidationErrors(['locations', 'description']);
        $this->assertDatabaseCount('incidents', 0);
    }

    public function test_public_reporting_is_limited_without_saving_the_blocked_report(): void
    {
        $data = $this->reportData();

        for ($attempt = 0; $attempt < 5; $attempt++){
            $this->postJson('/incident', $data)->assertOk()->assertJsonPath('success', true);
        }

        $this->postJson('/incident', $data)->assertStatus(429)->assertHeader('Retry-After');
        $this->assertDatabaseCount('incidents', 5);
    }

    public function test_public_tracking_uses_each_recorded_status_and_its_actual_manila_time(): void
    {
        $reporter = Reporter::create(['reporter_type' => 'student']);
        $type = IncidentType::create(['name' => 'Fire or Smoke']);

        foreach (['accepted', 'responding', 'resolved', 'cancelled', 'invalid'] as $index => $status){
            $incident = Incident::create([
                'reference_code' => 'CA-2026-TEST-' . $index,
                'incident_type_id' => $type->id,
                'reporter_id' => $reporter->id,
                'description' => 'A test report.',
            ]);
            $reportedLog = IncidentStatusLog::create([
                'incident_id' => $incident->id,
                'status' => 'reported',
            ]);
            $reportedLog->forceFill(['created_at' => '2026-12-03 01:15:00'])->save();

            $statusLog = IncidentStatusLog::create([
                'incident_id' => $incident->id,
                'status' => $status,
            ]);
            $statusLog->forceFill(['created_at' => '2026-12-03 02:35:00'])->save();

            $this->get('/tracking/' . $incident->reference_code)->assertOk()
                ->assertSee(ucfirst($status))->assertSee('Dec 3, 2026 9:15 AM')
                ->assertSee('Dec 3, 2026 10:35 AM')->assertDontSee('Waiting')
                ->assertDontSee('10:44 AM')->assertDontSee('10:46 AM');
        }
    }

    public function test_tracking_handles_a_legacy_incident_without_status_logs(): void
    {
        $data = $this->reportData();
        $incident = Incident::create([
            'reference_code' => 'CA-2026-NO-LOGS',
            'incident_type_id' => $data['incident_type'],
            'reporter_id' => Reporter::create(['reporter_type' => 'student'])->id,
            'description' => 'A legacy report.',
        ]);

        $this->get('/tracking/' . $incident->reference_code)->assertOk()
            ->assertSee('Not recorded')->assertSee('No status updates have been recorded yet.');
    }
}
