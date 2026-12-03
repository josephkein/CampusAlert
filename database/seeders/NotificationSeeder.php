<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Incident;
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
            $exists = DB::table('notifications')
                ->where('user_id', 1)
                ->where('incident_id', $incident->id)
                ->exists();

            if (!$exists) {
                DB::table('notifications')->insert([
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
