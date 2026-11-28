<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Wisata Pakkalolo') }} &mdash; Gerbang Operator</title>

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
    <header class="sticky top-0 z-30 bg-surface/90 backdrop-blur-xl border-b border-outline-variant/30 shadow-[0_1px_8px_rgba(0,0,0,0.03)] pt-[env(safe-area-inset-top)]">
        <nav class="max-w-4xl mx-auto px-4 py-3 flex items-center justify-between gap-3" aria-label="Navigasi gerbang">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-primary flex items-center justify-center text-white shadow-xs">
                    <span class="material-symbols-outlined text-[20px]">qr_code_scanner</span>
                </div>
                <div>
                    <h1 class="text-sm font-bold text-on-surface leading-tight">Pos Gerbang Masuk</h1>
                    <p class="text-[11px] text-on-surface-variant leading-none">{{ config('app.name', 'Wisata Pakkalolo') }}</p>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <div class="flex items-center gap-1.5 text-xs">
                    <span class="hidden sm:inline text-on-surface-variant font-medium">{{ auth()->user()->name }}</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-secondary-container text-on-secondary-container uppercase">
                        {{ auth()->user()->role }}
                    </span>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex h-10 w-10 items-center justify-center rounded-lg text-on-surface-variant hover:text-red-700 hover:bg-surface-container-low transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary" aria-label="Keluar dari akun" title="Keluar">
                        <span class="material-symbols-outlined text-[20px]">logout</span>
                    </button>
                </form>
            </div>
        </nav>
    </header>

    {{-- Main Content --}}
    <main class="flex-1 max-w-4xl w-full mx-auto px-4 py-5">
        {{ $slot }}
    </main>

    {{-- Footer --}}
    <footer class="mt-8 border-t border-outline-variant/20 pt-3 pb-[calc(0.75rem+env(safe-area-inset-bottom))] text-center text-xs text-on-surface-variant">
        &copy; {{ now()->year }} {{ config('app.name', 'Wisata Pakkalolo') }} &mdash; Sistem Verifikasi Check-In Gerbang
    </footer>
</body>
</html>
