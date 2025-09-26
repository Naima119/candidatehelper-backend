<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Region;
use App\Models\District;

class SomalilandSeeder extends Seeder
{
    public function run(): void
    {
        $regions = [
            'Awdal' => ['Borama', 'Baki', 'Lughaya', 'Zeila'],
            'Sanaag' => ['Erigavo', 'Ceerigaabo', 'Dharoor', 'Yubbe'],
            'Sahil' => ['Berbera', 'Borama', 'Sheikh'],
            'Maroodi Jeex' => ['Hargeisa', 'Gabiley', 'Woqooyi Galbeed'],
            'Togdheer' => ['Burao', 'Odweyne', 'Oodweyne'],
            'Sool' => ['Laascanood', 'Taleex', 'Xudun'],
            'Gebiley' => ['Gebiley', 'Hodon', 'Lughe'],
        ];

        foreach ($regions as $regionName => $districts) {
            $region = Region::create([
                'name' => $regionName,
                'latitude' => null,
                'longitude' => null,
                'boundary' => null,
            ]);

            foreach ($districts as $districtName) {
                District::create([
                    'region_id' => $region->id,
                    'name' => $districtName,
                    'latitude' => null,
                    'longitude' => null,
                    'boundary' => null,
                ]);
            }
        }
    }
}
