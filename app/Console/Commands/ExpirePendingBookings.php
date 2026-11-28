<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Models\Setting;
use Illuminate\Console\Command;

class ExpirePendingBookings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bookings:expire';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Tandai booking pending yang melewati batas waktu sebagai expired';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $hours = (int) Setting::get('booking_expiry_hours', '2');

        $count = Booking::query()
            ->where('status', 'pending')
            ->where('created_at', '<', now()->subHours($hours))
            ->update(['status' => 'expired']);

        $this->info("{$count} booking ditandai expired (batas {$hours} jam).");

        return self::SUCCESS;
    }
}
