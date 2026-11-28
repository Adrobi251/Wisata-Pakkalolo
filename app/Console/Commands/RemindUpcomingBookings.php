<?php

namespace App\Console\Commands;

use App\Models\Booking;
use App\Notifications\BookingReminder;
use Illuminate\Console\Command;

class RemindUpcomingBookings extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'bookings:remind';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Kirim pengingat webpush H-1 untuk booking besok yang punya akun';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $bookings = Booking::query()
            ->with('user')
            ->whereIn('status', ['paid', 'pending'])
            ->whereDate('visit_date', now()->addDay())
            ->whereHas('user')
            ->get();

        foreach ($bookings as $booking) {
            $booking->user->notify(new BookingReminder($booking));
        }

        $this->info("{$bookings->count()} pengingat dikirim untuk kunjungan besok.");

        return self::SUCCESS;
    }
}
