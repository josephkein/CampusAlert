<?php

namespace Database\Seeders;

use App\Models\IncidentType;
use Illuminate\Database\Seeder;

class IncidentTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            'Medical Emergency',
            'Safety or Security Concern',
            'Property Damage',
            'Fire or Smoke',
            'Accident or Injury',
            'Theft',
            'Harassment or Bullying',
            'Other',
        ] as $name) {
            IncidentType::firstOrCreate(['name' => $name]);
        }
    }
}
