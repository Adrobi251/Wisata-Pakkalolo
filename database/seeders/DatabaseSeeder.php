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
     *
     * Aman dijalankan di produksi (tanpa Faker) dan berulang kali (idempoten):
     * data yang sudah ada tidak ditimpa.
     */
    public function run(): void
    {
        $this->seedInternalAccounts();
        $this->seedTicketTypes();
        $this->seedFacilities();
        $this->seedSettings();
    }

    /**
     * Akun admin & operator. Email/sandi bisa diatur lewat ADMIN_* dan OPERATOR_* di .env.
     */
    private function seedInternalAccounts(): void
    {
        $accounts = [
            [
                'email' => env('ADMIN_EMAIL', 'admin@pakkalolo.test'),
                'name' => 'Admin Pakkalolo',
                'password' => env('ADMIN_PASSWORD', 'password'),
                'role' => 'admin',
            ],
            [
                'email' => env('OPERATOR_EMAIL', 'operator@pakkalolo.test'),
                'name' => 'Operator Gerbang',
                'password' => env('OPERATOR_PASSWORD', 'password'),
                'role' => 'operator',
            ],
        ];

        foreach ($accounts as $account) {
            $user = User::query()->firstOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => $account['password'],
                    'role' => $account['role'],
                ],
            );

            if (! $user->email_verified_at) {
                $user->forceFill(['email_verified_at' => now()])->save();
            }
        }
    }

    private function seedTicketTypes(): void
    {
        TicketType::query()->firstOrCreate(['name' => 'Dewasa'], ['price' => 15000, 'is_active' => true]);
        TicketType::query()->firstOrCreate(['name' => 'Anak'], ['price' => 8000, 'is_active' => true]);
    }

    private function seedFacilities(): void
    {
        Facility::query()->firstOrCreate(['name' => 'Gazebo'], [
            'type' => 'gazebo',
            'price' => 75000,
            'total_units' => 5,
            'units_maintenance' => 0,
            'capacity' => 10,
            'description' => 'Gazebo untuk bersantai di area wisata, 1 unit maksimal 10 orang.',
            'is_active' => true,
        ]);

        Facility::query()->firstOrCreate(['name' => 'Area Camping'], [
            'type' => 'camping',
            'price' => 50000,
            'total_units' => 10,
            'units_maintenance' => 0,
            'capacity' => 4,
            'description' => 'Slot tenda di area kemah, 1 slot untuk 1 tenda maksimal 4 orang.',
            'is_active' => true,
        ]);
    }

    private function seedSettings(): void
    {
        $settings = [
            'destination_name' => 'Objek Wisata Pakkalolo',
            'destination_address' => 'Kec. Bua, Kabupaten Luwu, Sulawesi Selatan',
            'destination_description' => 'Wisata alam perbukitan di Kec. Bua dengan sungai, area permandian, zipline, dan area berkemah.',
            'default_ticket_quota' => '200',
            'booking_expiry_hours' => '2',
            'booking_window_days' => '30',
            'opening_time' => '08:00',
            'closing_time' => '17:00',
            'bank_account' => 'Bank Contoh 1234567890 a.n. Pengelola Wisata Pakkalolo',
        ];

        foreach ($settings as $key => $value) {
            Setting::query()->firstOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}
