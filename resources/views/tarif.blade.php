<x-public-layout title="Tarif Tiket & Sewa Fasilitas">
    <div class="space-y-14">
        {{-- Editorial Header --}}
        <header class="flex flex-col justify-between gap-6 border-b border-outline-variant/40 pb-8 lg:flex-row lg:items-end">
            <div class="max-w-2xl">
                <h1 class="font-display text-4xl font-semibold leading-[1.06] tracking-tight text-on-surface sm:text-5xl">
                    Tarif Tiket Masuk &amp; Fasilitas
                </h1>
                <p class="mt-3 text-sm leading-relaxed text-on-surface-variant sm:text-base">
                    Daftar harga resmi per pengunjung dan tarif sewa fasilitas harian di Objek Wisata Pakkalolo. Transparan tanpa biaya tambahan di loket gerbang.
                </p>
            </div>
            <a href="{{ route('booking.create') }}" class="btn-primary shrink-0 self-start lg:self-auto">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">confirmation_number</span>
                Pesan Tiket Kunjungan
            </a>
        </header>

        {{-- Section 1: Tiket Masuk Kawasan --}}
        <section class="space-y-6">
            <div>
                <h2 class="font-display text-2xl font-semibold text-on-surface sm:text-3xl">Tiket Masuk Kawasan</h2>
                <p class="mt-1 text-sm text-on-surface-variant">Berlaku satu hari penuh sesuai tanggal kunjungan yang dipilih pada e-tiket.</p>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 {{ $ticketTypes->count() >= 3 ? 'lg:grid-cols-3' : '' }}">
                @forelse ($ticketTypes as $type)
                    @php
                        $isChild = str_contains(strtolower($type->name), 'anak');
                    @endphp
                    <div class="card flex flex-col justify-between gap-6 transition-colors hover:border-primary/40">
                        <div class="flex items-start justify-between gap-4">
                            <div class="space-y-1">
                                <div class="inline-flex items-center gap-2">
                                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-primary-fixed text-on-primary-fixed">
                                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $isChild ? 'child_care' : 'person' }}</span>
                                    </span>
                                    <h3 class="text-lg font-bold text-on-surface">{{ $type->name }}</h3>
                                </div>
                                <p class="text-xs text-on-surface-variant">
                                    {{ $isChild ? 'Kategori pengunjung anak-anak didampingi orang tua' : 'Kategori pengunjung dewasa / umum' }}
                                </p>
                            </div>

                            <div class="text-right">
                                <p class="font-display text-3xl font-semibold tabular-nums text-primary sm:text-4xl">
                                    <span class="mr-0.5 font-sans text-xs font-semibold text-on-surface-variant">Rp</span>{{ number_format($type->price, 0, ',', '.') }}
                                </p>
                                <span class="text-xs text-on-surface-variant">per orang</span>
                            </div>
                        </div>

                        <ul class="space-y-2 border-t border-outline-variant/30 pt-4 text-xs text-on-surface-variant sm:text-sm">
                            <li class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[16px] text-primary" aria-hidden="true">check</span>
                                <span>Akses area permandian sungai &amp; ruang terbuka hijau</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[16px] text-primary" aria-hidden="true">check</span>
                                <span>Akses jembatan lembah, gardu pandang &amp; spot foto alam</span>
                            </li>
                            <li class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-[16px] text-primary" aria-hidden="true">check</span>
                                <span>E-tiket QR resmi tersimpan offline di ponsel</span>
                            </li>
                        </ul>
                    </div>
                @empty
                    <p class="card text-sm text-on-surface-variant sm:col-span-2">Belum ada jenis tiket terdaftar.</p>
                @endforelse
            </div>
        </section>

        {{-- Section 2: Sewa Fasilitas --}}
        <section class="space-y-6 border-t border-outline-variant/40 pt-10">
            <div>
                <h2 class="font-display text-2xl font-semibold text-on-surface sm:text-3xl">Sewa Fasilitas &amp; Area Berkemah</h2>
                <p class="mt-1 text-sm text-on-surface-variant">Dapat ditambahkan secara opsional bersamaan saat memesan tiket masuk.</p>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 {{ $facilities->count() >= 3 ? 'lg:grid-cols-3' : '' }}">
                @forelse ($facilities as $facility)
                    @php
                        $available = $facility->availableUnits();
                        $photoUrl = $facility->photo_path
                            ? Storage::disk(config('filesystems.uploads'))->url($facility->photo_path)
                            : ($facility->type === 'camping' ? asset('images/facility-camping.jpg') : asset('images/facility-gazebo.jpg'));
                    @endphp
                    <article class="group flex flex-col justify-between overflow-hidden rounded-2xl border border-outline-variant/40 bg-surface-container-lowest transition-colors hover:border-primary/40">
                        <div>
                            <div class="relative aspect-[16/10] w-full overflow-hidden bg-sand">
                                <img src="{{ $photoUrl }}"
                                     alt="{{ $facility->name }} di Objek Wisata Pakkalolo"
                                     loading="lazy"
                                     class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.03]">
                                <span class="absolute right-3 top-3 rounded-full px-3 py-1 text-xs font-bold shadow-sm {{ $available > 0 ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-red-100 text-red-800' }}">
                                    {{ $available > 0 ? $available.' unit siap' : 'Sedang penuh' }}
                                </span>
                            </div>

                            <div class="p-6 pb-4">
                                <div class="flex items-baseline justify-between gap-3">
                                    <h3 class="text-xl font-bold text-on-surface">{{ $facility->name }}</h3>
                                    @if ($facility->capacity)
                                        <span class="shrink-0 text-xs font-semibold text-on-surface-variant">Maks. {{ $facility->capacity }} orang</span>
                                    @endif
                                </div>

                                <p class="mt-2 text-sm leading-relaxed text-on-surface-variant">
                                    {{ $facility->description ?: 'Fasilitas kenyamanan tambahan di dalam kawasan wisata alam Pakkalolo.' }}
                                </p>
                            </div>
                        </div>

                        <div class="mx-6 mb-6 flex items-center justify-between gap-4 border-t border-outline-variant/30 pt-4">
                            <div>
                                <span class="block text-[11px] font-semibold text-on-surface-variant">Tarif Sewa</span>
                                <p class="font-display text-2xl font-semibold tabular-nums text-primary">
                                    <span class="mr-0.5 font-sans text-xs font-semibold text-on-surface-variant">Rp</span>{{ number_format($facility->price, 0, ',', '.') }}
                                </p>
                            </div>
                            <a href="{{ route('booking.create') }}" class="btn-secondary !py-2 !px-4 !text-xs">
                                Pilih Fasilitas
                            </a>
                        </div>
                    </article>
                @empty
                    <p class="card text-sm text-on-surface-variant sm:col-span-2">Belum ada data fasilitas aktif.</p>
                @endforelse
            </div>
        </section>

        {{-- Section 3: Ketentuan Pembayaran & CTA --}}
        <section class="rounded-2xl border border-outline-variant/40 bg-sand p-6 sm:p-8">
            <div class="grid gap-8 lg:grid-cols-12 lg:items-center">
                <div class="space-y-4 lg:col-span-8">
                    <h2 class="font-display text-2xl font-semibold text-on-surface sm:text-3xl">Informasi Pembayaran &amp; Perubahan Jadwal</h2>
                    <div class="grid gap-4 text-xs leading-relaxed text-on-surface-variant sm:grid-cols-3 sm:text-sm">
                        <div>
                            <p class="font-bold text-on-surface">Transfer Rekening Resmi</p>
                            <p class="mt-1">Pembayaran dilakukan via transfer bank dan diverifikasi langsung oleh pengelola.</p>
                        </div>
                        <div>
                            <p class="font-bold text-on-surface">Batas Waktu 2 Jam</p>
                            <p class="mt-1">Segera unggah bukti bayar setelah memesan agar kuota tanggal tidak otomatis dilepas.</p>
                        </div>
                        <div>
                            <p class="font-bold text-on-surface">Fleksibel Ubah Jadwal</p>
                            <p class="mt-1">Tiket lunas dapat dipindahkan tanggalnya 1 kali sebelum hari kunjungan selama kuota tersedia.</p>
                        </div>
                    </div>
                </div>

                <div class="flex lg:col-span-4 lg:justify-end">
                    <a href="{{ route('booking.create') }}" class="btn-primary w-full justify-center sm:w-auto">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">confirmation_number</span>
                        Mulai Reservasi Online
                    </a>
                </div>
            </div>
        </section>
    </div>
</x-public-layout>
