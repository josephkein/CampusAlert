<?php

namespace Tests\Feature;

use App\Http\Controllers\LocationController;
use App\Models\ActivityLog;
use App\Models\FcmDevice;
use App\Models\Incident;
use App\Models\IncidentStatusLog;
use App\Models\IncidentType;
use App\Models\Location;
use App\Models\Notification;
use App\Models\Reporter;
use App\Models\User;
use Database\Seeders\IncidentSeeder;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class TransactionRollbackTest extends TestCase
{
    use RefreshDatabase;

    private User $responder;
    private int $initialTransactionLevel;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        $this->responder = User::create([
            'first_name' => 'Test', 'last_name' => 'Responder',
            'email' => 'responder@example.com', 'role' => 'responder',
            'password' => 'old-password',
        ]);
        $this->actingAs($this->responder);
        $this->initialTransactionLevel = DB::transactionLevel();

        // Simulate a failed audit insert after the main database change.
        ActivityLog::creating(function() {
            throw new \RuntimeException('Test activity failure');
        });
    }

    protected function tearDown(): void
    {
        ActivityLog::flushEventListeners();
        parent::tearDown();
    }

    public function test_profile_and_password_changes_roll_back_when_logging_fails(): void
    {
        $url = '/responder/profile/' . $this->responder->id;
        $this->patchJson($url, [
            'first_name' => 'Changed', 'last_name' => 'Name', 'email' => 'changed@example.com',
        ])->assertStatus(500)->assertJsonPath('success', false);

        $this->assertDatabaseHas('users', [
            'id' => $this->responder->id, 'first_name' => 'Test', 'email' => 'responder@example.com',
        ]);
        $this->assertSame($this->initialTransactionLevel, DB::transactionLevel());

        $this->patchJson($url . '/password', [
            'current_password' => 'old-password', 'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])->assertStatus(500)->assertJsonPath('success', false);

        $this->assertTrue(Hash::check('old-password', $this->responder->fresh()->password));
        $this->assertNull($this->responder->fresh()->remember_token);
        $this->assertSame($this->initialTransactionLevel, DB::transactionLevel());
        $this->assertDatabaseCount('activity_logs', 0);
    }

    public function test_notification_read_and_delete_changes_roll_back_when_logging_fails(): void
    {
        $incident = $this->createIncident();
        $notification = Notification::create([
            'user_id' => $this->responder->id, 'incident_id' => $incident->id,
        ]);

        $this->patchJson('/responder/notifications/' . $notification->id . '/read')
            ->assertStatus(500)->assertJsonPath('success', false);
        $this->assertFalse($notification->fresh()->is_read);
        $this->assertSame($this->initialTransactionLevel, DB::transactionLevel());

        $this->patchJson('/responder/notifications/read-all')
            ->assertStatus(500)->assertJsonPath('success', false);
        $this->assertFalse($notification->fresh()->is_read);
        $this->assertSame($this->initialTransactionLevel, DB::transactionLevel());

        $this->deleteJson('/responder/notifications/' . $notification->id)
            ->assertStatus(500)->assertJsonPath('success', false);
        $this->assertDatabaseHas('notifications', ['id' => $notification->id, 'is_read' => false]);
        $this->assertSame($this->initialTransactionLevel, DB::transactionLevel());
        $this->assertDatabaseCount('activity_logs', 0);
    }

    public function test_device_changes_roll_back_and_preserve_the_session_when_logging_fails(): void
    {
        FcmDevice::create(['user_id' => $this->responder->id, 'registration_id' => 'existing-browser']);
        $this->withSession(['fcm_registration_id' => 'existing-browser']);

        $this->postJson('/responder/notification-devices', ['registration_id' => 'new-browser'])
            ->assertStatus(500)->assertJsonPath('success', false)
            ->assertSessionHas('fcm_registration_id', 'existing-browser');
        $this->assertDatabaseMissing('fcm_devices', ['registration_id' => 'new-browser']);
        $this->assertSame($this->initialTransactionLevel, DB::transactionLevel());

        $this->deleteJson('/responder/notification-devices', ['registration_id' => 'existing-browser'])
            ->assertStatus(500)->assertJsonPath('success', false)
            ->assertSessionHas('fcm_registration_id', 'existing-browser');
        $this->assertDatabaseHas('fcm_devices', ['registration_id' => 'existing-browser']);
        $this->assertSame($this->initialTransactionLevel, DB::transactionLevel());
        $this->assertDatabaseCount('activity_logs', 0);
    }

    public function test_incident_status_and_handling_timestamp_roll_back_when_logging_fails(): void
    {
        $incident = $this->createIncident();
        $incident->update(['updated_at' => now()->subDay()]);
        $originalUpdatedAt = $incident->fresh()->updated_at;

        $this->patchJson('/responder/active-incidents/' . $incident->id . '/status', ['status' => 'accepted'])
            ->assertStatus(500)->assertJsonPath('success', false);

        $this->assertSame('reported', $incident->fresh()->latestStatusLogs->status);
        $this->assertTrue($originalUpdatedAt->equalTo($incident->fresh()->updated_at));
        $this->assertDatabaseCount('incident_status_logs', 1);
        $this->assertDatabaseCount('activity_logs', 0);
        $this->assertSame($this->initialTransactionLevel, DB::transactionLevel());
    }

    public function test_location_creation_rolls_back_when_logging_fails(): void
    {
        $admin = User::create([
            'first_name' => 'Admin', 'last_name' => 'User',
            'email' => 'admin@example.com', 'role' => 'admin', 'password' => 'old-password',
        ]);
        $this->actingAs($admin);

        $this->postJson('/admin/locations', [
            'name' => 'Library', 'latitude' => 10.39, 'longitude' => 124.98,
        ])->assertStatus(500)->assertJsonPath('success', false);

        $this->assertDatabaseCount('locations', 0);
        $this->assertDatabaseCount('activity_logs', 0);
        $this->assertSame($this->initialTransactionLevel, DB::transactionLevel());
    }

    public function test_incident_seeder_rolls_back_and_reports_a_missing_location(): void
    {
        // The first sample can be saved, but the second needs a missing Canteen.
        Location::create(['name' => 'Library', 'latitude' => 10.39, 'longitude' => 124.98]);
        $failed = false;

        try{
            $this->seed(IncidentSeeder::class);
        }
        catch (ModelNotFoundException $e){
            $failed = true;
        }

        $this->assertTrue($failed);
        foreach (['incidents', 'reporters', 'incident_types', 'incident_status_logs'] as $table) {
            $this->assertDatabaseCount($table, 0);
        }
        $this->assertSame($this->initialTransactionLevel, DB::transactionLevel());
    }

    private function createIncident(): Incident
    {
        $incident = Incident::create([
            'incident_type_id' => IncidentType::create(['name' => 'Medical Emergency'])->id,
            'reporter_id' => Reporter::create(['reporter_type' => 'student'])->id,
            'description' => 'A student requested assistance.',
        ]);
        IncidentStatusLog::create(['incident_id' => $incident->id, 'status' => 'reported']);

        return $incident;
    }
}
