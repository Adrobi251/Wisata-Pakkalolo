<?php

namespace Database\Factories;

use App\Models\BookingItem;
use App\Models\Facility;
use App\Models\TicketType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<BookingItem>
 */
class BookingItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'item_type' => 'ticket',
            'ticket_type_id' => TicketType::factory(),
            'facility_id' => null,
            'quantity' => fake()->numberBetween(1, 5),
            'unit_price' => fake()->numberBetween(5, 50) * 1000,
            'subtotal' => fn (array $attributes) => $attributes['unit_price'] * $attributes['quantity'],
        ];
    }

    /**
     * Item reservasi fasilitas.
     */
    public function facility(): static
    {
        return $this->state(fn (array $attributes) => [
            'item_type' => 'facility',
            'ticket_type_id' => null,
            'facility_id' => Facility::factory(),
        ]);
    }
}
