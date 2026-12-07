<x-public-layout title="Masuk Akun">
    <div class="mx-auto max-w-4xl py-2 sm:py-6">
        <div class="grid overflow-hidden rounded-3xl border border-outline-variant/50 bg-surface-container-lowest md:grid-cols-12">
            {{-- Left Editorial Visual --}}
            <div class="relative hidden flex-col justify-between overflow-hidden bg-primary p-8 text-on-primary md:col-span-5 md:flex">
                <img src="{{ asset('images/hero-pakkalolo.jpg') }}"
                     alt="Panorama Sungai Pakkalolo"
                     class="absolute inset-0 h-full w-full object-cover opacity-35">
                <div class="absolute inset-0 bg-gradient-to-t from-primary via-primary/80 to-primary/55"></div>

                <div class="relative">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-primary-fixed/30 bg-primary-container/60 px-3 py-1 text-[11px] font-semibold text-primary-fixed">
                        <span class="material-symbols-outlined text-[15px]" aria-hidden="true">forest</span>
                        Wisata Pakkalolo
                    </span>
                    <h2 class="mt-5 font-display text-3xl font-semibold leading-tight text-white">
                        Satu akun untuk seluruh perjalanan Anda.
                    </h2>
                    <p class="mt-3 text-xs leading-relaxed text-on-primary-container">
                        Kelola tiket kunjungan, unggah bukti pembayaran, atau ubah jadwal kedatangan dengan mudah dari mana saja.
                    </p>
                </div>

                <ul class="relative space-y-2.5 border-t border-white/15 pt-5 text-xs text-primary-fixed">
                    <li class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">check_circle</span>
                        <span>Riwayat e-tiket tersimpan rapi</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">check_circle</span>
                        <span>Fleksibel ubah jadwal 1x sebelum hari H</span>
                    </li>
                    <li class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">check_circle</span>
                        <span>Akses terpadu staf gerbang &amp; pengelola</span>
                    </li>
                </ul>
            </div>

            {{-- Right Form --}}
            <div class="p-6 sm:p-10 md:col-span-7" x-data="{ showPass: false }">
                <div>
                    <h1 class="font-display text-3xl font-semibold tracking-tight text-on-surface">Masuk ke Akun</h1>
                    <p class="mt-1.5 text-sm text-on-surface-variant">Gunakan email dan kata sandi akun wisatawan maupun staf pengelola.</p>
                </div>

                @if (session('status'))
                    <div class="mt-5 rounded-xl border border-primary/25 bg-primary-fixed/45 p-3.5 text-xs font-semibold text-on-primary-fixed flex items-center gap-2">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">info</span>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-bold text-on-surface mb-1">Alamat Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}"
                               required autofocus autocomplete="username" placeholder="nama@email.com"
                               class="field {{ $errors->has('email') ? 'border-red-500' : '' }}">
                        @error('email') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <div class="flex items-center justify-between gap-2 mb-1">
                            <label for="password" class="block text-xs font-bold text-on-surface">Kata Sandi</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-xs font-bold text-primary hover:underline">Lupa sandi?</a>
                            @endif
                        </div>
                        <div class="relative">
                            <input id="password" :type="showPass ? 'text' : 'password'" name="password" required autocomplete="current-password"
                                   placeholder="Masukkan kata sandi"
                                   class="field pr-11 {{ $errors->has('password') ? 'border-red-500' : '' }}">
                            <button type="button" @click="showPass = !showPass"
                                    :aria-label="showPass ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                                    class="absolute right-2.5 top-1/2 -translate-y-1/2 inline-flex h-8 w-8 items-center justify-center rounded-lg text-on-surface-variant hover:bg-surface-container-low">
                                <span class="material-symbols-outlined text-[18px]" aria-hidden="true" x-text="showPass ? 'visibility_off' : 'visibility'">visibility</span>
                            </button>
                        </div>
                        @error('password') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <label class="flex items-center gap-2.5 cursor-pointer select-none pt-1">
                        <input type="checkbox" name="remember" class="h-4 w-4 rounded border-outline-variant text-primary focus:ring-primary">
                        <span class="text-xs font-medium text-on-surface-variant">Ingat saya di perangkat ini</span>
                    </label>

                    <button type="submit" class="btn-primary w-full !py-3 justify-center">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span>
                        <span>Masuk</span>
                    </button>
                </form>

                <div class="mt-6 border-t border-outline-variant/30 pt-5 text-center">
                    <p class="text-xs text-on-surface-variant">
                        Belum memiliki akun wisatawan?
                        <a href="{{ route('register') }}" class="font-bold text-primary hover:underline">Daftar sekarang</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-public-layout>
