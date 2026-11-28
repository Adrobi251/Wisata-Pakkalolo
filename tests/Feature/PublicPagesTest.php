<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Halaman utama menampilkan profil destinasi.
     */
    public function test_home_shows_destination_name(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')->assertOk()->assertSee('Objek Wisata Pakkalolo');
    }

    /**
     * Beranda menampilkan ringkasan tarif dan langkah reservasi.
     */
    public function test_home_shows_price_summary_and_booking_steps(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')->assertOk()
            ->assertSee('Cara Reservasi')
            ->assertSee('Tarif Tiket Masuk')
            ->assertSee('Dewasa')
            ->assertSee('15.000')
            ->assertSee('Sisa kuota hari ini');
    }

    /**
     * Halaman galeri kosong memberi pesan jelas, bukan halaman rusak.
     */
    public function test_gallery_shows_empty_state(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/galeri')->assertOk()->assertSee('Galeri belum tersedia');
    }

    /**
     * Halaman informasi memuat lokasi dan status operasional.
     */
    public function test_informasi_shows_location_and_status(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/informasi')->assertOk()
            ->assertSee('Lokasi')
            ->assertSee('Status Hari Ini')
            ->assertSee('Jam operasional');
    }

    /**
     * Halaman tarif memuat jenis tiket dan fasilitas aktif.
     */
    public function test_tarif_lists_ticket_and_facility_prices(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/tarif')->assertOk()
            ->assertSee('Dewasa')
            ->assertSee('15.000')
            ->assertSee('Gazebo')
            ->assertSee('75.000');
    }

    /**
     * Endpoint ketersediaan JSON mengembalikan sisa kuota.
     */
    public function test_ketersediaan_returns_remaining_quota(): void
    {
        $this->seed(DatabaseSeeder::class);

        $date = now()->addDays(2)->toDateString();

        $this->getJson("/api/ketersediaan?tanggal={$date}")
            ->assertOk()
            ->assertJsonPath('ticket_quota', 200)
            ->assertJsonPath('ticket_remaining', 200)
            ->assertJsonPath('is_open', true);
    }

    /**
     * Tanggal yang tidak valid ditolak.
     */
    public function test_ketersediaan_rejects_past_date(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->getJson('/api/ketersediaan?tanggal=2020-01-01')->assertStatus(422);
    }
}
