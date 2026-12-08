<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminFilterValidationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAs(User::create([
            'first_name' => 'Test', 'last_name' => 'Admin',
            'email' => 'admin@example.com', 'password' => 'test-password', 'role' => 'admin',
        ]));
    }

    public function test_invalid_filter_values_return_validation_errors_instead_of_server_errors(): void
    {
        $this->getJson('/admin/all-incidents?' . http_build_query([
            'search' => ['unexpected'], 'status' => 'unknown', 'incident_type' => 999999,
        ]))->assertUnprocessable()->assertJsonValidationErrors(['search', 'status', 'incident_type']);

        $this->getJson('/admin/activity-logs?role=unknown&page=-1')
            ->assertUnprocessable()->assertJsonValidationErrors(['role', 'page']);
    }

    public function test_invalid_dates_and_reversed_date_ranges_are_rejected(): void
    {
        foreach (['/admin/all-incidents', '/admin/activity-logs'] as $url){
            $this->getJson($url . '?from_date=not-a-date')->assertUnprocessable()
                ->assertJsonValidationErrors('from_date');
            $this->getJson($url . '?from_date=2026-12-07&to_date=2026-12-01')->assertUnprocessable()
                ->assertJsonValidationErrors('to_date');
        }
    }

    public function test_either_date_can_be_used_by_itself(): void
    {
        foreach (['/admin/all-incidents', '/admin/activity-logs'] as $url){
            $this->getJson($url . '?from_date=2026-12-01')->assertOk();
            $this->getJson($url . '?to_date=2026-12-07')->assertOk();
        }
    }
}
