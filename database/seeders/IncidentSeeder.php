<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Incident;
use App\Models\Reporter;
use App\Models\Location;
use App\Models\IncidentType;
use Illuminate\Support\Facades\DB;

class IncidentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {


        DB::beginTransaction();

        try{
            $reporter = Reporter::firstOrCreate(
                [
                    'first_name' => 'Demo',
                    'last_name' => 'Reporter',
                    'reporter_type' => 'student',
                ],
                [
                    'contact_number' => '09000000000',
                ]
            );

            // Type, location, latest status, description.
            $samples = [
                [
                    'Medical Emergency', 'Library', 'reported',
                    'A student is feeling dizzy near the library entrance.',
                ],
                [
                    'Fire or Smoke', 'Canteen', 'reported',
                    'Smoke was reported coming from the canteen kitchen.',
                ],
                [
                    'Safety or Security Concern', 'Main Gate', 'accepted',
                    'An unauthorized vehicle is blocking the campus entrance.',
                ],
                [
                    'Accident or Injury', 'Oval', 'responding',
                    'A student injured an ankle during a sports activity.',
                ],
                [
                    'Theft', 'Library', 'reported',
                    'A student reported a missing laptop from a study table.',
                ],
                [
                    'Harassment or Bullying', 'MPC', 'accepted',
                    'A student requested assistance regarding repeated intimidation.',
                ],
                [
                    'Property Damage', 'MPC', 'resolved',
                    'A damaged chair was removed and replaced by maintenance staff.',
                ],
                [
                    'Other', 'Canteen', 'reported',
                    'An animal entered the dining area and assistance was requested.',
                ],
                [
                    'Medical Emergency', 'Oval', 'responding',
                    'A participant became unwell after a campus activity.',
                ],
                [
                    'Fire or Smoke', 'MPC', 'cancelled',
                    'A duplicate smoke report was cancelled because another report was already being handled.',
                ],
                [
                    'Safety or Security Concern', 'Main Gate', 'invalid',
                    'A suspected unauthorized entry was confirmed to be an approved delivery.',
                ],
                [
                    'Accident or Injury', 'Main Gate', 'reported',
                    'A pedestrian fell near the entrance and requested assistance.',
                ],
                [
                    'Theft', 'MPC', 'accepted',
                    'A bag containing personal belongings was reported stolen.',
                ],
                [
                    'Property Damage', 'Library', 'responding',
                    'A loose shelf panel needs inspection and repair.',
                ],
                [
                    'Safety or Security Concern', 'Canteen', 'reported',
                    'A wet floor near the entrance presents a slipping hazard.',
                ],
            ];

            $statusHistories = [
                'reported' => ['reported'],
                'accepted' => ['reported', 'accepted'],
                'responding' => ['reported', 'accepted', 'responding'],
                'resolved' => ['reported', 'accepted', 'responding', 'resolved'],
                'cancelled' => ['reported', 'cancelled'],
                'invalid' => ['reported', 'invalid'],
            ];

            foreach ($samples as $index => $sample) {
                [$typeName, $locationName, $status, $description] = $sample;

                $referenceCode = 'CA-2026-'
                . str_pad($index + 1, 4, '0', STR_PAD_LEFT);

                // Skip existing samples when running the seeder again.
                if (Incident::where('reference_code', $referenceCode)->exists()) {
                    continue;
                }

                $type = IncidentType::firstOrCreate([
                    'name' => $typeName,
                ]);

                $location = Location::where('name', $locationName)->firstOrFail();

                $reportedAt = now()->subDays($index + 1)->setTime(9, 0);
                $history = $statusHistories[$status];

                $incident = new Incident([
                    'reference_code' => $referenceCode,
                    'incident_type_id' => $type->id,
                    'location_id' => $location->id,
                    'reporter_id' => $reporter->id,
                    'description' => $description,
                    'image_path' => null,
                ]);

                $incident->created_at = $reportedAt;
                $incident->updated_at = $reportedAt->copy()
                    ->addMinutes((count($history) - 1) * 15);

                $incident->save();

                foreach ($history as $step => $stepStatus) {
                    $loggedAt = $reportedAt->copy()->addMinutes($step * 15);

                    $log = $incident->statusLogs()->make([
                        'user_id' => 1,
                        'status' => $stepStatus,
                    ]);

                    $log->created_at = $loggedAt;
                    $log->updated_at = $loggedAt;
                    $log->save();
                }
            }

            DB::commit();
        }
        catch (\Exception $e){
            DB::rollBack();
            throw $e;
        }
    }
}
