<x-public-layout title="Tiket Saya (Offline)">
    <div class="mx-auto max-w-2xl space-y-8">
        <header class="border-b border-outline-variant/40 pb-6">
            <h1 class="font-display text-3xl font-semibold tracking-tight text-on-surface sm:text-5xl">
                Tiket Saya
            </h1>
            <p class="mt-2 text-sm leading-relaxed text-on-surface-variant">
                Daftar e-tiket yang pernah dibuka pada perangkat ini tersimpan otomatis secara lokal dan tetap dapat diakses tanpa sinyal internet di pos gerbang.
            </p>
        </header>

        {{-- Quick Lookup by Booking Code --}}
        <section class="rounded-2xl border border-outline-variant/40 bg-sand/60 p-5"
                 x-data="{
                     kode: '',
                     bukaTiket() {
                         const clean = this.kode.trim().toUpperCase();
                         if (clean) {
                             window.location.href = '/ticket/' + encodeURIComponent(clean);
                         }
                     }
                 }">
            <form @submit.prevent="bukaTiket()" class="flex flex-col gap-3 sm:flex-row sm:items-end">
                <div class="flex-1">
                    <label for="lookup-code" class="block text-xs font-bold text-on-surface mb-1">Cari dengan Kode Booking</label>
                    <input id="lookup-code" type="text" x-model="kode" placeholder="Contoh: PKL-XXXXXXXX"
                           class="field !mt-0 font-mono uppercase">
                </div>
                <button type="submit" class="btn-secondary !py-2.5 !px-5 !text-xs shrink-0">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">search</span>
                    Buka E-Tiket
                </button>
            </form>
        </section>

        {{-- Container rendered by JavaScript (eticket.js) --}}
        <div data-my-tickets class="space-y-3.5"></div>

        {{-- Fallback when no tickets are saved --}}
        <div data-no-tickets class="card py-14 text-center space-y-4">
            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-surface-container-low text-primary">
                <span class="material-symbols-outlined text-[28px]" aria-hidden="true">confirmation_number</span>
            </div>
            <div>
                <h2 class="text-base font-bold text-on-surface">Belum Ada E-Tiket Tersimpan di Peramban Ini</h2>
                <p class="mx-auto mt-1 max-w-md text-xs leading-relaxed text-on-surface-variant sm:text-sm">
                    Setelah memesan tiket, buka halaman e-tiket satu kali agar tersimpan di memori offline perangkat ini. Jika Anda memesan menggunakan akun, lihat daftar lengkapnya di menu Akun.
                </p>
            </div>
            <div class="flex flex-wrap justify-center gap-3 pt-1">
                <a href="{{ route('booking.create') }}" class="btn-primary !py-2.5 !px-5 !text-xs">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">add</span>
                    Pesan Tiket Kunjungan
                </a>
                @auth
                    @if (auth()->user()->role === 'customer')
                        <a href="{{ route('akun.index') }}" class="btn-secondary !py-2.5 !px-5 !text-xs">Lihat Riwayat Akun</a>
                    @endif
                @endauth
            </div>
        </div>
    </div>
</x-public-layout>
