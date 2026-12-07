<x-public-layout title="Konfirmasi Kata Sandi">
    <div class="mx-auto max-w-md py-4 sm:py-10">
        <div class="card space-y-5">
            <div>
                <h1 class="font-display text-2xl font-semibold text-on-surface sm:text-3xl">Konfirmasi Kata Sandi</h1>
                <p class="mt-1.5 text-xs leading-relaxed text-on-surface-variant sm:text-sm">
                    Ini adalah area aman aplikasi. Mohon masukkan kembali kata sandi Anda sebelum melanjutkan.
                </p>
            </div>

            <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="password" class="block text-xs font-bold text-on-surface mb-1">Kata Sandi</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                           placeholder="Masukkan kata sandi"
                           class="field {{ $errors->has('password') ? 'border-red-500' : '' }}">
                    @error('password') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="btn-primary w-full justify-center">
                    Konfirmasi
                </button>
            </form>
        </div>
    </div>
</x-public-layout>
