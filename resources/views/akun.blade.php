<x-public-layout title="Akun Wisatawan">
    <div class="mx-auto max-w-4xl space-y-8">
        <header class="flex flex-col justify-between gap-4 border-b border-outline-variant/40 pb-6 sm:flex-row sm:items-end">
            <div>
                <h1 class="font-display text-3xl font-semibold tracking-tight text-on-surface sm:text-5xl">
                    Akun Saya
                </h1>
                <p class="mt-2 text-sm text-on-surface-variant">
                    Kelola profil pemesan dan pantau seluruh riwayat reservasi tiket kunjungan Anda.
                </p>
            </div>
            <a href="{{ route('booking.create') }}" class="btn-primary self-start sm:self-auto">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">confirmation_number</span>
                Pesan Tiket Baru
            </a>
        </header>

        {{-- Profile Summary Card --}}
        <section class="rounded-2xl border border-outline-variant/40 bg-surface-container-lowest p-6">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-4 min-w-0">
                    <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-primary text-on-primary font-display text-xl font-semibold">
                        {{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="min-w-0">
                        <h2 class="truncate text-lg font-bold text-on-surface">{{ auth()->user()->name }}</h2>
                        <p class="break-all text-xs text-on-surface-variant">{{ auth()->user()->email }}</p>
                        <p class="mt-0.5 text-xs font-medium text-on-surface-variant">
                            {{ auth()->user()->phone ?: 'Nomor WhatsApp belum ditambahkan' }}
                        </p>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <a href="{{ route('profile.edit') }}" class="btn-secondary !py-2 !px-4 !text-xs">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">manage_accounts</span>
                        Edit Profil
                    </a>
                    <a href="{{ route('tiket-saya') }}" class="btn-secondary !py-2 !px-4 !text-xs">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">receipt_long</span>
                        Tiket Offline
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn-danger-ghost !py-2 !px-4 !text-xs">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">logout</span>
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        </section>

        {{-- Booking History --}}
        <section class="space-y-4">
            <div class="flex items-baseline justify-between gap-3">
                <h2 class="font-display text-2xl font-semibold text-on-surface">Riwayat Reservasi</h2>
                <span class="text-xs font-semibold tabular-nums text-on-surface-variant">{{ $bookings->total() }} pesanan</span>
            </div>

            @forelse ($bookings as $booking)
                @php
                    $statusClass = match ($booking->status) {
                        'paid' => 'bg-primary-fixed text-on-primary-fixed',
                        'checked_in' => 'bg-secondary-container text-on-secondary-container',
                        'cancelled', 'expired', 'no_show' => 'bg-red-100 text-red-800',
                        default => 'bg-sand text-primary',
                    };
                    $statusLabel = match ($booking->status) {
                        'pending' => 'Menunggu Pembayaran',
                        'paid' => 'Lunas · Siap Kunjungan',
                        'checked_in' => 'Sudah Check-In',
                        'cancelled' => 'Dibatalkan',
                        'expired' => 'Kedaluwarsa',
                        'no_show' => 'Tidak Hadir',
                        default => ucfirst($booking->status),
                    };
                @endphp

                <a href="{{ route('ticket.show', $booking) }}"
                   class="group flex flex-col gap-4 rounded-2xl border border-outline-variant/40 bg-surface-container-lowest p-5 transition-colors hover:border-primary/50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary sm:flex-row sm:items-center sm:justify-between">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2.5">
                            <span class="font-mono text-base font-bold tracking-wider text-primary">{{ $booking->code }}</span>
                            <span class="rounded-full px-2.5 py-0.5 text-[11px] font-bold {{ $statusClass }}">{{ $statusLabel }}</span>
                        </div>
                        <p class="mt-1.5 text-xs text-on-surface-variant sm:text-sm">
                            Kunjungan <strong class="text-on-surface">{{ $booking->visit_date->isoFormat('dddd, D MMMM Y') }}</strong>
                            &middot; {{ $booking->items_count }} jenis item
                        </p>
                    </div>

                    <div class="flex items-center justify-between gap-3 border-t border-outline-variant/25 pt-3 sm:border-0 sm:pt-0 sm:justify-end">
                        <span class="font-display text-xl font-semibold tabular-nums text-on-surface">
                            Rp {{ number_format($booking->total_amount, 0, ',', '.') }}
                        </span>
                        <span class="inline-flex items-center gap-1 text-xs font-bold text-primary">
                            <span class="sm:hidden">Buka Tiket</span>
                            <span class="material-symbols-outlined text-[20px] transition-transform group-hover:translate-x-0.5" aria-hidden="true">chevron_right</span>
                        </span>
                    </div>
                </a>
            @empty
                <div class="card py-14 text-center space-y-4">
                    <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-surface-container-low text-primary">
                        <span class="material-symbols-outlined text-[28px]" aria-hidden="true">confirmation_number</span>
                    </div>
                    <div>
                        <h3 class="text-base font-bold text-on-surface">Belum Ada Riwayat Reservasi</h3>
                        <p class="mx-auto mt-1 max-w-sm text-xs leading-relaxed text-on-surface-variant sm:text-sm">
                            Pesanan tiket dan sewa fasilitas yang Anda buat menggunakan akun ini akan tersimpan rapi di halaman ini.
                        </p>
                    </div>
                    <a href="{{ route('booking.create') }}" class="btn-primary !py-2.5 !px-5 !text-xs inline-flex">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">add</span>
                        Mulai Pesan Tiket
                    </a>
                </div>
            @endforelse

            @if ($bookings->hasPages())
                <div class="pt-2">{{ $bookings->links() }}</div>
            @endif
        </section>
    </div>
</x-public-layout>
