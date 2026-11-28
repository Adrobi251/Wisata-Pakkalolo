<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PwaTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Manifest PWA tersedia dengan field wajib.
     */
    public function test_manifest_is_served(): void
    {
        $this->get('/manifest.webmanifest')
            ->assertOk()
            ->assertJsonPath('short_name', 'Pakkalolo')
            ->assertJsonPath('display', 'standalone')
            ->assertJsonCount(2, 'icons');
    }

    /**
     * Service worker menangani push notification dan strategi offline.
     */
    public function test_service_worker_is_served(): void
    {
        $this->get('/sw.js')
            ->assertOk()
            ->assertSee("addEventListener('push'", false)
            ->assertSee('networkFirst');
    }

    /**
     * Halaman "Tiket Saya" menampilkan daftar e-ticket tersimpan.
     */
    public function test_tiket_saya_page(): void
    {
        $this->get('/tiket')->assertOk()->assertSee('Tiket Saya');
    }

    /**
     * E-ticket membawa data untuk disimpan ke IndexedDB oleh klien.
     */
    public function test_ticket_page_carries_eticket_data(): void
    {
        $this->seed(DatabaseSeeder::class);

        $booking = Booking::factory()->create(['status' => 'paid']);

        $this->get('/ticket/'.$booking->code)->assertOk()->assertSee('data-eticket');
    }

    /**
     * Tombol pengingat push hanya untuk pengguna terdaftar.
     */
    public function test_push_button_only_for_logged_in_users(): void
    {
        $this->seed(DatabaseSeeder::class);

        $booking = Booking::factory()->create(['status' => 'paid']);

        $this->get('/ticket/'.$booking->code)->assertOk()->assertDontSee('data-push');

        $this->actingAs(User::factory()->create())
            ->get('/ticket/'.$booking->code)
            ->assertOk()
            ->assertSee('data-push');
    }
}
