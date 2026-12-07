<x-public-layout title="E-Tiket {{ $booking->code }}">
    @php
        $latestPayment = $booking->payments->sortByDesc('id')->first();
        $isOwner = auth()->check() && auth()->id() === $booking->user_id;
        $badgeClass = match ($booking->status) {
            'paid' => 'bg-primary-fixed text-on-primary-fixed',
            'checked_in' => 'bg-secondary-container text-on-secondary-container',
            'cancelled', 'expired', 'no_show' => 'bg-red-100 text-red-800',
            default => 'bg-sand text-primary',
        };
        $statusReadable = match ($booking->status) {
            'paid' => 'Lunas · Siap Kunjungan',
            'checked_in' => 'Sudah Check-In di Gerbang',
            'cancelled' => 'Pesanan Dibatalkan',
            'expired' => 'Batas Waktu Pembayaran Habis',
            'no_show' => 'Tidak Hadir pada Hari Kunjungan',
            default => $latestPayment && $latestPayment->status === 'pending'
                ? 'Menunggu Verifikasi Pembayaran'
                : 'Menunggu Pembayaran Transfer',
        };
    @endphp

    <div class="mx-auto max-w-2xl space-y-6">
        {{-- Top Action Bar --}}
        <div class="flex flex-wrap items-center justify-between gap-3 print:hidden">
            <a href="{{ auth()->check() && auth()->user()->role === 'customer' ? route('akun.index') : route('tiket-saya') }}"
               class="inline-flex items-center gap-1.5 text-xs font-bold text-primary hover:underline">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                <span>{{ auth()->check() && auth()->user()->role === 'customer' ? 'Riwayat Booking Saya' : 'Daftar Tiket Saya' }}</span>
            </a>

            <button type="button" onclick="window.print()"
                    class="inline-flex items-center gap-1.5 rounded-full border border-outline-variant/60 bg-surface-container-lowest px-3.5 py-1.5 text-xs font-semibold text-on-surface transition-colors hover:bg-surface-container-low">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">print</span>
                <span>Cetak / Simpan PDF</span>
            </button>
        </div>

        @if (session('status'))
            <div class="rounded-2xl border border-primary/25 bg-primary-fixed/40 p-4 flex items-center gap-3 text-xs font-bold text-on-primary-fixed" role="status">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">check_circle</span>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        {{-- Boarding-Pass E-Ticket Card --}}
        <article class="overflow-hidden rounded-3xl border border-outline-variant/50 bg-surface-container-lowest shadow-[0_12px_32px_-12px_rgba(15,82,56,0.14)]"
                 data-eticket
                 data-code="{{ $booking->code }}"
                 data-date="{{ $booking->visit_date->toDateString() }}"
                 data-status="{{ $booking->status }}"
                 data-total="{{ $booking->total_amount }}"
                 data-url="{{ route('ticket.show', $booking) }}">

            {{-- Pass Header Band --}}
            <div class="bg-primary px-6 py-5 text-on-primary sm:px-8">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-primary-container text-primary-fixed">
                            <span class="material-symbols-outlined text-[22px]" aria-hidden="true">forest</span>
                        </span>
                        <div>
                            <h1 class="font-display text-lg font-semibold leading-tight text-white sm:text-xl">E-Tiket Kunjungan Resmi</h1>
                            <p class="text-xs text-on-primary-container">Objek Wisata Alam Pakkalolo &middot; Kab. Luwu</p>
                        </div>
                    </div>

                    <span class="rounded-full px-3.5 py-1 text-xs font-bold tracking-wider uppercase {{ $badgeClass }}">
                        {{ strtoupper($booking->status) }}
                    </span>
                </div>
            </div>

            {{-- QR Stub Area --}}
            <div class="flex flex-col items-center bg-surface-container-low/60 px-6 py-7 text-center sm:px-8">
                <div class="rounded-2xl border border-outline-variant/50 bg-white p-3.5 shadow-sm">
                    <canvas data-qr="{{ $qr }}" class="block shrink-0" role="img" aria-label="QR kode booking {{ $booking->code }}"></canvas>
                </div>

                <p class="mt-4 text-[11px] font-bold uppercase tracking-widest text-on-surface-variant">Kode Booking</p>
                <p class="mt-0.5 font-mono text-2xl font-bold tracking-wider text-primary sm:text-3xl">{{ $booking->code }}</p>
                <p class="mt-1.5 inline-flex items-center gap-1.5 text-xs font-semibold text-on-surface-variant">
                    <span>{{ $statusReadable }}</span>
                </p>
            </div>

            {{-- Perforated Ticket Divider --}}
            <div class="relative flex items-center justify-between bg-surface-container-lowest py-1" aria-hidden="true">
                <span class="-ml-3 h-6 w-6 rounded-full border border-outline-variant/50 bg-surface"></span>
                <span class="mx-2 flex-1 border-t-2 border-dashed border-outline-variant/50"></span>
                <span class="-mr-3 h-6 w-6 rounded-full border border-outline-variant/50 bg-surface"></span>
            </div>

            {{-- Manifest & Breakdown --}}
            <div class="space-y-6 px-6 py-6 sm:px-8">
                <dl class="grid grid-cols-1 gap-4 text-sm sm:grid-cols-3">
                    <div class="rounded-xl bg-surface-container-low p-3.5">
                        <dt class="text-[11px] font-semibold text-on-surface-variant">Tanggal Kunjungan</dt>
                        <dd class="mt-1 font-bold text-primary">{{ $booking->visit_date->isoFormat('dddd, D MMM Y') }}</dd>
                    </div>
                    <div class="rounded-xl bg-surface-container-low p-3.5">
                        <dt class="text-[11px] font-semibold text-on-surface-variant">Nama Pemesan</dt>
                        <dd class="mt-1 truncate font-bold text-on-surface">{{ $booking->customer_name }}</dd>
                    </div>
                    <div class="rounded-xl bg-surface-container-low p-3.5">
                        <dt class="text-[11px] font-semibold text-on-surface-variant">Kontak WhatsApp</dt>
                        <dd class="mt-1 font-semibold tabular-nums text-on-surface">{{ $booking->customer_phone }}</dd>
                    </div>
                </dl>

                <div class="space-y-2.5">
                    <h2 class="text-xs font-bold uppercase tracking-wider text-on-surface-variant">Rincian Tiket &amp; Fasilitas</h2>
                    <div class="divide-y divide-outline-variant/30 rounded-2xl border border-outline-variant/40 bg-surface-container-lowest px-4">
                        @foreach ($booking->items as $item)
                            <div class="flex items-center justify-between gap-4 py-3 text-sm">
                                <div>
                                    <span class="font-semibold text-on-surface">
                                        {{ $item->ticketType?->name ?? $item->facility?->name }}
                                    </span>
                                    <span class="ml-1 text-xs text-on-surface-variant">&times; {{ $item->quantity }}</span>
                                </div>
                                <span class="shrink-0 font-semibold tabular-nums text-on-surface">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach

                        <div class="flex items-baseline justify-between gap-4 py-3.5">
                            <span class="text-sm font-bold text-on-surface">Total Pembayaran</span>
                            <span class="font-display text-2xl font-semibold tabular-nums text-primary">
                                Rp {{ number_format($booking->total_amount, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>

                <p class="flex items-center gap-2 text-xs text-on-surface-variant">
                    <span class="material-symbols-outlined text-[16px] text-primary" aria-hidden="true">offline_pin</span>
                    <span>Tiket ini otomatis tersimpan di peramban Anda dan tetap dapat dibuka melalui menu <strong>Tiket Saya</strong> saat tanpa sinyal.</span>
                </p>
            </div>
        </article>

        {{-- Status-Specific Actions --}}
        @if ($booking->status === 'pending')
            <section class="card space-y-5 print:hidden" x-data="{ copiedBank: false, copiedNominal: false }">
                <div class="flex items-center justify-between gap-2 border-b border-outline-variant/30 pb-3.5">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[22px] text-primary" aria-hidden="true">account_balance</span>
                        <h2 class="text-base font-bold text-on-surface">Instruksi Pembayaran Transfer</h2>
                    </div>
                    <span class="rounded-full bg-sand px-3 py-0.5 text-xs font-bold text-primary">Transfer Resmi</span>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <div class="rounded-2xl border border-outline-variant/40 bg-surface-container-low p-4 flex flex-col justify-between gap-3">
                        <div>
                            <span class="text-[11px] font-semibold text-on-surface-variant">Rekening Tujuan</span>
                            <p class="mt-1 text-sm font-bold text-on-surface leading-snug">{{ $bankAccount }}</p>
                        </div>
                        <button type="button"
                                @click="navigator.clipboard?.writeText(@js($bankAccount)); copiedBank = true; setTimeout(() => copiedBank = false, 2000)"
                                class="self-start inline-flex items-center gap-1 rounded-full bg-surface-container-lowest border border-outline-variant/50 px-3 py-1 text-xs font-bold text-primary hover:bg-primary-fixed/40 transition-colors">
                            <span class="material-symbols-outlined text-[15px]" aria-hidden="true" x-text="copiedBank ? 'check' : 'content_copy'">content_copy</span>
                            <span x-text="copiedBank ? 'Tersalin' : 'Salin Rekening'">Salin Rekening</span>
                        </button>
                    </div>

                    <div class="rounded-2xl border border-outline-variant/40 bg-surface-container-low p-4 flex flex-col justify-between gap-3">
                        <div>
                            <span class="text-[11px] font-semibold text-on-surface-variant">Nominal Transfer Tepat</span>
                            <p class="mt-1 font-display text-2xl font-semibold tabular-nums text-primary">
                                Rp {{ number_format($booking->total_amount, 0, ',', '.') }}
                            </p>
                        </div>
                        <button type="button"
                                @click="navigator.clipboard?.writeText('{{ $booking->total_amount }}'); copiedNominal = true; setTimeout(() => copiedNominal = false, 2000)"
                                class="self-start inline-flex items-center gap-1 rounded-full bg-surface-container-lowest border border-outline-variant/50 px-3 py-1 text-xs font-bold text-primary hover:bg-primary-fixed/40 transition-colors">
                            <span class="material-symbols-outlined text-[15px]" aria-hidden="true" x-text="copiedNominal ? 'check' : 'content_copy'">content_copy</span>
                            <span x-text="copiedNominal ? 'Nominal Tersalin' : 'Salin Nominal'">Salin Nominal</span>
                        </button>
                    </div>
                </div>

                {{-- Payment Verification Alert --}}
                @if ($latestPayment && $latestPayment->status === 'pending')
                    <div class="rounded-2xl border border-primary/25 bg-primary-fixed/35 p-4 flex items-start gap-3">
                        <span class="material-symbols-outlined text-[22px] text-primary mt-0.5" aria-hidden="true">hourglass_top</span>
                        <div>
                            <p class="text-sm font-bold text-on-surface">Bukti Transfer Sedang Diverifikasi</p>
                            <p class="mt-0.5 text-xs leading-relaxed text-on-surface-variant">Pengelola sedang memeriksa bukti pembayaran Anda. Status e-tiket akan otomatis berubah menjadi <strong>PAID</strong> setelah disetujui.</p>
                        </div>
                    </div>
                @elseif ($latestPayment && $latestPayment->status === 'rejected')
                    <div class="rounded-2xl border border-red-200 bg-red-50 p-4 flex items-start gap-3">
                        <span class="material-symbols-outlined text-[22px] text-red-600 mt-0.5" aria-hidden="true">error</span>
                        <div>
                            <p class="text-sm font-bold text-red-800">Bukti Transfer Perlu Diunggah Ulang</p>
                            <p class="mt-0.5 text-xs leading-relaxed text-red-700">{{ $latestPayment->note ? 'Catatan admin: '.$latestPayment->note : 'Mohon unggah ulang foto struk atau tangkapan layar bukti transfer yang jelas.' }}</p>
                        </div>
                    </div>
                @endif

                @if ($isOwner)
                    <div class="space-y-3 border-t border-outline-variant/30 pt-4">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-on-surface">Unggah Bukti Transfer</h3>
                        <form action="{{ route('ticket.pembayaran', $booking) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                            @csrf
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                                <input type="file" name="bukti" accept="image/jpeg,image/png,image/webp" required
                                       class="field !mt-0 file:mr-3 file:rounded-lg file:border-0 file:bg-primary-fixed file:px-3.5 file:py-1.5 file:text-xs file:font-bold file:text-on-primary-fixed hover:file:bg-primary-fixed-dim">
                                <button type="submit" class="btn-primary !px-6 !py-2.5 text-xs whitespace-nowrap">
                                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">upload</span>
                                    Kirim Bukti
                                </button>
                            </div>
                            <p class="text-[11px] text-on-surface-variant">Format JPG, PNG, atau WebP (maks. 2 MB).</p>
                            @error('bukti') <p class="text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
                        </form>
                    </div>

                    <div class="flex justify-end border-t border-outline-variant/25 pt-4">
                        <form action="{{ route('ticket.batal', $booking) }}" method="POST"
                              onsubmit="return confirm('Apakah Anda yakin ingin membatalkan booking ini?')">
                            @csrf
                            <button type="submit" class="btn-danger-ghost !py-2 !px-4 !text-xs">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">close</span>
                                Batalkan Booking
                            </button>
                        </form>
                    </div>
                @else
                    <div class="rounded-xl border border-outline-variant/40 bg-surface-container-low p-4 text-xs leading-relaxed text-on-surface-variant">
                        Hanya pemilik booking yang dapat mengunggah bukti transfer atau membatalkan booking.
                        @guest
                            <a href="{{ route('login') }}" class="mt-2 inline-flex font-bold text-primary hover:underline">Masuk ke akun Anda &rarr;</a>
                        @endguest
                    </div>
                @endif
            </section>
        @elseif ($booking->status === 'paid')
            <section class="card border-primary/25 bg-primary-fixed/30 p-5 flex items-start gap-3.5">
                <span class="material-symbols-outlined text-[26px] text-primary mt-0.5" aria-hidden="true">verified</span>
                <div>
                    <h2 class="text-sm font-bold text-primary">Pembayaran Terverifikasi &middot; Tiket Aktif</h2>
                    <p class="mt-0.5 text-xs leading-relaxed text-on-surface-variant">
                        E-tiket Anda berlaku untuk kunjungan pada <strong>{{ $booking->visit_date->isoFormat('dddd, D MMMM Y') }}</strong>. Tunjukkan kode QR di atas kepada petugas pos gerbang masuk.
                    </p>
                    @if ($booking->rescheduled_at)
                        <p class="mt-1.5 text-xs font-medium text-on-surface-variant">
                            Jadwal telah diubah pada {{ $booking->rescheduled_at->isoFormat('D MMMM Y, HH:mm') }}.
                        </p>
                    @endif
                </div>
            </section>

            @if ($isOwner)
                <section class="card space-y-4 print:hidden">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[22px] text-primary" aria-hidden="true">event_repeat</span>
                        <h2 class="text-base font-bold text-on-surface">Ubah Jadwal Kunjungan</h2>
                    </div>

                    @if ($booking->rescheduled_at)
                        <div class="rounded-xl border border-outline-variant/40 bg-surface-container-low p-4 text-xs leading-relaxed text-on-surface-variant">
                            Jadwal sudah pernah diubah satu kali. Perubahan berikutnya tidak dapat dilakukan.
                        </div>
                    @elseif (! $booking->visit_date->isFuture())
                        <div class="rounded-xl border border-outline-variant/40 bg-surface-container-low p-4 text-xs leading-relaxed text-on-surface-variant">
                            Batas waktu perubahan jadwal sudah lewat karena tanggal kunjungan telah tiba.
                        </div>
                    @else
                        <p class="text-xs leading-relaxed text-on-surface-variant">
                            Anda dapat memindahkan tanggal kunjungan maksimal satu kali sebelum hari H selama kuota tanggal baru masih mencukupi.
                        </p>
                        <form action="{{ route('ticket.reschedule', $booking) }}" method="POST" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                            @csrf
                            <div class="flex-1">
                                <label for="visit_date" class="block text-xs font-bold text-on-surface mb-1">Tanggal Kunjungan Baru</label>
                                <input type="date" name="visit_date" id="visit_date" required
                                       min="{{ now()->toDateString() }}" max="{{ $maxRescheduleDate }}"
                                       value="{{ old('visit_date') }}" class="field !mt-0">
                                @error('visit_date') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
                            </div>
                            <button type="submit" class="btn-secondary !py-2.5 !px-5 !text-xs shrink-0">
                                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">event_repeat</span>
                                Ajukan Perubahan Jadwal
                            </button>
                        </form>
                    @endif
                </section>
            @endif
        @elseif ($booking->status === 'checked_in')
            <section class="card border-secondary/25 bg-secondary-container/35 p-5 flex items-start gap-3.5">
                <span class="material-symbols-outlined text-[26px] text-secondary mt-0.5" aria-hidden="true">how_to_reg</span>
                <div>
                    <h2 class="text-sm font-bold text-secondary">Check-In Berhasil</h2>
                    <p class="mt-0.5 text-xs leading-relaxed text-on-surface-variant">
                        Tercatat masuk kawasan pada {{ $booking->checked_in_at?->isoFormat('D MMMM Y, HH:mm') }} WITA. Selamat menikmati suasana alam Pakkalolo!
                    </p>
                </div>
            </section>
        @elseif ($booking->status === 'no_show')
            <section class="card border-red-200 bg-red-50 p-5 flex items-start gap-3.5">
                <span class="material-symbols-outlined text-[26px] text-red-700 mt-0.5" aria-hidden="true">event_busy</span>
                <div>
                    <h2 class="text-sm font-bold text-red-800">Tidak Hadir (No-Show)</h2>
                    <p class="mt-0.5 text-xs leading-relaxed text-red-700">
                        Tiket tidak digunakan pada tanggal kunjungan {{ $booking->visit_date->isoFormat('D MMMM Y') }} dan masa berlakunya telah berakhir.
                    </p>
                </div>
            </section>
        @endif

        @auth
            <section class="card flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between print:hidden">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary-fixed text-on-primary-fixed">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">notifications_active</span>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-on-surface">Notifikasi &amp; Pengingat Kunjungan</p>
                        <p class="text-xs text-on-surface-variant">Terima pengingat H-1 sebelum keberangkatan di peramban ini.</p>
                    </div>
                </div>
                <button type="button" data-push data-vapid="{{ config('webpush.vapid.public_key') }}"
                        class="btn-secondary !py-2 !px-4 !text-xs whitespace-nowrap self-start sm:self-auto">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">notifications</span>
                    <span>Aktifkan Pengingat</span>
                </button>
            </section>
        @endauth
    </div>
</x-public-layout>
