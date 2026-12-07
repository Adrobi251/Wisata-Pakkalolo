<x-public-layout title="Lupa Kata Sandi">
    <div class="mx-auto max-w-md py-4 sm:py-10">
        <div class="card space-y-5">
            <div>
                <a href="{{ route('login') }}" class="inline-flex items-center gap-1 text-xs font-bold text-primary hover:underline">
                    <span class="material-symbols-outlined text-[15px]" aria-hidden="true">arrow_back</span>
                    Kembali ke halaman masuk
                </a>
                <h1 class="mt-3 font-display text-2xl font-semibold text-on-surface sm:text-3xl">Atur Ulang Kata Sandi</h1>
                <p class="mt-1.5 text-xs leading-relaxed text-on-surface-variant sm:text-sm">
                    Masukkan alamat email akun Anda. Kami akan mengirimkan tautan untuk membuat kata sandi baru.
                </p>
            </div>

            @if (session('status'))
                <div class="rounded-xl border border-primary/25 bg-primary-fixed/45 p-3.5 text-xs font-semibold text-on-primary-fixed">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-xs font-bold text-on-surface mb-1">Alamat Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="nama@email.com"
                           class="field {{ $errors->has('email') ? 'border-red-500' : '' }}">
                    @error('email') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="btn-primary w-full justify-center">
                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">mail</span>
                    <span>Kirim Tautan Reset Sandi</span>
                </button>
            </form>
        </div>
    </div>
</x-public-layout>
