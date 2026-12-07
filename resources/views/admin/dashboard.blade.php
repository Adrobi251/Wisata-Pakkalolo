<x-admin-layout>
    <x-slot name="header">Dasbor Admin</x-slot>

    {{-- Top Welcome / Heading --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed text-[11px] font-bold uppercase tracking-wider">
                    Panel Kontrol Utama
                </span>
                <span class="text-xs text-on-surface-variant">&bull; {{ now()->isoFormat('dddd, D MMMM Y') }}</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-on-surface tracking-tight">Dasbor Operasional</h1>
            <p class="text-xs sm:text-sm text-on-surface-variant mt-0.5">Ringkasan aktivitas pemesanan, verifikasi, dan pantauan daya dukung wisata.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.bookings.index') }}" class="btn-primary !py-2.5 !px-4 !text-xs">
                <span class="material-symbols-outlined text-[16px]">verified</span>
                <span>Verifikasi Pembayaran</span>
            </a>
            <a href="{{ route('admin.kuota.index') }}" class="btn-secondary !py-2.5 !px-4 !text-xs">
                <span class="material-symbols-outlined text-[16px]">edit_calendar</span>
                <span>Atur Kuota</span>
            </a>
        </div>
    </div>

    {{-- Alert Kerusakan Fasilitas dari Lapangan (Operator) --}}
    @if ($totalKerusakan > 0)
        <div class="mb-8 p-4 sm:p-5 rounded-2xl bg-amber-50 border border-amber-300/80 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-xs">
            <div class="flex items-start gap-3.5">
                <div class="w-10 h-10 rounded-xl bg-amber-200 text-amber-900 flex items-center justify-center shrink-0 shadow-xs">
                    <span class="material-symbols-outlined text-[24px]">construction</span>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <span class="px-2.5 py-0.5 rounded-full bg-amber-200 text-amber-900 text-[10px] font-bold uppercase tracking-wider">Laporan Petugas Gerbang</span>
                        <span class="text-xs sm:text-sm font-bold text-amber-950">{{ $totalKerusakan }} Unit Fasilitas Dilaporkan Rusak / Perbaikan</span>
                    </div>
                    <p class="text-xs text-amber-900/90 mt-1">
                        Petugas gerbang mencatat kerusakan:
                        <span class="font-bold">{{ $fasilitasRusak->map(fn($f) => "{$f->name} ({$f->units_maintenance} unit)")->implode(', ') }}</span>.
                        Kapasitas sewa publik telah dikurangi otomatis agar wisatawan tidak memesan unit yang bermasalah.
                    </p>
                </div>
            </div>
            <a href="{{ route('admin.master.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-amber-800 text-white text-xs font-bold hover:bg-amber-900 transition-colors whitespace-nowrap self-end sm:self-center">
                <span>Kelola di Master Fasilitas</span>
                <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
            </a>
        </div>
    @endif

    {{-- 4 Stat Cards --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-8">
        {{-- Card 1: Kunjungan Hari Ini --}}
        <div class="card p-5 flex flex-col justify-between">
            <div class="flex items-start justify-between">
                <span class="text-xs font-bold text-on-surface-variant uppercase tracking-wider">Booking Hari Ini</span>
                <div class="w-10 h-10 rounded-xl bg-primary-fixed text-on-primary-fixed flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]">calendar_today</span>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold text-on-surface tabular-nums">{{ $kunjunganHariIni }}</span>
                    <span class="text-xs font-semibold text-secondary bg-secondary-container/60 px-2 py-0.5 rounded-full">
                        Aktif
                    </span>
                </div>
                <p class="text-xs text-on-surface-variant mt-1">Total reservasi untuk tanggal hari ini</p>
            </div>
        </div>

        {{-- Card 2: Menunggu Verifikasi --}}
        <div class="card p-5 flex flex-col justify-between {{ $menungguVerifikasi > 0 ? 'border-tertiary/40 bg-tertiary-fixed/10' : '' }}">
            <div class="flex items-start justify-between">
                <span class="text-xs font-bold text-on-surface-variant uppercase tracking-wider">Perlu Verifikasi</span>
                <div class="w-10 h-10 rounded-xl bg-tertiary-fixed text-tertiary flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]">hourglass_top</span>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold tabular-nums {{ $menungguVerifikasi > 0 ? 'text-tertiary' : 'text-on-surface' }}">
                        {{ $menungguVerifikasi }}
                    </span>
                    @if ($menungguVerifikasi > 0)
                        <span class="text-xs font-bold text-tertiary bg-tertiary-fixed px-2 py-0.5 rounded-full">
                            Tindakan Cepat
                        </span>
                    @endif
                </div>
                <p class="text-xs text-on-surface-variant mt-1">Bukti transfer menunggu persetujuan</p>
            </div>
        </div>

        {{-- Card 3: Booking Pending --}}
        <div class="card p-5 flex flex-col justify-between">
            <div class="flex items-start justify-between">
                <span class="text-xs font-bold text-on-surface-variant uppercase tracking-wider">Booking Pending</span>
                <div class="w-10 h-10 rounded-xl bg-surface-container-high text-primary flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]">pending_actions</span>
                </div>
            </div>
            <div class="mt-4">
                <div class="flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold text-on-surface tabular-nums">{{ $bookingPending }}</span>
                    <span class="text-xs text-on-surface-variant bg-surface-container px-2 py-0.5 rounded-full">
                        Menunggu Bayar
                    </span>
                </div>
                <p class="text-xs text-on-surface-variant mt-1">Belum mengunggah bukti bayar</p>
            </div>
        </div>

        {{-- Card 4: Pendapatan Bulan Ini --}}
        <div class="card p-5 flex flex-col justify-between">
            <div class="flex items-start justify-between">
                <span class="text-xs font-bold text-on-surface-variant uppercase tracking-wider">Pendapatan Bulan Ini</span>
                <div class="w-10 h-10 rounded-xl bg-primary-container text-on-primary flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]">payments</span>
                </div>
            </div>
            <div class="mt-4">
                <span class="text-2xl font-extrabold text-primary tabular-nums tracking-tight">
                    Rp {{ number_format($pendapatanBulanIni, 0, ',', '.') }}
                </span>
                <p class="text-xs text-secondary mt-1 flex items-center gap-1 font-semibold">
                    <span class="material-symbols-outlined text-[14px]">trending_up</span>
                    Total pembayaran terverifikasi
                </p>
            </div>
        </div>
    </section>

    {{-- Trend & Analytics Chart --}}
    <section class="card mb-8">
        <div class="flex items-center justify-between gap-2 mb-2">
            <div>
                <h2 class="text-base font-bold text-on-surface">Tren Kunjungan 14 Hari Terakhir</h2>
                <p class="text-xs text-on-surface-variant">Jumlah pemesanan per tanggal kunjungan dan estimasi pendapatan harian.</p>
            </div>
            <span class="shrink-0 text-xs font-semibold px-2.5 py-1 rounded-full bg-surface-container-low text-on-surface-variant">
                14 Hari
            </span>
        </div>

        <div class="flex items-end gap-2 h-44 pt-6 pb-2" role="img" aria-label="Grafik batang tren kunjungan 14 hari terakhir">
            @foreach ($tren as $hari)
                <div class="flex-1 flex flex-col items-center justify-end gap-1.5 group h-full">
                    <span class="text-[10px] font-bold text-on-surface-variant opacity-0 group-hover:opacity-100 transition-opacity tabular-nums">
                        {{ $hari['jumlah'] ?: '' }}
                    </span>
                    <div class="w-full rounded-t-lg bg-primary-container transition-all duration-300 group-hover:bg-primary"
                         style="height: {{ max($hari['persen'], $hari['jumlah'] ? 6 : 2) }}%"
                         title="{{ $hari['label'] }}: {{ $hari['jumlah'] }} booking, Rp {{ number_format($hari['pendapatan'], 0, ',', '.') }}"></div>
                </div>
            @endforeach
        </div>
        <div class="flex gap-2 pt-2 border-t border-outline-variant/20">
            @foreach ($tren as $hari)
                <span class="flex-1 text-center text-[10px] text-on-surface-variant/80 font-medium leading-tight truncate {{ $loop->index % 2 === 1 ? 'hidden sm:block' : '' }}">
                    {{ $hari['label'] }}
                </span>
            @endforeach
        </div>
    </section>

    {{-- Facility Condition & Maintenance Section --}}
    <section class="card mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4 pb-3 border-b border-outline-variant/20">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-primary-fixed text-on-primary-fixed flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]">construction</span>
                </div>
                <div>
                    <h2 class="text-base font-bold text-on-surface">Kondisi Fasilitas &amp; Laporan Kerusakan</h2>
                    <p class="text-xs text-on-surface-variant">Data unit siap pakai dan unit rusak yang dilaporkan petugas gerbang (operator)</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @if ($totalKerusakan > 0)
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-900 border border-amber-300 flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-amber-600 animate-pulse"></span>
                        <span>{{ $totalKerusakan }} Unit Dalam Perbaikan</span>
                    </span>
                @else
                    <span class="px-3 py-1 rounded-full text-xs font-bold bg-secondary-container text-on-secondary-container flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-[15px]">check_circle</span>
                        <span>Semua Fasilitas Berfungsi Normal</span>
                    </span>
                @endif
                <a href="{{ route('admin.master.index') }}" class="text-xs font-bold text-primary hover:underline ml-2">
                    Kelola Fasilitas &rarr;
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @forelse ($facilities as $facility)
                @php
                    $isDamaged = $facility->units_maintenance > 0;
                @endphp
                <div class="p-4 rounded-2xl border transition-all {{ $isDamaged ? 'bg-amber-50/60 border-amber-300/80 shadow-xs' : 'bg-surface-container-low/60 border-outline-variant/30' }}">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <span class="font-bold text-sm text-on-surface">{{ $facility->name }}</span>
                            <span class="block text-[11px] text-on-surface-variant uppercase font-medium mt-0.5">
                                {{ $facility->type }} &bull; Rp {{ number_format($facility->price, 0, ',', '.') }}/unit
                            </span>
                        </div>
                        @if ($isDamaged)
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-200 text-amber-900 border border-amber-300">
                                {{ $facility->units_maintenance }} Unit Rusak
                            </span>
                        @else
                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-secondary-container text-on-secondary-container">
                                Normal
                            </span>
                        @endif
                    </div>

                    <div class="mt-4 pt-3 border-t {{ $isDamaged ? 'border-amber-200' : 'border-outline-variant/20' }} grid grid-cols-3 gap-2 text-center text-xs">
                        <div>
                            <span class="text-[10px] text-on-surface-variant block uppercase font-medium">Total</span>
                            <span class="font-bold text-on-surface tabular-nums text-sm">{{ $facility->total_units }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] text-on-surface-variant block uppercase font-medium">Tersedia</span>
                            <span class="font-bold text-primary tabular-nums text-sm">{{ $facility->availableUnits() }}</span>
                        </div>
                        <div>
                            <span class="text-[10px] text-on-surface-variant block uppercase font-medium">Perbaikan</span>
                            <span class="font-bold tabular-nums text-sm {{ $isDamaged ? 'text-amber-800' : 'text-on-surface-variant' }}">
                                {{ $facility->units_maintenance }}
                            </span>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-xs text-on-surface-variant col-span-full py-4 text-center">Belum ada data fasilitas terdaftar.</p>
            @endforelse
        </div>
    </section>

    {{-- Bottom Grid: Recent Bookings & Quick Navigation --}}
    <section class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        {{-- Recent Bookings Table (2 cols) --}}
        <div class="card xl:col-span-2">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-base font-bold text-on-surface">Booking Terbaru</h2>
                    <p class="text-xs text-on-surface-variant">Transaksi yang baru masuk ke sistem</p>
                </div>
                <a href="{{ route('admin.bookings.index') }}" class="text-xs font-bold text-primary hover:underline">
                    Semua Booking &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[40rem] text-xs">
                    <thead>
                        <tr class="text-left text-on-surface-variant border-b border-outline-variant/30 font-bold uppercase tracking-wider">
                            <th class="py-2.5 pr-3">Kode</th>
                            <th class="py-2.5 pr-3">Nama</th>
                            <th class="py-2.5 pr-3">Kunjungan</th>
                            <th class="py-2.5 pr-3">Status</th>
                            <th class="py-2.5 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant/20">
                        @forelse ($terbaru as $booking)
                            <tr class="hover:bg-surface-container-low/50 transition-colors">
                                <td class="py-2.5 pr-3 font-mono font-bold text-primary">
                                    <a href="{{ route('ticket.show', $booking) }}" target="_blank" class="hover:underline">
                                        {{ $booking->code }}
                                    </a>
                                </td>
                                <td class="py-2.5 pr-3 font-medium text-on-surface">{{ $booking->customer_name }}</td>
                                <td class="py-2.5 pr-3 text-on-surface-variant">{{ $booking->visit_date->isoFormat('D MMM Y') }}</td>
                                <td class="py-2.5 pr-3">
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
                                <td class="py-2.5 text-right font-bold text-on-surface tabular-nums">
                                    Rp {{ number_format($booking->total_amount, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-6 text-center text-on-surface-variant">Belum ada data pemesanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Quick Menu Navigation (1 col) --}}
        <div class="card space-y-3">
            <h2 class="text-base font-bold text-on-surface mb-2">Akses Cepat Pengelola</h2>

            <a href="{{ route('admin.bookings.index') }}" class="p-3.5 rounded-2xl bg-surface-container-low border border-outline-variant/30 flex items-center justify-between hover:bg-surface-container transition-colors group">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-tertiary-fixed text-tertiary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">verified</span>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-on-surface group-hover:text-primary transition-colors">Verifikasi Pembayaran</p>
                        <p class="text-[11px] text-on-surface-variant">{{ $menungguVerifikasi }} pembayaran menunggu</p>
                    </div>
                </div>
                <span class="material-symbols-outlined text-outline text-[18px]">chevron_right</span>
            </a>

            <a href="{{ route('admin.kuota.index') }}" class="p-3.5 rounded-2xl bg-surface-container-low border border-outline-variant/30 flex items-center justify-between hover:bg-surface-container transition-colors group">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-primary-fixed text-on-primary-fixed flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">event_available</span>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-on-surface group-hover:text-primary transition-colors">Kalender Kuota</p>
                        <p class="text-[11px] text-on-surface-variant">Atur batas kuota &amp; hari tutup</p>
                    </div>
                </div>
                <span class="material-symbols-outlined text-outline text-[18px]">chevron_right</span>
            </a>

            <a href="{{ route('admin.master.index') }}" class="p-3.5 rounded-2xl bg-surface-container-low border border-outline-variant/30 flex items-center justify-between hover:bg-surface-container transition-colors group">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-surface-container-high text-primary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">database</span>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-on-surface group-hover:text-primary transition-colors">Master Data &amp; Fasilitas</p>
                        <p class="text-[11px] text-on-surface-variant">
                            @if ($totalKerusakan > 0)
                                <span class="text-amber-800 font-semibold">{{ $totalKerusakan }} unit rusak dilaporkan</span>
                            @else
                                Tiket, fasilitas, galeri, pengumuman
                            @endif
                        </p>
                    </div>
                </div>
                <span class="material-symbols-outlined text-outline text-[18px]">chevron_right</span>
            </a>

            <a href="{{ route('admin.laporan.index') }}" class="p-3.5 rounded-2xl bg-surface-container-low border border-outline-variant/30 flex items-center justify-between hover:bg-surface-container transition-colors group">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-secondary-container text-on-secondary-container flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">bar_chart</span>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-on-surface group-hover:text-primary transition-colors">Laporan &amp; Ekspor CSV</p>
                        <p class="text-[11px] text-on-surface-variant">Rekap kunjungan &amp; pendapatan</p>
                    </div>
                </div>
                <span class="material-symbols-outlined text-outline text-[18px]">chevron_right</span>
            </a>
        </div>
    </section>
</x-admin-layout>
