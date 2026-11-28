<?php

namespace Database\Factories;

use App\Models\Facility;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Facility>
 */
class FacilityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->word(),
            'type' => fake()->randomElement(['gazebo', 'camping']),
            'price' => fake()->numberBetween(10, 40) * 1000,
            'total_units' => fake()->numberBetween(2, 10),
            'units_maintenance' => 0,
            'capacity' => fake()->numberBetween(4, 12),
            'description' => fake()->sentence(),
            'is_active' => true,
        ];
    }
}
