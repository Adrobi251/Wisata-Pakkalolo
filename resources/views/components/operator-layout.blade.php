<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Wisata Pakkalolo') }} &mdash; Gerbang Operator</title>

    <link rel="icon" type="image/png" href="{{ asset('icons/icon-192.png') }}">
    <link rel="manifest" href="{{ route('manifest') }}">
    <meta name="theme-color" content="#0f5238">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface font-sans text-on-surface antialiased min-h-screen flex flex-col">
    {{-- Header --}}
    <header class="sticky top-0 z-30 bg-surface/95 backdrop-blur-xl border-b border-outline-variant/40 pt-[env(safe-area-inset-top)]">
        <nav class="max-w-4xl mx-auto px-4 py-3 flex items-center justify-between gap-3" aria-label="Navigasi gerbang">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-primary flex items-center justify-center text-white">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">qr_code_scanner</span>
                </div>
                <div>
                    <h1 class="text-sm font-bold text-on-surface leading-tight">Pos Gerbang Masuk</h1>
                    <p class="text-[11px] text-on-surface-variant leading-none mt-0.5">{{ config('app.name', 'Wisata Pakkalolo') }}</p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1 rounded-full bg-surface-container px-3 py-1.5 text-xs font-semibold text-primary hover:bg-surface-container-high transition-colors">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                        <span class="hidden sm:inline">Dasbor Admin</span>
                    </a>
                @endif

                <div class="flex items-center gap-1.5 text-xs">
                    <span class="hidden sm:inline text-on-surface-variant font-medium">{{ auth()->user()->name }}</span>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-secondary-container text-on-secondary-container uppercase">
                        {{ auth()->user()->role }}
                    </span>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex h-10 w-10 items-center justify-center rounded-full text-on-surface-variant hover:text-red-700 hover:bg-red-50 transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary" aria-label="Keluar dari akun" title="Keluar">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">logout</span>
                    </button>
                </form>
            </div>
        </nav>
    </header>

    {{-- Main Content --}}
    <main class="flex-1 max-w-4xl w-full mx-auto px-4 py-6">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="mt-8 border-t border-outline-variant/30 pt-3 pb-[calc(0.75rem+env(safe-area-inset-bottom))] text-center text-xs text-on-surface-variant">
        &copy; {{ now()->year }} {{ config('app.name', 'Wisata Pakkalolo') }} &mdash; Sistem Verifikasi Check-In Gerbang
    </footer>
</body>
</html>
