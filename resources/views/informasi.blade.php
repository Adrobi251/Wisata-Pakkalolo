<x-public-layout>
    <div class="space-y-8">
        {{-- Header --}}
        <div>
            <div class="inline-flex items-center gap-1.5 text-primary mb-1">
                <span class="material-symbols-outlined text-[18px]">info</span>
                <span class="text-xs font-bold uppercase tracking-wider">Profil Destinasi</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-on-surface tracking-tight">{{ $settings['destination_name'] ?? 'Objek Wisata Pakkalolo' }}</h1>
            <p class="text-xs sm:text-sm text-on-surface-variant mt-0.5">Informasi umum, jam buka, rute akses, serta status daya dukung kawasan.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            {{-- Main Column (2 cols) --}}
            <div class="lg:col-span-2 space-y-6">
                {{-- About Card --}}
                <section class="card space-y-3">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-[20px]">forest</span>
                        <h2 class="text-base font-bold text-on-surface">Tentang Wisata Pakkalolo</h2>
                    </div>
                    <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed">
                        {{ $settings['destination_description'] ?? 'Objek Wisata Pakkalolo menawarkan panorama alam perbukitan yang hijau asri, bentangan danau alami, serta udara sejuk dataran tinggi. Destinasi ini cocok untuk liburan keluarga, spot foto alam, maupun kegiatan berkemah (camping ground).' }}
                    </p>
                </section>

                {{-- Location & Accessibility --}}
                <section class="card space-y-3">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-[20px]">location_on</span>
                        <h2 class="text-base font-bold text-on-surface">Lokasi &amp; Akses Jalur</h2>
                    </div>
                    <p class="text-xs sm:text-sm text-on-surface-variant leading-relaxed">
                        {{ $settings['destination_address'] ?? 'Kecamatan Bua, Kabupaten Luwu, Sulawesi Selatan.' }}
                    </p>
                    <div class="p-3 rounded-xl bg-surface-container-low text-xs text-on-surface-variant">
                        Akses jalan dapat ditempuh dengan kendaraan roda dua maupun roda empat. Tersedia pos gerbang tiket masuk dan area parkir kendaraan yang aman.
                    </div>
                </section>

                {{-- Facilities List --}}
                <section class="card space-y-3">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-[20px]">deck</span>
                        <h2 class="text-base font-bold text-on-surface">Ketersediaan Fasilitas Wisata</h2>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        @forelse ($status['facilities'] as $fasilitas)
                            <div class="p-3.5 rounded-xl bg-surface-container-low border border-outline-variant/30 flex items-center justify-between">
                                <span class="font-bold text-xs text-on-surface">{{ $fasilitas['name'] }}</span>
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $fasilitas['remaining'] > 0 ? 'bg-secondary-container text-on-secondary-container' : 'bg-red-100 text-red-800' }}">
                                    {{ $fasilitas['remaining'] > 0 ? $fasilitas['remaining'].' unit siap' : 'Penuh' }}
                                </span>
                            </div>
                        @empty
                            <p class="text-xs text-on-surface-variant col-span-full">Belum ada data fasilitas.</p>
                        @endforelse
                    </div>
                </section>
            </div>

            {{-- Sidebar Column (1 col) --}}
            <aside class="space-y-6">
                {{-- Status Hari Ini --}}
                <section class="card space-y-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-bold text-on-surface-variant uppercase tracking-wider">Status Hari Ini</span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $status['is_open'] ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-red-100 text-red-800' }}">
                            {{ $status['is_open'] ? 'BUKA HARI INI' : 'TUTUP' }}
                        </span>
                    </div>

                    @if (! $status['is_open'] && $status['close_note'])
                        <div class="p-2.5 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700">
                            {{ $status['close_note'] }}
                        </div>
                    @endif

                    <div class="space-y-2.5 pt-1 text-xs">
                        <div class="flex justify-between items-center py-1 border-b border-outline-variant/20">
                            <span class="text-on-surface-variant">Jam operasional</span>
                            <span class="font-bold text-on-surface">{{ $settings['opening_time'] ?? '08:00' }} &ndash; {{ $settings['closing_time'] ?? '17:00' }} WITA</span>
                        </div>
                        <div class="flex justify-between items-center py-1 border-b border-outline-variant/20">
                            <span class="text-on-surface-variant">Sisa Kuota Hari Ini</span>
                            <span class="font-bold text-primary tabular-nums">{{ $status['ticket_remaining'] }} tiket</span>
                        </div>
                    </div>

                    <a href="{{ route('booking.create') }}" class="btn-primary w-full !py-2.5 !text-xs justify-center">
                        <span class="material-symbols-outlined text-[16px]">confirmation_number</span>
                        <span>Pesan Tiket Sekarang</span>
                    </a>
                </section>

                {{-- Contact Box --}}
                <section class="card space-y-3">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-primary text-[20px]">support_agent</span>
                        <h2 class="text-sm font-bold text-on-surface">Layanan Bantuan</h2>
                    </div>
                    <p class="text-xs text-on-surface-variant leading-relaxed">
                        Perlu informasi paket rombongan, izin camping kelompok, atau info jalur terkini?
                    </p>
                    <a href="https://wa.me/" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-1.5 w-full py-2.5 px-3 rounded-xl bg-secondary-container text-on-secondary-container text-xs font-bold hover:bg-secondary-fixed transition-colors">
                        <span class="material-symbols-outlined text-[16px]">chat</span>
                        <span>Hubungi Petugas (WA)</span>
                    </a>
                </section>
            </aside>
        </div>
    </div>
</x-public-layout>
