<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\TicketType;
use App\Services\AvailabilityService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MarkNoShowBookingsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->freezeTime();
    }

    protected function tearDown(): void
    {
        $this->travelBack();

        parent::tearDown();
    }

    /**
     * Hanya booking lunas yang tanggal kunjungannya sudah lewat yang ditandai.
     */
    public function test_marks_only_past_paid_bookings_as_no_show(): void
    {
        $kemarin = now()->subDay()->toDateString();

        $lewat = Booking::factory()->paid()->create(['visit_date' => $kemarin]);
        $hariIni = Booking::factory()->paid()->create(['visit_date' => now()->toDateString()]);
        $besok = Booking::factory()->paid()->create(['visit_date' => now()->addDay()->toDateString()]);
        $masuk = Booking::factory()->checkedIn()->create(['visit_date' => $kemarin]);
        $batal = Booking::factory()->create(['status' => 'cancelled', 'visit_date' => $kemarin]);

        $this->artisan('bookings:no-show')->assertSuccessful();

        $this->assertSame('no_show', $lewat->refresh()->status);
        $this->assertSame('paid', $hariIni->refresh()->status);
        $this->assertSame('paid', $besok->refresh()->status);
        $this->assertSame('checked_in', $masuk->refresh()->status);
        $this->assertSame('cancelled', $batal->refresh()->status);
    }

    /**
     * No-show melepas kuota tiket tanggal kunjungannya.
     */
    public function test_releases_ticket_quota_for_no_show_bookings(): void
    {
        $kemarin = now()->subDay()->toDateString();
        $dewasa = TicketType::factory()->create();

        $booking = Booking::factory()->paid()->create(['visit_date' => $kemarin]);
        BookingItem::factory()->for($booking)->create([
            'ticket_type_id' => $dewasa->id,
            'quantity' => 200,
        ]);

        $availability = app(AvailabilityService::class);

        $this->assertSame(0, $availability->forDate($kemarin)['ticket_remaining']);

        $this->artisan('bookings:no-show')->assertSuccessful();

        $this->assertSame(200, $availability->forDate($kemarin)['ticket_remaining']);
    }
}
