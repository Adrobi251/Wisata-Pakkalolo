<?php

namespace Database\Factories;

use App\Models\Booking;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => 'PKL-'.strtoupper(Str::random(8)),
            'visit_date' => fake()->dateTimeBetween('today', '+30 days')->format('Y-m-d'),
            'customer_name' => fake()->name(),
            'customer_phone' => fake()->numerify('08##########'),
            'customer_email' => fake()->safeEmail(),
            'total_amount' => fake()->numberBetween(1, 20) * 10000,
            'status' => 'pending',
        ];
    }

    /**
     * Pembayaran sudah terverifikasi.
     */
    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'paid',
        ]);
    }

    /**
     * Sudah check-in di gerbang.
     */
    public function checkedIn(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'checked_in',
            'checked_in_at' => now(),
        ]);
    }

    /**
     * Booking kedaluwarsa.
     */
    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'expired',
        ]);
    }
}
