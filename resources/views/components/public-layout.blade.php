<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Wisata Pakkalolo') }}</title>

    <link rel="manifest" href="{{ route('manifest') }}">
    <meta name="theme-color" content="#0f5238">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface font-sans text-on-surface antialiased min-h-screen flex flex-col pb-[calc(4rem+env(safe-area-inset-bottom))] md:pb-0">
    {{-- Header --}}
    <header class="sticky top-0 z-30 w-full bg-surface/90 backdrop-blur-xl border-b border-outline-variant/30 shadow-[0_1px_8px_rgba(0,0,0,0.03)] pt-[env(safe-area-inset-top)]"
            x-data="{ open: false }" @keydown.escape.window="open = false" @click.outside="open = false">
        <nav class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="flex min-w-0 items-center gap-2.5 font-bold text-primary group focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary rounded-lg">
                <div class="w-9 h-9 shrink-0 rounded-xl bg-primary-fixed flex items-center justify-center text-on-primary-fixed shadow-xs group-hover:scale-105 transition-transform">
                    <span class="material-symbols-outlined text-[22px]">forest</span>
                </div>
                <div class="flex min-w-0 flex-col">
                    <span class="text-sm sm:text-lg font-bold tracking-tight text-primary leading-tight truncate">{{ config('app.name', 'Wisata Pakkalolo') }}</span>
                    <span class="text-[11px] font-medium text-on-surface-variant hidden sm:inline -mt-0.5">Kabupaten Luwu</span>
                </div>
            </a>

            {{-- Desktop Navigation --}}
            <div class="hidden lg:flex items-center gap-1 text-sm font-medium">
                <a href="{{ route('home') }}" class="px-3.5 py-2 rounded-full transition-colors {{ request()->routeIs('home') ? 'bg-primary-fixed/60 text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low' }}">Beranda</a>
                <a href="{{ route('informasi') }}" class="px-3.5 py-2 rounded-full transition-colors {{ request()->routeIs('informasi') ? 'bg-primary-fixed/60 text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low' }}">Informasi</a>
                <a href="{{ route('tarif') }}" class="px-3.5 py-2 rounded-full transition-colors {{ request()->routeIs('tarif') ? 'bg-primary-fixed/60 text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low' }}">Tarif</a>
                <a href="{{ route('galeri') }}" class="px-3.5 py-2 rounded-full transition-colors {{ request()->routeIs('galeri') ? 'bg-primary-fixed/60 text-primary font-bold' : 'text-on-surface-variant hover:text-on-surface hover:bg-surface-container-low' }}">Galeri</a>
                <a href="{{ route('booking.create') }}" class="ml-2 inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-primary-container text-on-primary font-semibold text-xs shadow-sm hover:bg-primary transition-all">
                    <span class="material-symbols-outlined text-[16px]">confirmation_number</span>
                    Pesan Tiket
                </a>
            </div>

            {{-- Auth / Profile Buttons --}}
            <div class="flex items-center gap-1.5 sm:gap-2">
                @auth
                    @if (auth()->user()->role === 'operator')
                        <a href="{{ route('operator.index') }}" aria-label="Buka Pos Gerbang" class="inline-flex h-10 w-10 shrink-0 items-center justify-center gap-1 rounded-full bg-secondary-container text-on-secondary-container text-xs font-semibold transition-colors hover:bg-secondary-fixed sm:h-auto sm:w-auto sm:px-3 sm:py-1.5">
                            <span class="material-symbols-outlined text-[18px] sm:text-[16px]">qr_code_scanner</span>
                            <span class="hidden sm:inline">Gerbang</span>
                        </a>
                    @elseif (auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" aria-label="Buka Dasbor Admin" class="inline-flex h-10 w-10 shrink-0 items-center justify-center gap-1 rounded-full bg-primary-container text-on-primary text-xs font-semibold transition-colors hover:bg-primary sm:h-auto sm:w-auto sm:px-3 sm:py-1.5">
                            <span class="material-symbols-outlined text-[18px] sm:text-[16px]">admin_panel_settings</span>
                            <span class="hidden sm:inline">Dasbor</span>
                        </a>
                    @else
                        <a href="{{ route('tiket-saya') }}" class="hidden sm:inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-surface-container text-on-surface text-xs font-semibold hover:bg-surface-container-high transition-colors">
                            <span class="material-symbols-outlined text-[16px]">receipt_long</span>
                            Tiket Saya
                        </a>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" aria-label="Keluar dari akun" class="inline-flex h-10 w-10 items-center justify-center rounded-full text-on-surface-variant hover:text-red-700 hover:bg-surface-container-low transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                            <span class="material-symbols-outlined text-[20px]">logout</span>
                        </button>
                    </form>
                @else
                    <a href="{{ route('tiket-saya') }}" class="hidden sm:inline-flex items-center gap-1 px-3 py-1.5 rounded-full bg-surface-container text-on-surface text-xs font-semibold hover:bg-surface-container-high transition-colors">
                        <span class="material-symbols-outlined text-[16px]">receipt_long</span>
                        Tiket Saya
                    </a>
                    <a href="{{ route('login') }}" class="inline-flex h-10 items-center gap-1 px-3.5 sm:px-4 rounded-full border border-primary-container/30 bg-surface-container-lowest text-primary text-xs font-bold hover:bg-primary-fixed/40 transition-colors">
                        <span class="material-symbols-outlined text-[16px]">login</span>
                        Masuk
                    </a>
                @endauth

                {{-- Menu seluler / tablet --}}
                <button type="button" @click="open = !open" :aria-expanded="open" aria-controls="public-menu"
                        :aria-label="open ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
                        class="lg:hidden inline-flex h-10 w-10 items-center justify-center rounded-full text-on-surface-variant hover:bg-surface-container-low transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                    <span class="material-symbols-outlined text-[24px]" x-text="open ? 'close' : 'menu'">menu</span>
                </button>
            </div>
        </nav>

        {{-- Navigasi seluler & tablet --}}
        <div id="public-menu" x-show="open" x-cloak
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 -translate-y-1"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="lg:hidden border-t border-outline-variant/30 bg-surface">
            <nav class="mx-auto max-w-6xl px-4 sm:px-6 py-3 flex flex-col gap-1" aria-label="Navigasi seluler">
                <a href="{{ route('home') }}" class="flex h-11 items-center gap-3 rounded-xl px-3 text-sm {{ request()->routeIs('home') ? 'bg-primary-fixed/60 text-primary font-bold' : 'font-medium text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                    <span class="material-symbols-outlined text-[20px]">nature_people</span>
                    Beranda
                </a>
                <a href="{{ route('informasi') }}" class="flex h-11 items-center gap-3 rounded-xl px-3 text-sm {{ request()->routeIs('informasi') ? 'bg-primary-fixed/60 text-primary font-bold' : 'font-medium text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                    <span class="material-symbols-outlined text-[20px]">info</span>
                    Informasi
                </a>
                <a href="{{ route('tarif') }}" class="flex h-11 items-center gap-3 rounded-xl px-3 text-sm {{ request()->routeIs('tarif') ? 'bg-primary-fixed/60 text-primary font-bold' : 'font-medium text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                    <span class="material-symbols-outlined text-[20px]">payments</span>
                    Tarif
                </a>
                <a href="{{ route('galeri') }}" class="flex h-11 items-center gap-3 rounded-xl px-3 text-sm {{ request()->routeIs('galeri') ? 'bg-primary-fixed/60 text-primary font-bold' : 'font-medium text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                    <span class="material-symbols-outlined text-[20px]">photo_library</span>
                    Galeri
                </a>
                @if (! in_array(auth()->user()->role ?? null, ['admin', 'operator']))
                    <a href="{{ route('tiket-saya') }}" class="flex h-11 items-center gap-3 rounded-xl px-3 text-sm {{ request()->routeIs('tiket-saya') ? 'bg-primary-fixed/60 text-primary font-bold' : 'font-medium text-on-surface-variant hover:bg-surface-container-low hover:text-on-surface' }}">
                        <span class="material-symbols-outlined text-[20px]">receipt_long</span>
                        Tiket Saya
                    </a>
                @endif
                <a href="{{ route('booking.create') }}" class="btn-primary mt-2 !py-3 text-sm">
                    <span class="material-symbols-outlined text-[18px]">confirmation_number</span>
                    Pesan Tiket
                </a>
            </nav>
        </div>
    </header>

    {{-- Main Content --}}
    <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 py-6">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="mt-12 border-t border-outline-variant/30 bg-surface-container-lowest">
        <div class="mx-auto grid max-w-6xl gap-8 px-4 sm:px-6 py-10 sm:grid-cols-3">
            <div>
                <p class="flex items-center gap-2 font-bold text-primary text-lg">
                    <span class="material-symbols-outlined text-primary text-[24px]">forest</span>
                    {{ config('app.name', 'Wisata Pakkalolo') }}
                </p>
                <p class="mt-2.5 text-sm text-on-surface-variant leading-relaxed">
                    Wisata alam perbukitan dengan panorama danau serta area berkemah di Kec. Bua, Kabupaten Luwu, Sulawesi Selatan.
                </p>
            </div>
            <div>
                <p class="text-sm font-bold uppercase tracking-wider text-primary">Navigasi Utama</p>
                <ul class="mt-3 space-y-2 text-sm text-on-surface-variant">
                    <li><a href="{{ route('home') }}" class="hover:text-primary transition-colors">Beranda Destinasi</a></li>
                    <li><a href="{{ route('informasi') }}" class="hover:text-primary transition-colors">Informasi &amp; Fasilitas</a></li>
                    <li><a href="{{ route('tarif') }}" class="hover:text-primary transition-colors">Tarif Tiket Masuk</a></li>
                    <li><a href="{{ route('galeri') }}" class="hover:text-primary transition-colors">Galeri Pesona</a></li>
                </ul>
            </div>
            <div>
                <p class="text-sm font-bold uppercase tracking-wider text-primary">Layanan Pengunjung</p>
                <ul class="mt-3 space-y-2 text-sm text-on-surface-variant">
                    <li><a href="{{ route('booking.create') }}" class="font-semibold text-primary hover:underline">Pesan Tiket Kunjungan</a></li>
                    <li><a href="{{ route('tiket-saya') }}" class="hover:text-primary transition-colors">Tiket Saya (Offline Ready)</a></li>
                    <li><a href="{{ route('login') }}" class="hover:text-primary transition-colors">Portal Staf / Pengelola</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-outline-variant/20 px-4 py-4 text-center text-xs text-on-surface-variant/80">
            &copy; {{ now()->year }} {{ config('app.name', 'Wisata Pakkalolo') }} &mdash; Objek Wisata Alam Luwu. Hak Cipta Dilindungi.
        </div>
    </footer>

    {{-- Bottom Mobile Navigation Bar (Fixed for Mobile) --}}
    <nav class="md:hidden fixed bottom-0 left-0 right-0 z-40 bg-surface/95 backdrop-blur-xl border-t border-outline-variant/30 shadow-[0_-2px_12px_rgba(27,67,50,0.06)] pb-[env(safe-area-inset-bottom)]" aria-label="Navigasi ponsel">
        <div class="flex justify-around items-center h-16 px-1">
            <a href="{{ route('home') }}" class="flex flex-col items-center justify-center gap-0.5 min-w-[56px] h-11 transition-colors {{ request()->routeIs('home') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-primary' }}">
                <span class="material-symbols-outlined text-[22px]">nature_people</span>
                <span class="text-[10px] font-medium leading-none">Beranda</span>
            </a>
            <a href="{{ route('informasi') }}" class="flex flex-col items-center justify-center gap-0.5 min-w-[56px] h-11 transition-colors {{ request()->routeIs('informasi') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-primary' }}">
                <span class="material-symbols-outlined text-[22px]">info</span>
                <span class="text-[10px] font-medium leading-none">Informasi</span>
            </a>
            <a href="{{ route('booking.create') }}" class="flex flex-col items-center justify-center gap-0.5 min-w-[56px] h-11 transition-colors {{ request()->routeIs('booking*') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-primary' }}">
                <span class="material-symbols-outlined text-[22px]">confirmation_number</span>
                <span class="text-[10px] font-medium leading-none">Pesan</span>
            </a>
            <a href="{{ route('tarif') }}" class="flex flex-col items-center justify-center gap-0.5 min-w-[56px] h-11 transition-colors {{ request()->routeIs('tarif') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-primary' }}">
                <span class="material-symbols-outlined text-[22px]">payments</span>
                <span class="text-[10px] font-medium leading-none">Tarif</span>
            </a>
            @if (! in_array(auth()->user()->role ?? null, ['admin', 'operator']))
                <a href="{{ route('tiket-saya') }}" class="flex flex-col items-center justify-center gap-0.5 min-w-[56px] h-11 transition-colors {{ request()->routeIs('tiket-saya') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-primary' }}">
                    <span class="material-symbols-outlined text-[22px]">receipt_long</span>
                    <span class="text-[10px] font-medium leading-none">Tiket Saya</span>
                </a>
            @endif
        </div>
    </nav>
</body>
</html>
