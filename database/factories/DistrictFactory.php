<?php

namespace Database\Factories;

use App\Models\Region;
use Illuminate\Database\Eloquent\Factories\Factory;

class DistrictFactory extends Factory
{
    protected $model = \App\Models\District::class;

    public function definition()
    {
        return [
            'region_id' => Region::factory(),
            'name' => $this->faker->unique()->city, // We'll override in Seeder
            'latitude' => $this->faker->latitude(8.0, 11.5),
            'longitude' => $this->faker->longitude(42.0, 48.0),
            'boundary' => null,
        ];
    }
}
