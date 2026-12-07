<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    /**
     * Laporan booking dalam rentang tanggal kunjungan.
     */
    public function index(Request $request): View
    {
        [$dari, $sampai] = $this->validatedRange($request);

        $bookings = $this->query($dari, $sampai)->get();

        return view('admin.laporan', [
            'dari' => $dari,
            'sampai' => $sampai,
            'bookings' => $bookings,
            'pendapatan' => $bookings->whereIn('status', ['paid', 'checked_in', 'no_show'])->sum('total_amount'),
        ]);
    }

    /**
     * Unduh laporan sebagai CSV (fputcsv, BOM untuk Excel).
     */
    public function csv(Request $request): StreamedResponse
    {
        [$dari, $sampai] = $this->validatedRange($request);

        $bookings = $this->query($dari, $sampai)->get();

        return response()->streamDownload(function () use ($bookings) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Kode', 'Nama', 'Telepon', 'Tanggal Kunjungan', 'Status', 'Total', 'Waktu Pesan']);
            foreach ($bookings as $booking) {
                fputcsv($out, [
                    $booking->code,
                    $booking->customer_name,
                    $booking->customer_phone,
                    $booking->visit_date->toDateString(),
                    $booking->status,
                    $booking->total_amount,
                    $booking->created_at->toDateTimeString(),
                ]);
            }
            fclose($out);
        }, 'laporan-booking-'.now()->format('Ymd').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /**
     * Rentang tanggal tervalidasi; default bulan berjalan.
     *
     * @return array{string, string}
     */
    private function validatedRange(Request $request): array
    {
        $validated = $request->validate([
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
        ]);

        return [
            $validated['dari'] ?? now()->startOfMonth()->toDateString(),
            $validated['sampai'] ?? now()->toDateString(),
        ];
    }

    private function query(string $dari, string $sampai): Builder
    {
        return Booking::query()
            ->whereDate('visit_date', '>=', $dari)
            ->whereDate('visit_date', '<=', $sampai)
            ->orderBy('visit_date')
            ->orderBy('id');
    }
}
