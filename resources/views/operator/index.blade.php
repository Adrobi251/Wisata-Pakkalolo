<x-operator-layout>
    @php
        $terpakai = $status['ticket_quota'] - $status['ticket_remaining'];
    @endphp

    <div data-operator data-verify-key="{{ $verifyKey }}" data-scan-url="{{ route('operator.scan-sync') }}" class="space-y-5">
        {{-- Top Bar & Status Koneksi --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-extrabold text-on-surface">Pemindai QR Gerbang Masuk</h1>
                <p class="text-xs text-on-surface-variant">{{ now()->isoFormat('dddd, D MMMM Y') }} &bull; Verifikasi tiket pengunjung</p>
            </div>
            <div id="conn-badge" class="text-xs font-bold px-3 py-1 rounded-full bg-primary-fixed text-on-primary-fixed shadow-xs flex items-center gap-1.5" role="status" aria-live="polite">
                <span class="w-2 h-2 rounded-full bg-primary animate-pulse"></span>
                <span id="conn-text">Memeriksa koneksi…</span>
            </div>
        </div>

        {{-- Metric Counters --}}
        <section class="grid grid-cols-3 gap-3">
            <div class="card !p-3.5 text-center">
                <p class="text-[11px] font-medium text-on-surface-variant uppercase tracking-wider">Sudah masuk</p>
                <p class="text-2xl sm:text-3xl font-extrabold text-primary tabular-nums mt-0.5">{{ $checkedInHariIni }}</p>
                <p class="text-[10px] text-on-surface-variant mt-0.5">wisatawan</p>
            </div>
            <div class="card !p-3.5 text-center">
                <p class="text-[11px] font-medium text-on-surface-variant uppercase tracking-wider">Tiket terpakai</p>
                <p class="text-2xl sm:text-3xl font-extrabold text-on-surface tabular-nums mt-0.5">{{ $terpakai }}</p>
                <p class="text-[10px] text-on-surface-variant mt-0.5">dari {{ $status['ticket_quota'] }} kuota</p>
            </div>
            <div class="card !p-3.5 text-center">
                <p class="text-[11px] font-medium text-on-surface-variant uppercase tracking-wider">Tiket tersisa</p>
                <p class="text-2xl sm:text-3xl font-extrabold text-secondary tabular-nums mt-0.5">{{ $status['ticket_remaining'] }}</p>
                <p class="text-[10px] text-on-surface-variant mt-0.5">slot hari ini</p>
            </div>
        </section>

        {{-- Camera QR Scanner Viewfinder --}}
        <section class="card !p-4 sm:!p-6 space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-[22px]">center_focus_strong</span>
                    <h2 class="text-sm font-bold text-on-surface">Kamera Pemindai QR</h2>
                </div>
                <span class="text-xs font-semibold px-2.5 py-0.5 rounded-full bg-surface-container-low text-on-surface-variant">
                    Offline Ready
                </span>
            </div>

            {{-- Peringatan konteks tidak aman (HTTP) --}}
            <div id="insecure-context-notice" class="hidden rounded-2xl border border-amber-300 bg-amber-50 p-3.5 text-xs leading-relaxed text-amber-950" role="alert">
                <p class="font-bold">Kamera langsung diblokir browser pada alamat HTTP ini.</p>
                <p class="mt-1">
                    Browser menonaktifkan izin kamera untuk situs <code>http://*.test</code>. Buka halaman ini lewat
                    <strong>https://</strong> (aktifkan SSL di Laragon) atau <strong>http://localhost:8000</strong>,
                    atau gunakan tombol <strong>Pindai dari Foto QR</strong> dan input kode manual di bawah.
                </p>
            </div>

            {{-- Scanner Viewfinder Box --}}
            <div class="relative w-full max-w-md mx-auto aspect-square bg-slate-950 rounded-3xl overflow-hidden flex items-center justify-center shadow-inner">
                {{-- Corner reticles --}}
                <div class="absolute inset-8 sm:inset-12 pointer-events-none z-10 flex flex-col justify-between">
                    <div class="flex justify-between">
                        <span class="w-8 h-8 border-t-4 border-l-4 border-secondary-container rounded-tl-xl"></span>
                        <span class="w-8 h-8 border-t-4 border-r-4 border-secondary-container rounded-tr-xl"></span>
                    </div>
                    <div class="flex justify-between">
                        <span class="w-8 h-8 border-b-4 border-l-4 border-secondary-container rounded-bl-xl"></span>
                        <span class="w-8 h-8 border-b-4 border-r-4 border-secondary-container rounded-br-xl"></span>
                    </div>
                </div>

                {{-- Video Stream --}}
                <video id="scan-video" playsinline muted class="absolute inset-0 w-full h-full object-cover"></video>

                {{-- Placeholder / Idle icon when video is not active --}}
                <div class="flex flex-col items-center gap-2 text-white/50 pointer-events-none z-0">
                    <span class="material-symbols-outlined text-[48px]">qr_code_scanner</span>
                    <span class="text-xs">Klik "Mulai Kamera" di bawah</span>
                </div>
            </div>

            {{-- Controls --}}
            <div class="flex flex-wrap items-center justify-center gap-3 pt-1">
                <button type="button" id="scan-start" class="btn-primary !py-2.5 !px-5 !text-xs">
                    <span class="material-symbols-outlined text-[18px]">videocam</span>
                    <span>Mulai Kamera</span>
                </button>
                <button type="button" id="scan-stop" disabled
                        class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full border border-outline-variant/40 bg-surface-container-low text-xs font-bold text-on-surface-variant hover:bg-surface-container disabled:opacity-40 disabled:cursor-not-allowed transition-all">
                    <span class="material-symbols-outlined text-[18px]">videocam_off</span>
                    <span>Hentikan Kamera</span>
                </button>
                <label for="scan-file" class="inline-flex cursor-pointer items-center gap-1.5 rounded-full border border-primary/30 bg-surface-container-lowest px-4 py-2.5 text-xs font-bold text-primary transition-colors hover:bg-primary-fixed/40">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">photo_camera</span>
                    <span>Pindai dari Foto QR</span>
                </label>
                <input type="file" id="scan-file" accept="image/*" capture="environment" class="sr-only">
            </div>

            <p class="text-center text-[11px] text-on-surface-variant">
                Verifikasi tanda tangan QR dilakukan secara instan di peramban &mdash; tetap berfungsi tanpa jaringan internet.
            </p>
            <p id="scan-error" role="alert" class="text-center text-xs text-red-600 font-semibold hidden"></p>
        </section>

        {{-- Manual Code Input --}}
        <section class="card space-y-3">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[20px]">keyboard</span>
                <h2 class="text-sm font-bold text-on-surface">Input Kode Tiket Manual</h2>
            </div>

            <form id="manual-form" class="flex flex-col sm:flex-row gap-2">
                <input id="manual-payload" placeholder="Contoh: PKL-20261125-ABCDE atau tempel teks QR" autocomplete="off"
                       class="field !mt-0 font-mono text-xs uppercase placeholder:normal-case flex-1 py-3 px-3.5">
                <button type="submit" id="manual-submit" class="btn-primary !py-2.5 !px-6 !text-xs whitespace-nowrap">
                    <span class="material-symbols-outlined text-[16px]">search</span>
                    <span>Verifikasi</span>
                </button>
            </form>
        </section>

        {{-- Scan Results List --}}
        <section class="card space-y-3">
            <div class="flex items-center justify-between pb-2 border-b border-outline-variant/20">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-[20px]">fact_check</span>
                    <h2 class="text-sm font-bold text-on-surface">Riwayat Verifikasi Sesi Ini</h2>
                </div>
                <button type="button" id="clear-results" class="text-xs font-semibold text-primary hover:underline">
                    Bersihkan Riwayat
                </button>
            </div>

            <ul id="scan-results" class="space-y-2 text-xs" aria-live="polite"></ul>
            <p id="results-empty" class="text-xs text-on-surface-variant py-2 text-center">Belum ada pemindaian tiket pada sesi ini.</p>
        </section>

        {{-- Status Fasilitas Maintenance --}}
        <section class="card space-y-4">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-primary text-[20px]">construction</span>
                    <h2 class="text-sm font-bold text-on-surface">Unit Fasilitas Dalam Perbaikan</h2>
                </div>
                <span class="text-[11px] text-on-surface-variant font-medium">Update Langsung</span>
            </div>

            <div class="space-y-2.5">
                @forelse ($facilities as $facility)
                    <form method="POST" action="{{ route('operator.fasilitas.update', $facility) }}"
                          class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3 rounded-xl bg-surface-container-low border border-outline-variant/20">
                        @csrf
                        <div>
                            <span class="font-bold text-xs text-on-surface">{{ $facility->name }}</span>
                            <p class="text-[11px] text-on-surface-variant">Sisa {{ $facility->availableUnits() }} dari total {{ $facility->total_units }} unit</p>
                        </div>

                        <div class="flex items-center gap-2 self-end sm:self-center">
                            <label class="text-[11px] font-medium text-on-surface-variant">Rusak:</label>
                            <input type="number" name="units_maintenance" value="{{ $facility->units_maintenance }}" min="0" max="{{ $facility->total_units }}"
                                   class="w-16 rounded-lg border-outline-variant/60 text-center font-bold text-xs py-1.5 px-2" aria-label="Unit {{ $facility->name }} dalam perbaikan">
                            <button type="submit" class="btn-primary !py-1.5 !px-3 !text-xs">Simpan</button>
                        </div>
                    </form>
                @empty
                    <p class="text-xs text-on-surface-variant">Belum ada fasilitas terdaftar.</p>
                @endforelse
            </div>
        </section>
    </div>
</x-operator-layout>
