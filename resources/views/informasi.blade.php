<x-public-layout title="Profil & Informasi Kawasan">
    @php
        $destinationName = $settings['destination_name'] ?? 'Objek Wisata Pakkalolo';
        $description = $settings['destination_description'] ?? 'Objek Wisata Pakkalolo menawarkan panorama alam perbukitan yang hijau asri, aliran sungai jernih, lintasan zipline, serta area berkemah yang tenang di Kecamatan Bua, Kabupaten Luwu.';
        $address = $settings['destination_address'] ?? 'Kecamatan Bua, Kabupaten Luwu, Sulawesi Selatan';
        $opening = $settings['opening_time'] ?? '08:00';
        $closing = $settings['closing_time'] ?? '17:00';
        $isOpen = $status['is_open'] ?? false;
        $totalQuota = $status['ticket_quota'] ?? 200;
        $remaining = $status['ticket_remaining'] ?? 0;
        $used = max(0, $totalQuota - $remaining);
        $percentUsed = $totalQuota > 0 ? (int) round(($used / $totalQuota) * 100) : 0;
    @endphp

    <div class="space-y-12">
        {{-- Editorial Header --}}
        <header class="border-b border-outline-variant/40 pb-8">
            <h1 class="font-display text-4xl font-semibold leading-[1.06] tracking-tight text-on-surface sm:text-5xl">
                {{ $destinationName }}
            </h1>
            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-on-surface-variant sm:text-base">
                Panduan kunjungan resmi mencakup profil lanskap kawasan, jam operasional, ketersediaan fasilitas hari ini, serta rute menuju lokasi.
            </p>
        </header>

        <div class="grid grid-cols-1 gap-10 lg:grid-cols-12">
            {{-- Main Editorial Column --}}
            <div class="space-y-10 lg:col-span-8">
                {{-- Visual Feature & About --}}
                <section class="space-y-5">
                    <figure class="overflow-hidden border border-outline-variant/40 bg-sand p-2">
                        <img src="{{ asset('images/hero-pakkalolo.jpg') }}"
                             alt="Lanskap sungai dan perbukitan {{ $destinationName }}"
                             class="aspect-[16/9] w-full object-cover"
                             loading="eager">
                        <figcaption class="mt-2 flex items-center justify-between px-1 text-xs text-on-surface-variant">
                            <span>Kawasan Sungai &amp; Perbukitan Bua</span>
                            <span class="font-mono text-[11px]">Kab. Luwu, Sulawesi Selatan</span>
                        </figcaption>
                    </figure>

                    <div class="space-y-3 pt-1">
                        <h2 class="font-display text-2xl font-semibold text-on-surface sm:text-3xl">Tentang Kawasan Wisata</h2>
                        <p class="text-sm leading-relaxed text-on-surface-variant sm:text-base">
                            {{ $description }}
                        </p>
                        <p class="text-sm leading-relaxed text-on-surface-variant">
                            Aliran sungai berbatu yang membelah lembah menjadi pusat aktivitas utama pengunjung—mulai dari berendam santai bersama keluarga, bermain ban air, bersantai di deretan gazebo tepi sungai, hingga bermalam di area berkemah terbuka.
                        </p>
                    </div>
                </section>

                {{-- Facilities Availability --}}
                <section class="space-y-4 border-t border-outline-variant/40 pt-8">
                    <div class="flex flex-wrap items-baseline justify-between gap-2">
                        <h2 class="font-display text-2xl font-semibold text-on-surface sm:text-3xl">Ketersediaan Fasilitas Wisata</h2>
                        <a href="{{ route('tarif') }}" class="text-xs font-bold text-primary hover:underline">Lihat detail tarif &rarr;</a>
                    </div>
                    <p class="text-sm text-on-surface-variant">
                        Status ketersediaan unit sewa untuk kunjungan hari ini ({{ now()->isoFormat('D MMMM Y') }}):
                    </p>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        @forelse ($status['facilities'] as $fasilitas)
                            <div class="flex items-center justify-between gap-4 rounded-2xl border border-outline-variant/40 bg-surface-container-lowest p-5">
                                <div>
                                    <h3 class="text-base font-bold text-on-surface">{{ $fasilitas['name'] }}</h3>
                                    <p class="mt-0.5 text-xs text-on-surface-variant">
                                        {{ !empty($fasilitas['capacity']) ? 'Kapasitas maks. '.$fasilitas['capacity'].' orang · ' : '' }}
                                        <span class="font-semibold tabular-nums text-on-surface">Rp {{ number_format($fasilitas['price'], 0, ',', '.') }}</span>
                                    </p>
                                </div>
                                <span class="shrink-0 rounded-full px-3 py-1 text-xs font-bold {{ $fasilitas['remaining'] > 0 ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-red-100 text-red-800' }}">
                                    {{ $fasilitas['remaining'] > 0 ? $fasilitas['remaining'].' unit siap' : 'Penuh' }}
                                </span>
                            </div>
                        @empty
                            <p class="text-sm text-on-surface-variant sm:col-span-2">Belum ada data fasilitas terdaftar.</p>
                        @endforelse
                    </div>
                </section>

                {{-- Visitor Guidelines --}}
                <section class="space-y-4 border-t border-outline-variant/40 pt-8">
                    <h2 class="font-display text-2xl font-semibold text-on-surface sm:text-3xl">Panduan &amp; Etika Berkunjung</h2>
                    <div class="divide-y divide-outline-variant/40 rounded-2xl border border-outline-variant/40 bg-surface-container-lowest px-6">
                        <div class="flex items-start gap-4 py-4">
                            <span class="material-symbols-outlined mt-0.5 text-[20px] text-primary" aria-hidden="true">health_and_safety</span>
                            <div>
                                <h3 class="text-sm font-bold text-on-surface">Keselamatan di Area Sungai</h3>
                                <p class="mt-0.5 text-xs leading-relaxed text-on-surface-variant sm:text-sm">Awasi anak-anak saat beraktivitas di tepi maupun aliran sungai, serta patuhi arahan petugas lapangan apabila debit air meningkat sehabis hujan.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 py-4">
                            <span class="material-symbols-outlined mt-0.5 text-[20px] text-primary" aria-hidden="true">eco</span>
                            <div>
                                <h3 class="text-sm font-bold text-on-surface">Jaga Kebersihan Lembah &amp; Air</h3>
                                <p class="mt-0.5 text-xs leading-relaxed text-on-surface-variant sm:text-sm">Bawa kembali atau buang sampah pada tempat yang disediakan. Dilarang membuang sisa makanan, plastik, atau sabun ke aliran sungai.</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 py-4">
                            <span class="material-symbols-outlined mt-0.5 text-[20px] text-primary" aria-hidden="true">backpack</span>
                            <div>
                                <h3 class="text-sm font-bold text-on-surface">Perlengkapan yang Disarankan</h3>
                                <p class="mt-0.5 text-xs leading-relaxed text-on-surface-variant sm:text-sm">Gunakan alas kaki anti-selip untuk area berbatu, pakaian ganti, serta simpan halaman E-Tiket di perangkat sebelum memasuki area perbukitan.</p>
                            </div>
                        </div>
                    </div>
                </section>

                {{-- Location & Map --}}
                <section class="space-y-4 border-t border-outline-variant/40 pt-8">
                    <h2 class="font-display text-2xl font-semibold text-on-surface sm:text-3xl">Lokasi &amp; Akses Rute</h2>
                    <p class="text-sm leading-relaxed text-on-surface-variant">
                        {{ $address }}. Jalur menuju kawasan dapat dilalui kendaraan roda dua maupun roda empat hingga area parkir dekat pos gerbang masuk.
                    </p>

                    <div class="overflow-hidden border border-outline-variant/40 bg-surface-container-low p-2">
                        <iframe
                            src="https://www.google.com/maps?q=-3.1274375,120.2141875&z=15&output=embed"
                            title="Peta lokasi {{ $destinationName }}"
                            class="block h-[280px] w-full sm:h-[340px]"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"
                            allowfullscreen></iframe>
                    </div>

                    <div>
                        <a href="https://maps.app.goo.gl/qcmzxHH7UipfpHSU7" target="_blank" rel="noopener noreferrer" class="btn-secondary !py-2.5 !px-5 text-xs">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">directions</span>
                            Buka Petunjuk Arah di Google Maps
                        </a>
                    </div>
                </section>
            </div>

            {{-- Sticky Operational Sidebar --}}
            <aside class="space-y-6 lg:col-span-4">
                <div class="space-y-6 lg:sticky lg:top-24">
                    {{-- Status Hari Ini --}}
                    <section class="card space-y-5">
                        <div class="flex items-center justify-between gap-2 border-b border-outline-variant/30 pb-4">
                            <h2 class="text-sm font-bold text-on-surface">Status Hari Ini</h2>
                            <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-xs font-bold {{ $isOpen ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-red-100 text-red-800' }}">
                                <span class="h-1.5 w-1.5 rounded-full {{ $isOpen ? 'bg-primary' : 'bg-red-600' }}"></span>
                                {{ $isOpen ? 'BUKA HARI INI' : 'TUTUP' }}
                            </span>
                        </div>

                        @if (! $isOpen && $status['close_note'])
                            <div class="rounded-xl border border-red-200 bg-red-50 p-3.5 text-xs leading-relaxed text-red-800">
                                {{ $status['close_note'] }}
                            </div>
                        @endif

                        <dl class="space-y-3 text-sm">
                            <div class="flex items-center justify-between gap-3 border-b border-outline-variant/25 pb-2.5">
                                <dt class="text-on-surface-variant">Jam operasional</dt>
                                <dd class="font-bold tabular-nums text-on-surface">{{ $opening }} &ndash; {{ $closing }} WITA</dd>
                            </div>
                            <div class="flex items-center justify-between gap-3 border-b border-outline-variant/25 pb-2.5">
                                <dt class="text-on-surface-variant">Sisa Kuota Hari Ini</dt>
                                <dd class="font-bold tabular-nums text-primary">{{ $remaining }} tiket</dd>
                            </div>
                            <div class="flex items-center justify-between gap-3">
                                <dt class="text-on-surface-variant">Kapasitas Harian</dt>
                                <dd class="font-semibold tabular-nums text-on-surface">{{ $totalQuota }} pengunjung</dd>
                            </div>
                        </dl>

                        <div>
                            <div class="mb-1.5 flex justify-between text-[11px] font-semibold text-on-surface-variant">
                                <span>Keterisian hari ini</span>
                                <span class="tabular-nums">{{ $percentUsed }}%</span>
                            </div>
                            <div class="h-1.5 w-full overflow-hidden rounded-full bg-surface-container-high">
                                <div class="h-full rounded-full bg-primary transition-all duration-500" style="width: {{ min(100, $percentUsed) }}%;"></div>
                            </div>
                        </div>

                        <a href="{{ route('booking.create') }}" class="btn-primary w-full justify-center">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">confirmation_number</span>
                            Pesan Tiket Sekarang
                        </a>
                    </section>

                    {{-- Reservation Info Panel --}}
                    <section class="rounded-2xl border border-outline-variant/40 bg-sand/60 p-6 space-y-3">
                        <div class="flex items-center gap-2 text-primary">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">verified_user</span>
                            <h2 class="text-sm font-bold text-on-surface">Ketentuan Tiket Resmi</h2>
                        </div>
                        <ul class="space-y-2 text-xs leading-relaxed text-on-surface-variant">
                            <li>&bull; Pemesanan dibuka hingga 30 hari sebelum tanggal rencana kunjungan.</li>
                            <li>&bull; Tiket yang sudah lunas dapat dijadwalkan ulang maksimal 1 kali sebelum hari kunjungan.</li>
                            <li>&bull; Simpan halaman e-tiket satu kali agar otomatis tersedia offline di gerbang kawasan.</li>
                        </ul>
                        <div class="pt-1">
                            <a href="{{ route('tiket-saya') }}" class="inline-flex items-center gap-1 text-xs font-bold text-primary hover:underline">
                                Buka Tiket Saya
                                <span class="material-symbols-outlined text-[15px]" aria-hidden="true">arrow_forward</span>
                            </a>
                        </div>
                    </section>
                </div>
            </aside>
        </div>
    </div>
</x-public-layout>
