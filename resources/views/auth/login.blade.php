<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Masuk Sistem Manajemen - Wisata Pakkalolo Ecotourism</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Noto+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .material-symbols-outlined {
            font-family: 'Material Symbols Outlined';
            font-weight: normal;
            font-style: normal;
            font-size: 20px;
            line-height: 1;
            letter-spacing: normal;
            text-transform: none;
            display: inline-block;
            white-space: nowrap;
            word-wrap: normal;
            direction: ltr;
            -webkit-font-smoothing: antialiased;
        }
    </style>
</head>
<body class="bg-background font-sans text-on-surface min-h-screen flex flex-col justify-between selection:bg-primary-fixed selection:text-on-primary-fixed antialiased">

    {{-- Top Minimal Header for Focused Login Task --}}
    <header class="w-full bg-surface-container-lowest/80 backdrop-blur-md border-b border-surface-variant px-4 sm:px-6 lg:px-12 py-3 flex items-center justify-between z-20">
        <div class="flex items-center gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group">
                <div class="flex items-center justify-center size-9 rounded-lg bg-primary-container text-on-primary shadow-sm group-hover:scale-105 transition-transform">
                    <span class="material-symbols-outlined text-[20px]" style="font-variation-settings: 'FILL' 1;">forest</span>
                </div>
                <div>
                    <h1 class="text-on-surface text-base font-bold tracking-tight">Wisata Pakkalolo Ecotourism</h1>
                    <p class="text-xs text-on-surface-variant font-medium hidden sm:block">Kawasan Konservasi &amp; Wisata Alam Palopo Luwu</p>
                </div>
            </a>
        </div>

        <div class="flex items-center gap-2 sm:gap-3">
            <a class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-primary hover:bg-surface-container transition-colors" href="{{ route('home') }}">
                <span class="material-symbols-outlined text-[18px]">nature_people</span>
                <span class="hidden sm:inline">Beranda Destinasi</span>
            </a>
            <a class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-primary hover:bg-surface-container transition-colors" href="{{ route('tiket-saya') }}">
                <span class="material-symbols-outlined text-[18px]">confirmation_number</span>
                <span>Cek Tiket</span>
            </a>
            <span class="w-px h-5 bg-outline-variant hidden sm:inline-block"></span>
            <div class="hidden sm:flex items-center gap-1.5 text-xs text-on-surface-variant font-medium">
                <span class="size-2 rounded-full bg-tertiary-container animate-pulse"></span>
                <span>Sistem Operasional Aktif</span>
            </div>
        </div>
    </header>

    {{-- Main Split Canvas Section --}}
    <main class="flex-1 flex flex-col lg:flex-row items-stretch justify-center max-w-7xl w-full mx-auto p-4 sm:p-6 lg:p-10 gap-8">
        {{-- Left Hero & Natural Context Panel --}}
        <div class="hidden lg:flex lg:w-5/12 flex-col justify-between relative rounded-2xl overflow-hidden shadow-xl border border-surface-variant bg-cover bg-center p-8 text-on-primary"
             style="background-image: linear-gradient(180deg, rgba(15, 82, 56, 0.78) 0%, rgba(10, 48, 33, 0.94) 100%), url('https://lh3.googleusercontent.com/aida-public/AB6AXuCfjEZKwOH4aHnoop7D6kHVtgRdC-HzvwJtavidAIZSCu45anvDzENLddQbXjMi8GsYsMjxmmQK0ZDbKDUgkuw9p8f7HlIN7TF04qHFBAtAcGpBR9Gle9mexS__JehR4plvnCxAEuMMpy3bRNNl6RE4EiZNEL60Wko2_X164-_yOHj9lCPe06Z6Xkj4cWn2cL0bN3rUy5XnlB8nlzEJhl8hqb8BG1JOCsfrkYrnwAU8');">

            {{-- Top Badges in Hero --}}
            <div class="flex flex-col gap-3 z-10">
                <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-surface-container-lowest/20 backdrop-blur-md border border-white/20 text-xs font-semibold tracking-wide self-start">
                    <span class="material-symbols-outlined text-tertiary-fixed text-sm">verified_user</span>
                    <span>Kawasan Konservasi Palopo - Luwu</span>
                </div>
                <h2 class="text-3xl font-extrabold tracking-tight leading-snug pt-2">
                    Gerbang Terpadu Wisata Lembah &amp; Danau Pakkalolo
                </h2>
                <p class="text-on-primary-container text-sm leading-relaxed max-w-md">
                    Portal otorisasi digital untuk petugas validasi tiket barcode, pantauan daya dukung wisatawan, dan manajemen operasional ekowisata.
                </p>
            </div>

            {{-- Feature Highlight Badges --}}
            <div class="grid grid-cols-1 gap-3.5 my-8 z-10">
                <div class="flex items-center gap-3 p-3.5 rounded-xl bg-white/10 backdrop-blur-md border border-white/10">
                    <div class="size-10 rounded-lg bg-tertiary-fixed text-on-tertiary-fixed flex items-center justify-center shrink-0 shadow-sm">
                        <span class="material-symbols-outlined text-[20px]">qr_code_scanner</span>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold leading-tight">Pemindaian QR Cepat</h4>
                        <p class="text-xs text-white/80">Validasi e-tiket pengunjung instan di tiap loket &amp; pos gerbang.</p>
                    </div>
                </div>

                <div class="flex items-center gap-3 p-3.5 rounded-xl bg-white/10 backdrop-blur-md border border-white/10">
                    <div class="size-10 rounded-lg bg-surface-container text-primary flex items-center justify-center shrink-0 shadow-sm">
                        <span class="material-symbols-outlined text-[20px]">group</span>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold leading-tight">Kontrol Kuota Wisatawan</h4>
                        <p class="text-xs text-white/80">Menjaga kelestarian ekosistem dan kapasitas zona jelajah alam.</p>
                    </div>
                </div>

                <div class="flex items-center gap-3 p-3.5 rounded-xl bg-white/10 backdrop-blur-md border border-white/10">
                    <div class="size-10 rounded-lg bg-secondary-fixed text-on-secondary-fixed flex items-center justify-center shrink-0 shadow-sm">
                        <span class="material-symbols-outlined text-[20px]">sync_saved_locally</span>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold leading-tight">Offline Sync Mode</h4>
                        <p class="text-xs text-white/80">Tetap aktif mencatat meski jaringan lembah terputus sementara.</p>
                    </div>
                </div>
            </div>

            {{-- Hero Footer Info --}}
            <div class="pt-4 border-t border-white/15 flex items-center justify-between text-xs text-white/75 z-10">
                <span class="flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-sm">nest_clock_farsight_analog</span>
                    Waktu Operasional: 07:30 - 17:30 WITA
                </span>
                <span class="font-semibold text-white">v3.4.1 Production</span>
            </div>
        </div>

        {{-- Right Login Card Panel --}}
        <div class="w-full lg:w-7/12 flex items-center justify-center">
            <div class="w-full max-w-lg bg-surface-container-lowest rounded-2xl border border-surface-variant shadow-lg p-6 sm:p-9 flex flex-col justify-between">
                <div>
                    {{-- Title & Header --}}
                    <div class="mb-6">
                        <div class="flex items-center gap-2 text-primary font-bold text-xs uppercase tracking-wider mb-2">
                            <span class="material-symbols-outlined text-base" style="font-variation-settings: 'FILL' 1;">shield_lock</span>
                            <span>Otentikasi Staf &amp; Pengawas</span>
                        </div>
                        <h2 class="text-2xl sm:text-3xl font-bold tracking-tight text-on-surface">Masuk ke Sistem</h2>
                        <p class="text-on-surface-variant text-sm mt-1">Portal manajemen tiket, operasional gerbang &amp; pengawasan konservasi Pakkalolo.</p>
                    </div>

                    {{-- Session Status --}}
                    @if (session('status'))
                        <div class="mb-5 p-3.5 rounded-xl bg-primary-fixed/50 border border-primary/20 text-xs font-semibold text-on-primary-fixed flex items-center gap-2">
                            <span class="material-symbols-outlined text-base">info</span>
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    {{-- Validation Errors --}}
                    @if ($errors->any())
                        <div class="mb-5 p-3.5 rounded-xl bg-red-50 border border-red-200 text-xs text-red-700 space-y-1">
                            <div class="font-bold flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-base text-red-600">error</span>
                                <span>Gagal masuk ke sistem:</span>
                            </div>
                            <ul class="list-disc list-inside ml-1 space-y-0.5 text-[11px]">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Role Switcher Segmented Control --}}
                    <div class="mb-5">
                        <label class="block text-xs font-semibold text-on-surface mb-2 uppercase tracking-wide">Pilih Peran Masuk</label>
                        <div class="grid grid-cols-2 gap-2 p-1.5 rounded-xl bg-surface-container border border-surface-variant">
                            <button class="flex items-center justify-center gap-2 py-2.5 px-3 rounded-lg text-sm font-bold transition-all bg-surface-container-lowest text-primary shadow-sm border border-outline-variant/30"
                                    id="tab-petugas" onclick="setRole('petugas')" type="button">
                                <span class="material-symbols-outlined text-lg">qr_code_scanner</span>
                                <span class="truncate">Petugas Gerbang</span>
                            </button>
                            <button class="flex items-center justify-center gap-2 py-2.5 px-3 rounded-lg text-sm font-semibold text-on-surface-variant hover:text-on-surface transition-all"
                                    id="tab-admin" onclick="setRole('admin')" type="button">
                                <span class="material-symbols-outlined text-lg">admin_panel_settings</span>
                                <span class="truncate">Admin &amp; Keuangan</span>
                            </button>
                        </div>
                    </div>

                    {{-- Interactive Credentials Suggestion / Demo Box --}}
                    <div class="mb-5 p-3 rounded-xl bg-surface-container-low border border-surface-variant flex items-center justify-between text-xs">
                        <div class="flex items-center gap-2 text-on-surface-variant">
                            <span class="material-symbols-outlined text-primary text-base">info</span>
                            <span id="role-hint-text">Mode Petugas: Khusus pos validasi QR tiket &amp; kasir gerbang.</span>
                        </div>
                        <button class="text-primary font-bold hover:underline shrink-0 ml-2" onclick="fillDemoData()" type="button">Gunakan Akun Demo</button>
                    </div>

                    {{-- Login Form --}}
                    <form method="POST" action="{{ route('login') }}" class="space-y-4" id="login-form">
                        @csrf

                        {{-- Pos Location Selector (Visible on Petugas mode) --}}
                        <div class="flex flex-col gap-1.5" id="pos-selection-field">
                            <label class="text-xs font-bold text-on-surface flex items-center justify-between" for="pos-lokasi">
                                <span>Lokasi Pos Penugasan</span>
                                <span class="text-primary font-normal text-[11px]">Wajib dipilih untuk petugas gerbang</span>
                            </label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-on-surface-variant">
                                    <span class="material-symbols-outlined text-lg">pin_drop</span>
                                </div>
                                <select class="w-full pl-10 pr-9 py-2.5 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface text-sm font-medium focus:ring-2 focus:ring-primary focus:border-primary transition-all" id="pos-lokasi">
                                    <option value="pos1">Pos Gerbang 1 - Lembah Hijau Utama</option>
                                    <option value="pos2">Pos Gerbang 2 - Dermaga Wisata Air &amp; Danau</option>
                                    <option value="pos3">Pos Gerbang 3 - Jalur Camping Ground &amp; Bukit Pinus</option>
                                    <option value="loket">Loket Kasir On-The-Spot Pusat</option>
                                </select>
                                <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-on-surface-variant">
                                    <span class="material-symbols-outlined text-lg">keyboard_arrow_down</span>
                                </div>
                            </div>
                        </div>

                        {{-- Email / ID Input --}}
                        <div class="flex flex-col gap-1.5">
                            <label class="text-xs font-bold text-on-surface" for="user-identity">Email atau ID Petugas</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-on-surface-variant">
                                    <span class="material-symbols-outlined text-lg">badge</span>
                                </div>
                                <input class="w-full pl-10 pr-4 py-2.5 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface placeholder:text-outline-variant text-sm font-normal focus:ring-2 focus:ring-primary focus:border-primary transition-all"
                                       id="user-identity"
                                       type="email"
                                       name="email"
                                       value="{{ old('email', 'operator@pakkalolo.test') }}"
                                       placeholder="pos1.lembah@pakkalolo.id atau ID petugas"
                                       required
                                       autofocus
                                       autocomplete="username" />
                            </div>
                        </div>

                        {{-- Password Input --}}
                        <div class="flex flex-col gap-1.5">
                            <div class="flex items-center justify-between">
                                <label class="text-xs font-bold text-on-surface" for="password-input">Kata Sandi</label>
                                @if (Route::has('password.request'))
                                    <a class="text-xs text-primary font-semibold hover:underline" href="{{ route('password.request') }}">
                                        Lupa Kata Sandi?
                                    </a>
                                @endif
                            </div>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-on-surface-variant">
                                    <span class="material-symbols-outlined text-lg">lock</span>
                                </div>
                                <input class="w-full pl-10 pr-10 py-2.5 rounded-lg border border-outline-variant bg-surface-container-lowest text-on-surface placeholder:text-outline-variant text-sm font-normal focus:ring-2 focus:ring-primary focus:border-primary transition-all"
                                       id="password-input"
                                       type="password"
                                       name="password"
                                       value="password"
                                       placeholder="Masukkan kata sandi akun"
                                       required
                                       autocomplete="current-password" />
                                <button class="absolute inset-y-0 right-0 pr-3 flex items-center text-on-surface-variant hover:text-on-surface"
                                        onclick="togglePasswordVisibility()" type="button" aria-label="Tampilkan atau sembunyikan kata sandi">
                                    <span class="material-symbols-outlined text-lg" id="eye-icon">visibility</span>
                                </button>
                            </div>
                        </div>

                        {{-- Remember Device Checkbox --}}
                        <div class="flex items-center justify-between pt-1">
                            <label class="flex items-center gap-2 cursor-pointer select-none">
                                <input checked class="rounded border-outline-variant text-primary focus:ring-primary size-4"
                                       id="remember_me" type="checkbox" name="remember" />
                                <span class="text-xs font-medium text-on-surface-variant">Ingat saya di perangkat pos ini</span>
                            </label>
                            <span class="inline-flex items-center gap-1 text-[11px] text-tertiary-container font-semibold bg-tertiary-fixed/20 px-2 py-0.5 rounded">
                                <span class="material-symbols-outlined text-xs">wifi_protected_setup</span>
                                Tersinkron WITA
                            </span>
                        </div>

                        {{-- Primary Submit CTA --}}
                        <div class="pt-2">
                            <button class="w-full py-3 px-5 rounded-lg bg-primary hover:bg-primary-container text-on-primary font-bold text-sm tracking-wide shadow-md hover:shadow-lg flex items-center justify-center gap-2 transition-all active:scale-[0.99] cursor-pointer"
                                    id="btn-submit" type="submit">
                                <span class="material-symbols-outlined text-base">login</span>
                                <span>Masuk Sekarang</span>
                                <span class="material-symbols-outlined text-base">arrow_forward</span>
                            </button>
                        </div>
                    </form>
                </div>

                {{-- System & Security Footer Note --}}
                <div class="mt-8 pt-5 border-t border-surface-variant flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-on-surface-variant">
                    <div class="flex items-center gap-1.5">
                        <span class="material-symbols-outlined text-base text-primary-container">verified</span>
                        <span>Terkoneksi Enkripsi SSL 256-bit</span>
                    </div>
                    <a class="text-primary hover:underline font-semibold flex items-center gap-1" href="https://wa.me/" target="_blank" rel="noopener">
                        <span class="material-symbols-outlined text-sm">headset_mic</span>
                        <span>Bantuan IT &amp; Kendala Pos</span>
                    </a>
                </div>
            </div>
        </div>
    </main>

    {{-- Global Footer --}}
    <footer class="w-full border-t border-surface-variant py-4 px-6 bg-surface-container-lowest text-center text-xs text-on-surface-variant">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2">
            <p>&copy; 2026 Wisata Pakkalolo Ecotourism Palopo Luwu. Hak Cipta Dilindungi Undang-Undang.</p>
            <div class="flex items-center gap-4 text-xs">
                <a class="hover:text-primary transition-colors" href="{{ route('informasi') }}">Panduan Petugas</a>
                <span>&bull;</span>
                <a class="hover:text-primary transition-colors" href="{{ route('informasi') }}">Kebijakan Privasi Konservasi</a>
                <span>&bull;</span>
                <a class="hover:text-primary transition-colors" href="{{ route('home') }}">Status Server Pos</a>
            </div>
        </div>
    </footer>

    {{-- Interactive Logic for Role Switching & Demo Data --}}
    <script>
        let currentRole = 'petugas';

        function setRole(role) {
            currentRole = role;
            const tabPetugas = document.getElementById('tab-petugas');
            const tabAdmin = document.getElementById('tab-admin');
            const posField = document.getElementById('pos-selection-field');
            const roleHint = document.getElementById('role-hint-text');
            const identityInput = document.getElementById('user-identity');

            if (role === 'petugas') {
                tabPetugas.className = "flex items-center justify-center gap-2 py-2.5 px-3 rounded-lg text-sm font-bold transition-all bg-surface-container-lowest text-primary shadow-sm border border-outline-variant/30";
                tabAdmin.className = "flex items-center justify-center gap-2 py-2.5 px-3 rounded-lg text-sm font-semibold text-on-surface-variant hover:text-on-surface transition-all";
                posField.style.display = 'flex';
                roleHint.textContent = "Mode Petugas: Khusus pos validasi QR tiket & kasir gerbang.";
                identityInput.value = "operator@pakkalolo.test";
                identityInput.placeholder = "operator@pakkalolo.test atau ID petugas";
            } else {
                tabAdmin.className = "flex items-center justify-center gap-2 py-2.5 px-3 rounded-lg text-sm font-bold transition-all bg-surface-container-lowest text-primary shadow-sm border border-outline-variant/30";
                tabPetugas.className = "flex items-center justify-center gap-2 py-2.5 px-3 rounded-lg text-sm font-semibold text-on-surface-variant hover:text-on-surface transition-all";
                posField.style.display = 'none';
                roleHint.textContent = "Mode Admin: Kelola kuota harian, laporan kasir, & audit ekowisata.";
                identityInput.value = "admin@pakkalolo.test";
                identityInput.placeholder = "admin@pakkalolo.test atau ID admin";
            }
        }

        function fillDemoData() {
            const identityInput = document.getElementById('user-identity');
            const passInput = document.getElementById('password-input');
            if (currentRole === 'petugas') {
                identityInput.value = 'operator@pakkalolo.test';
                passInput.value = 'password';
            } else {
                identityInput.value = 'admin@pakkalolo.test';
                passInput.value = 'password';
            }
        }

        function togglePasswordVisibility() {
            const passInput = document.getElementById('password-input');
            const eyeIcon = document.getElementById('eye-icon');
            if (passInput.type === 'password') {
                passInput.type = 'text';
                eyeIcon.textContent = 'visibility_off';
            } else {
                passInput.type = 'password';
                eyeIcon.textContent = 'visibility';
            }
        }
    </script>
</body>
</html>
