<x-public-layout title="Galeri Destinasi">
    @php
        $lightboxItems = $galleries->map(fn ($g) => [
            'src' => Storage::disk(config('filesystems.uploads'))->url($g->image_path),
            'title' => $g->title,
            'caption' => $g->caption ?? '',
        ])->values();
    @endphp

    <div class="space-y-10"
         x-data="{
             items: @js($lightboxItems),
             activeIndex: null,
             open(idx) {
                 this.activeIndex = idx;
                 document.body.classList.add('overflow-hidden');
             },
             close() {
                 this.activeIndex = null;
                 document.body.classList.remove('overflow-hidden');
             },
             prev() {
                 if (this.activeIndex === null || !this.items.length) return;
                 this.activeIndex = (this.activeIndex - 1 + this.items.length) % this.items.length;
             },
             next() {
                 if (this.activeIndex === null || !this.items.length) return;
                 this.activeIndex = (this.activeIndex + 1) % this.items.length;
             }
         }"
         @keydown.escape.window="close()"
         @keydown.arrow-left.window="prev()"
         @keydown.arrow-right.window="next()">

        {{-- Editorial Header --}}
        <header class="flex flex-col justify-between gap-4 border-b border-outline-variant/40 pb-8 sm:flex-row sm:items-end">
            <div>
                <h1 class="font-display text-4xl font-semibold leading-[1.06] tracking-tight text-on-surface sm:text-5xl">
                    Galeri Pesona Pakkalolo
                </h1>
                <p class="mt-3 max-w-2xl text-sm leading-relaxed text-on-surface-variant sm:text-base">
                    Dokumentasi lanskap aliran sungai berbatu, perbukitan hijau Kecamatan Bua, area berkemah, serta aktivitas pengunjung di kawasan wisata.
                </p>
            </div>
            @if ($galleries->isNotEmpty())
                <span class="shrink-0 self-start rounded-full bg-sand px-3.5 py-1.5 text-xs font-bold tabular-nums text-primary sm:self-auto">
                    {{ $galleries->count() }} foto dokumentasi
                </span>
            @endif
        </header>

        {{-- Gallery Grid --}}
        @if ($galleries->isNotEmpty())
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($galleries as $gallery)
                    <figure class="group flex flex-col overflow-hidden border border-outline-variant/40 bg-surface-container-lowest p-2.5 transition-colors hover:border-primary/50">
                        <button type="button"
                                @click="open({{ $loop->index }})"
                                class="relative block aspect-[4/3] w-full overflow-hidden bg-sand text-left focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                            <img src="{{ Storage::disk(config('filesystems.uploads'))->url($gallery->image_path) }}"
                                 alt="{{ $gallery->title }}"
                                 loading="lazy"
                                 class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.04]">
                            <span class="absolute bottom-2.5 right-2.5 inline-flex h-8 w-8 items-center justify-center rounded-full bg-black/55 text-white opacity-0 backdrop-blur-sm transition-opacity group-hover:opacity-100">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">open_in_full</span>
                            </span>
                        </button>
                        <figcaption class="px-1 pb-1 pt-3">
                            <h2 class="text-sm font-bold leading-snug text-on-surface">{{ $gallery->title }}</h2>
                            @if ($gallery->caption)
                                <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-on-surface-variant">{{ $gallery->caption }}</p>
                            @endif
                        </figcaption>
                    </figure>
                @endforeach
            </div>

            {{-- Lightbox Viewer --}}
            <div x-show="activeIndex !== null" x-cloak
                 x-transition.opacity
                 class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 p-4 sm:p-8"
                 role="dialog" aria-modal="true" aria-label="Pratinjau foto galeri"
                 @click.self="close()">
                <button type="button" @click="close()" aria-label="Tutup pratinjau foto"
                        class="absolute right-4 top-4 inline-flex h-11 w-11 items-center justify-center rounded-full bg-white/10 text-white transition-colors hover:bg-white/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                    <span class="material-symbols-outlined text-[24px]" aria-hidden="true">close</span>
                </button>

                <template x-if="items.length > 1">
                    <button type="button" @click="prev()" aria-label="Foto sebelumnya"
                            class="absolute left-3 sm:left-6 inline-flex h-11 w-11 items-center justify-center rounded-full bg-white/10 text-white transition-colors hover:bg-white/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                        <span class="material-symbols-outlined text-[24px]" aria-hidden="true">chevron_left</span>
                    </button>
                </template>

                <template x-if="activeIndex !== null && items[activeIndex]">
                    <figure class="max-h-[88vh] max-w-4xl w-full flex flex-col items-center">
                        <img :src="items[activeIndex].src"
                             :alt="items[activeIndex].title"
                             class="max-h-[75vh] w-auto max-w-full object-contain shadow-2xl">
                        <figcaption class="mt-4 flex w-full max-w-2xl items-baseline justify-between gap-4 text-white">
                            <div>
                                <p class="text-base font-bold" x-text="items[activeIndex].title"></p>
                                <p x-show="items[activeIndex].caption" class="mt-1 text-xs text-white/75" x-text="items[activeIndex].caption"></p>
                            </div>
                            <span class="shrink-0 font-mono text-xs text-white/60" x-text="`${activeIndex + 1} / ${items.length}`"></span>
                        </figcaption>
                    </figure>
                </template>

                <template x-if="items.length > 1">
                    <button type="button" @click="next()" aria-label="Foto berikutnya"
                            class="absolute right-3 sm:right-6 inline-flex h-11 w-11 items-center justify-center rounded-full bg-white/10 text-white transition-colors hover:bg-white/20 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white">
                        <span class="material-symbols-outlined text-[24px]" aria-hidden="true">chevron_right</span>
                    </button>
                </template>
            </div>
        @else
            <div class="card py-16 text-center space-y-4">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-surface-container-low text-primary">
                    <span class="material-symbols-outlined text-[30px]" aria-hidden="true">photo_library</span>
                </div>
                <div>
                    <h2 class="text-base font-bold text-on-surface">Galeri belum tersedia</h2>
                    <p class="mx-auto mt-1 max-w-md text-xs leading-relaxed text-on-surface-variant sm:text-sm">
                        Dokumentasi foto terbaru kawasan Wisata Alam Pakkalolo sedang disiapkan oleh pengelola. Anda tetap dapat melihat informasi fasilitas atau memesan tiket kunjungan.
                    </p>
                </div>
                <div class="flex justify-center gap-3 pt-2">
                    <a href="{{ route('informasi') }}" class="btn-secondary !py-2.5 !px-5 text-xs">Informasi Kawasan</a>
                    <a href="{{ route('booking.create') }}" class="btn-primary !py-2.5 !px-5 text-xs">Pesan Tiket</a>
                </div>
            </div>
        @endif
    </div>
</x-public-layout>
