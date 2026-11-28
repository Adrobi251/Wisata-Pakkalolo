<x-public-layout>
    <div class="space-y-6">
        {{-- Header --}}
        <div>
            <div class="inline-flex items-center gap-1.5 text-primary mb-1">
                <span class="material-symbols-outlined text-[18px]">photo_library</span>
                <span class="text-xs font-bold uppercase tracking-wider">Potret Wisata</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-on-surface tracking-tight">Galeri Pesona Pakkalolo</h1>
            <p class="text-xs sm:text-sm text-on-surface-variant mt-0.5">Dokumentasi lanskap alam, area kemah, dan pemandangan danau bukit Luwu.</p>
        </div>

        {{-- Gallery Grid --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse ($galleries as $gallery)
                <figure class="group relative overflow-hidden rounded-3xl bg-surface-container-lowest border border-outline-variant/30 shadow-xs hover:shadow-md transition-all">
                    <div class="aspect-[4/3] w-full overflow-hidden relative">
                        <img src="{{ Storage::disk(config('filesystems.uploads'))->url($gallery->image_path) }}" alt="{{ $gallery->title }}" loading="lazy"
                             class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                        <figcaption class="absolute inset-x-0 bottom-0 p-4 text-white">
                            <h2 class="font-bold text-sm leading-snug drop-shadow-sm">{{ $gallery->title }}</h2>
                            @if ($gallery->caption)
                                <p class="text-xs text-white/80 line-clamp-2 mt-0.5">{{ $gallery->caption }}</p>
                            @endif
                        </figcaption>
                    </div>
                </figure>
            @empty
                <div class="card text-center py-12 col-span-full">
                    <span class="material-symbols-outlined text-outline text-[48px]">photo_library</span>
                    <p class="font-bold text-sm text-on-surface mt-2">Galeri belum tersedia</p>
                    <p class="text-xs text-on-surface-variant mt-1">Foto-foto pesona Pakkalolo akan segera diunggah oleh pengelola.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-public-layout>
