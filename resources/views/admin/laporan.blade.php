<x-admin-layout>
    <x-slot name="header">Laporan Transaksi</x-slot>

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed text-[11px] font-bold uppercase tracking-wider">
                    Rekapitulasi Keuangan
                </span>
                <span class="text-xs text-on-surface-variant">&bull; Riwayat &amp; Ekspor Data</span>
            </div>
            <h1 class="text-2xl font-extrabold text-on-surface tracking-tight">Laporan Pemesanan &amp; Pendapatan</h1>
            <p class="text-xs text-on-surface-variant mt-0.5">Filter transaksi berdasarkan rentang tanggal dan unduh rekap berkas CSV.</p>
        </div>
    </div>

    {{-- Filter & Download Form --}}
    <form method="GET" action="{{ route('admin.laporan.index') }}" class="card mb-6 flex flex-col sm:flex-row items-stretch sm:items-end gap-3.5">
        <div>
            <label for="dari" class="block text-xs font-bold text-on-surface-variant mb-1">Tanggal Mulai</label>
            <input type="date" id="dari" name="dari" value="{{ $dari }}" class="field !mt-0 text-xs py-2 px-3">
        </div>
        <div>
            <label for="sampai" class="block text-xs font-bold text-on-surface-variant mb-1">Tanggal Akhir</label>
            <input type="date" id="sampai" name="sampai" value="{{ $sampai }}" class="field !mt-0 text-xs py-2 px-3">
        </div>
        <div class="flex items-center gap-2 pt-1 sm:pt-0">
            <button type="submit" class="btn-secondary !py-2 !px-4 !text-xs flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]">filter_alt</span>
                <span>Filter Laporan</span>
            </button>
            <a href="{{ route('admin.laporan.csv', ['dari' => $dari, 'sampai' => $sampai]) }}"
               class="btn-primary !py-2 !px-4 !text-xs flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[16px]">download</span>
                <span>Unduh CSV</span>
            </a>
        </div>
    </form>

    {{-- Report Table --}}
    <div class="card !p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[48rem] text-xs">
                <thead>
                    <tr class="text-left text-on-surface-variant bg-surface-container-low/70 border-b border-outline-variant/30 font-bold uppercase tracking-wider">
                        <th class="py-3 px-4">Kode Booking</th>
                        <th class="py-3 px-4">Nama Pemesan</th>
                        <th class="py-3 px-4">No. Telepon</th>
                        <th class="py-3 px-4">Tgl Kunjungan</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-right">Total Tagihan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20">
                    @forelse ($bookings as $booking)
                        <tr class="hover:bg-surface-container-low/40 transition-colors">
                            <td class="py-3 px-4 font-mono font-bold text-primary">{{ $booking->code }}</td>
                            <td class="py-3 px-4 font-semibold text-on-surface">{{ $booking->customer_name }}</td>
                            <td class="py-3 px-4 text-on-surface-variant tabular-nums">{{ $booking->customer_phone }}</td>
                            <td class="py-3 px-4 text-on-surface font-medium whitespace-nowrap">{{ $booking->visit_date->isoFormat('D MMM Y') }}</td>
                            <td class="py-3 px-4">
                                <span class="text-[11px] font-bold rounded-full px-2.5 py-0.5
                                    @class([
                                        'bg-tertiary-fixed text-on-tertiary-fixed' => $booking->status === 'pending',
                                        'bg-primary-fixed text-on-primary-fixed' => $booking->status === 'paid',
                                        'bg-secondary-container text-on-secondary-container' => $booking->status === 'checked_in',
                                        'bg-surface-container text-on-surface-variant' => in_array($booking->status, ['cancelled', 'expired', 'no_show']),
                                    ])">
                                    {{ strtoupper($booking->status) }}
                                </span>
                            </td>
                            <td class="py-3 px-4 text-right font-extrabold text-on-surface tabular-nums">
                                Rp {{ number_format($booking->total_amount, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-on-surface-variant font-medium">
                                Tidak ada transaksi dalam rentang tanggal ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr class="bg-surface-container-low border-t-2 border-outline-variant/30 font-bold">
                        <td class="py-3.5 px-4 text-on-surface font-extrabold" colspan="5">
                            Total Pendapatan Terverifikasi (Status: Paid, Checked-in &amp; No-show)
                        </td>
                        <td class="py-3.5 px-4 text-right text-base text-primary font-black tabular-nums">
                            Rp {{ number_format($pendapatan, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</x-admin-layout>
