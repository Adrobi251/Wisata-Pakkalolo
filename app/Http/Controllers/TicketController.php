<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Setting;
use App\Services\TicketToken;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    /**
     * Halaman e-ticket publik (akses via kode booking).
     */
    public function show(Booking $booking): View
    {
        $booking->load(['items.ticketType', 'items.facility', 'payments']);

        $window = (int) Setting::get('booking_window_days', '30');

        return view('ticket', [
            'booking' => $booking,
            'bankAccount' => Setting::get('bank_account', ''),
            'qr' => TicketToken::forBooking($booking),
            'maxRescheduleDate' => now()->addDays($window)->toDateString(),
        ]);
    }

    /**
     * Unggah bukti transfer untuk booking pending.
     */
    public function uploadPembayaran(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($request->user()->id === $booking->user_id, 403, 'Hanya pemilik booking yang dapat mengunggah bukti pembayaran.');

        $validated = $request->validate([
            'bukti' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        abort_unless($booking->status === 'pending', 403, 'Booking ini tidak sedang menunggu pembayaran.');

        $path = $this->storeUpload(
            $validated['bukti'],
            'payments',
            'bukti',
            'Gagal mengunggah bukti pembayaran ke penyimpanan. Silakan coba lagi atau hubungi pengelola.',
        );

        $booking->payments()->create([
            'amount' => $booking->total_amount,
            'proof_image_path' => $path,
        ]);

        return back()->with('status', 'Bukti pembayaran terkirim, menunggu verifikasi admin.');
    }
}
