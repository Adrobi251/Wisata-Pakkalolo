<?php

namespace Database\Factories;

use App\Models\DailyQuota;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DailyQuota>
 */
class DailyQuotaFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'date' => fake()->unique()->dateTimeBetween('today', '+30 days')->format('Y-m-d'),
            'ticket_quota' => fake()->numberBetween(50, 300),
            'is_closed' => false,
            'close_note' => null,
        ];
    }
}
