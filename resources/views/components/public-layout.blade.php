@props([
    'full' => false,
    'title' => null,
    'description' => 'Reservasi tiket masuk, gazebo, dan area berkemah resmi Objek Wisata Alam Pakkalolo di Kecamatan Bua, Kabupaten Luwu, Sulawesi Selatan.',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ $description }}">

    <title>{{ $title ? $title.' — '.config('app.name', 'Wisata Pakkalolo') : config('app.name', 'Wisata Pakkalolo').' — Wisata Alam Sungai & Perbukitan Luwu' }}</title>

    <link rel="icon" type="image/png" href="{{ asset('icons/icon-192.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('icons/icon-192.png') }}">
    <link rel="manifest" href="{{ route('manifest') }}">
    <meta name="theme-color" content="#0f5238">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400..700;1,9..144,400..600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface font-sans text-on-surface antialiased min-h-screen flex flex-col pb-[calc(4.25rem+env(safe-area-inset-bottom))] md:pb-0">
    <a href="#main-content" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-full focus:bg-primary focus:px-4 focus:py-2 focus:text-xs focus:font-bold focus:text-on-primary">
        Lewati ke konten utama
    </a>

    {{-- Header --}}
    <header class="sticky top-0 z-30 w-full border-b border-outline-variant/40 bg-surface/95 pt-[env(safe-area-inset-top)] backdrop-blur-md"
            x-data="{ open: false }" @keydown.escape.window="open = false" @click.outside="open = false">
        <nav class="mx-auto flex h-[4.25rem] max-w-6xl items-center justify-between gap-3 px-4 sm:px-6" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="group flex min-w-0 items-center gap-2.5 rounded-xl py-1 text-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary text-on-primary transition-transform duration-300 group-hover:scale-[1.04]">
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">forest</span>
                </span>
                <span class="flex min-w-0 flex-col">
                    <span class="truncate font-display text-xl font-semibold leading-none tracking-tight text-primary sm:text-2xl">Pakkalolo</span>
                    <span class="mt-1 hidden text-[10px] font-semibold tracking-wide text-on-surface-variant sm:block">Kec. Bua &middot; Kab. Luwu</span>
                </span>
            </a>

            {{-- Desktop Navigation --}}
            <div class="hidden items-center gap-1 text-sm lg:flex">
                <a href="{{ route('home') }}"
                   class="rounded-full px-3.5 py-2 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary {{ request()->routeIs('home') ? 'bg-primary-fixed/60 font-bold text-primary' : 'font-medium text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                    Beranda
                </a>
                <a href="{{ route('informasi') }}"
                   class="rounded-full px-3.5 py-2 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary {{ request()->routeIs('informasi') ? 'bg-primary-fixed/60 font-bold text-primary' : 'font-medium text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                    Informasi
                </a>
                <a href="{{ route('tarif') }}"
                   class="rounded-full px-3.5 py-2 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary {{ request()->routeIs('tarif') ? 'bg-primary-fixed/60 font-bold text-primary' : 'font-medium text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                    Tarif &amp; Paket
                </a>
                <a href="{{ route('galeri') }}"
                   class="rounded-full px-3.5 py-2 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary {{ request()->routeIs('galeri') ? 'bg-primary-fixed/60 font-bold text-primary' : 'font-medium text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                    Galeri
                </a>
            </div>

            {{-- Right Actions --}}
            <div class="flex items-center gap-1.5 sm:gap-2">
                @auth
                    @if (auth()->user()->role === 'operator')
                        <a href="{{ route('operator.index') }}" aria-label="Buka Pos Gerbang" class="inline-flex h-10 w-10 shrink-0 items-center justify-center gap-1.5 rounded-full bg-secondary-container text-on-secondary-container text-xs font-bold transition-colors hover:bg-secondary-fixed sm:h-auto sm:w-auto sm:px-3.5 sm:py-2">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">qr_code_scanner</span>
                            <span class="hidden sm:inline">Gerbang</span>
                        </a>
                    @elseif (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" aria-label="Buka Dasbor Admin" class="inline-flex h-10 w-10 shrink-0 items-center justify-center gap-1.5 rounded-full bg-primary-container text-on-primary text-xs font-bold transition-colors hover:bg-primary sm:h-auto sm:w-auto sm:px-3.5 sm:py-2">
                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">admin_panel_settings</span>
                            <span class="hidden sm:inline">Dasbor</span>
                        </a>
                    @else
                        <a href="{{ route('tiket-saya') }}" class="hidden md:inline-flex items-center gap-1.5 rounded-full px-3.5 py-2 text-xs font-semibold transition-colors {{ request()->routeIs('tiket-saya') ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-surface-container text-on-surface hover:bg-surface-container-high' }}">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">receipt_long</span>
                            Tiket Saya
                        </a>
                        <a href="{{ route('akun.index') }}" aria-label="Buka akun wisatawan" class="hidden sm:inline-flex items-center gap-1.5 rounded-full px-3.5 py-2 text-xs font-bold transition-colors {{ request()->routeIs('akun.*') ? 'bg-primary text-on-primary' : 'bg-primary-fixed/60 text-primary hover:bg-primary-fixed' }}">
                            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">account_circle</span>
                            Akun
                        </a>
                    @endif

                    <a href="{{ route('booking.create') }}" class="hidden lg:inline-flex items-center gap-1.5 rounded-full bg-primary px-4 py-2 text-xs font-bold text-on-primary shadow-sm transition-colors hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">confirmation_number</span>
                        Pesan Tiket
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" aria-label="Keluar dari akun" title="Keluar" class="inline-flex h-10 w-10 items-center justify-center rounded-full text-on-surface-variant transition-colors hover:bg-red-50 hover:text-red-700 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">logout</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('tiket-saya') }}" class="hidden md:inline-flex items-center gap-1.5 rounded-full px-3.5 py-2 text-xs font-semibold transition-colors {{ request()->routeIs('tiket-saya') ? 'bg-primary-fixed text-on-primary-fixed' : 'bg-surface-container text-on-surface hover:bg-surface-container-high' }}">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">receipt_long</span>
                        Tiket Saya
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex h-10 items-center gap-1.5 rounded-full border border-outline-variant/70 bg-surface-container-lowest px-3.5 sm:px-4 text-xs font-bold text-primary transition-colors hover:border-primary/40 hover:bg-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">login</span>
                        Masuk
                    </a>
                    <a href="{{ route('booking.create') }}" class="hidden sm:inline-flex items-center gap-1.5 rounded-full bg-primary px-4 py-2.5 text-xs font-bold text-on-primary shadow-sm transition-colors hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">confirmation_number</span>
                        Pesan Tiket
                    </a>
                @endauth

                {{-- Menu seluler / tablet --}}
                <button type="button" @click="open = !open" :aria-expanded="open" aria-controls="public-menu"
                        :aria-label="open ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
                        class="lg:hidden inline-flex h-10 w-10 items-center justify-center rounded-full text-on-surface-variant transition-colors hover:bg-surface-container-low focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                    <span class="material-symbols-outlined text-[24px]" aria-hidden="true" x-text="open ? 'close' : 'menu'">menu</span>
                </button>
            </div>
        </nav>

        {{-- Navigasi seluler & tablet --}}
        <div id="public-menu" x-show="open" x-cloak
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 -translate-y-1"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="lg:hidden border-t border-outline-variant/40 bg-surface shadow-lg">
            <nav class="mx-auto max-w-6xl px-4 sm:px-6 py-4 flex flex-col gap-1" aria-label="Navigasi seluler">
                <a href="{{ route('home') }}" class="flex h-11 items-center gap-3 rounded-xl px-3.5 text-sm {{ request()->routeIs('home') ? 'bg-primary-fixed/60 text-primary font-bold' : 'font-medium text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">nature_people</span>
                    Beranda
                </a>
                <a href="{{ route('informasi') }}" class="flex h-11 items-center gap-3 rounded-xl px-3.5 text-sm {{ request()->routeIs('informasi') ? 'bg-primary-fixed/60 text-primary font-bold' : 'font-medium text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">info</span>
                    Informasi Kawasan
                </a>
                <a href="{{ route('tarif') }}" class="flex h-11 items-center gap-3 rounded-xl px-3.5 text-sm {{ request()->routeIs('tarif') ? 'bg-primary-fixed/60 text-primary font-bold' : 'font-medium text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">payments</span>
                    Tarif &amp; Paket Fasilitas
                </a>
                <a href="{{ route('galeri') }}" class="flex h-11 items-center gap-3 rounded-xl px-3.5 text-sm {{ request()->routeIs('galeri') ? 'bg-primary-fixed/60 text-primary font-bold' : 'font-medium text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">photo_library</span>
                    Galeri Destinasi
                </a>
                @if (! in_array(auth()->user()->role ?? null, ['admin', 'operator']))
                    <a href="{{ route('tiket-saya') }}" class="flex h-11 items-center gap-3 rounded-xl px-3.5 text-sm {{ request()->routeIs('tiket-saya') ? 'bg-primary-fixed/60 text-primary font-bold' : 'font-medium text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">receipt_long</span>
                        Tiket Saya (Offline)
                    </a>
                @endif
                @auth
                    @if (auth()->user()->role === 'customer')
                        <a href="{{ route('akun.index') }}" class="flex h-11 items-center gap-3 rounded-xl px-3.5 text-sm {{ request()->routeIs('akun.*') ? 'bg-primary-fixed/60 text-primary font-bold' : 'font-medium text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">account_circle</span>
                            Akun &amp; Riwayat Booking
                        </a>
                        <a href="{{ route('profile.edit') }}" class="flex h-11 items-center gap-3 rounded-xl px-3.5 text-sm {{ request()->routeIs('profile.*') ? 'bg-primary-fixed/60 text-primary font-bold' : 'font-medium text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">manage_accounts</span>
                            Pengaturan Profil
                        </a>
                    @endif
                @else
                    <div class="my-1 border-t border-outline-variant/30"></div>
                    <a href="{{ route('login') }}" class="flex h-11 items-center gap-3 rounded-xl px-3.5 text-sm {{ request()->routeIs('login') ? 'bg-primary-fixed/60 text-primary font-bold' : 'font-medium text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">login</span>
                        Masuk Akun
                    </a>
                    <a href="{{ route('register') }}" class="flex h-11 items-center gap-3 rounded-xl px-3.5 text-sm {{ request()->routeIs('register') ? 'bg-primary-fixed/60 text-primary font-bold' : 'font-medium text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">person_add</span>
                        Daftar Akun Wisatawan
                    </a>
                @endauth
                <a href="{{ route('booking.create') }}" class="btn-primary mt-2 !py-3 text-sm">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">confirmation_number</span>
                    Pesan Tiket Kunjungan
                </a>
            </nav>
        </div>
    </header>

    {{-- Main Content --}}
    <main id="main-content" class="{{ $full ? 'w-full flex-1' : 'mx-auto w-full max-w-6xl flex-1 px-4 py-8 sm:px-6 sm:py-12' }}">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="{{ $full ? '' : 'mt-12' }} border-t border-outline-variant/40 bg-surface-container-low">
        <div class="mx-auto grid max-w-6xl gap-10 px-4 py-14 sm:px-6 md:grid-cols-2 lg:grid-cols-12">
            <div class="lg:col-span-5">
                <div class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-primary text-on-primary">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">forest</span>
                    </span>
                    <span class="font-display text-2xl font-semibold tracking-tight text-primary">Pakkalolo</span>
                </div>
                <p class="mt-4 max-w-sm text-sm leading-relaxed text-on-surface-variant">
                    Destinasi wisata alam sungai berbatu, perbukitan hijau, lintasan zipline, gazebo keluarga, dan area berkemah di Kecamatan Bua, Kabupaten Luwu, Sulawesi Selatan.
                </p>
                <a href="https://maps.app.goo.gl/qcmzxHH7UipfpHSU7" target="_blank" rel="noopener noreferrer"
                   class="mt-4 inline-flex items-center gap-1.5 text-xs font-bold text-primary hover:underline">
                    <span class="material-symbols-outlined text-[16px]" aria-hidden="true">location_on</span>
                    Kec. Bua, Kabupaten Luwu &mdash; Petunjuk Arah
                </a>
            </div>

            <div class="lg:col-span-2">
                <h2 class="text-xs font-bold text-on-surface">Jelajahi</h2>
                <ul class="mt-3.5 space-y-2.5 text-sm text-on-surface-variant">
                    <li><a href="{{ route('home') }}" class="transition-colors hover:text-primary">Beranda</a></li>
                    <li><a href="{{ route('informasi') }}" class="transition-colors hover:text-primary">Profil &amp; Informasi</a></li>
                    <li><a href="{{ route('tarif') }}" class="transition-colors hover:text-primary">Tarif &amp; Fasilitas</a></li>
                    <li><a href="{{ route('galeri') }}" class="transition-colors hover:text-primary">Galeri Foto</a></li>
                </ul>
            </div>

            <div class="lg:col-span-2">
                <h2 class="text-xs font-bold text-on-surface">Tiket &amp; Akun</h2>
                <ul class="mt-3.5 space-y-2.5 text-sm text-on-surface-variant">
                    <li><a href="{{ route('booking.create') }}" class="font-semibold text-primary hover:underline">Pesan Tiket</a></li>
                    <li><a href="{{ route('tiket-saya') }}" class="transition-colors hover:text-primary">Tiket Saya</a></li>
                    @auth
                        @if (auth()->user()->role === 'admin')
                            <li><a href="{{ route('admin.dashboard') }}" class="transition-colors hover:text-primary">Dasbor Admin</a></li>
                        @elseif (auth()->user()->role === 'operator')
                            <li><a href="{{ route('operator.index') }}" class="transition-colors hover:text-primary">Pos Gerbang</a></li>
                        @else
                            <li><a href="{{ route('akun.index') }}" class="transition-colors hover:text-primary">Riwayat Booking</a></li>
                            <li><a href="{{ route('profile.edit') }}" class="transition-colors hover:text-primary">Pengaturan Profil</a></li>
                        @endif
                    @else
                        <li><a href="{{ route('login') }}" class="transition-colors hover:text-primary">Masuk Akun</a></li>
                        <li><a href="{{ route('register') }}" class="transition-colors hover:text-primary">Daftar Wisatawan</a></li>
                    @endauth
                </ul>
            </div>

            <div class="lg:col-span-3">
                <h2 class="text-xs font-bold text-on-surface">Informasi Kunjungan</h2>
                <dl class="mt-3.5 space-y-2.5 text-sm">
                    <div class="flex items-baseline justify-between gap-2 border-b border-outline-variant/30 pb-2">
                        <dt class="text-on-surface-variant">Jam Buka</dt>
                        <dd class="font-semibold tabular-nums text-on-surface">08:00&ndash;17:00 WITA</dd>
                    </div>
                    <div class="flex items-baseline justify-between gap-2 border-b border-outline-variant/30 pb-2">
                        <dt class="text-on-surface-variant">Sistem Tiket</dt>
                        <dd class="font-semibold text-primary">E-Tiket QR Offline</dd>
                    </div>
                    <div class="flex items-baseline justify-between gap-2">
                        <dt class="text-on-surface-variant">Metode Bayar</dt>
                        <dd class="font-semibold text-on-surface">Transfer Resmi</dd>
                    </div>
                </dl>
            </div>
        </div>

        <div class="border-t border-outline-variant/30 px-4 py-5 sm:px-6">
            <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-2 text-xs text-on-surface-variant sm:flex-row">
                <p>&copy; {{ now()->year }} {{ config('app.name', 'Wisata Pakkalolo') }} &mdash; Objek Wisata Alam Kabupaten Luwu, Sulawesi Selatan.</p>
                <p class="text-[11px]">Reservasi Resmi &amp; E-Tiket Terverifikasi</p>
            </div>
        </div>
    </footer>

    {{-- Bottom Mobile Navigation Bar --}}
    <nav class="md:hidden fixed bottom-0 left-0 right-0 z-40 border-t border-outline-variant/40 bg-surface/95 backdrop-blur-xl pb-[env(safe-area-inset-bottom)]" aria-label="Navigasi ponsel">
        <div class="flex h-16 items-center justify-around px-1">
            <a href="{{ route('home') }}" class="relative flex min-w-[56px] h-12 flex-col items-center justify-center gap-0.5 rounded-xl transition-colors {{ request()->routeIs('home') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-primary' }}">
                @if (request()->routeIs('home'))
                    <span class="absolute top-0 h-0.5 w-6 rounded-full bg-primary"></span>
                @endif
                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">nature_people</span>
                <span class="text-[10px] leading-none">Beranda</span>
            </a>
            <a href="{{ route('informasi') }}" class="relative flex min-w-[56px] h-12 flex-col items-center justify-center gap-0.5 rounded-xl transition-colors {{ request()->routeIs('informasi') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-primary' }}">
                @if (request()->routeIs('informasi'))
                    <span class="absolute top-0 h-0.5 w-6 rounded-full bg-primary"></span>
                @endif
                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">info</span>
                <span class="text-[10px] leading-none">Informasi</span>
            </a>
            <a href="{{ route('booking.create') }}" class="flex min-w-[64px] flex-col items-center justify-center gap-0.5">
                <span class="flex h-9 w-12 items-center justify-center rounded-full {{ request()->routeIs('booking*') ? 'bg-primary text-on-primary shadow-sm' : 'bg-primary-fixed text-on-primary-fixed' }} transition-colors">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">confirmation_number</span>
                </span>
                <span class="text-[10px] font-bold leading-none text-primary">Pesan</span>
            </a>
            <a href="{{ route('tarif') }}" class="relative flex min-w-[56px] h-12 flex-col items-center justify-center gap-0.5 rounded-xl transition-colors {{ request()->routeIs('tarif') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-primary' }}">
                @if (request()->routeIs('tarif'))
                    <span class="absolute top-0 h-0.5 w-6 rounded-full bg-primary"></span>
                @endif
                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">payments</span>
                <span class="text-[10px] leading-none">Tarif</span>
            </a>
            @if (! in_array(auth()->user()->role ?? null, ['admin', 'operator']))
                <a href="{{ route('tiket-saya') }}" class="relative flex min-w-[56px] h-12 flex-col items-center justify-center gap-0.5 rounded-xl transition-colors {{ request()->routeIs('tiket-saya') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-primary' }}">
                    @if (request()->routeIs('tiket-saya'))
                        <span class="absolute top-0 h-0.5 w-6 rounded-full bg-primary"></span>
                    @endif
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">receipt_long</span>
                    <span class="text-[10px] leading-none">Tiket Saya</span>
                </a>
            @endif
        </div>
    </nav>
</body>
</html>
