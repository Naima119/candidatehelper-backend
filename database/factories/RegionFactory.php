<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class RegionFactory extends Factory
{
    protected $model = \App\Models\Region::class;

    public function definition()
    {
        return [
            'name' => $this->faker->unique()->state, // We'll override in Seeder
            'latitude' => $this->faker->latitude(8.0, 11.5),  // Somaliland approx lat
            'longitude' => $this->faker->longitude(42.0, 48.0), // Somaliland approx long
            'boundary' => null,
        ];
    }
}
