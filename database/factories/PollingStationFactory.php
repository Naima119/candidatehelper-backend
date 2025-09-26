<?php

namespace Database\Factories;

use App\Models\District;
use Illuminate\Database\Eloquent\Factories\Factory;

class PollingStationFactory extends Factory
{
    protected $model = \App\Models\PollingStation::class;

    public function definition()
    {
        return [
            'district_id' => District::factory(),
            'name' => $this->faker->unique()->streetName, // Fake polling station name
            'latitude' => $this->faker->latitude(8.0, 11.5),   // Somaliland approx lat
            'longitude' => $this->faker->longitude(42.0, 48.0) // Somaliland approx long
        ];
    }
}
