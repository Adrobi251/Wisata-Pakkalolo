<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\DailyQuota;
use App\Models\Facility;
use App\Models\Payment;
use App\Models\TicketType;
use App\Models\User;
use App\Services\BookingService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class BookingServiceTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Booking lengkap dengan item tiket + fasilitas dan total yang benar.
     */
    public function test_creates_booking_with_items_and_total(): void
    {
        $this->seed(DatabaseSeeder::class);

        $dewasa = TicketType::query()->where('name', 'Dewasa')->first();
        $gazebo = Facility::query()->where('name', 'Gazebo')->first();

        $booking = app(BookingService::class)->create([
            'visit_date' => '2026-12-01',
            'customer_name' => 'Andi Tamu',
            'customer_phone' => '081234567890',
            'customer_email' => 'andi@example.com',
            'tickets' => [$dewasa->id => 2],
            'facilities' => [$gazebo->id => 1],
        ]);

        $this->assertSame('pending', $booking->status);
        $this->assertStringStartsWith('PKL-', $booking->code);
        $this->assertSame(105000, $booking->total_amount); // 2 x 15.000 + 1 x 75.000
        $this->assertSame(2, $booking->items->count());
    }

    /**
     * Pesanan melebihi kuota harian ditolak.
     */
    public function test_rejects_booking_exceeding_ticket_quota(): void
    {
        $this->seed(DatabaseSeeder::class);

        DailyQuota::create(['date' => '2026-12-01', 'ticket_quota' => 5]);

        $dewasa = TicketType::query()->where('name', 'Dewasa')->first();

        $this->expectException(ValidationException::class);

        try {
            app(BookingService::class)->create([
                'visit_date' => '2026-12-01',
                'customer_name' => 'Andi Tamu',
                'customer_phone' => '081234567890',
                'tickets' => [$dewasa->id => 10],
                'facilities' => [],
            ]);
        } finally {
            $this->assertDatabaseCount('bookings', 0);
        }
    }

    /**
     * Booking pending sebelumnya tetap memakan kuota.
     */
    public function test_pending_bookings_consume_quota(): void
    {
        $this->seed(DatabaseSeeder::class);

        $dewasa = TicketType::query()->where('name', 'Dewasa')->first();
        $service = app(BookingService::class);

        $service->create([
            'visit_date' => '2026-12-01',
            'customer_name' => 'Tamu Satu',
            'customer_phone' => '081111111111',
            'tickets' => [$dewasa->id => 150],
            'facilities' => [],
        ]);

        $this->expectException(ValidationException::class);

        $service->create([
            'visit_date' => '2026-12-01',
            'customer_name' => 'Tamu Dua',
            'customer_phone' => '082222222222',
            'tickets' => [$dewasa->id => 60],
            'facilities' => [],
        ]);
    }

    /**
     * Reservasi fasilitas melebihi unit tersedia ditolak.
     */
    public function test_rejects_facility_booking_beyond_units(): void
    {
        $this->seed(DatabaseSeeder::class);

        $gazebo = Facility::query()->where('name', 'Gazebo')->first(); // 5 unit

        $this->expectException(ValidationException::class);

        app(BookingService::class)->create([
            'visit_date' => '2026-12-01',
            'customer_name' => 'Andi Tamu',
            'customer_phone' => '081234567890',
            'tickets' => [],
            'facilities' => [$gazebo->id => 6],
        ]);
    }

    /**
     * Tanggal yang ditutup admin tidak bisa dipesan.
     */
    public function test_rejects_booking_on_closed_date(): void
    {
        $this->seed(DatabaseSeeder::class);

        DailyQuota::create(['date' => '2026-12-01', 'is_closed' => true]);

        $dewasa = TicketType::query()->where('name', 'Dewasa')->first();

        $this->expectException(ValidationException::class);

        app(BookingService::class)->create([
            'visit_date' => '2026-12-01',
            'customer_name' => 'Andi Tamu',
            'customer_phone' => '081234567890',
            'tickets' => [$dewasa->id => 1],
            'facilities' => [],
        ]);
    }

    /**
     * Verifikasi pembayaran oleh admin mengubah booking menjadi paid.
     */
    public function test_verify_payment_marks_booking_paid(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::factory()->admin()->create();
        $dewasa = TicketType::query()->where('name', 'Dewasa')->first();

        $booking = app(BookingService::class)->create([
            'visit_date' => '2026-12-01',
            'customer_name' => 'Andi Tamu',
            'customer_phone' => '081234567890',
            'tickets' => [$dewasa->id => 2],
            'facilities' => [],
        ]);

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'amount' => $booking->total_amount,
            'proof_image_path' => 'payments/contoh.jpg',
        ]);

        app(BookingService::class)->verifyPayment($payment, $admin);

        $booking->refresh();

        $this->assertSame('paid', $booking->status);
        $this->assertTrue($payment->refresh()->verified_by === $admin->id);
    }
}
