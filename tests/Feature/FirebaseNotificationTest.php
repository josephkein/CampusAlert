<?php

namespace Tests\Feature;

use App\Models\FcmDevice;
use App\Models\Incident;
use App\Models\IncidentType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FirebaseNotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Http::preventStrayRequests();
    }

    public function test_registration_is_authenticated_validated_and_updates_the_current_browser(): void
    {
        $responder = $this->createUser('responder');
        $other = $this->createUser('responder');

        $this->postJson('/responder/notification-devices', ['registration_id' => 'browser-a'])->assertUnauthorized();
        $this->actingAs($responder)->postJson('/responder/notification-devices', [])->assertUnprocessable();
        $this->postJson('/responder/notification-devices', ['registration_id' => str_repeat('x', 256)])->assertUnprocessable();

        // The request cannot choose which user receives the registration.
        $this->postJson('/responder/notification-devices', [
            'registration_id' => 'browser-a', 'user_id' => $other->id,
        ])->assertOk()->assertSessionHas('fcm_registration_id', 'browser-a');
        $this->postJson('/responder/notification-devices', ['registration_id' => 'browser-a'])->assertOk();
        $this->assertDatabaseCount('fcm_devices', 1);
        $this->assertDatabaseHas('fcm_devices', ['registration_id' => 'browser-a', 'user_id' => $responder->id]);
        $this->assertDatabaseCount('activity_logs', 1);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $responder->id,
            'action' => 'Push Enabled',
            'description' => 'Registered this browser for incident push notifications.',
        ]);

        // Switching accounts in the same browser replaces the old association.
        $this->actingAs($other)->postJson('/responder/notification-devices', ['registration_id' => 'browser-a'])->assertOk();
        $this->assertDatabaseCount('fcm_devices', 1);
        $this->assertDatabaseHas('fcm_devices', ['registration_id' => 'browser-a', 'user_id' => $other->id]);
        $this->assertDatabaseCount('activity_logs', 2);
    }

    public function test_admins_cannot_register_for_responder_pushes(): void
    {
        $admin = $this->createUser('admin');
        $this->actingAs($admin)->postJson('/responder/notification-devices', ['registration_id' => 'browser-a'])->assertForbidden();
        $this->assertDatabaseCount('fcm_devices', 0);
    }

    public function test_device_removal_is_scoped_to_the_authenticated_responder(): void
    {
        $responder = $this->createUser('responder');
        $other = $this->createUser('responder');
        FcmDevice::create(['user_id' => $other->id, 'registration_id' => 'other-browser']);

        $this->actingAs($responder)->postJson('/responder/notification-devices', ['registration_id' => 'my-browser'])->assertOk();
        $this->deleteJson('/responder/notification-devices', ['registration_id' => 'other-browser'])->assertOk();
        $this->assertDatabaseHas('fcm_devices', ['registration_id' => 'other-browser']);
        $this->deleteJson('/responder/notification-devices', ['registration_id' => 'my-browser'])
            ->assertOk()->assertSessionMissing('fcm_registration_id');
        $this->assertDatabaseMissing('fcm_devices', ['registration_id' => 'my-browser']);
        $this->deleteJson('/responder/notification-devices', ['registration_id' => 'my-browser'])->assertOk();
        $this->assertDatabaseCount('activity_logs', 2);
        $this->assertDatabaseHas('activity_logs', [
            'user_id' => $responder->id,
            'action' => 'Push Disabled',
            'description' => 'Removed this browser registration for incident push notifications.',
        ]);
    }

    public function test_logout_removes_only_the_current_browsers_registration(): void
    {
        $responder = $this->createUser('responder');
        FcmDevice::create(['user_id' => $responder->id, 'registration_id' => 'phone-browser']);
        $this->actingAs($responder)->postJson('/responder/notification-devices', ['registration_id' => 'laptop-browser'])->assertOk();

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
        $this->assertDatabaseMissing('fcm_devices', ['registration_id' => 'laptop-browser']);
        $this->assertDatabaseHas('fcm_devices', ['registration_id' => 'phone-browser']);
    }

    public function test_live_unread_counts_are_scoped_to_the_current_user(): void
    {
        $responder = $this->createUser('responder');
        $this->actingAs($responder)->getJson('/responder/notifications/unread-count')->assertOk()
            ->assertJsonPath('user_id', $responder->id)->assertJsonPath('unread_count', 0);
    }

    public function test_pushes_target_responder_fids_after_the_incident_transaction_commits(): void
    {
        $this->configureTestCredentials();
        $responder = $this->createUser('responder');
        $admin = $this->createUser('admin');
        FcmDevice::create(['user_id' => $responder->id, 'registration_id' => 'responder-fid']);
        FcmDevice::create(['user_id' => $admin->id, 'registration_id' => 'admin-fid']);
        $initialTransactionLevel = DB::transactionLevel();

        Http::fake(function($request) use ($initialTransactionLevel, $responder){
            $this->assertSame($initialTransactionLevel, DB::transactionLevel());
            $this->assertDatabaseCount('incidents', 1);
            $this->assertDatabaseHas('notifications', ['user_id' => $responder->id, 'is_read' => false]);
            return Http::response(['name' => 'projects/test-project/messages/test'], 200);
        });

        $this->submitIncident()->assertOk()->assertJsonPath('success', true);
        $incident = Incident::firstOrFail();
        Http::assertSentCount(1);
        Http::assertSent(function($request) use ($incident, $responder){
            return $request->url() === 'https://fcm.googleapis.com/v1/projects/test-project/messages:send'
                && $request->hasHeader('Authorization', 'Bearer test-access-token')
                && $request['message']['fid'] === 'responder-fid'
                && $request['message']['data']['incident_id'] === (string) $incident->id
                && $request['message']['data']['user_id'] === (string) $responder->id;
        });
    }

    public function test_one_failed_delivery_does_not_fail_the_report_or_stop_other_deliveries(): void
    {
        $this->configureTestCredentials();
        $responder = $this->createUser('responder');
        FcmDevice::create(['user_id' => $responder->id, 'registration_id' => 'browser-a']);
        FcmDevice::create(['user_id' => $responder->id, 'registration_id' => 'browser-b']);
        Http::fakeSequence()->push(['error' => ['status' => 'UNAVAILABLE']], 503)
            ->push(['name' => 'sent'], 200);

        $this->submitIncident()->assertOk()->assertJsonPath('success', true);
        $this->assertDatabaseCount('incidents', 1);
        $this->assertDatabaseCount('notifications', 1);
        $this->assertDatabaseCount('fcm_devices', 2);
        Http::assertSentCount(2);
    }

    public function test_only_confirmed_unregistered_devices_are_deleted(): void
    {
        $this->configureTestCredentials();
        $responder = $this->createUser('responder');
        FcmDevice::create(['user_id' => $responder->id, 'registration_id' => 'expired-fid']);
        FcmDevice::create(['user_id' => $responder->id, 'registration_id' => 'valid-fid']);
        Http::fakeSequence()->push(['error' => ['details' => [['errorCode' => 'UNREGISTERED']]]], 404)
            ->push(['error' => ['status' => 'NOT_FOUND']], 404);

        $this->submitIncident()->assertOk()->assertJsonPath('success', true);
        $this->assertDatabaseMissing('fcm_devices', ['registration_id' => 'expired-fid']);
        $this->assertDatabaseHas('fcm_devices', ['registration_id' => 'valid-fid']);
    }

    public function test_missing_credentials_do_not_prevent_incident_reporting(): void
    {
        config(['services.firebase.credentials' => storage_path('missing-test-credentials.json')]);
        $responder = $this->createUser('responder');
        FcmDevice::create(['user_id' => $responder->id, 'registration_id' => 'browser-a']);

        $this->submitIncident()->assertOk()->assertJsonPath('success', true);
        $this->assertDatabaseCount('incidents', 1);
        $this->assertDatabaseCount('notifications', 1);
        Http::assertNothingSent();
    }

    private function createUser(string $role): User
    {
        return User::create([
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => fake()->unique()->safeEmail(),
            'password' => 'test-password',
            'role' => $role,
        ]);
    }

    private function configureTestCredentials(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('firebase-test.json', '{}');
        $path = Storage::disk('local')->path('firebase-test.json');
        config(['services.firebase.project_id' => 'test-project', 'services.firebase.credentials' => $path]);

        // Avoid real OAuth requests: these tests exercise delivery using a cached test token.
        Cache::put('firebase_access_token_' . sha1($path), 'test-access-token', now()->addMinutes(50));
    }

    private function submitIncident()
    {
        $type = IncidentType::create(['name' => 'Medical Emergency']);
        return $this->postJson('/incident', [
            'incident_type' => $type->id,
            'reporter_type' => 'student',
            'description' => 'A student requested medical assistance.',
            'latitude' => 10.3920483,
            'longitude' => 124.9799425,
        ]);
    }
}
