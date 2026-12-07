<x-public-layout title="Verifikasi Email">
    <div class="mx-auto max-w-md py-4 sm:py-10">
        <div class="card space-y-5">
            <div>
                <h1 class="font-display text-2xl font-semibold text-on-surface sm:text-3xl">Verifikasi Alamat Email</h1>
                <p class="mt-2 text-xs leading-relaxed text-on-surface-variant sm:text-sm">
                    Terima kasih telah mendaftar! Silakan klik tautan verifikasi yang telah dikirim ke alamat email Anda. Jika belum menerima email tersebut, kami dapat mengirimkannya kembali.
                </p>
            </div>

            @if (session('status') == 'verification-link-sent')
                <div class="rounded-xl border border-primary/25 bg-primary-fixed/45 p-3.5 text-xs font-semibold text-on-primary-fixed">
                    Tautan verifikasi baru telah dikirim ke alamat email pendaftaran Anda.
                </div>
            @endif

            <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                <form method="POST" action="{{ route('verification.send') }}">
                    @csrf
                    <button type="submit" class="btn-primary !py-2.5 !px-5 !text-xs">
                        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">mark_email_read</span>
                        <span>Kirim Ulang Verifikasi</span>
                    </button>
                </form>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-secondary !py-2 !px-4 !text-xs">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-public-layout>
