<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class ActivitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Use existing users so their IDs do not need to be hardcoded.
        $admin = User::where('role', 'admin')->firstOrFail();
        $responder = User::where('role', 'responder')->firstOrFail();

        $activities = [
            [
                'user_id' => $admin->id,
                'action' => 'Logged In',
                'description' => 'Logged in to the admin dashboard.',
            ],
            [
                'user_id' => $admin->id,
                'action' => 'Responder Created',
                'description' => 'Added a new responder account.',
            ],
            [
                'user_id' => $admin->id,
                'action' => 'Responder Updated',
                'description' => 'Updated a responder account.',
            ],
            [
                'user_id' => $admin->id,
                'action' => 'Type Created',
                'description' => 'Added the incident type Fire or Smoke.',
            ],
            [
                'user_id' => $admin->id,
                'action' => 'Location Updated',
                'description' => 'Updated the campus location Library.',
            ],
            [
                'user_id' => $responder->id,
                'action' => 'Logged In',
                'description' => 'Logged in to the responder dashboard.',
            ],
            [
                'user_id' => null,
                'action' => 'Submitted Incident',
                'description' => 'A public reporter submitted an incident.',
            ],
            [
                'user_id' => $responder->id,
                'action' => 'Incident Accepted',
                'description' => 'Accepted an incident report.',
            ],
            [
                'user_id' => $responder->id,
                'action' => 'Response Started',
                'description' => 'Marked an incident as responding.',
            ],
            [
                'user_id' => $responder->id,
                'action' => 'Incident Resolved',
                'description' => 'Marked an incident as resolved.',
            ],
            [
                'user_id' => $responder->id,
                'action' => 'Incident Invalidated',
                'description' => 'Marked an incident report as invalid.',
            ],
            [
                'user_id' => $responder->id,
                'action' => 'Incident Cancelled',
                'description' => 'Cancelled an incident report.',
            ],
            [
                'user_id' => $responder->id,
                'action' => 'Profile Updated',
                'description' => 'Updated their profile information.',
            ],
            [
                'user_id' => $responder->id,
                'action' => 'Password Changed',
                'description' => 'Changed their password.',
            ],
            [
                'user_id' => $responder->id,
                'action' => 'Notifications Read',
                'description' => 'Marked all notifications as read.',
            ],
            [
                'user_id' => $admin->id,
                'action' => 'Logged Out',
                'description' => 'Logged out of the system.',
            ],
        ];

        foreach ($activities as $activity) {
            ActivityLog::create([
                'user_id' => $activity['user_id'],
                'action' => $activity['action'],
                'description' => $activity['description'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
