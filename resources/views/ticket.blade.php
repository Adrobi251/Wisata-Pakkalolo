<x-public-layout>
    @php
        $latestPayment = $booking->payments->sortByDesc('id')->first();
        $badgeClass = match ($booking->status) {
            'paid' => 'bg-primary-fixed text-on-primary-fixed',
            'checked_in' => 'bg-secondary-container text-on-secondary-container',
            'cancelled', 'expired' => 'bg-red-100 text-red-800',
            default => 'bg-tertiary-fixed text-on-tertiary-fixed',
        };
        $statusLabel = match ($booking->status) {
            'paid' => 'LUNAS / SIAP KUNJUNGAN',
            'checked_in' => 'SUDAH CHECK-IN',
            'cancelled' => 'DIBATALKAN',
            'expired' => 'KEDALUWARSA',
            default => 'MENUNGGU PEMBAYARAN',
        };
    @endphp

    <div class="max-w-2xl mx-auto space-y-6">
        {{-- E-Ticket Header Card --}}
        <section class="card space-y-5" data-eticket
                 data-code="{{ $booking->code }}"
                 data-date="{{ $booking->visit_date->toDateString() }}"
                 data-status="{{ $booking->status }}"
                 data-total="{{ $booking->total_amount }}"
                 data-url="{{ route('ticket.show', $booking) }}">

            <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-outline-variant/30">
                <div class="flex items-center gap-2.5">
                    <div class="w-10 h-10 rounded-xl bg-primary-fixed flex items-center justify-center text-on-primary-fixed shadow-xs">
                        <span class="material-symbols-outlined text-[22px]">confirmation_number</span>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-on-surface">E-Tiket Kunjungan</h1>
                        <p class="text-xs text-on-surface-variant">Objek Wisata Alam Pakkalolo</p>
                    </div>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-bold tracking-wide uppercase {{ $badgeClass }}">
                    {{ strtoupper($booking->status) }}
                </span>
            </div>

            {{-- QR Code Display --}}
            <div class="flex flex-col items-center justify-center py-4 bg-surface-container-low rounded-2xl border border-outline-variant/30">
                <div class="p-3 bg-white rounded-2xl shadow-sm border border-outline-variant/40 mb-3">
                    <canvas data-qr="{{ $qr }}" class="shrink-0" role="img" aria-label="QR kode booking {{ $booking->code }}"></canvas>
                </div>
                <div class="text-center">
                    <span class="text-xs text-on-surface-variant font-medium">KODE BOOKING</span>
                    <p class="font-mono text-xl sm:text-2xl font-bold tracking-wider text-primary">{{ $booking->code }}</p>
                    <p class="text-xs text-on-surface-variant mt-1">Tunjukkan kode QR ini ke petugas di gerbang masuk</p>
                </div>
            </div>

            {{-- Visitor & Visit Details --}}
            <div class="space-y-3 pt-2 text-sm">
                <div class="flex items-start justify-between gap-3 py-1.5 border-b border-outline-variant/20">
                    <span class="text-on-surface-variant flex items-center gap-1.5 text-xs font-medium">
                        <span class="material-symbols-outlined text-[16px] text-primary">person</span>
                        Nama Pemesan
                    </span>
                    <span class="font-bold text-on-surface">{{ $booking->customer_name }}</span>
                </div>

                <div class="flex items-start justify-between gap-3 py-1.5 border-b border-outline-variant/20">
                    <span class="text-on-surface-variant flex items-center gap-1.5 text-xs font-medium">
                        <span class="material-symbols-outlined text-[16px] text-primary">call</span>
                        No. WhatsApp
                    </span>
                    <span class="font-semibold text-on-surface tabular-nums">{{ $booking->customer_phone }}</span>
                </div>

                <div class="flex items-start justify-between gap-3 py-1.5 border-b border-outline-variant/20">
                    <span class="text-on-surface-variant flex items-center gap-1.5 text-xs font-medium">
                        <span class="material-symbols-outlined text-[16px] text-primary">calendar_today</span>
                        Tanggal Kunjungan
                    </span>
                    <span class="font-bold text-primary text-right">{{ $booking->visit_date->isoFormat('dddd, D MMMM Y') }}</span>
                </div>
            </div>

            {{-- Items Breakdown --}}
            <div class="space-y-2 pt-2">
                <h3 class="text-xs font-bold uppercase tracking-wider text-on-surface-variant">Rincian Tiket &amp; Fasilitas</h3>
                <div class="space-y-2 bg-surface-container-low/60 rounded-xl p-3.5 text-xs">
                    @foreach ($booking->items as $item)
                        <div class="flex justify-between items-start gap-3">
                            <span class="text-on-surface font-medium">
                                {{ $item->ticketType?->name ?? $item->facility?->name }} ({{ $item->quantity }}x)
                            </span>
                            <span class="font-semibold text-on-surface tabular-nums text-right shrink-0">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </span>
                        </div>
                    @endforeach

                    <div class="pt-2.5 mt-2 border-t border-outline-variant/30 flex justify-between items-baseline">
                        <span class="font-bold text-sm text-on-surface">Total Pembayaran</span>
                        <span class="font-extrabold text-base sm:text-lg text-primary tabular-nums">
                            Rp {{ number_format($booking->total_amount, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>
        </section>

        {{-- Payment Instructions Section (Pending) --}}
        @if ($booking->status === 'pending')
            <section class="card space-y-4">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-[22px]">account_balance</span>
                    <h2 class="text-base font-bold text-on-surface">Instruksi Pembayaran</h2>
                </div>

                <div class="p-4 rounded-2xl bg-primary-container text-on-primary space-y-3 shadow-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-on-primary-container uppercase font-semibold">Tujuan Transfer</span>
                        <span class="text-xs font-bold px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed">Transfer Bank</span>
                    </div>

                    <div class="bg-black/15 p-3 rounded-xl flex items-center justify-between">
                        <div>
                            <span class="text-xs text-on-primary-container font-medium block">Nomor Rekening / Bank</span>
                            <p class="font-bold text-sm sm:text-base text-white tracking-wide">{{ $bankAccount }}</p>
                        </div>
                    </div>

                    <div class="text-xs text-on-primary-container flex items-start gap-2 bg-black/10 p-2.5 rounded-lg">
                        <span class="material-symbols-outlined text-[18px] text-tertiary-fixed shrink-0">info</span>
                        <span>Transfer tepat sebesar <strong class="text-white">Rp {{ number_format($booking->total_amount, 0, ',', '.') }}</strong> agar verifikasi pembayaran dapat diproses dengan cepat.</span>
                    </div>
                </div>

                {{-- Payment Verification Alert --}}
                @if ($latestPayment && $latestPayment->status === 'pending')
                    <div class="p-4 rounded-xl bg-tertiary-fixed/40 border border-tertiary/20 flex items-center gap-3">
                        <span class="material-symbols-outlined text-tertiary text-[24px]">hourglass_top</span>
                        <div>
                            <p class="text-xs font-bold text-tertiary">Bukti Transfer Berhasil Diunggah</p>
                            <p class="text-xs text-on-surface-variant">Menunggu verifikasi admin pengelola. Tiket akan aktif setelah pembayaran diverifikasi.</p>
                        </div>
                    </div>
                @elseif ($latestPayment && $latestPayment->status === 'rejected')
                    <div class="p-4 rounded-xl bg-red-50 border border-red-200 flex items-center gap-3">
                        <span class="material-symbols-outlined text-red-600 text-[24px]">cancel</span>
                        <div>
                            <p class="text-xs font-bold text-red-800">Bukti Transfer Ditolak</p>
                            <p class="text-xs text-red-700">{{ $latestPayment->note ? 'Catatan: '.$latestPayment->note : 'Silakan periksa dan unggah ulang bukti transfer yang jelas.' }}</p>
                        </div>
                    </div>
                @endif

                {{-- Upload Proof Form --}}
                <div class="space-y-3 pt-2">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-on-surface-variant">Unggah Bukti Transfer</h3>
                    <form action="{{ route('ticket.pembayaran', $booking) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                            <input type="file" name="bukti" accept="image/jpeg,image/png,image/webp" required
                                   class="field file:mr-3 file:rounded-lg file:border-0 file:bg-primary-fixed file:px-3 file:py-2 file:text-xs file:font-bold file:text-on-primary-fixed hover:file:bg-primary-fixed-dim">
                            <button type="submit" class="btn-primary !px-5 !py-2.5 text-xs whitespace-nowrap">
                                <span class="material-symbols-outlined text-[16px]">upload</span>
                                Kirim Bukti
                            </button>
                        </div>
                        @error('bukti') <p class="text-xs text-red-600 font-semibold">{{ $message }}</p> @enderror
                    </form>
                </div>

                {{-- Cancel Booking --}}
                <div class="pt-3 border-t border-outline-variant/20 flex justify-end">
                    <form action="{{ route('ticket.batal', $booking) }}" method="POST"
                          onsubmit="return confirm('Apakah Anda yakin ingin membatalkan booking ini?')">
                        @csrf
                        <button type="submit" class="btn-danger-ghost !text-xs !py-1.5">
                            <span class="material-symbols-outlined text-[16px]">close</span>
                            Batalkan Booking
                        </button>
                    </form>
                </div>
            </section>
        @elseif ($booking->status === 'paid')
            <section class="card bg-primary-fixed/20 border-primary/20 p-4 flex items-center gap-3">
                <span class="material-symbols-outlined text-primary text-[28px]">verified</span>
                <div>
                    <h3 class="text-sm font-bold text-primary">Pembayaran Terverifikasi</h3>
                    <p class="text-xs text-on-surface-variant">E-tiket Anda aktif untuk tanggal kunjungan {{ $booking->visit_date->isoFormat('D MMMM Y') }}. Silakan tunjukkan QR di pos gerbang.</p>
                </div>
            </section>
        @elseif ($booking->status === 'checked_in')
            <section class="card bg-secondary-container/30 border-secondary/20 p-4 flex items-center gap-3">
                <span class="material-symbols-outlined text-secondary text-[28px]">how_to_reg</span>
                <div>
                    <h3 class="text-sm font-bold text-secondary">Check-In Berhasil</h3>
                    <p class="text-xs text-on-surface-variant">Pengunjung sudah check-in pada {{ $booking->checked_in_at?->isoFormat('D MMMM Y, H:i') }}. Selamat menikmati liburan di Pakkalolo!</p>
                </div>
            </section>
        @endif

        @auth
            <section class="card flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 p-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-primary-fixed text-on-primary-fixed flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">notifications_active</span>
                    </div>
                    <div>
                        <p class="text-xs font-bold text-on-surface">Notifikasi &amp; Pengingat</p>
                        <p class="text-[11px] text-on-surface-variant">Dapatkan info status tiket dan pengingat jadwal kunjungan.</p>
                    </div>
                </div>
                <button type="button" data-push data-vapid="{{ config('webpush.vapid.public_key') }}"
                        class="btn-secondary !text-xs !py-2 !px-3.5 whitespace-nowrap">
                    <span class="material-symbols-outlined text-[16px]">notifications</span>
                    <span>Aktifkan Pengingat</span>
                </button>
            </section>
        @endauth
    </div>
</x-public-layout>
