<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\BookingItem;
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

    protected function tearDown(): void
    {
        $this->travelBack();

        parent::tearDown();
    }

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

    /**
     * Booking lunas bisa dipindahkan tanggalnya satu kali.
     */
    public function test_reschedules_paid_booking_once(): void
    {
        $this->freezeTime();

        $booking = Booking::factory()->paid()->create([
            'visit_date' => now()->addDays(3)->toDateString(),
        ]);
        $newDate = now()->addDays(5)->toDateString();

        $result = app(BookingService::class)->reschedule($booking, $newDate);

        $this->assertSame($newDate, $result->visit_date->toDateString());
        $this->assertNotNull($result->rescheduled_at);
    }

    /**
     * Booking yang belum lunas tidak bisa dijadwalkan ulang.
     */
    public function test_reschedule_rejects_unpaid_booking(): void
    {
        $this->freezeTime();

        $booking = Booking::factory()->create([
            'status' => 'pending',
            'visit_date' => now()->addDays(3)->toDateString(),
        ]);

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('Hanya booking yang sudah lunas yang dapat dijadwalkan ulang.');

        app(BookingService::class)->reschedule($booking, now()->addDays(5)->toDateString());
    }

    /**
     * Perubahan kedua ditolak.
     */
    public function test_reschedule_rejects_second_change(): void
    {
        $this->freezeTime();

        $booking = Booking::factory()->paid()->create([
            'visit_date' => now()->addDays(3)->toDateString(),
            'rescheduled_at' => now()->subDay(),
        ]);

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('Jadwal kunjungan hanya dapat diubah satu kali.');

        app(BookingService::class)->reschedule($booking, now()->addDays(5)->toDateString());
    }

    /**
     * Jadwal tidak bisa diubah setelah hari kunjungan tiba.
     */
    public function test_reschedule_rejects_visit_date_that_has_arrived(): void
    {
        $this->freezeTime();

        $booking = Booking::factory()->paid()->create([
            'visit_date' => now()->toDateString(),
        ]);

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('Jadwal hanya dapat diubah sebelum tanggal kunjungan.');

        app(BookingService::class)->reschedule($booking, now()->addDays(2)->toDateString());
    }

    /**
     * Tanggal baru tidak boleh di masa lalu.
     */
    public function test_reschedule_rejects_new_date_in_the_past(): void
    {
        $this->freezeTime();

        $booking = Booking::factory()->paid()->create([
            'visit_date' => now()->addDays(3)->toDateString(),
        ]);

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('Tanggal baru di luar jendela pemesanan.');

        app(BookingService::class)->reschedule($booking, now()->subDay()->toDateString());
    }

    /**
     * Tanggal baru harus berada dalam jendela pemesanan.
     */
    public function test_reschedule_rejects_new_date_outside_booking_window(): void
    {
        $this->freezeTime();

        $booking = Booking::factory()->paid()->create([
            'visit_date' => now()->addDays(3)->toDateString(),
        ]);

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('Tanggal baru di luar jendela pemesanan.');

        app(BookingService::class)->reschedule($booking, now()->addDays(31)->toDateString());
    }

    /**
     * Tanggal baru harus berbeda dari jadwal saat ini.
     */
    public function test_reschedule_rejects_same_date(): void
    {
        $this->freezeTime();

        $visitDate = now()->addDays(3)->toDateString();
        $booking = Booking::factory()->paid()->create(['visit_date' => $visitDate]);

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('Pilih tanggal yang berbeda dari jadwal saat ini.');

        app(BookingService::class)->reschedule($booking, $visitDate);
    }

    /**
     * Tanggal tujuan yang ditutup pengelola ditolak.
     */
    public function test_reschedule_rejects_closed_new_date(): void
    {
        $this->freezeTime();

        $booking = Booking::factory()->paid()->create([
            'visit_date' => now()->addDays(3)->toDateString(),
        ]);
        $newDate = now()->addDays(5)->toDateString();

        DailyQuota::create(['date' => $newDate, 'is_closed' => true]);

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('Kawasan ditutup pada tanggal tersebut.');

        app(BookingService::class)->reschedule($booking, $newDate);
    }

    /**
     * Tanggal tujuan yang kuota tiketnya habis ditolak.
     */
    public function test_reschedule_rejects_new_date_without_ticket_quota(): void
    {
        $this->freezeTime();

        $dewasa = TicketType::factory()->create();
        $newDate = now()->addDays(5)->toDateString();

        $booking = Booking::factory()->paid()->create([
            'visit_date' => now()->addDays(3)->toDateString(),
        ]);
        BookingItem::factory()->for($booking)->create([
            'ticket_type_id' => $dewasa->id,
            'quantity' => 1,
        ]);

        $penuh = Booking::factory()->paid()->create(['visit_date' => $newDate]);
        BookingItem::factory()->for($penuh)->create([
            'ticket_type_id' => $dewasa->id,
            'quantity' => 200,
        ]);

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('Sisa kuota tiket untuk tanggal tersebut tinggal 0.');

        app(BookingService::class)->reschedule($booking, $newDate);
    }

    /**
     * Tanggal tujuan yang unit fasilitasnya habis ditolak.
     */
    public function test_reschedule_rejects_new_date_without_facility_units(): void
    {
        $this->freezeTime();

        $gazebo = Facility::factory()->create(['name' => 'Gazebo', 'total_units' => 1]);
        $newDate = now()->addDays(5)->toDateString();

        $booking = Booking::factory()->paid()->create([
            'visit_date' => now()->addDays(3)->toDateString(),
        ]);
        BookingItem::factory()->for($booking)->facility()->create([
            'facility_id' => $gazebo->id,
            'quantity' => 1,
        ]);

        $penuh = Booking::factory()->paid()->create(['visit_date' => $newDate]);
        BookingItem::factory()->for($penuh)->facility()->create([
            'facility_id' => $gazebo->id,
            'quantity' => 1,
        ]);

        $this->expectException(ValidationException::class);
        $this->expectExceptionMessage('Gazebo: sisa unit tinggal 0.');

        app(BookingService::class)->reschedule($booking, $newDate);
    }
}
