<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\TicketType;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookingFlowTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Wisatawan (tanpa login) bisa memesan dan diarahkan ke halaman e-ticket.
     */
    public function test_guest_can_book_and_sees_ticket(): void
    {
        $this->seed(DatabaseSeeder::class);

        $dewasa = TicketType::query()->where('name', 'Dewasa')->first();

        $response = $this->post('/booking', [
            'visit_date' => now()->addDays(3)->toDateString(),
            'customer_name' => 'Andi Tamu',
            'customer_phone' => '081234567890',
            'customer_email' => 'andi@example.com',
            'tickets' => [$dewasa->id => 2],
            'facilities' => [],
        ]);

        $booking = Booking::query()->where('customer_name', 'Andi Tamu')->firstOrFail();

        $response->assertRedirect('/ticket/'.$booking->code);

        $this->get('/ticket/'.$booking->code)
            ->assertOk()
            ->assertSee($booking->code)
            ->assertSee('PENDING');
    }

    /**
     * Pesanan yang melebihi kuota ditolak dengan pesan error.
     */
    public function test_booking_beyond_quota_shows_error(): void
    {
        $this->seed(DatabaseSeeder::class);

        $dewasa = TicketType::query()->where('name', 'Dewasa')->first();

        $this->post('/booking', [
            'visit_date' => now()->addDays(3)->toDateString(),
            'customer_name' => 'Andi Tamu',
            'customer_phone' => '081234567890',
            'tickets' => [$dewasa->id => 201],
            'facilities' => [],
        ])->assertSessionHasErrors();

        $this->assertDatabaseCount('bookings', 0);
    }

    /**
     * Wisatawan mengunggah bukti transfer untuk booking pending.
     */
    public function test_guest_uploads_payment_proof(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $booking = Booking::factory()->create(['status' => 'pending']);

        $this->post("/ticket/{$booking->code}/pembayaran", [
            'bukti' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertRedirect();

        $booking->load('payments');

        $this->assertSame(1, $booking->payments->count());
        $this->assertSame('pending', $booking->payments->first()->status);
    }

    /**
     * Hanya admin yang bisa membuka daftar booking.
     */
    public function test_admin_bookings_page_requires_admin_role(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->actingAs(User::factory()->customer()->create())
            ->get('/admin/bookings')
            ->assertForbidden();

        $this->actingAs(User::factory()->admin()->create())
            ->get('/admin/bookings')
            ->assertOk()
            ->assertSee('Verifikasi Pembayaran');
    }

    /**
     * Admin memverifikasi pembayaran dari dasbor.
     */
    public function test_admin_verifies_payment_from_dashboard(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::factory()->admin()->create();
        $booking = Booking::factory()->create(['status' => 'pending']);
        $payment = Payment::create([
            'booking_id' => $booking->id,
            'amount' => $booking->total_amount,
            'proof_image_path' => 'payments/contoh.jpg',
        ]);

        $this->actingAs($admin)
            ->post("/admin/bookings/{$booking->id}/verifikasi")
            ->assertRedirect();

        $this->assertSame('paid', $booking->refresh()->status);
        $this->assertSame('verified', $payment->refresh()->status);
    }

    /**
     * Command scheduler menandai booking pending yang melewati batas waktu.
     */
    public function test_pending_bookings_expire_after_deadline(): void
    {
        $this->seed(DatabaseSeeder::class);
        Setting::query()->whereKey('booking_expiry_hours')->update(['value' => '2']);

        $lama = Booking::factory()->create(['status' => 'pending', 'created_at' => now()->subHours(3)]);
        $baru = Booking::factory()->create(['status' => 'pending']);

        $this->artisan('bookings:expire');

        $this->assertSame('expired', $lama->refresh()->status);
        $this->assertSame('pending', $baru->refresh()->status);
    }
}
