<x-public-layout full>
    @php
        $heroPhoto = $galleries->first();
        $introPhoto = $galleries->skip(1)->first();
        $totalQuota = $status['ticket_quota'] ?? 200;
        $remaining = $status['ticket_remaining'] ?? 0;
        $used = max(0, $totalQuota - $remaining);
        $percentUsed = $totalQuota > 0 ? (int) round(($used / $totalQuota) * 100) : 0;
        $minPrice = $ticketTypes->min('price');
        $isOpen = $status['is_open'] ?? false;
        $destinationName = $settings['destination_name'] ?? 'Objek Wisata Pakkalolo';
        $address = $settings['destination_address'] ?? 'Kec. Bua, Kabupaten Luwu, Sulawesi Selatan';
        $opening = $settings['opening_time'] ?? '08:00';
        $closing = $settings['closing_time'] ?? '17:00';

        $heroSrc = $heroPhoto
            ? Storage::disk(config('filesystems.uploads'))->url($heroPhoto->image_path)
            : asset('images/hero-pakkalolo.jpg');
        $heroAlt = $heroPhoto
            ? $heroPhoto->title.' di '.$destinationName
            : 'Panorama sungai dan perbukitan hijau '.$destinationName;

        $introSrc = $introPhoto
            ? Storage::disk(config('filesystems.uploads'))->url($introPhoto->image_path)
            : asset('images/facility-gazebo.jpg');
        $introTitle = $introPhoto?->title ?? 'Tepi sungai & gazebo keluarga';

        $activities = [
            [
                'icon' => 'water',
                'name' => 'Permandian sungai alami',
                'desc' => 'Berenang dan bermain ban pelampung di aliran sungai berbatu yang jernih dan menyegarkan di kaki perbukitan Bua.',
            ],
            [
                'icon' => 'landscape',
                'name' => 'Lintasan zipline lembah',
                'desc' => 'Meluncur melintasi lembah hijau dan menikmati lanskap sungai serta kanopi pepohonan Pakkalolo dari ketinggian.',
            ],
            [
                'icon' => 'camping',
                'name' => 'Area berkemah tepi sungai',
                'desc' => 'Bermalam di bawah langit Luwu pada lahan kemah rata di tepi aliran air dengan suasana tenang dan udara sejuk.',
            ],
            [
                'icon' => 'deck',
                'name' => 'Gazebo santai keluarga',
                'desc' => 'Saung kayu teduh berkapasitas hingga 10 orang di sepanjang tepian kawasan untuk berkumpul dan beristirahat.',
            ],
        ];
    @endphp

    {{-- Hero Editorial --}}
    <section class="relative overflow-hidden bg-primary text-on-primary">
        {{-- Crisp topographic contour geometry accent --}}
        <svg class="pointer-events-none absolute -right-24 -top-24 h-[520px] w-[520px] text-primary-fixed/[0.06]" viewBox="0 0 400 400" fill="none" aria-hidden="true">
            <circle cx="200" cy="200" r="180" stroke="currentColor" stroke-width="1" />
            <circle cx="200" cy="200" r="140" stroke="currentColor" stroke-width="1" />
            <circle cx="200" cy="200" r="100" stroke="currentColor" stroke-width="1" />
            <circle cx="200" cy="200" r="60" stroke="currentColor" stroke-width="1" />
        </svg>

        <div class="relative mx-auto grid max-w-6xl items-center gap-10 px-4 py-12 sm:px-6 sm:py-16 lg:grid-cols-12 lg:gap-12 lg:py-20">
            {{-- Left Editorial Copy --}}
            <div class="lg:col-span-6">
                <div class="inline-flex flex-wrap items-center gap-2.5 rounded-full border border-primary-fixed/25 bg-primary-container/60 px-3.5 py-1.5 text-xs font-semibold text-primary-fixed">
                    <span class="h-2 w-2 rounded-full {{ $isOpen ? 'bg-primary-fixed' : 'bg-red-300' }}"></span>
                    <span>{{ $isOpen ? 'Buka hari ini · '.$opening.'–'.$closing.' WITA' : 'Tutup hari ini' }}</span>
                    <span class="text-primary-fixed/40">&middot;</span>
                    <span class="text-on-primary/90">{{ $destinationName }}</span>
                </div>

                <h1 class="mt-6 font-display text-5xl font-semibold leading-[0.95] tracking-[-0.03em] text-white sm:text-6xl lg:text-7xl">
                    Pakkalolo
                </h1>
                <p class="mt-3 font-display text-xl italic leading-snug text-primary-fixed sm:text-2xl">
                    Di antara aliran sungai jernih dan perbukitan hijau Luwu.
                </p>
                <p class="mt-4 max-w-xl text-sm leading-relaxed text-on-primary-container sm:text-base">
                    {{ $settings['destination_description'] ?? 'Wisata alam perbukitan di Kec. Bua dengan sungai jernih, area permandian keluarga, zipline lembah, dan area berkemah.' }}
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="{{ route('booking.create') }}" class="btn-sand">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">confirmation_number</span>
                        Pesan Tiket Kunjungan
                    </a>
                    <a href="{{ route('tarif') }}" class="inline-flex items-center gap-2 rounded-full border border-primary-fixed/35 px-5 py-3.5 text-sm font-semibold text-white transition-colors hover:bg-white/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-fixed">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">payments</span>
                        Lihat Tarif &amp; Paket
                    </a>
                </div>

                <dl class="mt-9 grid grid-cols-3 gap-4 border-t border-white/15 pt-6 text-xs">
                    <div>
                        <dt class="text-on-primary-container">Tiket Masuk</dt>
                        <dd class="mt-1 font-display text-lg font-semibold tabular-nums text-white sm:text-xl">
                            @if ($minPrice !== null)
                                Rp {{ number_format($minPrice, 0, ',', '.') }}
                            @else
                                Resmi
                            @endif
                        </dd>
                    </div>
                    <div>
                        <dt class="text-on-primary-container">Sisa Kuota</dt>
                        <dd class="mt-1 font-display text-lg font-semibold tabular-nums text-white sm:text-xl">
                            {{ $remaining }} <span class="font-sans text-xs font-normal text-on-primary-container">tiket</span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-on-primary-container">Akses Tiket</dt>
                        <dd class="mt-1 font-display text-lg font-semibold text-white sm:text-xl">QR Offline</dd>
                    </div>
                </dl>
            </div>

            {{-- Right Framed Destination Photography --}}
            <div class="lg:col-span-6">
                <figure class="relative border border-white/15 bg-primary-container/40 p-2.5 sm:p-3">
                    <div class="overflow-hidden bg-primary-container">
                        <img src="{{ $heroSrc }}"
                             alt="{{ $heroAlt }}"
                             class="aspect-[16/11] w-full object-cover transition-transform duration-700 hover:scale-[1.02]"
                             fetchpriority="high" loading="eager">
                    </div>
                    <figcaption class="mt-2.5 flex items-center justify-between gap-3 px-1 text-xs text-on-primary-container">
                        <span class="truncate font-medium text-white/90">{{ $heroPhoto?->title ?? 'Lanskap Lembah & Aliran Sungai Pakkalolo' }}</span>
                        <span class="shrink-0 font-mono text-[11px] text-primary-fixed/80">Kec. Bua, Luwu</span>
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    {{-- Band Fakta & Widget Cek Ketersediaan Tanggal --}}
    <section class="bg-sand border-b border-outline-variant/50" aria-label="Informasi kunjungan dan cek ketersediaan">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            {{-- Interactive Quick Availability Checker --}}
            <div class="border-b border-on-surface/10 py-5"
                 x-data="{
                     tanggal: '{{ now()->addDay()->toDateString() }}',
                     loading: false,
                     info: null,
                     errorMsg: '',
                     async cekKuota() {
                         if (!this.tanggal) return;
                         this.loading = true;
                         this.errorMsg = '';
                         try {
                             const res = await fetch(`{{ route('ketersediaan') }}?tanggal=${encodeURIComponent(this.tanggal)}`, {
                                 headers: { 'Accept': 'application/json' }
                             });
                             if (!res.ok) {
                                 this.info = null;
                                 this.errorMsg = 'Pilih tanggal dalam rentang pemesanan aktif.';
                             } else {
                                 this.info = await res.json();
                             }
                         } catch (e) {
                             this.errorMsg = 'Gagal memuat kuota tanggal.';
                         } finally {
                             this.loading = false;
                         }
                     }
                 }"
                 x-init="cekKuota()">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:gap-3">
                        <span class="inline-flex items-center gap-1.5 text-sm font-bold text-primary">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">event_available</span>
                            Cek Kuota Tanggal Kunjungan
                        </span>
                        <span class="text-xs text-on-surface-variant">Pastikan tiket &amp; fasilitas tersedia sebelum memesan.</span>
                    </div>

                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <div class="flex items-center gap-2">
                            <label for="quick-visit-date" class="sr-only">Pilih tanggal rencana kunjungan</label>
                            <input id="quick-visit-date" type="date" x-model="tanggal" @change="cekKuota()"
                                   min="{{ now()->toDateString() }}" max="{{ now()->addDays((int) ($settings['booking_window_days'] ?? 30))->toDateString() }}"
                                   class="rounded-xl border border-on-surface/20 bg-surface-container-lowest px-3.5 py-2 text-xs font-semibold text-on-surface focus:border-primary focus:outline-none focus:ring-2 focus:ring-primary/20">
                        </div>

                        <div class="min-h-[2rem] flex items-center text-xs" aria-live="polite">
                            <template x-if="loading">
                                <span class="text-on-surface-variant">Memeriksa kuota...</span>
                            </template>
                            <template x-if="!loading && errorMsg">
                                <span class="font-semibold text-red-700" x-text="errorMsg"></span>
                            </template>
                            <template x-if="!loading && info">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 font-bold"
                                          :class="info.is_open && info.ticket_remaining > 0 ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-red-100 text-red-800'">
                                        <span class="h-1.5 w-1.5 rounded-full" :class="info.is_open && info.ticket_remaining > 0 ? 'bg-primary' : 'bg-red-600'"></span>
                                        <span x-text="info.is_open ? `${info.ticket_remaining} tiket tersedia` : 'Kawasan tutup'"></span>
                                    </span>
                                </div>
                            </template>
                        </div>

                        <a :href="`{{ route('booking.create') }}?visit_date=${encodeURIComponent(tanggal)}`"
                           class="inline-flex items-center justify-center gap-1.5 rounded-full bg-primary px-4 py-2.5 text-xs font-bold text-on-primary transition-colors hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                            <span>Lanjut Pesan</span>
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_forward</span>
                        </a>
                    </div>
                </div>
            </div>

            {{-- 4 Fact Cells --}}
            <div class="grid grid-cols-2 gap-px bg-on-surface/10 lg:grid-cols-4">
                <div class="bg-sand py-5 pr-4 sm:px-5">
                    <p class="flex items-center gap-1.5 text-xs font-semibold text-on-surface-variant">
                        <span class="material-symbols-outlined text-[16px] text-primary" aria-hidden="true">schedule</span>
                        Jam Operasional
                    </p>
                    <p class="mt-1.5 text-sm font-bold tabular-nums text-on-surface">
                        {{ $opening }}&ndash;{{ $closing }} <span class="text-xs font-medium text-on-surface-variant">WITA</span>
                    </p>
                </div>

                <div class="bg-sand py-5 pl-4 sm:px-5">
                    <p class="flex items-center gap-1.5 text-xs font-semibold text-on-surface-variant">
                        <span class="material-symbols-outlined text-[16px] text-primary" aria-hidden="true">payments</span>
                        Tiket Masuk Resmi
                    </p>
                    <p class="mt-1.5 text-sm font-bold text-on-surface">
                        @if ($minPrice !== null)
                            Mulai <span class="tabular-nums">Rp {{ number_format($minPrice, 0, ',', '.') }}</span> <span class="text-xs font-normal text-on-surface-variant">/ orang</span>
                        @else
                            Hubungi pengelola
                        @endif
                    </p>
                </div>

                <div class="bg-sand py-5 pr-4 sm:px-5">
                    <p class="flex items-center gap-1.5 text-xs font-semibold text-on-surface-variant">
                        <span class="material-symbols-outlined text-[16px] text-primary" aria-hidden="true">confirmation_number</span>
                        <span>Sisa kuota hari ini</span>
                    </p>
                    <div class="mt-1.5 flex items-baseline justify-between gap-2">
                        <p class="text-sm font-bold tabular-nums text-on-surface">
                            {{ $remaining }} <span class="text-xs font-medium text-on-surface-variant">tiket</span>
                        </p>
                        <span class="text-[11px] font-semibold tabular-nums text-on-surface-variant">{{ $percentUsed }}% terisi</span>
                    </div>
                    <div class="mt-2 h-1.5 w-full overflow-hidden rounded-full bg-on-surface/10" role="progressbar" aria-valuenow="{{ $percentUsed }}" aria-valuemin="0" aria-valuemax="100" aria-label="Kuota terisi">
                        <div class="h-full rounded-full bg-primary transition-all duration-500" style="width: {{ min(100, $percentUsed) }}%;"></div>
                    </div>
                </div>

                <div class="bg-sand py-5 pl-4 sm:px-5">
                    <p class="flex items-center gap-1.5 text-xs font-semibold text-on-surface-variant">
                        <span class="material-symbols-outlined text-[16px] text-primary" aria-hidden="true">location_on</span>
                        Lokasi Kawasan
                    </p>
                    <p class="mt-1.5 text-xs font-medium leading-relaxed text-on-surface">{{ $address }}</p>
                    <a href="https://maps.app.goo.gl/qcmzxHH7UipfpHSU7" target="_blank" rel="noopener noreferrer" class="mt-1 inline-flex items-center gap-0.5 text-xs font-bold text-primary hover:underline">
                        Buka Google Maps
                        <span class="material-symbols-outlined text-[14px]" aria-hidden="true">north_east</span>
                    </a>
                </div>
            </div>

            @if (! $isOpen && $status['close_note'])
                <div class="border-t border-on-surface/10 py-3.5">
                    <p class="text-xs font-semibold text-on-surface">
                        <span class="font-bold text-red-700">Pemberitahuan penutupan hari ini:</span> {{ $status['close_note'] }}
                    </p>
                </div>
            @endif

            @if ($announcements->isNotEmpty())
                <div class="border-t border-on-surface/10 py-4">
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined mt-0.5 text-[20px] text-primary" aria-hidden="true">campaign</span>
                        <div class="min-w-0 flex-1 space-y-2">
                            @foreach ($announcements as $announcement)
                                <div>
                                    <p class="text-sm font-bold leading-snug text-on-surface">{{ $announcement->title }}</p>
                                    <p class="mt-0.5 text-xs leading-relaxed text-on-surface-variant">{{ $announcement->body }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- Daya Tarik Kawasan --}}
    <section class="bg-surface">
        <div class="mx-auto grid max-w-6xl gap-10 px-4 py-16 sm:px-6 sm:py-24 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-5">
                <figure class="lg:sticky lg:top-24">
                    <div class="overflow-hidden border border-outline-variant/40 bg-sand p-2">
                        <img src="{{ $introSrc }}"
                             alt="{{ $introTitle }} di {{ $destinationName }}"
                             class="aspect-[4/3] w-full object-cover"
                             loading="lazy">
                    </div>
                    <figcaption class="mt-3 flex items-center justify-between gap-4 text-xs text-on-surface-variant">
                        <span class="font-semibold text-on-surface">{{ $introTitle }}</span>
                        <a href="{{ route('informasi') }}" class="font-bold text-primary hover:underline">Profil lengkap &rarr;</a>
                    </figcaption>
                </figure>
            </div>

            <div class="lg:col-span-7">
                <h2 class="max-w-xl font-display text-3xl font-semibold leading-[1.08] tracking-tight text-on-surface sm:text-5xl">
                    Satu lembah alami, beragam cara menikmati hari libur.
                </h2>
                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-on-surface-variant sm:text-base">
                    Terletak di dataran perbukitan Kecamatan Bua, {{ $destinationName }} menghadirkan kesejukan air sungai pegunungan yang berpadu dengan ruang terbuka hijau ramah keluarga maupun pecinta kegiatan luar ruang.
                </p>

                <div class="mt-8 divide-y divide-outline-variant/50 border-y border-outline-variant/50">
                    @foreach ($activities as $activity)
                        <div class="flex items-start gap-4 py-5">
                            <span class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-surface-container text-primary">
                                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $activity['icon'] }}</span>
                            </span>
                            <div>
                                <h3 class="text-base font-bold text-on-surface">{{ $activity['name'] }}</h3>
                                <p class="mt-1 text-sm leading-relaxed text-on-surface-variant">{{ $activity['desc'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Tarif Tiket Masuk & Fasilitas --}}
    <section class="bg-sand">
        <div class="mx-auto grid max-w-6xl gap-10 px-4 py-16 sm:px-6 sm:py-24 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-5">
                <h2 class="font-display text-3xl font-semibold leading-[1.08] tracking-tight text-on-surface sm:text-5xl">
                    Tarif Tiket Masuk
                </h2>
                <p class="mt-4 max-w-md text-sm leading-relaxed text-on-surface-variant sm:text-base">
                    Seluruh tarif ditetapkan secara transparan sesuai ketentuan pengelola kawasan. Pilih tanggal kunjungan dan tambahkan fasilitas gazebo atau area kemah dalam satu transaksi.
                </p>
                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <a href="{{ route('booking.create') }}" class="btn-primary">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">confirmation_number</span>
                        Pesan Tiket Sekarang
                    </a>
                    <a href="{{ route('tarif') }}" class="btn-secondary">
                        Rincian Paket &amp; Fasilitas
                    </a>
                </div>
                <p class="mt-4 text-xs text-on-surface-variant">
                    Ketersediaan hari ini: <strong class="tabular-nums text-on-surface">{{ $remaining }} dari {{ $totalQuota }} tiket</strong>
                </p>
            </div>

            <div class="lg:col-span-7">
                <div class="rounded-2xl border border-on-surface/15 bg-surface-container-lowest p-6 sm:p-8">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-primary">Tiket Masuk Pengunjung</h3>
                    <div class="mt-3 divide-y divide-outline-variant/40 border-y border-outline-variant/40">
                        @forelse ($ticketTypes as $type)
                            <div class="flex items-baseline justify-between gap-4 py-4">
                                <div>
                                    <p class="text-base font-bold text-on-surface">{{ $type->name }}</p>
                                    <p class="mt-0.5 text-xs text-on-surface-variant">Akses kawasan sungai, spot foto &amp; fasilitas umum</p>
                                </div>
                                <p class="shrink-0 font-display text-2xl font-semibold tabular-nums text-primary sm:text-3xl">
                                    <span class="mr-1 font-sans text-xs font-semibold text-on-surface-variant">Rp</span>{{ number_format($type->price, 0, ',', '.') }}
                                </p>
                            </div>
                        @empty
                            <p class="py-5 text-sm text-on-surface-variant">Belum ada jenis tiket aktif.</p>
                        @endforelse
                    </div>

                    @if (count($status['facilities']))
                        <h3 class="mt-7 text-xs font-bold uppercase tracking-wider text-primary">Sewa Fasilitas Tambahan</h3>
                        <div class="mt-3 divide-y divide-outline-variant/40 border-y border-outline-variant/40">
                            @foreach ($status['facilities'] as $facility)
                                <div class="flex items-center justify-between gap-4 py-3.5 text-sm">
                                    <div>
                                        <p class="font-bold text-on-surface">{{ $facility['name'] }}</p>
                                        <p class="text-xs text-on-surface-variant">
                                            {{ $facility['capacity'] ? 'Kapasitas maks. '.$facility['capacity'].' orang · ' : '' }}
                                            <span class="{{ $facility['remaining'] > 0 ? 'font-semibold text-primary' : 'font-semibold text-red-700' }}">
                                                {{ $facility['remaining'] > 0 ? $facility['remaining'].' unit tersedia hari ini' : 'Penuh hari ini' }}
                                            </span>
                                        </p>
                                    </div>
                                    <span class="shrink-0 font-bold tabular-nums text-on-surface">
                                        Rp {{ number_format($facility['price'], 0, ',', '.') }}
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Potret Kawasan / Galeri --}}
    <section class="bg-surface">
        <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-24">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <h2 class="font-display text-3xl font-semibold leading-[1.08] tracking-tight text-on-surface sm:text-5xl">
                        Potret Suasana Kawasan
                    </h2>
                    <p class="mt-2 max-w-xl text-sm text-on-surface-variant sm:text-base">
                        Gambaran nyata aliran sungai, perbukitan, serta fasilitas bersantai di {{ $destinationName }}.
                    </p>
                </div>
                <a href="{{ route('galeri') }}" class="inline-flex items-center gap-1 text-sm font-bold text-primary hover:underline">
                    Lihat galeri lengkap
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
                </a>
            </div>

            @if ($galleries->isNotEmpty())
                <div class="mt-8 grid gap-5 sm:grid-cols-2 {{ $galleries->count() >= 3 ? 'lg:grid-cols-3' : '' }}">
                    @foreach ($galleries as $photo)
                        <a href="{{ route('galeri') }}" class="group block overflow-hidden border border-outline-variant/40 bg-surface-container-lowest p-2 transition-colors hover:border-primary/40">
                            <div class="relative overflow-hidden">
                                <img src="{{ Storage::disk(config('filesystems.uploads'))->url($photo->image_path) }}"
                                     alt="{{ $photo->title }} di {{ $destinationName }}"
                                     class="aspect-[4/3] w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]"
                                     loading="lazy">
                            </div>
                            <div class="mt-2.5 flex items-center justify-between gap-2 px-1 pb-1">
                                <span class="truncate text-sm font-bold text-on-surface">{{ $photo->title }}</span>
                                <span class="material-symbols-outlined text-[16px] text-primary transition-transform group-hover:translate-x-0.5" aria-hidden="true">north_east</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="mt-8 grid gap-5 sm:grid-cols-3">
                    @foreach ([
                        ['src' => asset('images/hero-pakkalolo.jpg'), 'title' => 'Lembah & Aliran Sungai'],
                        ['src' => asset('images/facility-gazebo.jpg'), 'title' => 'Gazebo Tepi Sungai'],
                        ['src' => asset('images/facility-camping.jpg'), 'title' => 'Area Berkemah Alami'],
                    ] as $preview)
                        <a href="{{ route('galeri') }}" class="group block overflow-hidden border border-outline-variant/40 bg-surface-container-lowest p-2 transition-colors hover:border-primary/40">
                            <div class="overflow-hidden">
                                <img src="{{ $preview['src'] }}" alt="{{ $preview['title'] }} di {{ $destinationName }}" class="aspect-[4/3] w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]" loading="lazy">
                            </div>
                            <div class="mt-2.5 flex items-center justify-between gap-2 px-1 pb-1">
                                <span class="truncate text-sm font-bold text-on-surface">{{ $preview['title'] }}</span>
                                <span class="material-symbols-outlined text-[16px] text-primary" aria-hidden="true">north_east</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- Cara Reservasi --}}
    <section class="bg-surface-container-low border-y border-outline-variant/30">
        <div class="mx-auto max-w-6xl px-4 py-16 sm:px-6 sm:py-24">
            <div class="max-w-2xl">
                <h2 class="font-display text-3xl font-semibold leading-[1.08] tracking-tight text-on-surface sm:text-5xl">
                    Cara Reservasi
                </h2>
                <p class="mt-3 text-sm leading-relaxed text-on-surface-variant sm:text-base">
                    Pesan tiket dari rumah dalam hitungan menit. E-tiket tersimpan otomatis di perangkat Anda sehingga tetap bisa dipindai meski sinyal di lembah melemah.
                </p>
            </div>

            <ol class="mt-10 grid gap-6 sm:grid-cols-3">
                <li class="rounded-2xl border border-outline-variant/40 bg-surface-container-lowest p-6">
                    <div class="flex items-center justify-between">
                        <span class="font-display text-3xl font-semibold tabular-nums text-primary">01</span>
                        <span class="material-symbols-outlined text-[22px] text-primary" aria-hidden="true">calendar_month</span>
                    </div>
                    <h3 class="mt-4 text-base font-bold text-on-surface">Pilih Tanggal &amp; Tiket</h3>
                    <p class="mt-2 text-sm leading-relaxed text-on-surface-variant">
                        Tentukan tanggal rencana kunjungan, jumlah pengunjung dewasa atau anak, serta sewa gazebo maupun slot camping.
                    </p>
                </li>

                <li class="rounded-2xl border border-outline-variant/40 bg-surface-container-lowest p-6">
                    <div class="flex items-center justify-between">
                        <span class="font-display text-3xl font-semibold tabular-nums text-primary">02</span>
                        <span class="material-symbols-outlined text-[22px] text-primary" aria-hidden="true">receipt</span>
                    </div>
                    <h3 class="mt-4 text-base font-bold text-on-surface">Transfer &amp; Unggah Bukti</h3>
                    <p class="mt-2 text-sm leading-relaxed text-on-surface-variant">
                        Lakukan transfer sesuai nominal tagihan ke rekening resmi pengelola, lalu unggah foto bukti bayar pada halaman tiket.
                    </p>
                </li>

                <li class="rounded-2xl border border-outline-variant/40 bg-surface-container-lowest p-6">
                    <div class="flex items-center justify-between">
                        <span class="font-display text-3xl font-semibold tabular-nums text-primary">03</span>
                        <span class="material-symbols-outlined text-[22px] text-primary" aria-hidden="true">qr_code_scanner</span>
                    </div>
                    <h3 class="mt-4 text-base font-bold text-on-surface">Tunjukkan QR di Gerbang</h3>
                    <p class="mt-2 text-sm leading-relaxed text-on-surface-variant">
                        Setelah terverifikasi lunas, kode QR aktif tersimpan offline di menu Tiket Saya dan siap dipindai petugas pos masuk.
                    </p>
                </li>
            </ol>
        </div>
    </section>

    {{-- Lokasi & Panduan Akses --}}
    <section class="bg-surface">
        <div class="mx-auto grid max-w-6xl gap-8 px-4 py-16 sm:px-6 sm:py-24 lg:grid-cols-12 lg:items-center lg:gap-14">
            <div class="overflow-hidden border border-outline-variant/40 bg-surface-container-low p-2 lg:col-span-7">
                <iframe
                    src="https://www.google.com/maps?q=-3.1274375,120.2141875&z=15&output=embed"
                    title="Peta lokasi {{ $destinationName }}"
                    class="block h-[320px] w-full sm:h-[400px]"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen></iframe>
            </div>

            <div class="lg:col-span-5">
                <h2 class="font-display text-3xl font-semibold leading-[1.08] tracking-tight text-on-surface sm:text-5xl">
                    Rute &amp; Akses Kawasan
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-on-surface-variant">
                    Berlokasi di {{ $address }}, kawasan dapat dijangkau menggunakan sepeda motor maupun mobil pribadi dengan area parkir dekat gerbang tiket.
                </p>

                <dl class="mt-6 divide-y divide-outline-variant/40 border-y border-outline-variant/40 text-sm">
                    <div class="flex items-center justify-between gap-4 py-3">
                        <dt class="text-on-surface-variant">Jam Operasional</dt>
                        <dd class="font-bold tabular-nums text-on-surface">{{ $opening }}&ndash;{{ $closing }} WITA</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3">
                        <dt class="text-on-surface-variant">Waktu Terbaik</dt>
                        <dd class="font-semibold text-on-surface">Pagi 08:00&ndash;11:00 WITA</dd>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3">
                        <dt class="text-on-surface-variant">Status Hari Ini</dt>
                        <dd class="font-bold {{ $isOpen ? 'text-primary' : 'text-red-700' }}">{{ $isOpen ? 'Buka untuk Kunjungan' : 'Sedang Tutup' }}</dd>
                    </div>
                </dl>

                <div class="mt-6 flex flex-wrap gap-3">
                    <a href="https://maps.app.goo.gl/qcmzxHH7UipfpHSU7" target="_blank" rel="noopener noreferrer" class="btn-primary !py-2.5 !px-5 text-xs">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">directions</span>
                        Navigasi Google Maps
                    </a>
                    <a href="{{ route('informasi') }}" class="btn-secondary !py-2.5 !px-5 text-xs">
                        Panduan Pengunjung
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- CTA Penutup --}}
    <section class="bg-primary">
        <div class="mx-auto flex max-w-6xl flex-col items-start justify-between gap-8 px-4 py-16 sm:px-6 sm:py-20 lg:flex-row lg:items-center">
            <div class="max-w-2xl">
                <h2 class="font-display text-3xl font-semibold leading-[1.08] tracking-tight text-white sm:text-5xl">
                    Siap berkunjung ke Pakkalolo?
                </h2>
                <p class="mt-3 max-w-xl text-sm leading-relaxed text-on-primary-container sm:text-base">
                    Kuota pengunjung harian diatur demi menjaga keasrian sungai dan kenyamanan keluarga Anda. Amankan tiket dan gazebo lebih awal secara daring.
                </p>
            </div>
            <a href="{{ route('booking.create') }}" class="btn-sand shrink-0">
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">confirmation_number</span>
                Pesan Tiket Kunjungan
            </a>
        </div>
    </section>
</x-public-layout>
