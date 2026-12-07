<x-admin-layout>
    <x-slot name="header">Verifikasi Pembayaran</x-slot>

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed text-[11px] font-bold uppercase tracking-wider">
                    Layanan Transaksi
                </span>
                <span class="text-xs text-on-surface-variant">&bull; Konfirmasi &amp; Validasi Tiket</span>
            </div>
            <h1 class="text-2xl font-extrabold text-on-surface tracking-tight">Verifikasi Pembayaran</h1>
            <p class="text-xs text-on-surface-variant mt-0.5">Daftar transaksi dan bukti transfer yang memerlukan peninjauan admin.</p>
        </div>
    </div>

    @if (session('status'))
        <div class="mb-6 p-4 rounded-2xl bg-primary-fixed/50 border border-primary/20 text-xs font-bold text-on-primary-fixed flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">check_circle</span>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <div class="card !p-0 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[48rem] text-xs">
                <thead>
                    <tr class="text-left text-on-surface-variant bg-surface-container-low/70 border-b border-outline-variant/30 font-bold uppercase tracking-wider">
                        <th class="py-3 px-4">Kode Booking</th>
                        <th class="py-3 px-4">Nama Pemesan</th>
                        <th class="py-3 px-4">Kunjungan</th>
                        <th class="py-3 px-4 text-right">Total Tagihan</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4 text-center">Aksi Verifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20">
                    @forelse ($bookings as $booking)
                        @php
                            $payment = $booking->payments->sortByDesc('id')->first();
                            $proofUrl = $payment?->proofUrl();
                        @endphp
                        <tr class="hover:bg-surface-container-low/40 transition-colors">
                            <td class="py-3 px-4 font-mono font-bold text-primary">
                                <a href="{{ route('ticket.show', $booking) }}" target="_blank" class="hover:underline flex items-center gap-1">
                                    <span>{{ $booking->code }}</span>
                                    <span class="material-symbols-outlined text-[14px]">open_in_new</span>
                                </a>
                            </td>
                            <td class="py-3 px-4">
                                <div class="font-bold text-on-surface">{{ $booking->customer_name }}</div>
                                <div class="text-[11px] text-on-surface-variant">{{ $booking->customer_phone }}</div>
                            </td>
                            <td class="py-3 px-4 text-on-surface font-medium whitespace-nowrap">
                                {{ $booking->visit_date->isoFormat('D MMM Y') }}
                            </td>
                            <td class="py-3 px-4 text-right font-extrabold text-on-surface tabular-nums">
                                Rp {{ number_format($booking->total_amount, 0, ',', '.') }}
                            </td>
                            <td class="py-3 px-4 whitespace-nowrap">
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
                            <td class="py-3 px-4">
                                <div class="flex items-center justify-center gap-2">
                                    @if ($payment && $payment->status === 'pending')
                                        @if ($proofUrl)
                                            <a href="{{ $proofUrl }}" target="_blank" rel="noopener"
                                               class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-surface-container text-primary font-bold hover:bg-surface-container-high transition-colors">
                                                <span class="material-symbols-outlined text-[16px]">receipt</span>
                                                <span>Bukti</span>
                                            </a>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-red-50 text-red-700 font-bold"
                                                  title="Berkas bukti transfer tidak tersimpan di penyimpanan">
                                                <span class="material-symbols-outlined text-[16px]">broken_image</span>
                                                <span>Bukti tidak ada</span>
                                            </span>
                                        @endif

                                        <form action="{{ route('admin.bookings.verify', $booking) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center gap-1 px-3 py-1 rounded-lg bg-primary-container text-on-primary font-bold hover:bg-primary transition-colors">
                                                <span class="material-symbols-outlined text-[14px]">check</span>
                                                <span>Verifikasi</span>
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.bookings.reject', $booking) }}" method="POST" class="inline"
                                              onsubmit="return confirm('Tolak bukti transfer pemesanan ini?')">
                                            @csrf
                                            <input type="hidden" name="note" value="">
                                            <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-red-100 text-red-800 font-bold hover:bg-red-200 transition-colors">
                                                <span class="material-symbols-outlined text-[14px]">close</span>
                                                <span>Tolak</span>
                                            </button>
                                        </form>
                                    @elseif (in_array($booking->status, ['paid', 'checked_in'], true))
                                        @if ($booking->status === 'paid')
                                            <span class="inline-flex items-center gap-1 text-primary font-bold text-[11px]">
                                                <span class="material-symbols-outlined text-[16px]">verified</span>
                                                Terverifikasi
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 text-secondary font-bold text-[11px]">
                                                <span class="material-symbols-outlined text-[16px]">how_to_reg</span>
                                                Sudah Masuk
                                            </span>
                                        @endif
                                        @if ($proofUrl)
                                            <a href="{{ $proofUrl }}" target="_blank" rel="noopener"
                                               class="inline-flex items-center gap-1 px-2 py-0.5 rounded-lg bg-surface-container text-primary font-bold hover:bg-surface-container-high transition-colors">
                                                <span class="material-symbols-outlined text-[14px]">receipt</span>
                                                <span>Bukti</span>
                                            </a>
                                        @endif
                                    @else
                                        <span class="text-outline">&mdash;</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-on-surface-variant font-medium">
                                Belum ada daftar pemesanan pada kategori ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $bookings->links() }}
    </div>
</x-admin-layout>
