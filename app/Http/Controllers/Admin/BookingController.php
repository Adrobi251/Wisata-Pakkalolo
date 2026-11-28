<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Daftar booking + verifikasi pembayaran.
     */
    public function index(): View
    {
        return view('admin.bookings', [
            'bookings' => Booking::query()->with(['items', 'payments'])->latest()->paginate(20),
        ]);
    }

    /**
     * Verifikasi bukti transfer terbaru yang pending.
     */
    public function verify(Request $request, Booking $booking, BookingService $service): RedirectResponse
    {
        $payment = $booking->payments()->where('status', 'pending')->latest()->first();

        abort_unless((bool) $payment, 404, 'Tidak ada bukti pembayaran yang menunggu verifikasi.');

        $service->verifyPayment($payment, $request->user());

        return back()->with('status', 'Booking '.$booking->code.' terverifikasi.');
    }

    /**
     * Tolak bukti transfer; wisatawan bisa mengunggah ulang.
     */
    public function reject(Request $request, Booking $booking, BookingService $service): RedirectResponse
    {
        $payment = $booking->payments()->where('status', 'pending')->latest()->first();

        abort_unless((bool) $payment, 404, 'Tidak ada bukti pembayaran yang menunggu verifikasi.');

        $service->rejectPayment($payment, $request->user(), $request->string('note')->toString() ?: null);

        return back()->with('status', 'Bukti '.$booking->code.' ditolak; wisatawan dapat mengunggah ulang.');
    }
}
