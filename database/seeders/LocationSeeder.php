<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Location;

class LocationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Location::create([
            'name' => 'Main Gate',
            'latitude' => 10.390784529047064,
            'longitude' => 124.98083178812324,
        ]);

        Location::create([
            'name' => 'Library',
            'latitude' => 10.391712188883005,
            'longitude' => 124.98054928802152,
        ]);

        Location::create([
            'name' => 'MPC',
            'latitude' => 10.393379714289674,
            'longitude' => 124.97977394312669,
        ]);

        Location::create([
            'name' => 'Oval',
            'latitude' => 10.39283287594288,
            'longitude' => 124.97981775824525,
        ]);

        Location::create([
            'name' => 'Canteen',
            'latitude' => 10.391708951255637,
            'longitude' => 124.97969828201867,
        ]);

        // Location::create([
        //     'name' => 'Parking Area Main Gate',
        //     'latitude' => 10.3905145142882,
        //     'longitude' => 124.98053590374604,
        // ]);
    }
}
