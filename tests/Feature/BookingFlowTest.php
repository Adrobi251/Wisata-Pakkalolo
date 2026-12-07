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
     * Wisatawan yang masuk bisa memesan dan diarahkan ke halaman e-ticket.
     */
    public function test_customer_can_book_and_sees_ticket(): void
    {
        $this->seed(DatabaseSeeder::class);

        $customer = User::factory()->customer()->create();
        $dewasa = TicketType::query()->where('name', 'Dewasa')->first();

        $response = $this->actingAs($customer)->post('/booking', [
            'visit_date' => now()->addDays(3)->toDateString(),
            'customer_name' => 'Andi Tamu',
            'customer_phone' => '081234567890',
            'customer_email' => 'andi@example.com',
            'tickets' => [$dewasa->id => 2],
            'facilities' => [],
        ]);

        $booking = Booking::query()->where('customer_name', 'Andi Tamu')->firstOrFail();

        $response->assertRedirect('/ticket/'.$booking->code);
        $this->assertSame($customer->id, $booking->user_id);

        $this->get('/ticket/'.$booking->code)
            ->assertOk()
            ->assertSee($booking->code)
            ->assertSee('PENDING');
    }

    /**
     * Tamu harus masuk sebelum membuka atau mengirim formulir booking.
     */
    public function test_guests_must_login_before_booking(): void
    {
        $this->get('/booking')->assertRedirect(route('login'));

        $this->post('/booking', [])->assertRedirect(route('login'));
        $this->assertDatabaseCount('bookings', 0);
    }

    /**
     * Form booking memakai data akun customer sebagai nilai awal.
     */
    public function test_booking_form_prefills_customer_account_details(): void
    {
        $this->seed(DatabaseSeeder::class);

        $customer = User::factory()->customer()->create([
            'name' => 'Siti Wisatawan',
            'email' => 'siti@example.com',
            'phone' => '081298765432',
        ]);

        $this->actingAs($customer)
            ->get('/booking')
            ->assertOk()
            ->assertSee('value="Siti Wisatawan"', false)
            ->assertSee('value="siti@example.com"', false)
            ->assertSee('value="081298765432"', false);
    }

    /**
     * Pesanan yang melebihi kuota ditolak dengan pesan error.
     */
    public function test_booking_beyond_quota_shows_error(): void
    {
        $this->seed(DatabaseSeeder::class);

        $customer = User::factory()->customer()->create();
        $dewasa = TicketType::query()->where('name', 'Dewasa')->first();

        $this->actingAs($customer)->post('/booking', [
            'visit_date' => now()->addDays(3)->toDateString(),
            'customer_name' => 'Andi Tamu',
            'customer_phone' => '081234567890',
            'tickets' => [$dewasa->id => 201],
            'facilities' => [],
        ])->assertSessionHasErrors();

        $this->assertDatabaseCount('bookings', 0);
    }

    /**
     * Pemilik booking mengunggah bukti transfer untuk booking pending.
     */
    public function test_booking_owner_uploads_payment_proof(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $customer = User::factory()->customer()->create();
        $booking = Booking::factory()->create(['status' => 'pending', 'user_id' => $customer->id]);

        $this->actingAs($customer)->post("/ticket/{$booking->code}/pembayaran", [
            'bukti' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertRedirect();

        $booking->load('payments');

        $this->assertSame(1, $booking->payments->count());
        $this->assertSame('pending', $booking->payments->first()->status);
    }

    /**
     * Tamu tidak bisa mengunggah bukti transfer tanpa login.
     */
    public function test_guest_cannot_upload_payment_proof(): void
    {
        Storage::fake('public');

        $booking = Booking::factory()->create(['status' => 'pending']);

        $this->post("/ticket/{$booking->code}/pembayaran", [
            'bukti' => UploadedFile::fake()->image('bukti.jpg'),
        ])->assertRedirect(route('login'));

        $this->assertSame(0, $booking->payments()->count());
    }

    /**
     * Wisatawan lain tidak bisa mengunggah bukti untuk booking orang lain.
     */
    public function test_non_owner_cannot_upload_payment_proof(): void
    {
        Storage::fake('public');

        $booking = Booking::factory()->create([
            'status' => 'pending',
            'user_id' => User::factory()->customer()->create()->id,
        ]);

        $this->actingAs(User::factory()->customer()->create())
            ->post("/ticket/{$booking->code}/pembayaran", [
                'bukti' => UploadedFile::fake()->image('bukti.jpg'),
            ])->assertForbidden();

        $this->assertSame(0, $booking->payments()->count());
    }

    /**
     * Halaman tiket publik menyembunyikan aksi pemilik dari tamu.
     */
    public function test_guest_ticket_page_hides_owner_actions(): void
    {
        $booking = Booking::factory()->create(['status' => 'pending']);

        $this->get("/ticket/{$booking->code}")
            ->assertOk()
            ->assertDontSee('Unggah Bukti Transfer')
            ->assertSee('Hanya pemilik booking');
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

    /**
     * Kegagalan penyimpanan berkas tidak menyimpan path '0' dan mengembalikan galat validasi.
     */
    public function test_failed_storage_upload_does_not_create_payment_with_zero_path(): void
    {
        $this->seed(DatabaseSeeder::class);

        $customer = User::factory()->customer()->create();
        $booking = Booking::factory()->create(['status' => 'pending', 'user_id' => $customer->id]);

        Storage::shouldReceive('disk')
            ->with(config('filesystems.uploads'))
            ->andThrow(new \RuntimeException('S3 unavailable'));

        $this->actingAs($customer)
            ->post("/ticket/{$booking->code}/pembayaran", [
                'bukti' => UploadedFile::fake()->image('bukti.jpg'),
            ])
            ->assertSessionHasErrors('bukti');

        $this->assertSame(0, $booking->payments()->count());
    }

    /**
     * Daftar admin menandai bukti rusak ('0') sebagai tidak tersedia dan tetap menampilkan tautan bukti valid.
     */
    public function test_admin_bookings_handles_broken_and_valid_proof_links(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $admin = User::factory()->admin()->create();

        $brokenBooking = Booking::factory()->create(['status' => 'pending']);
        Payment::create([
            'booking_id' => $brokenBooking->id,
            'amount' => $brokenBooking->total_amount,
            'proof_image_path' => '0',
            'status' => 'pending',
        ]);

        $paidBooking = Booking::factory()->create(['status' => 'paid']);
        Payment::create([
            'booking_id' => $paidBooking->id,
            'amount' => $paidBooking->total_amount,
            'proof_image_path' => 'payments/valid-proof.jpg',
            'status' => 'verified',
        ]);

        $this->actingAs($admin)
            ->get('/admin/bookings')
            ->assertOk()
            ->assertSee('Bukti tidak ada')
            ->assertDontSee('/storage/0')
            ->assertSee('/storage/payments/valid-proof.jpg');
    }
}
