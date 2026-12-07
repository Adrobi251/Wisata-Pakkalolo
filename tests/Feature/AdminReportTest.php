<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminReportTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Halaman laporan menampilkan daftar booking dalam rentang tanggal.
     */
    public function test_laporan_page_shows_bookings(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::factory()->admin()->create());

        $booking = Booking::factory()->create([
            'status' => 'paid',
            'visit_date' => now()->toDateString(),
            'total_amount' => 105000,
        ]);

        $this->get('/admin/laporan')
            ->assertOk()
            ->assertSee($booking->code)
            ->assertSee('105.000');
    }

    /**
     * Unduhan CSV berisi booking dalam rentang; di luar rentang tidak ikut.
     */
    public function test_laporan_csv_contains_only_bookings_in_range(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::factory()->admin()->create());

        $inRange = Booking::factory()->create(['visit_date' => now()->toDateString()]);
        $outside = Booking::factory()->create(['visit_date' => now()->addDays(5)->toDateString()]);

        $response = $this->get('/admin/laporan/unduh?dari='.now()->toDateString().'&sampai='.now()->toDateString());

        $response->assertOk();

        $content = $response->streamedContent();

        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type'));
        $this->assertStringContainsString($inRange->code, $content);
        $this->assertStringNotContainsString($outside->code, $content);
    }

    /**
     * Booking no-show tetap dihitung sebagai pendapatan.
     */
    public function test_pendapatan_includes_no_show_bookings(): void
    {
        $this->seed(DatabaseSeeder::class);

        $tanggal = now()->subDay()->toDateString();

        Booking::factory()->create([
            'status' => 'no_show',
            'visit_date' => $tanggal,
            'total_amount' => 15000,
        ]);

        $this->actingAs(User::factory()->admin()->create())
            ->get('/admin/laporan?dari='.$tanggal.'&sampai='.$tanggal)
            ->assertOk()
            ->assertViewHas('pendapatan', 15000)
            ->assertSee('15.000');
    }
}
