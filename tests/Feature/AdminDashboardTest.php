<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Halaman admin hanya untuk role admin.
     */
    public function test_admin_pages_require_admin_role(): void
    {
        $this->seed(DatabaseSeeder::class);

        $urls = ['/admin', '/admin/master', '/admin/kuota', '/admin/laporan'];

        foreach ($urls as $url) {
            $this->actingAs(User::factory()->customer()->create())
                ->get($url)
                ->assertForbidden();
        }

        $this->actingAs(User::factory()->admin()->create());

        foreach ($urls as $url) {
            $this->get($url)->assertOk();
        }
    }

    /**
     * Dasbor menampilkan pendapatan bulan ini dari booking paid/checked_in.
     */
    public function test_dashboard_shows_revenue_of_paid_bookings(): void
    {
        $this->seed(DatabaseSeeder::class);

        Booking::factory()->create(['status' => 'paid', 'visit_date' => now()->toDateString(), 'total_amount' => 105000]);
        Booking::factory()->create(['status' => 'checked_in', 'visit_date' => now()->toDateString(), 'total_amount' => 30000]);
        Booking::factory()->create(['status' => 'pending', 'visit_date' => now()->toDateString(), 'total_amount' => 500000]);

        $this->actingAs(User::factory()->admin()->create())
            ->get('/admin')
            ->assertOk()
            ->assertSee('135.000'); // pending tidak dihitung sebagai pendapatan
    }

    /**
     * Dasbor menampilkan tren 14 hari dan booking terbaru.
     */
    public function test_dashboard_shows_trend_and_recent_bookings(): void
    {
        $this->seed(DatabaseSeeder::class);

        Booking::factory()->create([
            'status' => 'paid',
            'visit_date' => now()->toDateString(),
            'total_amount' => 20000,
            'customer_name' => 'Tamu Tren',
        ]);

        $this->actingAs(User::factory()->admin()->create())
            ->get('/admin')
            ->assertOk()
            ->assertSee('Tren Kunjungan 14 Hari Terakhir')
            ->assertSee('Booking Terbaru')
            ->assertSee('Tamu Tren');
    }
}
