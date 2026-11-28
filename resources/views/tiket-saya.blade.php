<x-public-layout>
    <div class="max-w-2xl mx-auto space-y-6">
        <div>
            <div class="inline-flex items-center gap-1.5 text-primary mb-1">
                <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                <span class="text-xs font-bold uppercase tracking-wider">Penyimpanan Lokal</span>
            </div>
            <h1 class="text-2xl font-extrabold text-on-surface tracking-tight">E-Tiket Tersimpan di Perangkat</h1>
            <p class="text-xs sm:text-sm text-on-surface-variant mt-0.5">Semua e-tiket yang pernah Anda buka di peramban ini disimpan secara otomatis dan dapat dibuka tanpa koneksi internet.</p>
        </div>

        {{-- Container rendered by JavaScript --}}
        <div data-my-tickets class="space-y-3"></div>

        {{-- Fallback when no tickets are saved --}}
        <div data-no-tickets class="card text-center py-10 space-y-3">
            <div class="w-12 h-12 rounded-2xl bg-surface-container-low flex items-center justify-center text-primary mx-auto">
                <span class="material-symbols-outlined text-[28px]">confirmation_number</span>
            </div>
            <div>
                <h2 class="text-sm font-bold text-on-surface">Belum Ada E-Tiket Tersimpan</h2>
                <p class="text-xs text-on-surface-variant max-w-sm mx-auto mt-1">
                    Setelah melakukan pemesanan tiket, buka halaman e-ticket satu kali agar tiket tersimpan di penyimpanan offline peramban ini.
                </p>
            </div>
            <a href="{{ route('booking.create') }}" class="btn-primary !py-2.5 !px-5 !text-xs inline-flex">
                <span class="material-symbols-outlined text-[16px]">add</span>
                <span>Pesan Tiket Sekarang</span>
            </a>
        </div>
    </div>
</x-public-layout>
