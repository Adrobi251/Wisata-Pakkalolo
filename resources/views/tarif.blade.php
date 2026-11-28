<x-public-layout>
    <div class="space-y-8">
        {{-- Header --}}
        <div>
            <div class="inline-flex items-center gap-1.5 text-primary mb-1">
                <span class="material-symbols-outlined text-[18px]">payments</span>
                <span class="text-xs font-bold uppercase tracking-wider">Tarif Resmi</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-on-surface tracking-tight">Tarif Tiket Masuk &amp; Fasilitas</h1>
            <p class="text-xs sm:text-sm text-on-surface-variant mt-0.5">Semua harga resmi per orang atau per unit fasilitas di Objek Wisata Pakkalolo.</p>
        </div>

        {{-- Section 1: Tiket Masuk --}}
        <section class="space-y-4">
            <div class="flex items-center gap-2">
                <span class="w-7 h-7 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center font-bold text-xs">1</span>
                <h2 class="text-lg font-bold text-on-surface">Tiket Masuk Kawasan</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                @forelse ($ticketTypes as $type)
                    <div class="card flex flex-col justify-between">
                        <div>
                            <div class="flex items-start justify-between mb-3">
                                <div class="flex items-center gap-2.5">
                                    <div class="w-10 h-10 rounded-xl bg-primary-fixed flex items-center justify-center text-on-primary-fixed shadow-xs">
                                        <span class="material-symbols-outlined text-[22px]">
                                            {{ str_contains(strtolower($type->name), 'anak') ? 'child_care' : 'person' }}
                                        </span>
                                    </div>
                                    <div>
                                        <h3 class="text-sm font-bold text-on-surface">{{ $type->name }}</h3>
                                        <p class="text-[11px] text-on-surface-variant">Per Pengunjung</p>
                                    </div>
                                </div>
                                <span class="px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed text-[10px] font-bold">
                                    Resmi
                                </span>
                            </div>
                            <div class="mb-4">
                                <span class="text-2xl font-extrabold text-primary tabular-nums">
                                    Rp {{ number_format($type->price, 0, ',', '.') }}
                                </span>
                                <span class="text-xs text-on-surface-variant font-medium">/ orang</span>
                            </div>
                        </div>

                        <div class="space-y-1.5 bg-surface-container-low/60 p-3 rounded-xl text-xs text-on-surface">
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[16px]">check_circle</span>
                                <span>Akses gardu pandang &amp; spot foto</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span class="material-symbols-outlined text-primary text-[16px]">check_circle</span>
                                <span>Asuransi keselamatan pengunjung</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="card text-xs text-on-surface-variant col-span-full">Belum ada jenis tiket terdaftar.</p>
                @endforelse
            </div>
        </section>

        {{-- Section 2: Sewa Fasilitas --}}
        <section class="space-y-4">
            <div class="flex items-center gap-2">
                <span class="w-7 h-7 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center font-bold text-xs">2</span>
                <h2 class="text-lg font-bold text-on-surface">Sewa Fasilitas &amp; Wisata Pendukung</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                @forelse ($facilities as $facility)
                    <article class="card !p-0 overflow-hidden flex flex-col justify-between">
                        <div>
                            @if ($facility->photo_path)
                                <img src="{{ Storage::disk(config('filesystems.uploads'))->url($facility->photo_path) }}" alt="{{ $facility->name }}" loading="lazy" class="aspect-[16/9] w-full object-cover">
                            @else
                                <div class="aspect-[16/9] w-full bg-gradient-to-br from-primary-fixed to-secondary-container flex items-center justify-center text-primary">
                                    <span class="material-symbols-outlined text-[42px]">
                                        {{ $facility->type === 'camping' ? 'camping' : 'deck' }}
                                    </span>
                                </div>
                            @endif

                            <div class="p-5">
                                <div class="flex items-start justify-between gap-2 mb-2">
                                    <h3 class="font-bold text-base text-on-surface">{{ $facility->name }}</h3>
                                    <span class="shrink-0 px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $facility->availableUnits() > 0 ? 'bg-secondary-container text-on-secondary-container' : 'bg-red-100 text-red-800' }}">
                                        {{ $facility->availableUnits() }} unit siap
                                    </span>
                                </div>

                                @if ($facility->description)
                                    <p class="text-xs text-on-surface-variant leading-relaxed line-clamp-3 mb-4">{{ $facility->description }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="p-5 pt-0">
                            <div class="p-3 rounded-xl bg-surface-container-low flex items-center justify-between">
                                <div>
                                    <span class="text-[10px] uppercase font-bold text-on-surface-variant">Tarif Sewa</span>
                                    <p class="text-base font-extrabold text-primary tabular-nums">Rp {{ number_format($facility->price, 0, ',', '.') }}</p>
                                </div>
                                <div class="text-right">
                                    <span class="text-[10px] uppercase font-bold text-on-surface-variant">Kapasitas</span>
                                    <p class="text-xs font-bold text-on-surface">{{ $facility->capacity ? $facility->capacity.' orang' : '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="card text-xs text-on-surface-variant sm:col-span-2 lg:col-span-3">Belum ada data fasilitas.</p>
                @endforelse
            </div>
        </section>

        {{-- Payment Guide & CTA --}}
        <section class="card bg-surface-container-low border-primary/20 p-6 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="space-y-1 text-center sm:text-left">
                <h3 class="text-base font-bold text-on-surface">Pesan Tiket Sekarang Secara Online</h3>
                <p class="text-xs text-on-surface-variant">Amankan kuota kunjungan Anda sebelum kuota hari penuh.</p>
            </div>
            <a href="{{ route('booking.create') }}" class="btn-primary whitespace-nowrap !py-3 !px-6 text-xs">
                <span class="material-symbols-outlined text-[18px]">confirmation_number</span>
                <span>Pesan Tiket Kunjungan</span>
            </a>
        </section>
    </div>
</x-public-layout>
