<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Facility;
use App\Models\Payment;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class DashboardController extends Controller
{
    /**
     * Dasbor admin: ringkasan kunjungan, pembayaran, pendapatan, tren, dan booking terbaru.
     */
    public function index(): View
    {
        $monthStart = now()->startOfMonth()->toDateString();
        $monthEnd = now()->endOfMonth()->toDateString();
        $facilities = Facility::query()->orderBy('name')->get();

        return view('admin.dashboard', [
            'kunjunganHariIni' => Booking::query()
                ->whereDate('visit_date', now()->toDateString())
                ->whereIn('status', Booking::ACTIVE_STATUSES)
                ->count(),
            'menungguVerifikasi' => Payment::query()->where('status', 'pending')->count(),
            'pendapatanBulanIni' => Booking::query()
                ->whereIn('status', ['paid', 'checked_in', 'no_show'])
                ->whereDate('visit_date', '>=', $monthStart)
                ->whereDate('visit_date', '<=', $monthEnd)
                ->sum('total_amount'),
            'bookingPending' => Booking::query()->where('status', 'pending')->count(),
            'tren' => $this->tren14Hari(),
            'terbaru' => Booking::query()->withCount('items')->latest('id')->limit(8)->get(),
            'facilities' => $facilities,
            'totalKerusakan' => (int) $facilities->sum('units_maintenance'),
            'fasilitasRusak' => $facilities->filter(fn (Facility $f) => $f->units_maintenance > 0),
        ]);
    }

    /**
     * Jumlah booking aktif dan pendapatan per hari untuk 14 hari terakhir.
     *
     * @return Collection<int, array{label: string, tanggal: string, jumlah: int, pendapatan: int}>
     */
    private function tren14Hari(): Collection
    {
        $mulai = now()->subDays(13)->startOfDay();
        $tanggal = collect(range(0, 13))->map(fn (int $i) => $mulai->copy()->addDays($i)->toDateString());

        $jumlah = Booking::query()
            ->selectRaw('visit_date, COUNT(*) AS jumlah')
            ->whereIn('status', Booking::ACTIVE_STATUSES)
            ->whereBetween('visit_date', [$tanggal->first(), $tanggal->last()])
            ->groupBy('visit_date')
            ->pluck('jumlah', 'visit_date');

        $pendapatan = Booking::query()
            ->selectRaw('visit_date, SUM(total_amount) AS total')
            ->whereIn('status', ['paid', 'checked_in', 'no_show'])
            ->whereBetween('visit_date', [$tanggal->first(), $tanggal->last()])
            ->groupBy('visit_date')
            ->pluck('total', 'visit_date');

        $maks = max(1, (int) $jumlah->max());

        return $tanggal->map(fn (string $date) => [
            'label' => Carbon::parse($date)->isoFormat('D MMM'),
            'tanggal' => $date,
            'jumlah' => (int) $jumlah->get($date, 0),
            'pendapatan' => (int) $pendapatan->get($date, 0),
            'persen' => (int) round((int) $jumlah->get($date, 0) / $maks * 100),
        ]);
    }
}
