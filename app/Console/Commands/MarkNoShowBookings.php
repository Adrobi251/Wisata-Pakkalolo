<?php

namespace App\Console\Commands;

use App\Models\Booking;
use Illuminate\Console\Command;

class MarkNoShowBookings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bookings:no-show';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Tandai booking lunas yang melewati tanggal kunjungan sebagai no_show';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $count = Booking::query()
            ->where('status', 'paid')
            ->whereDate('visit_date', '<', now()->toDateString())
            ->update(['status' => 'no_show']);

        $this->info("{$count} booking ditandai tidak hadir.");

        return self::SUCCESS;
    }
}
