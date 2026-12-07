<x-public-layout title="Pengaturan Profil">
    @php
        $backRoute = match (auth()->user()->role) {
            'admin' => route('admin.dashboard'),
            'operator' => route('operator.index'),
            default => route('akun.index'),
        };
        $backLabel = match (auth()->user()->role) {
            'admin' => 'Kembali ke Dasbor Admin',
            'operator' => 'Kembali ke Pos Gerbang',
            default => 'Kembali ke Akun Saya',
        };
    @endphp

    <div class="mx-auto max-w-3xl space-y-8">
        <header class="border-b border-outline-variant/40 pb-6">
            <a href="{{ $backRoute }}" class="inline-flex items-center gap-1 text-xs font-bold text-primary hover:underline">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                {{ $backLabel }}
            </a>
            <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-on-surface sm:text-4xl">
                Pengaturan Profil &amp; Keamanan
            </h1>
            <p class="mt-1.5 text-sm text-on-surface-variant">
                Perbarui nama, alamat email, serta kata sandi akun Anda.
            </p>
        </header>

        <div class="card">
            @include('profile.partials.update-profile-information-form')
        </div>

        <div class="card">
            @include('profile.partials.update-password-form')
        </div>

        <div class="card border-red-200/80">
            @include('profile.partials.delete-user-form')
        </div>
    </div>
</x-public-layout>
