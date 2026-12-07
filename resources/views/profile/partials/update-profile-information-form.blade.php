<section class="space-y-5">
    <header>
        <h2 class="text-lg font-bold text-on-surface">Informasi Profil</h2>
        <p class="mt-1 text-xs text-on-surface-variant sm:text-sm">
            Perbarui nama lengkap dan alamat email yang terhubung dengan akun Anda.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="space-y-4 max-w-xl">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block text-xs font-bold text-on-surface mb-1">Nama Lengkap</label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name"
                   class="field {{ $errors->has('name') ? 'border-red-500' : '' }}">
            @error('name') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="email" class="block text-xs font-bold text-on-surface mb-1">Alamat Email</label>
            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required autocomplete="username"
                   class="field {{ $errors->has('email') ? 'border-red-500' : '' }}">
            @error('email') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-2 rounded-xl bg-sand/70 p-3 text-xs text-on-surface">
                    <p>
                        Alamat email Anda belum diverifikasi.
                        <button form="send-verification" class="font-bold text-primary underline hover:no-underline">
                            Kirim ulang email verifikasi.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-1.5 font-bold text-primary">
                            Tautan verifikasi baru telah dikirim ke email Anda.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-3 pt-1">
            <button type="submit" class="btn-primary !py-2.5 !px-5 !text-xs">Simpan Perubahan</button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2500)"
                   class="text-xs font-bold text-primary">
                    Tersimpan.
                </p>
            @endif
        </div>
    </form>
</section>
