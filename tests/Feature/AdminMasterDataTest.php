<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Facility;
use App\Models\Gallery;
use App\Models\Setting;
use App\Models\TicketType;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminMasterDataTest extends TestCase
{
    use RefreshDatabase;

    /**
     * CRUD jenis tiket lewat formulir inline di halaman master.
     */
    public function test_ticket_type_crud(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::factory()->admin()->create());

        $this->post('/admin/master/tiket', ['name' => 'Pelajar', 'price' => 8000, 'is_active' => '1'])
            ->assertRedirect();

        $this->assertDatabaseHas('ticket_types', ['name' => 'Pelajar', 'price' => 8000, 'is_active' => true]);

        $type = TicketType::query()->where('name', 'Pelajar')->firstOrFail();

        $this->post("/admin/master/tiket/{$type->id}", ['name' => 'Pelajar', 'price' => 9000])
            ->assertRedirect();

        $this->assertDatabaseHas('ticket_types', ['id' => $type->id, 'price' => 9000]);

        $this->post("/admin/master/tiket/{$type->id}/hapus")->assertRedirect();

        $this->assertDatabaseMissing('ticket_types', ['id' => $type->id]);
    }

    /**
     * CRUD fasilitas termasuk unit perbaikan.
     */
    public function test_facility_crud(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::factory()->admin()->create());

        $this->post('/admin/master/fasilitas', [
            'name' => 'Tenda Sewa',
            'type' => 'camping',
            'price' => 50000,
            'total_units' => 8,
            'capacity' => 4,
        ])->assertRedirect();

        $this->assertDatabaseHas('facilities', ['name' => 'Tenda Sewa', 'total_units' => 8, 'units_maintenance' => 0]);

        $facilityId = Facility::query()->where('name', 'Tenda Sewa')->firstOrFail()->id;

        $this->post("/admin/master/fasilitas/{$facilityId}", [
            'name' => 'Tenda Sewa',
            'type' => 'camping',
            'price' => 55000,
            'total_units' => 8,
            'units_maintenance' => 2,
        ])->assertRedirect();

        $this->assertDatabaseHas('facilities', ['id' => $facilityId, 'price' => 55000, 'units_maintenance' => 2]);

        $this->post("/admin/master/fasilitas/{$facilityId}/hapus")->assertRedirect();

        $this->assertDatabaseMissing('facilities', ['id' => $facilityId]);
    }

    /**
     * Galeri: unggah gambar ke disk public, hapus ikut menghapus berkas.
     */
    public function test_gallery_store_and_destroy(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::factory()->admin()->create());

        $this->post('/admin/master/galeri', [
            'title' => 'Spot Air Terjun',
            'caption' => 'Air terjun Pakkalolo',
            'sort_order' => 2,
            'image' => UploadedFile::fake()->image('spot.jpg'),
        ])->assertRedirect();

        $this->assertDatabaseCount('galleries', 1);

        $path = Gallery::query()->firstOrFail()->image_path;
        Storage::disk('public')->assertExists($path);

        $this->post('/admin/master/galeri/'.Gallery::query()->firstOrFail()->id.'/hapus')->assertRedirect();

        $this->assertDatabaseCount('galleries', 0);
        Storage::disk('public')->assertMissing($path);
    }

    /**
     * Pengumuman: simpan, nonaktifkan, hapus.
     */
    public function test_announcement_crud(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::factory()->admin()->create());

        $this->post('/admin/master/pengumuman', ['title' => 'Jam Buka Baru', 'body' => 'Mulai 07.00 WITA', 'is_active' => '1'])
            ->assertRedirect();

        $this->assertDatabaseHas('announcements', ['title' => 'Jam Buka Baru', 'is_active' => true]);

        $announcement = Announcement::query()->where('title', 'Jam Buka Baru')->firstOrFail();

        $this->post("/admin/master/pengumuman/{$announcement->id}", [
            'title' => 'Jam Buka Baru',
            'body' => 'Mulai 07.00 WITA',
        ])->assertRedirect();

        $this->assertDatabaseHas('announcements', ['id' => $announcement->id, 'is_active' => false]);

        $this->post("/admin/master/pengumuman/{$announcement->id}/hapus")->assertRedirect();

        $this->assertDatabaseMissing('announcements', ['id' => $announcement->id]);
    }

    /**
     * Pengaturan umum bisa diperbarui admin.
     */
    public function test_updates_settings(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::factory()->admin()->create());

        $this->post('/admin/pengaturan', [
            'bank_account' => 'BRI 1234567890',
            'default_ticket_quota' => 150,
        ])->assertRedirect();

        $this->assertSame('BRI 1234567890', Setting::get('bank_account'));
        $this->assertSame('150', Setting::get('default_ticket_quota'));
    }
}
