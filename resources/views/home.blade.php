<x-public-layout>
    @php
        $hero = $galleries->first();
        $totalQuota = $status['ticket_quota'] ?? 200;
        $remaining = $status['ticket_remaining'] ?? 0;
        $used = max(0, $totalQuota - $remaining);
        $percentUsed = $totalQuota > 0 ? round(($used / $totalQuota) * 100) : 0;
    @endphp

    {{-- Hero Section --}}
    <section class="relative w-full rounded-3xl overflow-hidden shadow-lg mb-8 bg-primary">
        <div class="relative w-full min-h-[340px] sm:min-h-[440px] flex flex-col justify-end p-6 sm:p-10">
            @if ($hero)
                <img src="{{ Storage::disk(config('filesystems.uploads'))->url($hero->image_path) }}" alt="Pemandangan Pakkalolo" class="absolute inset-0 h-full w-full object-cover">
            @else
                <div class="absolute inset-0 bg-gradient-to-br from-primary via-primary-container to-secondary"></div>
            @endif

            {{-- Dark gradient scrim for strong text readability --}}
            <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/45 to-black/10"></div>

            <div class="relative z-10 max-w-2xl">
                {{-- Ekowisata Badge --}}
                <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-lowest/90 backdrop-blur-md w-fit mb-3 shadow-sm">
                    <span class="material-symbols-outlined text-[16px] text-primary">eco</span>
                    <span class="text-xs font-bold tracking-wide uppercase text-primary">Ekowisata Sulawesi Selatan</span>
                </div>

                {{-- Overlay Headline --}}
                <h1 class="text-2xl sm:text-4xl font-extrabold text-white tracking-tight leading-tight mb-2 drop-shadow-sm">
                    {{ $settings['destination_name'] ?? 'Objek Wisata Pakkalolo' }}
                </h1>

                {{-- Subtext --}}
                <p class="text-sm sm:text-base text-white/90 mb-5 leading-relaxed drop-shadow max-w-xl">
                    {{ $settings['destination_description'] ?? 'Wisata alam perbukitan dengan panorama danau serta area berkemah di dataran tinggi Luwu.' }}
                </p>

                {{-- CTAs --}}
                <div class="flex flex-wrap items-center gap-3 mb-6">
                    <a href="{{ route('booking.create') }}" class="btn-primary !px-6 !py-3.5 shadow-lg">
                        <span class="material-symbols-outlined text-[20px]">confirmation_number</span>
                        <span>Pesan Tiket Sekarang</span>
                        <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                    </a>
                    <a href="{{ route('galeri') }}" class="inline-flex items-center justify-center gap-2 rounded-full border border-white/40 bg-white/15 px-5 py-3 font-semibold text-white backdrop-blur-md transition-all hover:bg-white/25 active:scale-[0.98] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                        <span class="material-symbols-outlined text-[18px]">photo_library</span>
                        <span>Lihat Galeri</span>
                    </a>
                </div>

                {{-- Feature Badges Strip --}}
                <div class="flex items-center gap-2 overflow-x-auto pb-1 no-scrollbar">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/20 backdrop-blur-md text-white text-xs font-medium whitespace-nowrap shadow-xs">
                        <span class="material-symbols-outlined text-[16px]">landscape</span>
                        1.200 MDPL
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/20 backdrop-blur-md text-white text-xs font-medium whitespace-nowrap shadow-xs">
                        <span class="material-symbols-outlined text-[16px]">camping</span>
                        Area Camping
                    </span>
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/20 backdrop-blur-md text-white text-xs font-medium whitespace-nowrap shadow-xs">
                        <span class="material-symbols-outlined text-[16px]">wb_twilight</span>
                        Sunset &amp; Sunrise Point
                    </span>
                </div>
            </div>
        </div>
    </section>

    {{-- Today's Status Card --}}
    <section class="card mb-8">
        <div class="flex items-start justify-between gap-3 mb-4">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[24px]">calendar_today</span>
                <div>
                    <h2 class="text-lg sm:text-xl font-bold text-on-surface">Status Kunjungan Hari Ini</h2>
                    <p class="text-xs text-on-surface-variant">{{ now()->isoFormat('dddd, D MMMM Y') }}</p>
                </div>
            </div>
            <div class="inline-flex shrink-0 items-center gap-1.5 px-3 py-1 rounded-full font-bold text-xs {{ $status['is_open'] ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-red-100 text-red-800' }}">
                <span class="w-2 h-2 rounded-full {{ $status['is_open'] ? 'bg-primary animate-pulse' : 'bg-red-600' }}"></span>
                {{ $status['is_open'] ? 'BUKA' : 'TUTUP' }}
            </div>
        </div>

        @if (! $status['is_open'] && $status['close_note'])
            <div class="mb-4 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-800">
                <strong>Catatan Penutupan:</strong> {{ $status['close_note'] }}
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
            {{-- Operational Hours --}}
            <div class="flex items-center gap-3 p-3.5 rounded-2xl bg-surface-container-low">
                <div class="w-10 h-10 rounded-xl bg-surface-container-lowest flex items-center justify-center shrink-0 text-primary shadow-xs">
                    <span class="material-symbols-outlined text-[22px]">schedule</span>
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="text-xs text-on-surface-variant font-medium">Jam Operasional</span>
                    <span class="text-sm font-bold text-on-surface">{{ $settings['opening_time'] ?? '08:00' }} – {{ $settings['closing_time'] ?? '17:00' }} WITA</span>
                </div>
            </div>

            {{-- Ticket Quota with Progress Bar --}}
            <div class="flex flex-col justify-between p-3.5 rounded-2xl bg-surface-container-low gap-2">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <div class="w-10 h-10 rounded-xl bg-surface-container-lowest flex items-center justify-center shrink-0 text-primary shadow-xs">
                            <span class="material-symbols-outlined text-[22px]">confirmation_number</span>
                        </div>
                        <div class="flex flex-col min-w-0">
                            <span class="text-xs text-on-surface-variant font-medium">Sisa kuota hari ini</span>
                            <span class="text-sm font-bold text-on-surface tabular-nums">{{ $remaining }} tiket</span>
                        </div>
                    </div>
                    <span class="text-xs font-bold text-primary tabular-nums">{{ $percentUsed }}% Terisi</span>
                </div>
                <div class="w-full bg-surface-container-high h-2 rounded-full overflow-hidden">
                    <div class="bg-primary h-full rounded-full transition-all duration-500" style="width: {{ min(100, $percentUsed) }}%;"></div>
                </div>
            </div>

            {{-- Weather Forecast --}}
            <div class="flex items-center gap-3 p-3.5 rounded-2xl bg-surface-container-low sm:col-span-2 lg:col-span-1">
                <div class="w-10 h-10 rounded-xl bg-surface-container-lowest flex items-center justify-center shrink-0 text-tertiary shadow-xs">
                    <span class="material-symbols-outlined text-[22px]">wb_sunny</span>
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="text-xs text-on-surface-variant font-medium">Prakiraan Cuaca</span>
                    <span class="text-sm font-bold text-on-surface">24°C • Sejuk &amp; Berawan</span>
                </div>
            </div>
        </div>
    </section>

    {{-- Ticket Price Preview --}}
    @if ($ticketTypes->isNotEmpty())
        <section class="mb-8">
            <div class="flex items-end justify-between gap-3 mb-4">
                <div>
                    <div class="inline-flex items-center gap-1.5 text-primary mb-1">
                        <span class="material-symbols-outlined text-[18px]">payments</span>
                        <span class="text-xs font-bold uppercase tracking-wider">Tarif Masuk</span>
                    </div>
                    <h2 class="text-lg sm:text-xl font-bold text-on-surface">Pilihan Tiket Masuk</h2>
                    <p class="text-sm text-on-surface-variant">Harga resmi tiket masuk per orang untuk akses kawasan wisata.</p>
                </div>
                <a href="{{ route('tarif') }}" class="shrink-0 text-sm font-semibold text-primary hover:underline whitespace-nowrap">Semua tarif &rarr;</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-[repeat(auto-fit,minmax(16rem,1fr))] gap-4">
                @foreach ($ticketTypes as $type)
                    <div class="card flex flex-col justify-between">
                        <div>
                            <div class="flex items-start justify-between mb-3">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-10 h-10 rounded-xl bg-primary-fixed flex items-center justify-center text-on-primary-fixed">
                                        <span class="material-symbols-outlined text-[22px]">
                                            {{ str_contains(strtolower($type->name), 'anak') ? 'child_care' : 'person' }}
                                        </span>
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-bold text-on-surface">{{ $type->name }}</h3>
                                        <p class="text-xs text-on-surface-variant">Tiket Resmi</p>
                                    </div>
                                </div>
                                <span class="px-2 py-0.5 rounded-full bg-surface-container text-on-surface-variant text-[11px] font-semibold">
                                    Reguler
                                </span>
                            </div>
                            <div class="mb-4">
                                <span class="text-2xl font-extrabold text-primary tabular-nums">Rp {{ number_format($type->price, 0, ',', '.') }}</span>
                                <span class="text-xs text-on-surface-variant">/ orang</span>
                            </div>
                        </div>

                        <div class="space-y-1.5 bg-surface-container-low/60 p-3 rounded-xl text-xs text-on-surface">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[16px]">check_circle</span>
                                <span>Akses gardu pandang &amp; spot foto</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[16px]">check_circle</span>
                                <span>Asuransi perlindungan pengunjung</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Booking Notice --}}
            <div class="mt-3 p-3.5 rounded-2xl bg-tertiary-fixed/30 flex items-start gap-3">
                <span class="material-symbols-outlined text-tertiary text-[20px] shrink-0 mt-0.5">info</span>
                <p class="text-xs text-on-tertiary-fixed-variant leading-relaxed">
                    Sewa unit fasilitas seperti gazebo tepi danau dan slot tenda area camping dapat ditambahkan langsung saat memesan tiket.
                </p>
            </div>
        </section>
    @endif

    {{-- Cara Reservasi --}}
    <section class="card mb-8">
        <div class="mb-4">
            <h2 class="text-lg sm:text-xl font-bold text-on-surface">Cara Reservasi Tiket</h2>
            <p class="text-sm text-on-surface-variant">Tiga langkah mudah, cepat tanpa perlu registrasi akun berbelit.</p>
        </div>

        <div class="grid sm:grid-cols-3 gap-4">
            <div class="rounded-2xl border border-outline-variant/30 bg-surface-container-low/40 p-4 flex flex-col justify-between">
                <div>
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-primary text-sm font-bold text-on-primary">1</span>
                    <h3 class="mt-3 font-bold text-on-surface text-sm">Pilih Tanggal &amp; Tiket</h3>
                    <p class="mt-1 text-xs text-on-surface-variant leading-relaxed">Pilih tanggal kunjungan dan tentukan jumlah tiket serta fasilitas sewa yang diinginkan.</p>
                </div>
            </div>

            <div class="rounded-2xl border border-outline-variant/30 bg-surface-container-low/40 p-4 flex flex-col justify-between">
                <div>
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-primary text-sm font-bold text-on-primary">2</span>
                    <h3 class="mt-3 font-bold text-on-surface text-sm">Transfer &amp; Unggah Bukti</h3>
                    <p class="mt-1 text-xs text-on-surface-variant leading-relaxed">Lakukan transfer ke rekening bank tertera, lalu unggah struk atau bukti transfer di halaman e-ticket.</p>
                </div>
            </div>

            <div class="rounded-2xl border border-outline-variant/30 bg-surface-container-low/40 p-4 flex flex-col justify-between">
                <div>
                    <span class="inline-flex h-8 w-8 items-center justify-center rounded-xl bg-primary text-sm font-bold text-on-primary">3</span>
                    <h3 class="mt-3 font-bold text-on-surface text-sm">Pindai QR di Gerbang</h3>
                    <p class="mt-1 text-xs text-on-surface-variant leading-relaxed">Setelah pembayaran diverifikasi, tiket menjadi aktif. Tunjukkan kode QR di gerbang masuk.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Photo Gallery Strip --}}
    @if ($galleries->isNotEmpty())
        <section class="mb-8">
            <div class="flex items-center justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-lg sm:text-xl font-bold text-on-surface">Galeri Pesona Pakkalolo</h2>
                    <p class="text-sm text-on-surface-variant">Keindahan alam dari lensa wisatawan</p>
                </div>
                <a href="{{ route('galeri') }}" class="text-sm font-semibold text-primary hover:underline whitespace-nowrap flex items-center gap-0.5">
                    <span>Lihat Semua ({{ $galleries->count() }})</span>
                    <span class="material-symbols-outlined text-[16px]">chevron_right</span>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-[repeat(auto-fit,minmax(14rem,1fr))] gap-4">
                @foreach ($galleries->take(3) as $gallery)
                    <a href="{{ route('galeri') }}" class="group block overflow-hidden rounded-2xl bg-surface-container-lowest border border-outline-variant/30 shadow-xs hover:shadow-md transition-all">
                        <div class="aspect-[4/3] w-full overflow-hidden relative">
                            <img src="{{ Storage::disk(config('filesystems.uploads'))->url($gallery->image_path) }}" alt="{{ $gallery->title }}" loading="lazy"
                                 class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>
                            <span class="absolute bottom-2.5 left-3 right-3 text-xs font-bold text-white truncate">
                                {{ $gallery->title }}
                            </span>
                        </div>
                        <p class="px-3.5 py-2 text-xs text-on-surface-variant truncate">{{ $gallery->caption ?? $gallery->title }}</p>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Announcement Toast (auto-dismiss 10 detik) --}}
    @if ($announcements->isNotEmpty())
        <div x-data="{ show: true }"
             x-init="setTimeout(() => show = false, 10000)"
             x-show="show" x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-3"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-300"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 translate-y-3"
             class="fixed bottom-20 md:bottom-6 inset-x-4 md:inset-x-auto md:right-6 md:w-96 z-50 rounded-2xl border border-outline-variant/30 border-l-4 border-l-primary bg-surface-container-lowest p-4 shadow-lg"
             role="alert" aria-live="assertive">
            <div class="flex items-start gap-3">
                <div class="w-9 h-9 shrink-0 rounded-xl bg-primary-fixed text-on-primary-fixed flex items-center justify-center">
                    <span class="material-symbols-outlined text-[20px]">campaign</span>
                </div>
                <div class="min-w-0 flex-1">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-primary">Pengumuman</p>
                    @foreach ($announcements as $announcement)
                        <p class="text-sm font-bold text-on-surface leading-snug {{ $loop->first ? 'mt-0.5' : 'mt-2' }}">{{ $announcement->title }}</p>
                        <p class="text-xs text-on-surface-variant leading-relaxed">{{ $announcement->body }}</p>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    {{-- Location & Accessibility Card --}}
    <section class="card mb-8">
        <div class="flex items-start gap-3 mb-4">
            <div class="w-10 h-10 rounded-xl bg-primary-fixed flex items-center justify-center text-on-primary-fixed shrink-0">
                <span class="material-symbols-outlined text-[22px]">location_on</span>
            </div>
            <div>
                <h3 class="text-lg sm:text-xl font-bold text-on-surface">Lokasi &amp; Aksesibilitas</h3>
                <p class="text-xs text-on-surface-variant">{{ $settings['destination_address'] ?? 'Kecamatan Bua, Kabupaten Luwu, Sulawesi Selatan' }}</p>
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-outline-variant/30 bg-surface-container-low mb-4">
            <iframe
                src="https://www.google.com/maps?q=-3.1274375,120.2141875&z=15&output=embed"
                title="Peta lokasi Wisata Alam Pakalolo"
                class="block h-64 w-full sm:h-80"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen></iframe>
        </div>

        <div class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-2 border-t border-outline-variant/20">
            <p class="text-xs text-on-surface-variant">
                Buka setiap hari jam {{ $settings['opening_time'] ?? '08:00' }} &ndash; {{ $settings['closing_time'] ?? '17:00' }} WITA.
            </p>
            <div class="flex w-full sm:w-auto flex-col sm:flex-row items-center gap-2">
                <a href="https://maps.app.goo.gl/qcmzxHH7UipfpHSU7" target="_blank" rel="noopener noreferrer"
                   class="w-full sm:w-auto shrink-0 whitespace-nowrap inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full border border-primary/30 text-primary text-xs font-bold hover:bg-primary-fixed/40 transition-colors">
                    <span class="material-symbols-outlined text-[18px]">map</span>
                    <span>Buka di Google Maps</span>
                </a>
                <a href="https://wa.me/" target="_blank" rel="noopener noreferrer"
                   class="w-full sm:w-auto shrink-0 whitespace-nowrap inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-secondary-container text-on-secondary-container text-xs font-bold hover:bg-secondary-fixed transition-colors">
                    <span class="material-symbols-outlined text-[18px]">chat</span>
                    <span>Hubungi Pengelola via WhatsApp</span>
                </a>
            </div>
        </div>
    </section>

    {{-- Call to Action Card --}}
    <section class="rounded-3xl bg-primary-container p-6 sm:p-10 text-center text-on-primary shadow-md">
        <h2 class="text-xl sm:text-2xl font-bold mb-2">Rencanakan Kunjungan Anda Sekarang</h2>
        <p class="text-sm text-on-primary-container max-w-lg mx-auto mb-6">
            Kuota harian terbatas untuk menjaga keasrian alam perbukitan Pakkalolo. Reservasi lebih awal untuk mengamankan tanggal kunjungan Anda.
        </p>
        <a href="{{ route('booking.create') }}" class="inline-flex items-center gap-2 rounded-full bg-white px-7 py-3.5 font-bold text-primary shadow-lg hover:bg-surface-container-lowest active:scale-95 transition-all">
            <span class="material-symbols-outlined text-[20px]">confirmation_number</span>
            <span>Pesan Tiket Sekarang</span>
        </a>
    </section>
</x-public-layout>
