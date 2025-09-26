<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\District;
use App\Models\PollingStation;

class PollingStationSeeder extends Seeder
{
    public function run(): void
    {
        // Get all districts
        $districts = District::all();

        foreach ($districts as $district) {
            // Create 3 polling stations per district
            PollingStation::factory()->count(3)->create([
                'district_id' => $district->id
            ]);
        }
    }
}
