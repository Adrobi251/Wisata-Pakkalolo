<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\DailyQuota;
use App\Models\Facility;
use App\Models\TicketType;
use App\Services\AvailabilityService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AvailabilityServiceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Tanpa baris daily_quotas, kuota default dari settings yang dipakai.
     */
    public function test_uses_default_quota_and_counts_active_bookings(): void
    {
        $this->seed(DatabaseSeeder::class);

        $date = '2026-12-01';
        $dewasa = TicketType::query()->where('name', 'Dewasa')->first();

        $booking = Booking::factory()->create(['visit_date' => $date, 'status' => 'pending']);
        BookingItem::factory()->for($booking)->create([
            'ticket_type_id' => $dewasa->id,
            'quantity' => 30,
            'unit_price' => 15000,
            'subtotal' => 450000,
        ]);

        $result = app(AvailabilityService::class)->forDate($date);

        $this->assertTrue($result['is_open']);
        $this->assertSame(200, $result['ticket_quota']);
        $this->assertSame(170, $result['ticket_remaining']);

        $row = collect($result['ticket_types'])->firstWhere('id', $dewasa->id);
        $this->assertSame(30, $row['used']);
    }

    /**
     * Sisa unit fasilitas = total_units - units_maintenance - terpakai.
     */
    public function test_computes_facility_remaining_units(): void
    {
        $this->seed(DatabaseSeeder::class);

        $date = '2026-12-01';
        $gazebo = Facility::query()->where('name', 'Gazebo')->first();
        $gazebo->update(['units_maintenance' => 1]);

        $booking = Booking::factory()->create(['visit_date' => $date, 'status' => 'paid']);
        BookingItem::factory()->for($booking)->facility()->create([
            'facility_id' => $gazebo->id,
            'quantity' => 2,
            'unit_price' => 75000,
            'subtotal' => 150000,
        ]);

        $result = app(AvailabilityService::class)->forDate($date);

        $row = collect($result['facilities'])->firstWhere('id', $gazebo->id);
        $this->assertSame(2, $row['used']);
        $this->assertSame(2, $row['remaining']);
    }

    /**
     * Tanggal yang ditutup admin tidak menerima pesanan.
     */
    public function test_closed_date_is_reported_as_closed(): void
    {
        $this->seed(DatabaseSeeder::class);

        DailyQuota::create(['date' => '2026-12-01', 'is_closed' => true, 'close_note' => 'Cuaca ekstrem']);

        $result = app(AvailabilityService::class)->forDate('2026-12-01');

        $this->assertFalse($result['is_open']);
        $this->assertSame('Cuaca ekstrem', $result['close_note']);
    }

    /**
     * Booking kedaluwarsa/batal tidak memakan kuota.
     */
    public function test_expired_bookings_do_not_consume_quota(): void
    {
        $this->seed(DatabaseSeeder::class);

        $date = '2026-12-01';
        $dewasa = TicketType::query()->where('name', 'Dewasa')->first();

        $booking = Booking::factory()->create(['visit_date' => $date, 'status' => 'expired']);
        BookingItem::factory()->for($booking)->create([
            'ticket_type_id' => $dewasa->id,
            'quantity' => 50,
            'unit_price' => 15000,
            'subtotal' => 750000,
        ]);

        $result = app(AvailabilityService::class)->forDate($date);

        $this->assertSame(200, $result['ticket_remaining']);
    }
}
