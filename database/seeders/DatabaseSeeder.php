<?php

namespace Database\Seeders;

use App\Models\Facility;
use App\Models\Setting;
use App\Models\TicketType;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Akun internal
        User::factory()->create([
            'name' => 'Admin Pakkalolo',
            'email' => 'admin@pakkalolo.test',
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Operator Gerbang',
            'email' => 'operator@pakkalolo.test',
            'role' => 'operator',
        ]);

        // Jenis tiket
        TicketType::factory()->create(['name' => 'Dewasa', 'price' => 15000]);
        TicketType::factory()->create(['name' => 'Anak', 'price' => 8000]);

        // Fasilitas
        Facility::factory()->create([
            'name' => 'Gazebo',
            'type' => 'gazebo',
            'price' => 75000,
            'total_units' => 5,
            'capacity' => 10,
            'description' => 'Gazebo untuk bersantai di area wisata, 1 unit maksimal 10 orang.',
        ]);

        Facility::factory()->create([
            'name' => 'Area Camping',
            'type' => 'camping',
            'price' => 50000,
            'total_units' => 10,
            'capacity' => 4,
            'description' => 'Slot tenda di area kemah, 1 slot untuk 1 tenda maksimal 4 orang.',
        ]);

        // Pengaturan default
        Setting::insert([
            ['key' => 'destination_name', 'value' => 'Objek Wisata Pakkalolo'],
            ['key' => 'destination_address', 'value' => 'Kec. Bua, Kabupaten Luwu, Sulawesi Selatan'],
            ['key' => 'destination_description', 'value' => 'Wisata alam perbukitan di Kec. Bua dengan sungai, area permandian, zipline, dan area berkemah.'],
            ['key' => 'default_ticket_quota', 'value' => '200'],
            ['key' => 'booking_expiry_hours', 'value' => '2'],
            ['key' => 'booking_window_days', 'value' => '30'],
            ['key' => 'opening_time', 'value' => '08:00'],
            ['key' => 'closing_time', 'value' => '17:00'],
            ['key' => 'bank_account', 'value' => 'Bank Contoh 1234567890 a.n. Pengelola Wisata Pakkalolo'],
        ]);
    }
}
