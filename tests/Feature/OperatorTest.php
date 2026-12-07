<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\User;
use App\Services\AvailabilityService;
use App\Services\BookingService;
use App\Services\TicketToken;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class OperatorTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Check-in booking paid dengan tanggal kunjungan hari ini.
     */
    public function test_check_in_marks_paid_booking_today(): void
    {
        $this->seed(DatabaseSeeder::class);

        $operator = User::factory()->operator()->create();
        $booking = Booking::factory()->create([
            'status' => 'paid',
            'visit_date' => now()->toDateString(),
        ]);

        $result = app(BookingService::class)->checkIn(TicketToken::forBooking($booking), $operator);

        $this->assertSame('checked_in', $result->status);
        $this->assertSame($operator->id, $result->checked_in_by);
        $this->assertNotNull($result->checked_in_at);
    }

    /**
     * Kode booking yang diketik manual (tanpa teks QR) bisa diverifikasi server.
     */
    public function test_manual_booking_code_is_checked_in(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->actingAs(User::factory()->operator()->create());

        $booking = Booking::factory()->create([
            'status' => 'paid',
            'visit_date' => now()->toDateString(),
        ]);

        $this->postJson('/operator/scan-sync', [
            'scans' => [strtolower($booking->code)],
        ])
            ->assertOk()
            ->assertJsonPath('results.0.status', 'checked_in')
            ->assertJsonPath('results.0.code', $booking->code);

        $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => 'checked_in']);
    }

    /**
     * Booking belum dibayar tidak bisa check-in.
     */
    public function test_rejects_pending_booking(): void
    {
        $this->seed(DatabaseSeeder::class);

        $booking = Booking::factory()->create([
            'status' => 'pending',
            'visit_date' => now()->toDateString(),
        ]);

        $this->expectException(ValidationException::class);

        app(BookingService::class)->checkIn(
            TicketToken::forBooking($booking),
            User::factory()->operator()->create(),
        );
    }

    /**
     * Tiket untuk tanggal lain tidak bisa check-in hari ini.
     */
    public function test_rejects_booking_for_other_day(): void
    {
        $this->seed(DatabaseSeeder::class);

        $booking = Booking::factory()->create([
            'status' => 'paid',
            'visit_date' => now()->addDay()->toDateString(),
        ]);

        $this->expectException(ValidationException::class);

        app(BookingService::class)->checkIn(
            TicketToken::forBooking($booking),
            User::factory()->operator()->create(),
        );
    }

    /**
     * Payload QR yang dimanipulasi (token salah) ditolak.
     */
    public function test_rejects_manipulated_token(): void
    {
        $this->seed(DatabaseSeeder::class);

        $booking = Booking::factory()->create([
            'status' => 'paid',
            'visit_date' => now()->toDateString(),
        ]);

        $payload = TicketToken::forBooking($booking);
        $tampered = substr($payload, 0, -1).($payload[-1] === '0' ? '1' : '0');

        $this->expectException(ValidationException::class);

        app(BookingService::class)->checkIn(
            $tampered,
            User::factory()->operator()->create(),
        );
    }

    /**
     * Check-in ulang tiket yang sudah check-in tidak error dan tidak mengubah data.
     */
    public function test_double_check_in_is_idempotent(): void
    {
        $this->seed(DatabaseSeeder::class);

        $operator = User::factory()->operator()->create();
        $booking = Booking::factory()->create([
            'status' => 'paid',
            'visit_date' => now()->toDateString(),
        ]);

        $payload = TicketToken::forBooking($booking);
        $service = app(BookingService::class);

        $service->checkIn($payload, $operator);
        $service->checkIn($payload, User::factory()->operator()->create());

        $booking->refresh();

        $this->assertSame('checked_in', $booking->status);
        $this->assertSame($operator->id, $booking->checked_in_by);
    }

    /**
     * Sinkronisasi antrean offline: valid di-check-in, pending ditolak.
     */
    public function test_scan_sync_processes_queue(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->actingAs(User::factory()->operator()->create());

        $valid = Booking::factory()->create([
            'status' => 'paid',
            'visit_date' => now()->toDateString(),
        ]);
        $pending = Booking::factory()->create([
            'status' => 'pending',
            'visit_date' => now()->toDateString(),
        ]);

        $this->postJson('/operator/scan-sync', [
            'scans' => [
                TicketToken::forBooking($valid),
                TicketToken::forBooking($pending),
            ],
        ])
            ->assertOk()
            ->assertJsonPath('results.0.status', 'checked_in')
            ->assertJsonPath('results.1.status', 'rejected');

        $this->assertDatabaseHas('bookings', ['id' => $valid->id, 'status' => 'checked_in']);
        $this->assertDatabaseHas('bookings', ['id' => $pending->id, 'status' => 'pending']);
    }

    /**
     * Halaman dan endpoint operator hanya untuk operator/admin.
     */
    public function test_operator_pages_require_operator_role(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->actingAs(User::factory()->customer()->create())
            ->get('/operator')
            ->assertForbidden();

        $this->actingAs(User::factory()->operator()->create())
            ->get('/operator')
            ->assertOk()
            ->assertSee('Gerbang')
            ->assertSee('Sudah masuk')
            ->assertSee('Tiket tersisa');

        $this->actingAs(User::factory()->admin()->create())
            ->get('/operator')
            ->assertOk();

        $this->actingAs(User::factory()->customer()->create())
            ->postJson('/operator/scan-sync', ['scans' => ['x']])
            ->assertForbidden();
    }

    /**
     * Operator menandai fasilitas perbaikan; sisa ketersediaan berkurang.
     */
    public function test_maintenance_update_reduces_availability(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->actingAs(User::factory()->operator()->create());

        $gazebo = Facility::query()->where('name', 'Gazebo')->first(); // 5 unit

        $this->post('/operator/fasilitas/'.$gazebo->id, ['units_maintenance' => 1])
            ->assertRedirect();

        $this->assertSame(1, $gazebo->refresh()->units_maintenance);

        $row = collect(app(AvailabilityService::class)->forDate(now()->toDateString())['facilities'])
            ->firstWhere('id', $gazebo->id);

        $this->assertSame(4, $row['remaining']);
    }
}
