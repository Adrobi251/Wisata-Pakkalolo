<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Wisata Pakkalolo') }} &mdash; Admin</title>

    <link rel="manifest" href="{{ route('manifest') }}">
    <meta name="theme-color" content="#0f5238">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-surface font-sans text-on-surface antialiased min-h-screen">
    <div class="flex min-h-screen">
        {{-- Sidebar for Desktop --}}
        <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-40 w-72 max-w-[85vw] overflow-y-auto overscroll-contain bg-primary text-white hidden lg:flex flex-col justify-between shadow-[0_1px_8px_rgba(0,0,0,0.04)]" aria-label="Navigasi admin">
            <div class="flex flex-col">
                {{-- Brand Header --}}
                <div class="h-20 px-6 flex items-center gap-3 bg-primary-container/30 border-b border-white/10">
                    <div class="w-10 h-10 rounded-xl bg-primary-fixed flex items-center justify-center text-on-primary-fixed shadow-xs">
                        <span class="material-symbols-outlined text-[24px]">forest</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="font-bold text-base text-white tracking-tight leading-tight">Pakkalolo Admin</span>
                        <span class="text-[11px] font-medium text-primary-fixed-dim uppercase tracking-wider">Tiket &amp; Wisata Alam</span>
                    </div>
                    <button type="button" id="sidebar-close" class="ml-auto lg:hidden p-2 rounded-xl text-primary-fixed-dim hover:bg-white/10 hover:text-white transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-fixed" aria-label="Tutup menu">
                        <span class="material-symbols-outlined text-[22px]">close</span>
                    </button>
                </div>

                {{-- Navigation Label --}}
                <div class="px-6 pt-5 pb-2">
                    <span class="text-[11px] font-bold text-primary-fixed-dim/70 uppercase tracking-widest">Menu Navigasi</span>
                </div>

                {{-- Navigation Links --}}
                <nav class="flex flex-col gap-1 px-4" aria-label="Menu admin">
                    <a href="{{ route('admin.dashboard') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-medium text-sm transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-fixed focus-visible:ring-inset
                              {{ request()->routeIs('admin.dashboard') ? 'bg-primary-container text-white font-bold shadow-sm' : 'text-primary-fixed-dim hover:bg-white/10 hover:text-white' }}">
                        <span class="material-symbols-outlined text-[20px]">dashboard</span>
                        <span>Dashboard</span>
                    </a>

                    <a href="{{ route('admin.bookings.index') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-medium text-sm transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-fixed focus-visible:ring-inset
                              {{ request()->routeIs('admin.bookings*') ? 'bg-primary-container text-white font-bold shadow-sm' : 'text-primary-fixed-dim hover:bg-white/10 hover:text-white' }}">
                        <span class="material-symbols-outlined text-[20px]">confirmation_number</span>
                        <span>Verifikasi Booking</span>
                        @if (isset($menungguVerifikasi) && $menungguVerifikasi > 0)
                            <span class="ml-auto inline-flex items-center justify-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-tertiary-fixed text-on-tertiary-fixed">{{ $menungguVerifikasi }}</span>
                        @endif
                    </a>

                    <a href="{{ route('admin.kuota.index') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-medium text-sm transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-fixed focus-visible:ring-inset
                              {{ request()->routeIs('admin.kuota*') ? 'bg-primary-container text-white font-bold shadow-sm' : 'text-primary-fixed-dim hover:bg-white/10 hover:text-white' }}">
                        <span class="material-symbols-outlined text-[20px]">event_available</span>
                        <span>Kuota Harian</span>
                    </a>

                    <a href="{{ route('admin.laporan.index') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-medium text-sm transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-fixed focus-visible:ring-inset
                              {{ request()->routeIs('admin.laporan*') ? 'bg-primary-container text-white font-bold shadow-sm' : 'text-primary-fixed-dim hover:bg-white/10 hover:text-white' }}">
                        <span class="material-symbols-outlined text-[20px]">bar_chart</span>
                        <span>Laporan Kunjungan</span>
                    </a>

                    @php
                        $sidebarMaintenance = \App\Models\Facility::sum('units_maintenance');
                    @endphp
                    <a href="{{ route('admin.master.index') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-medium text-sm transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-fixed focus-visible:ring-inset
                              {{ request()->routeIs('admin.master*') ? 'bg-primary-container text-white font-bold shadow-sm' : 'text-primary-fixed-dim hover:bg-white/10 hover:text-white' }}">
                        <span class="material-symbols-outlined text-[20px]">database</span>
                        <span>Master Data</span>
                        @if ($sidebarMaintenance > 0)
                            <span class="ml-auto inline-flex items-center justify-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-200 text-amber-950 border border-amber-300">
                                {{ $sidebarMaintenance }} rusak
                            </span>
                        @endif
                    </a>

                    <a href="{{ route('admin.pengguna.index') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-medium text-sm transition-all focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary-fixed focus-visible:ring-inset
                              {{ request()->routeIs('admin.pengguna*') ? 'bg-primary-container text-white font-bold shadow-sm' : 'text-primary-fixed-dim hover:bg-white/10 hover:text-white' }}">
                        <span class="material-symbols-outlined text-[20px]">group</span>
                        <span>Pengguna</span>
                    </a>
                </nav>
            </div>

            {{-- Sidebar Footer --}}
            <div class="p-4 space-y-3">
                <div class="p-3.5 rounded-2xl bg-primary-container/40 border border-white/10 flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-primary-fixed text-[20px]">nature_people</span>
                        <div class="flex flex-col">
                            <span class="text-[10px] uppercase font-semibold text-primary-fixed-dim">Zona Konservasi</span>
                            <span class="text-xs font-bold text-white">Kabupaten Luwu, Sulsel</span>
                        </div>
                    </div>
                    <div class="w-2 h-2 rounded-full bg-secondary-fixed animate-pulse"></div>
                </div>

                <form method="POST" action="{{ route('logout') }}" class="w-full">
                    @csrf
                    <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2 rounded-xl text-xs font-bold text-red-200 hover:bg-red-950/40 hover:text-red-100 transition-colors">
                        <span class="material-symbols-outlined text-[18px]">logout</span>
                        <span>Keluar Akun</span>
                    </button>
                </form>
            </div>
        </aside>

        {{-- Mobile Sidebar Drawer Overlay --}}
        <div id="sidebar-overlay" class="fixed inset-0 z-30 bg-black/50 hidden lg:hidden" aria-hidden="true"></div>

        {{-- Main Container --}}
        <div class="flex-1 lg:pl-72 flex flex-col min-h-screen min-w-0">
            {{-- Top Header Bar --}}
            <header class="sticky top-0 z-20 bg-surface/90 backdrop-blur-xl border-b border-outline-variant/30 px-4 sm:px-6 lg:px-8 pt-[env(safe-area-inset-top)] shadow-[0_1px_8px_rgba(0,0,0,0.03)]">
                <div class="mx-auto flex h-16 sm:h-20 w-full max-w-7xl items-center justify-between gap-3">
                    <div class="flex min-w-0 items-center gap-2 sm:gap-3">
                        <button type="button" id="sidebar-toggle" aria-controls="admin-sidebar" aria-expanded="false" aria-label="Buka menu navigasi"
                                class="lg:hidden inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl text-on-surface hover:bg-surface-container-low transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                            <span class="material-symbols-outlined text-[24px]">menu</span>
                        </button>
                        <div class="flex min-w-0 items-center gap-1.5 text-xs sm:text-sm font-semibold">
                            <span class="hidden sm:inline text-on-surface-variant">Pakkalolo</span>
                            <span class="hidden sm:inline material-symbols-outlined text-outline text-[16px]">chevron_right</span>
                            <span class="min-w-0 truncate text-primary font-bold" title="{{ $header ?? 'Dasbor Admin' }}">{{ $header ?? 'Dasbor Admin' }}</span>
                        </div>
                    </div>

                    <div class="flex shrink-0 items-center gap-2 sm:gap-3">
                        <div class="hidden md:flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface-container-low text-xs font-medium text-on-surface-variant">
                            <span class="material-symbols-outlined text-primary text-[16px]">schedule</span>
                            <span>{{ now()->isoFormat('D MMM Y, HH:mm') }} WITA</span>
                        </div>

                        <a href="{{ route('home') }}" target="_blank" rel="noopener" class="hidden sm:inline-flex items-center gap-1 text-xs font-semibold text-primary hover:underline px-2.5 py-1">
                            <span class="material-symbols-outlined text-[16px]">open_in_new</span>
                            Lihat Situs
                        </a>

                        <div class="flex items-center gap-2 pl-2 border-l border-outline-variant/30">
                            <div class="w-8 h-8 shrink-0 rounded-full bg-primary flex items-center justify-center text-white text-xs font-bold shadow-xs">
                                <span class="material-symbols-outlined text-[18px]">person</span>
                            </div>
                            <div class="hidden sm:flex min-w-0 flex-col text-left">
                                <span class="max-w-[160px] truncate text-xs font-bold text-on-surface leading-none">{{ auth()->user()->name }}</span>
                                <span class="text-[10px] text-on-surface-variant uppercase font-semibold mt-0.5">Admin Destinasi</span>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Main Page Slot --}}
            <main class="flex-1 w-full max-w-7xl mx-auto min-w-0 p-4 sm:p-8 pb-[calc(1.5rem+env(safe-area-inset-bottom))]">
                {{ $slot }}
            </main>
        </div>
    </div>

    <script>
        const sidebar = document.getElementById('admin-sidebar');
        const sidebarToggle = document.getElementById('sidebar-toggle');
        const sidebarOverlay = document.getElementById('sidebar-overlay');
        const sidebarClose = document.getElementById('sidebar-close');
        const isDesktop = window.matchMedia('(min-width: 1024px)');

        function setSidebar(open) {
            if (!sidebar || !sidebarOverlay || !sidebarToggle) return;

            const wasOpen = !sidebar.classList.contains('hidden');
            sidebar.classList.toggle('hidden', !open);
            sidebarOverlay.classList.toggle('hidden', !open);
            sidebarToggle.setAttribute('aria-expanded', String(open));
            document.body.classList.toggle('overflow-hidden', open);

            if (open) {
                sidebarClose?.focus();
            } else if (wasOpen && !isDesktop.matches) {
                sidebarToggle.focus();
            }
        }

        if (sidebar && sidebarOverlay && sidebarToggle) {
            sidebarToggle.addEventListener('click', () => setSidebar(sidebar.classList.contains('hidden')));
            sidebarOverlay.addEventListener('click', () => setSidebar(false));
            sidebarClose?.addEventListener('click', () => setSidebar(false));

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && !sidebar.classList.contains('hidden')) {
                    setSidebar(false);
                }
            });

            isDesktop.addEventListener('change', (event) => {
                if (event.matches) setSidebar(false);
            });
        }
    </script>
</body>
</html>
