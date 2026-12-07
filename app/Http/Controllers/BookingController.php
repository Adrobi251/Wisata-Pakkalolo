<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Facility;
use App\Models\Setting;
use App\Models\TicketType;
use App\Services\BookingService;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    /**
     * Formulir pemesanan tiket & fasilitas.
     */
    public function create(): View
    {
        $window = (int) Setting::get('booking_window_days', '30');

        return view('booking', [
            'ticketTypes' => TicketType::query()->where('is_active', true)->orderBy('id')->get(),
            'facilities' => Facility::query()->where('is_active', true)->orderBy('id')->get(),
            'bankAccount' => Setting::get('bank_account', ''),
            'maxDate' => now()->addDays($window)->toDateString(),
        ]);
    }

    /**
     * Simpan pesanan baru; gagal validasi kembali ke form dengan error.
     */
    public function store(Request $request, BookingService $service): RedirectResponse
    {
        $window = (int) Setting::get('booking_window_days', '30');

        $validated = $request->validate([
            'visit_date' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:'.now()->addDays($window)->toDateString()],
            'customer_name' => ['required', 'string', 'max:100'],
            'customer_phone' => ['required', 'string', 'max:20'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'tickets' => ['nullable', 'array', function (string $attribute, mixed $value, Closure $fail): void {
                // Kunci array adalah id jenis tiket, nilai adalah kuantitas.
                if (! is_array($value)) {
                    return;
                }

                $ids = array_keys(array_filter($value, fn ($quantity) => $quantity > 0));

                if ($ids && TicketType::query()->whereIn('id', $ids)->count() !== count($ids)) {
                    $fail('Jenis tiket tidak valid.');
                }
            }],
            'tickets.*' => ['integer', 'min:0'],
            'facilities' => ['nullable', 'array', function (string $attribute, mixed $value, Closure $fail): void {
                // Kunci array adalah id fasilitas, nilai adalah kuantitas.
                if (! is_array($value)) {
                    return;
                }

                $ids = array_keys(array_filter($value, fn ($quantity) => $quantity > 0));

                if ($ids && Facility::query()->whereIn('id', $ids)->count() !== count($ids)) {
                    $fail('Fasilitas tidak valid.');
                }
            }],
            'facilities.*' => ['integer', 'min:0'],
        ]);

        $booking = $service->create($validated);

        return redirect()->route('ticket.show', $booking);
    }

    /**
     * Pindahkan tanggal kunjungan booking lunas (maksimal sekali).
     */
    public function reschedule(Request $request, Booking $booking, BookingService $service): RedirectResponse
    {
        abort_unless($request->user()->id === $booking->user_id, 403, 'Hanya pemilik booking yang dapat mengubah jadwal.');

        $window = (int) Setting::get('booking_window_days', '30');

        $validated = $request->validate([
            'visit_date' => ['required', 'date', 'after_or_equal:today', 'before_or_equal:'.now()->addDays($window)->toDateString()],
        ]);

        $service->reschedule($booking, $validated['visit_date']);

        return redirect()->route('ticket.show', $booking)->with('status', 'Jadwal kunjungan berhasil diubah.');
    }

    /**
     * Batalkan booking pending atas permintaan wisatawan.
     */
    public function cancel(Request $request, Booking $booking): RedirectResponse
    {
        abort_unless($request->user()->id === $booking->user_id, 403, 'Hanya pemilik booking yang dapat membatalkan booking ini.');

        abort_unless($booking->status === 'pending', 403, 'Booking sudah diproses dan tidak bisa dibatalkan.');

        $booking->update(['status' => 'cancelled']);

        return redirect()->route('ticket.show', $booking)->with('status', 'Booking dibatalkan.');
    }
}
