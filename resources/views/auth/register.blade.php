<x-public-layout title="Daftar Akun Wisatawan">
    <div class="mx-auto max-w-4xl py-2 sm:py-6">
        <div class="grid overflow-hidden rounded-3xl border border-outline-variant/50 bg-surface-container-lowest md:grid-cols-12">
            {{-- Left Editorial Visual --}}
            <div class="relative hidden flex-col justify-between overflow-hidden bg-primary p-8 text-on-primary md:col-span-5 md:flex">
                <img src="{{ asset('images/facility-camping.jpg') }}"
                     alt="Area Berkemah Tepi Sungai Pakkalolo"
                     class="absolute inset-0 h-full w-full object-cover opacity-35">
                <div class="absolute inset-0 bg-gradient-to-t from-primary via-primary/80 to-primary/55"></div>

                <div class="relative">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-primary-fixed/30 bg-primary-container/60 px-3 py-1 text-[11px] font-semibold text-primary-fixed">
                        <span class="material-symbols-outlined text-[15px]" aria-hidden="true">nature_people</span>
                        Akun Pengunjung
                    </span>
                    <h2 class="mt-5 font-display text-3xl font-semibold leading-tight text-white">
                        Rencanakan kunjungan lebih praktis.
                    </h2>
                    <p class="mt-3 text-xs leading-relaxed text-on-primary-container">
                        Data nama, nomor WhatsApp, dan email Anda otomatis terisi saat memesan tiket maupun menyewa fasilitas gazebo dan area kemah.
                    </p>
                </div>

                <p class="relative border-t border-white/15 pt-4 text-xs text-primary-fixed/90">
                    Pendaftaran gratis &middot; E-tiket langsung tersimpan di akun Anda.
                </p>
            </div>

            {{-- Right Form --}}
            <div class="p-6 sm:p-10 md:col-span-7" x-data="{ showPass: false }">
                <div>
                    <h1 class="font-display text-3xl font-semibold tracking-tight text-on-surface">Daftar Akun Wisatawan</h1>
                    <p class="mt-1.5 text-sm text-on-surface-variant">Lengkapi data singkat di bawah untuk mulai memesan tiket kunjungan.</p>
                </div>

                <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-xs font-bold text-on-surface mb-1">Nama Lengkap *</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}"
                               required autofocus autocomplete="name" maxlength="255" placeholder="Nama sesuai KTP / identitas"
                               class="field {{ $errors->has('name') ? 'border-red-500' : '' }}">
                        @error('name') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="email" class="block text-xs font-bold text-on-surface mb-1">Alamat Email *</label>
                            <input id="email" type="email" name="email" value="{{ old('email') }}"
                                   required autocomplete="username" maxlength="255" placeholder="nama@email.com"
                                   class="field {{ $errors->has('email') ? 'border-red-500' : '' }}">
                            @error('email') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-xs font-bold text-on-surface mb-1">Nomor WhatsApp</label>
                            <input id="phone" type="tel" name="phone" value="{{ old('phone') }}"
                                   inputmode="tel" autocomplete="tel" maxlength="20" placeholder="08xxxxxxxxxx"
                                   class="field {{ $errors->has('phone') ? 'border-red-500' : '' }}">
                            @error('phone') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="password" class="block text-xs font-bold text-on-surface mb-1">Kata Sandi *</label>
                            <div class="relative">
                                <input id="password" :type="showPass ? 'text' : 'password'" name="password" required autocomplete="new-password"
                                       placeholder="Min. 8 karakter"
                                       class="field pr-10 {{ $errors->has('password') ? 'border-red-500' : '' }}">
                                <button type="button" @click="showPass = !showPass"
                                        :aria-label="showPass ? 'Sembunyikan sandi' : 'Tampilkan sandi'"
                                        class="absolute right-2 top-1/2 -translate-y-1/2 inline-flex h-8 w-8 items-center justify-center rounded-lg text-on-surface-variant hover:bg-surface-container-low">
                                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true" x-text="showPass ? 'visibility_off' : 'visibility'">visibility</span>
                                </button>
                            </div>
                            @error('password') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-xs font-bold text-on-surface mb-1">Ulangi Kata Sandi *</label>
                            <input id="password_confirmation" :type="showPass ? 'text' : 'password'" name="password_confirmation"
                                   required autocomplete="new-password" placeholder="Ketik ulang sandi"
                                   class="field">
                        </div>
                    </div>

                    <button type="submit" class="btn-primary w-full !py-3 justify-center">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person_add</span>
                        <span>Daftar Akun</span>
                    </button>
                </form>

                <div class="mt-6 border-t border-outline-variant/30 pt-5 text-center">
                    <p class="text-xs text-on-surface-variant">
                        Sudah punya akun?
                        <a href="{{ route('login') }}" class="font-bold text-primary hover:underline">Masuk di sini</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</x-public-layout>
