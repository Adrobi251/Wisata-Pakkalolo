<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ModelsSmokeTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Seeder harus menghasilkan akun internal dan data master.
     */
    public function test_seeder_creates_internal_accounts_and_master_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', ['email' => 'admin@pakkalolo.test', 'role' => 'admin']);
        $this->assertDatabaseHas('users', ['email' => 'operator@pakkalolo.test', 'role' => 'operator']);
        $this->assertDatabaseHas('ticket_types', ['name' => 'Dewasa', 'price' => 15000]);
        $this->assertDatabaseHas('facilities', ['name' => 'Gazebo', 'total_units' => 5]);
        $this->assertSame('200', Setting::get('default_ticket_quota'));
    }

    /**
     * Relasi booking: items, user, dan perhitungan subtotal.
     */
    public function test_booking_links_user_and_items_with_correct_subtotals(): void
    {
        $user = User::factory()->create();
        $booking = Booking::factory()->for($user)->create(['status' => 'paid']);
        BookingItem::factory()->for($booking)->create([
            'quantity' => 2,
            'unit_price' => 15000,
            'subtotal' => 30000,
        ]);
        BookingItem::factory()->for($booking)->facility()->create([
            'quantity' => 1,
            'unit_price' => 75000,
            'subtotal' => 75000,
        ]);

        $booking->refresh()->load(['user', 'items']);

        $this->assertTrue($booking->user->is($user));
        $this->assertSame(2, $booking->items->count());
        $this->assertSame(105000, $booking->items->sum('subtotal'));
    }
}
