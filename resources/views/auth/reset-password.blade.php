<x-public-layout title="Buat Kata Sandi Baru">
    <div class="mx-auto max-w-md py-4 sm:py-10">
        <div class="card space-y-5">
            <div>
                <h1 class="font-display text-2xl font-semibold text-on-surface sm:text-3xl">Buat Kata Sandi Baru</h1>
                <p class="mt-1.5 text-xs leading-relaxed text-on-surface-variant sm:text-sm">
                    Silakan masukkan kata sandi baru untuk mengamankan akun Anda.
                </p>
            </div>

            <form method="POST" action="{{ route('password.store') }}" class="space-y-4">
                @csrf

                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div>
                    <label for="email" class="block text-xs font-bold text-on-surface mb-1">Alamat Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username"
                           class="field {{ $errors->has('email') ? 'border-red-500' : '' }}">
                    @error('email') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password" class="block text-xs font-bold text-on-surface mb-1">Kata Sandi Baru</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Minimal 8 karakter"
                           class="field {{ $errors->has('password') ? 'border-red-500' : '' }}">
                    @error('password') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-xs font-bold text-on-surface mb-1">Ulangi Kata Sandi Baru</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                           placeholder="Ketik ulang kata sandi baru"
                           class="field">
                    @error('password_confirmation') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="btn-primary w-full justify-center">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">lock_reset</span>
                    <span>Simpan Kata Sandi Baru</span>
                </button>
            </form>
        </div>
    </div>
</x-public-layout>
