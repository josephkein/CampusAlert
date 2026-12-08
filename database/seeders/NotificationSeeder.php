<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Incident;
use App\Models\Notification;
use Illuminate\Support\Facades\DB;

class NotificationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $incidents = Incident::whereHas('latestStatusLogs', function($query) {
            $query->where('status', 'reported');
        })->get();

        foreach ($incidents as $incident) {
            $exists = Notification::where('user_id', 1)
                ->where('incident_id', $incident->id)
                ->exists();

            if (!$exists) {
                Notification::create([
                    'user_id' => 1,
                    'incident_id' => $incident->id,
                    'is_read' => false,
                    'created_at' => $incident->created_at,
                    'updated_at' => $incident->created_at,
                ]);
            }
        }
    }
}
