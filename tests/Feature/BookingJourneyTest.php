<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\TicketType;
use App\Models\User;
use App\Services\TicketToken;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookingJourneyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Alur lengkap HTTP: pesan → unggah bukti → verifikasi admin → check-in operator.
     */
    public function test_customer_journey_from_booking_to_check_in(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $customer = User::factory()->customer()->create();
        $dewasa = TicketType::query()->where('name', 'Dewasa')->first();

        // Check-in gerbang hanya berlaku pada hari kunjungan → kunjungan hari ini.
        $visitDate = now()->toDateString();

        // 1. Wisatawan terautentikasi memesan tiket.
        $this->actingAs($customer)->post('/booking', [
            'visit_date' => $visitDate,
            'customer_name' => 'Andi Tamu',
            'customer_phone' => '081234567890',
            'tickets' => [$dewasa->id => 2],
            'facilities' => [],
        ]);

        $booking = Booking::query()->where('customer_name', 'Andi Tamu')->firstOrFail();

        // 2. Unggah bukti transfer.
        $this->post("/ticket/{$booking->code}/pembayaran", [
            'bukti' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertRedirect();

        // 3. Admin memverifikasi.
        $this->actingAs(User::factory()->admin()->create())
            ->post("/admin/bookings/{$booking->id}/verifikasi")
            ->assertRedirect();

        $this->assertSame('paid', $booking->refresh()->status);

        // 4. E-ticket menunjukkan status paid dan aktif untuk check-in.
        $this->get("/ticket/{$booking->code}")
            ->assertOk()
            ->assertSee('PAID');

        // 5. Operator check-in via sinkronisasi antrean scan.
        $this->actingAs(User::factory()->operator()->create())
            ->postJson('/operator/scan-sync', [
                'scans' => [TicketToken::forBooking($booking)],
            ])
            ->assertOk()
            ->assertJsonPath('results.0.status', 'checked_in');

        $this->assertSame('checked_in', $booking->refresh()->status);
    }

    /**
     * Booking pending bisa dibatalkan wisatawan.
     */
    public function test_pending_booking_can_be_cancelled(): void
    {
        $this->seed(DatabaseSeeder::class);

        $dewasa = TicketType::query()->where('name', 'Dewasa')->first();

        $this->actingAs(User::factory()->customer()->create())->post('/booking', [
            'visit_date' => now()->addDays(3)->toDateString(),
            'customer_name' => 'Andi Tamu',
            'customer_phone' => '081234567890',
            'tickets' => [$dewasa->id => 2],
            'facilities' => [],
        ]);

        $booking = Booking::query()->where('customer_name', 'Andi Tamu')->firstOrFail();

        $this->post("/ticket/{$booking->code}/batal")
            ->assertRedirect();

        $this->assertSame('cancelled', $booking->refresh()->status);
    }

    /**
     * Booking yang sudah dibayar tidak bisa dibatalkan.
     */
    public function test_paid_booking_cannot_be_cancelled(): void
    {
        $this->seed(DatabaseSeeder::class);

        $owner = User::factory()->customer()->create();
        $booking = Booking::factory()->create(['status' => 'paid', 'user_id' => $owner->id]);

        $this->actingAs($owner)->post("/ticket/{$booking->code}/batal")->assertForbidden();

        $this->assertSame('paid', $booking->refresh()->status);
    }

    /**
     * Tamu tidak bisa membatalkan booking tanpa login.
     */
    public function test_guest_cannot_cancel_booking(): void
    {
        $booking = Booking::factory()->create(['status' => 'pending']);

        $this->post("/ticket/{$booking->code}/batal")->assertRedirect(route('login'));

        $this->assertSame('pending', $booking->refresh()->status);
    }

    /**
     * Wisatawan lain tidak bisa membatalkan booking orang lain.
     */
    public function test_non_owner_cannot_cancel_booking(): void
    {
        $booking = Booking::factory()->create([
            'status' => 'pending',
            'user_id' => User::factory()->customer()->create()->id,
        ]);

        $this->actingAs(User::factory()->customer()->create())
            ->post("/ticket/{$booking->code}/batal")
            ->assertForbidden();

        $this->assertSame('pending', $booking->refresh()->status);
    }

    /**
     * Pembatalan melepaskan kuota: booking baru diterima setelah booking lama dibatalkan.
     */
    public function test_cancelling_frees_quota(): void
    {
        $this->seed(DatabaseSeeder::class);

        $dewasa = TicketType::query()->where('name', 'Dewasa')->first();
        $visitDate = now()->addDays(3)->toDateString();

        $this->actingAs(User::factory()->customer()->create())->post('/booking', [
            'visit_date' => $visitDate,
            'customer_name' => 'Pemesan Pertama',
            'customer_phone' => '081111111111',
            'tickets' => [$dewasa->id => 200], // habiskan kuota default
            'facilities' => [],
        ])->assertSessionHasNoErrors(); // kuota default 200, pas habis

        $pertama = Booking::query()->where('customer_name', 'Pemesan Pertama')->firstOrFail();

        $this->post('/booking', [
            'visit_date' => $visitDate,
            'customer_name' => 'Pemesan Kedua',
            'customer_phone' => '082222222222',
            'tickets' => [$dewasa->id => 1],
            'facilities' => [],
        ])->assertSessionHasErrors(); // kuota habis

        $this->post("/ticket/{$pertama->code}/batal")->assertRedirect();

        $this->post('/booking', [
            'visit_date' => $visitDate,
            'customer_name' => 'Pemesan Kedua',
            'customer_phone' => '082222222222',
            'tickets' => [$dewasa->id => 1],
            'facilities' => [],
        ])->assertSessionHasNoErrors(); // kuota kembali tersedia
    }

    /**
     * Tanggal kunjungan di masa lalu ditolak validasi.
     */
    public function test_rejects_visit_date_in_the_past(): void
    {
        $this->seed(DatabaseSeeder::class);

        $dewasa = TicketType::query()->where('name', 'Dewasa')->first();

        $this->actingAs(User::factory()->customer()->create())->post('/booking', [
            'visit_date' => now()->subDay()->toDateString(),
            'customer_name' => 'Andi Tamu',
            'customer_phone' => '081234567890',
            'tickets' => [$dewasa->id => 1],
            'facilities' => [],
        ])->assertSessionHasErrors('visit_date');

        $this->assertDatabaseCount('bookings', 0);
    }

    /**
     * Tanggal di luar jendela booking (melebihi pengaturan) ditolak.
     */
    public function test_rejects_visit_date_beyond_booking_window(): void
    {
        $this->seed(DatabaseSeeder::class);

        $dewasa = TicketType::query()->where('name', 'Dewasa')->first();

        $this->actingAs(User::factory()->customer()->create())->post('/booking', [
            'visit_date' => now()->addDays(31)->toDateString(), // jendela 30 hari
            'customer_name' => 'Andi Tamu',
            'customer_phone' => '081234567890',
            'tickets' => [$dewasa->id => 1],
            'facilities' => [],
        ])->assertSessionHasErrors('visit_date');

        $this->assertDatabaseCount('bookings', 0);
    }
}
