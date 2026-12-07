<x-admin-layout>
    <x-slot name="header">Master Data &amp; Pengaturan</x-slot>

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed text-[11px] font-bold uppercase tracking-wider">
                    Konfigurasi Sistem
                </span>
                <span class="text-xs text-on-surface-variant">&bull; Parameter &amp; Aset Wisata</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-on-surface tracking-tight">Master Data &amp; Pengaturan</h1>
            <p class="text-xs sm:text-sm text-on-surface-variant mt-0.5">Kelola jenis tiket masuk, fasilitas sewa, aset galeri visual, pengumuman, dan pengaturan operasional.</p>
        </div>
    </div>

    @if (session('status'))
        <div class="mb-6 p-4 rounded-2xl bg-primary-fixed/50 border border-primary/20 text-xs font-bold text-on-primary-fixed flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">check_circle</span>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    {{-- Master Tabs --}}
    <div class="flex items-center gap-2 overflow-x-auto pb-2 mb-6" id="master-tabs-nav">
        <button type="button" onclick="switchTab('tiket')" id="tab-btn-tiket"
                class="tab-btn inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full text-xs font-bold transition-all bg-primary-container text-on-primary shadow-xs">
            <span class="material-symbols-outlined text-[18px]">confirmation_number</span>
            <span>Jenis Tiket</span>
            <span class="px-1.5 py-0.2 rounded-full bg-white/20 text-[10px]">{{ $ticketTypes->count() }}</span>
        </button>

        <button type="button" onclick="switchTab('fasilitas')" id="tab-btn-fasilitas"
                class="tab-btn inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full text-xs font-bold transition-all bg-surface-container text-on-surface-variant hover:bg-surface-container-high">
            <span class="material-symbols-outlined text-[18px]">deck</span>
            <span>Fasilitas &amp; Sewa</span>
            @if ($facilities->sum('units_maintenance') > 0)
                <span class="px-2 py-0.5 rounded-full bg-amber-200 text-amber-900 text-[10px] font-bold flex items-center gap-1 border border-amber-300">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-600 animate-pulse"></span>
                    {{ $facilities->sum('units_maintenance') }} Rusak
                </span>
            @else
                <span class="px-1.5 py-0.2 rounded-full bg-outline-variant/30 text-[10px]">{{ $facilities->count() }}</span>
            @endif
        </button>

        <button type="button" onclick="switchTab('galeri')" id="tab-btn-galeri"
                class="tab-btn inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full text-xs font-bold transition-all bg-surface-container text-on-surface-variant hover:bg-surface-container-high">
            <span class="material-symbols-outlined text-[18px]">photo_library</span>
            <span>Galeri Foto</span>
            <span class="px-1.5 py-0.2 rounded-full bg-outline-variant/30 text-[10px]">{{ $galleries->count() }}</span>
        </button>

        <button type="button" onclick="switchTab('pengumuman')" id="tab-btn-pengumuman"
                class="tab-btn inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full text-xs font-bold transition-all bg-surface-container text-on-surface-variant hover:bg-surface-container-high">
            <span class="material-symbols-outlined text-[18px]">campaign</span>
            <span>Pengumuman</span>
            <span class="px-1.5 py-0.2 rounded-full bg-outline-variant/30 text-[10px]">{{ $announcements->count() }}</span>
        </button>

        <button type="button" onclick="switchTab('pengaturan')" id="tab-btn-pengaturan"
                class="tab-btn inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full text-xs font-bold transition-all bg-surface-container text-on-surface-variant hover:bg-surface-container-high">
            <span class="material-symbols-outlined text-[18px]">settings</span>
            <span>Pengaturan Umum</span>
        </button>
    </div>

    {{-- TAB 1: JENIS TIKET --}}
    <section id="panel-tiket" class="tab-panel card space-y-4">
        <div class="flex items-center justify-between pb-3 border-b border-outline-variant/20">
            <div>
                <h2 class="text-base font-bold text-on-surface">Jenis Tiket Masuk</h2>
                <p class="text-xs text-on-surface-variant">Atur tarif retribusi dan kategori pengunjung</p>
            </div>
        </div>

        {{-- Form Tambah --}}
        <form method="POST" action="{{ route('admin.master.tiket.store') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 p-4 rounded-2xl bg-surface-container-low border border-outline-variant/30">
            @csrf
            <div class="flex-1">
                <input name="name" placeholder="Nama tiket (misal: Tiket Dewasa)" required maxlength="100" class="field !mt-0 text-xs py-2.5 px-3">
            </div>
            <div class="w-full sm:w-36">
                <input type="number" name="price" placeholder="Harga (Rp)" required min="0" class="field !mt-0 text-xs py-2.5 px-3">
            </div>
            <label class="text-xs font-bold text-on-surface flex items-center gap-2 cursor-pointer self-center">
                <input type="checkbox" name="is_active" value="1" checked class="rounded border-outline-variant text-primary focus:ring-primary">
                <span>Aktif</span>
            </label>
            <button type="submit" class="btn-primary !py-2.5 !px-5 !text-xs whitespace-nowrap">
                <span class="material-symbols-outlined text-[16px]">add</span>
                Tambah Tiket
            </button>
        </form>

        {{-- List Tiket --}}
        <div class="space-y-2.5 pt-2">
            @foreach ($ticketTypes as $type)
                <div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3 p-3.5 rounded-xl bg-surface-container-lowest border border-outline-variant/20 hover:border-outline-variant/40 transition-colors">
                    <form method="POST" action="{{ route('admin.master.tiket.update', $type) }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 flex-1">
                        @csrf
                        <div class="flex-1">
                            <input name="name" value="{{ $type->name }}" required maxlength="100" class="field !mt-0 text-xs py-2 px-3 font-semibold">
                        </div>
                        <div class="w-full sm:w-36">
                            <input type="number" name="price" value="{{ $type->price }}" required min="0" class="field !mt-0 text-xs py-2 px-3 font-bold text-primary">
                        </div>
                        <label class="text-xs font-bold text-on-surface flex items-center gap-1.5 cursor-pointer self-center">
                            <input type="checkbox" name="is_active" value="1" {{ $type->is_active ? 'checked' : '' }} class="rounded border-outline-variant text-primary focus:ring-primary">
                            <span>Aktif</span>
                        </label>
                        <button type="submit" class="btn-secondary !py-1.5 !px-3 !text-xs">
                            Simpan
                        </button>
                    </form>
                    <form method="POST" action="{{ route('admin.master.tiket.destroy', $type) }}" onsubmit="return confirm('Hapus jenis tiket ini?')">
                        @csrf
                        <button type="submit" class="btn-danger-ghost !py-1.5 !px-3 !text-xs w-full sm:w-auto">
                            Hapus
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    </section>

    {{-- TAB 2: FASILITAS --}}
    <section id="panel-fasilitas" class="tab-panel card space-y-4 hidden">
        <div class="flex items-center justify-between pb-3 border-b border-outline-variant/20">
            <div>
                <h2 class="text-base font-bold text-on-surface">Fasilitas Sewa Destinasi</h2>
                <p class="text-xs text-on-surface-variant">Gazebo, kavling camping ground, dan perlengkapan sewa</p>
            </div>
        </div>

        {{-- Laporan Kerusakan & Kondisi Fisik Lapangan --}}
        @php
            $totalMaintenance = $facilities->sum('units_maintenance');
            $damagedFacilities = $facilities->filter(fn($f) => $f->units_maintenance > 0);
        @endphp

        @if ($totalMaintenance > 0)
            <div class="p-4 rounded-2xl bg-amber-50 border border-amber-300/80 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs">
                <div class="flex items-start gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-200 text-amber-900 flex items-center justify-center shrink-0 shadow-xs">
                        <span class="material-symbols-outlined text-[22px]">construction</span>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded-full bg-amber-200 text-amber-900 text-[10px] font-bold uppercase tracking-wider">Laporan Petugas Gerbang</span>
                            <span class="font-bold text-amber-950">{{ $totalMaintenance }} Unit Fasilitas Dilaporkan Rusak / Dalam Perbaikan</span>
                        </div>
                        <p class="text-amber-900/90 text-[11px] mt-1">
                            Rincian: <strong>{{ $damagedFacilities->map(fn($f) => "{$f->name} ({$f->units_maintenance} unit rusak)")->implode(', ') }}</strong>.
                            Unit rusak otomatis dikurangi dari kuota sewa pengunjung publik agar tidak terjadi double-booking pada unit yang tidak layak pakai.
                        </p>
                    </div>
                </div>
            </div>
        @else
            <div class="p-3.5 rounded-2xl bg-secondary-container/30 border border-secondary/20 flex items-center gap-3 text-xs">
                <div class="w-8 h-8 rounded-lg bg-secondary-container text-on-secondary-container flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[18px]">verified</span>
                </div>
                <div>
                    <span class="font-bold text-secondary">Semua Unit Fasilitas Berfungsi Normal</span>
                    <p class="text-[11px] text-on-surface-variant">Tidak ada laporan kerusakan dari petugas pos gerbang (operator).</p>
                </div>
            </div>
        @endif

        {{-- Form Tambah Fasilitas --}}
        <form method="POST" action="{{ route('admin.master.fasilitas.store') }}" class="p-4 rounded-2xl bg-surface-container-low border border-outline-variant/30 space-y-3">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <input name="name" placeholder="Nama fasilitas" required maxlength="100" class="field !mt-0 text-xs py-2.5 px-3">
                <select name="type" class="field !mt-0 text-xs py-2.5 px-3">
                    <option value="gazebo">Gazebo Santai</option>
                    <option value="camping">Area Camping Ground</option>
                </select>
                <input type="number" name="price" placeholder="Harga sewa (Rp)" required min="0" class="field !mt-0 text-xs py-2.5 px-3">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 items-center">
                <input type="number" name="total_units" placeholder="Total unit" required min="1" class="field !mt-0 text-xs py-2.5 px-3">
                <input type="number" name="capacity" placeholder="Kapasitas org/unit" min="0" class="field !mt-0 text-xs py-2.5 px-3">
                <label class="text-xs font-bold text-on-surface flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-outline-variant text-primary focus:ring-primary">
                    <span>Status Aktif</span>
                </label>
                <button type="submit" class="btn-primary !py-2.5 !px-5 !text-xs whitespace-nowrap">
                    <span class="material-symbols-outlined text-[16px]">add</span>
                    Tambah Fasilitas
                </button>
            </div>
        </form>

        {{-- List Fasilitas --}}
        <div class="space-y-3 pt-2">
            @foreach ($facilities as $facility)
                @php
                    $isDamaged = $facility->units_maintenance > 0;
                @endphp
                <div class="p-4 rounded-2xl border transition-colors space-y-3 {{ $isDamaged ? 'bg-amber-50/50 border-amber-300/80 shadow-xs' : 'bg-surface-container-lowest border border-outline-variant/20 hover:border-outline-variant/40' }}">
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-2 border-b {{ $isDamaged ? 'border-amber-200' : 'border-outline-variant/20' }}">
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-sm text-on-surface">{{ $facility->name }}</span>
                            @if ($isDamaged)
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-200 text-amber-900 border border-amber-300 flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[12px]">construction</span>
                                    <span>{{ $facility->units_maintenance }} Unit Rusak / Perbaikan</span>
                                </span>
                            @else
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-secondary-container text-on-secondary-container flex items-center gap-1">
                                    <span class="material-symbols-outlined text-[12px]">check_circle</span>
                                    <span>Kondisi Normal</span>
                                </span>
                            @endif
                        </div>
                        <span class="text-xs text-on-surface-variant">
                            Tersedia: <strong class="text-primary">{{ $facility->availableUnits() }}</strong> dari {{ $facility->total_units }} unit (kapasitas: {{ $facility->capacity }} org/unit)
                        </span>
                    </div>

                    <form method="POST" action="{{ route('admin.master.fasilitas.update', $facility) }}" class="space-y-3">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                            <div>
                                <label class="text-[10px] font-bold text-on-surface-variant uppercase">Nama Fasilitas</label>
                                <input name="name" value="{{ $facility->name }}" required maxlength="100" class="field text-xs py-2 px-3 font-semibold">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-on-surface-variant uppercase">Tipe</label>
                                <select name="type" class="field text-xs py-2 px-3">
                                    <option value="gazebo" {{ $facility->type === 'gazebo' ? 'selected' : '' }}>Gazebo</option>
                                    <option value="camping" {{ $facility->type === 'camping' ? 'selected' : '' }}>Camping</option>
                                </select>
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-on-surface-variant uppercase">Harga / Unit</label>
                                <input type="number" name="price" value="{{ $facility->price }}" required min="0" class="field text-xs py-2 px-3 font-bold text-primary">
                            </div>
                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-5 gap-3 items-end">
                            <div>
                                <label class="text-[10px] font-bold text-on-surface-variant uppercase">Total Unit</label>
                                <input type="number" name="total_units" value="{{ $facility->total_units }}" required min="1" class="field text-xs py-2 px-3">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold uppercase flex items-center gap-1 {{ $isDamaged ? 'text-amber-900' : 'text-on-surface-variant' }}">
                                    <span>Dalam Perbaikan</span>
                                    @if ($isDamaged)
                                        <span class="material-symbols-outlined text-[12px] text-amber-600">report</span>
                                    @endif
                                </label>
                                <input type="number" name="units_maintenance" value="{{ $facility->units_maintenance }}" min="0" max="{{ $facility->total_units }}"
                                       class="field text-xs py-2 px-3 {{ $isDamaged ? '!bg-amber-100/80 !border-amber-400 font-bold text-amber-950' : '' }}"
                                       title="Jumlah unit yang sedang diperbaiki / dilaporkan rusak">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-on-surface-variant uppercase">Kapasitas</label>
                                <input type="number" name="capacity" value="{{ $facility->capacity }}" min="0" class="field text-xs py-2 px-3">
                            </div>
                            <div class="flex items-center pb-2">
                                <label class="text-xs font-bold text-on-surface flex items-center gap-1.5 cursor-pointer">
                                    <input type="checkbox" name="is_active" value="1" {{ $facility->is_active ? 'checked' : '' }} class="rounded border-outline-variant text-primary focus:ring-primary">
                                    <span>Aktif</span>
                                </label>
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="submit" class="btn-primary !py-2 !px-4 !text-xs w-full">Simpan</button>
                            </div>
                        </div>
                    </form>
                    <div class="flex justify-end pt-2 border-t border-outline-variant/15">
                        <form method="POST" action="{{ route('admin.master.fasilitas.destroy', $facility) }}" onsubmit="return confirm('Hapus fasilitas ini?')">
                            @csrf
                            <button type="submit" class="btn-danger-ghost !py-1 !px-2.5 !text-[11px]">Hapus Fasilitas</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- TAB 3: GALERI FOTO --}}
    <section id="panel-galeri" class="tab-panel card space-y-4 hidden">
        <div class="flex items-center justify-between pb-3 border-b border-outline-variant/20">
            <div>
                <h2 class="text-base font-bold text-on-surface">Galeri Foto Destinasi</h2>
                <p class="text-xs text-on-surface-variant">Foto suasana perbukitan, sungai, dan spot foto wisata</p>
            </div>
        </div>

        {{-- Form Unggah Foto --}}
        <form method="POST" action="{{ route('admin.master.galeri.store') }}" enctype="multipart/form-data" class="p-4 rounded-2xl bg-surface-container-low border border-outline-variant/30 space-y-3">
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <input name="title" placeholder="Judul foto (misal: Panorama Danau)" required maxlength="100" class="field !mt-0 text-xs py-2.5 px-3">
                <input name="caption" placeholder="Keterangan singkat" maxlength="255" class="field !mt-0 text-xs py-2.5 px-3">
                <input type="number" name="sort_order" placeholder="Nomor urut tampil (0, 1, 2...)" min="0" class="field !mt-0 text-xs py-2.5 px-3">
            </div>
            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <input type="file" name="image" accept="image/jpeg,image/png,image/webp" required class="field !mt-0 text-xs file:mr-3 file:rounded-lg file:border-0 file:bg-primary-fixed file:px-3 file:py-2 file:text-xs file:font-bold file:text-on-primary-fixed">
                <button type="submit" class="btn-primary !py-2.5 !px-5 !text-xs whitespace-nowrap">
                    <span class="material-symbols-outlined text-[16px]">upload</span>
                    Unggah Foto
                </button>
            </div>
            @error('image') <p class="text-xs text-red-600 font-semibold">{{ $message }}</p> @enderror
        </form>

        {{-- Grid Foto --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 pt-3">
            @forelse ($galleries as $gallery)
                <div class="group relative rounded-2xl bg-surface-container-lowest border border-outline-variant/20 overflow-hidden shadow-xs">
                    <img src="{{ Storage::disk(config('filesystems.uploads'))->url($gallery->image_path) }}" alt="{{ $gallery->title }}" class="aspect-[4/3] w-full object-cover">
                    <div class="p-3">
                        <p class="text-xs font-bold text-on-surface truncate">{{ $gallery->title }}</p>
                        @if ($gallery->caption)
                            <p class="text-[11px] text-on-surface-variant truncate mt-0.5">{{ $gallery->caption }}</p>
                        @endif
                        <div class="mt-2 flex items-center justify-between">
                            <span class="text-[10px] text-outline font-medium">Urut: {{ $gallery->sort_order ?? 0 }}</span>
                            <form method="POST" action="{{ route('admin.master.galeri.destroy', $gallery) }}" onsubmit="return confirm('Hapus foto ini?')">
                                @csrf
                                <button type="submit" class="text-xs text-red-600 font-bold hover:underline">Hapus</button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-xs text-on-surface-variant col-span-full py-4 text-center">Belum ada foto di galeri.</p>
            @endforelse
        </div>
    </section>

    {{-- TAB 4: PENGUMUMAN --}}
    <section id="panel-pengumuman" class="tab-panel card space-y-4 hidden">
        <div class="flex items-center justify-between pb-3 border-b border-outline-variant/20">
            <div>
                <h2 class="text-base font-bold text-on-surface">Pengumuman Situs</h2>
                <p class="text-xs text-on-surface-variant">Kabar penting, pembukaan jalur, atau event khusus</p>
            </div>
        </div>

        {{-- Form Tambah Pengumuman --}}
        <form method="POST" action="{{ route('admin.master.pengumuman.store') }}" class="p-4 rounded-2xl bg-surface-container-low border border-outline-variant/30 space-y-3">
            @csrf
            <div class="flex flex-col sm:flex-row gap-3">
                <input name="title" placeholder="Judul pengumuman" required maxlength="100" class="field !mt-0 text-xs py-2.5 px-3 flex-1">
                <label class="text-xs font-bold text-on-surface flex items-center gap-2 cursor-pointer self-center">
                    <input type="checkbox" name="is_active" value="1" checked class="rounded border-outline-variant text-primary focus:ring-primary">
                    <span>Tampilkan di Beranda</span>
                </label>
            </div>
            <textarea name="body" placeholder="Isi pesan pengumuman..." required maxlength="1000" rows="3" class="field text-xs p-3"></textarea>
            <div class="flex justify-end">
                <button type="submit" class="btn-primary !py-2 !px-5 !text-xs">
                    <span class="material-symbols-outlined text-[16px]">add</span>
                    Terbitkan Pengumuman
                </button>
            </div>
        </form>

        {{-- List Pengumuman --}}
        <div class="space-y-3 pt-2">
            @foreach ($announcements as $announcement)
                <div class="p-4 rounded-2xl bg-surface-container-lowest border border-outline-variant/20 space-y-3">
                    <form method="POST" action="{{ route('admin.master.pengumuman.update', $announcement) }}" class="space-y-3">
                        @csrf
                        <div class="flex flex-col sm:flex-row gap-3">
                            <input name="title" value="{{ $announcement->title }}" required maxlength="100" class="field !mt-0 text-xs py-2 px-3 font-bold flex-1">
                            <label class="text-xs font-bold text-on-surface flex items-center gap-1.5 cursor-pointer self-center">
                                <input type="checkbox" name="is_active" value="1" {{ $announcement->is_active ? 'checked' : '' }} class="rounded border-outline-variant text-primary focus:ring-primary">
                                <span>Aktif</span>
                            </label>
                        </div>
                        <textarea name="body" required maxlength="1000" rows="2" class="field text-xs p-2.5">{{ $announcement->body }}</textarea>
                        <div class="flex items-center justify-between">
                            <button type="submit" class="btn-secondary !py-1.5 !px-3.5 !text-xs">Simpan Perubahan</button>
                        </div>
                    </form>
                    <div class="flex justify-end pt-2 border-t border-outline-variant/15">
                        <form method="POST" action="{{ route('admin.master.pengumuman.destroy', $announcement) }}" onsubmit="return confirm('Hapus pengumuman ini?')">
                            @csrf
                            <button type="submit" class="btn-danger-ghost !py-1 !px-2.5 !text-[11px]">Hapus</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- TAB 5: PENGATURAN UMUM --}}
    <section id="panel-pengaturan" class="tab-panel card space-y-5 hidden">
        <div class="flex items-center justify-between pb-3 border-b border-outline-variant/20">
            <div>
                <h2 class="text-base font-bold text-on-surface">Pengaturan Operasional Umum</h2>
                <p class="text-xs text-on-surface-variant">Konfigurasi kuota tiket, rekening transfer, dan batas waktu booking</p>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.pengaturan.update') }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @csrf

            <div class="sm:col-span-2">
                <label for="bank_account" class="block text-xs font-bold text-on-surface mb-1">Informasi Rekening Bank Tujuan Transfer</label>
                <input id="bank_account" name="bank_account" value="{{ $settings['bank_account'] ?? '' }}"
                       class="field text-xs py-2.5 px-3" placeholder="Contoh: BCA 1234567890 a.n. Pengelola Wisata Pakkalolo">
                <p class="text-[11px] text-on-surface-variant mt-1">Ditampilkan kepada pengunjung pada halaman pemesanan dan e-ticket.</p>
            </div>

            <div>
                <label for="default_ticket_quota" class="block text-xs font-bold text-on-surface mb-1">Kuota Tiket Masuk Default / Hari</label>
                <input type="number" id="default_ticket_quota" name="default_ticket_quota" value="{{ $settings['default_ticket_quota'] ?? '200' }}" min="0"
                       class="field text-xs py-2.5 px-3">
                <p class="text-[11px] text-on-surface-variant mt-1">Batas kuota harian standar sebelum disesuaikan di kalender.</p>
            </div>

            <div>
                <label for="booking_expiry_hours" class="block text-xs font-bold text-on-surface mb-1">Batas Waktu Bayar Sebelum Expired (Jam)</label>
                <input type="number" id="booking_expiry_hours" name="booking_expiry_hours" value="{{ $settings['booking_expiry_hours'] ?? '2' }}" min="1"
                       class="field text-xs py-2.5 px-3">
                <p class="text-[11px] text-on-surface-variant mt-1">Booking pending akan kedaluwarsa setelah jam ini.</p>
            </div>

            <div>
                <label for="booking_window_days" class="block text-xs font-bold text-on-surface mb-1">Jangka Waktu Pemesanan ke Depan (Hari)</label>
                <input type="number" id="booking_window_days" name="booking_window_days" value="{{ $settings['booking_window_days'] ?? '30' }}" min="1"
                       class="field text-xs py-2.5 px-3">
                <p class="text-[11px] text-on-surface-variant mt-1">Maksimal hari ke depan yang dapat dipesan pengunjung.</p>
            </div>

            <div class="sm:col-span-2 pt-3 border-t border-outline-variant/20 flex justify-end">
                <button type="submit" class="btn-primary !py-2.5 !px-6 !text-xs">
                    <span class="material-symbols-outlined text-[16px]">save</span>
                    Simpan Pengaturan
                </button>
            </div>
        </form>
    </section>

    <script>
        function switchTab(tabKey) {
            document.querySelectorAll('.tab-panel').forEach(el => el.classList.add('hidden'));
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('bg-primary-container', 'text-on-primary', 'shadow-xs');
                btn.classList.add('bg-surface-container', 'text-on-surface-variant');
            });

            const panel = document.getElementById('panel-' + tabKey);
            const btn = document.getElementById('tab-btn-' + tabKey);
            if (panel) panel.classList.remove('hidden');
            if (btn) {
                btn.classList.remove('bg-surface-container', 'text-on-surface-variant');
                btn.classList.add('bg-primary-container', 'text-on-primary', 'shadow-xs');
            }
        }
    </script>
</x-admin-layout>
