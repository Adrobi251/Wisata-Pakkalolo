<section class="space-y-4">
    <header>
        <h2 class="text-lg font-bold text-red-800">Hapus Akun</h2>
        <p class="mt-1 text-xs leading-relaxed text-on-surface-variant sm:text-sm">
            Setelah akun dihapus, seluruh data profil yang terhubung akan dihapus secara permanen. Pastikan Anda telah mengunduh e-tiket aktif sebelum melanjutkan.
        </p>
    </header>

    <button type="button" x-data="" x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
            class="btn-danger-ghost !py-2.5 !px-5 !text-xs">
        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete_forever</span>
        <span>Hapus Akun Saya</span>
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-6 space-y-4">
            @csrf
            @method('delete')

            <div>
                <h2 class="text-lg font-bold text-on-surface">Yakin ingin menghapus akun Anda?</h2>
                <p class="mt-1 text-xs leading-relaxed text-on-surface-variant">
                    Masukkan kata sandi Anda untuk mengonfirmasi penghapusan akun secara permanen.
                </p>
            </div>

            <div>
                <label for="delete_account_password" class="sr-only">Kata Sandi</label>
                <input id="delete_account_password" name="password" type="password" placeholder="Masukkan kata sandi Anda"
                       class="field">
                @if ($errors->userDeletion->has('password'))
                    <p class="mt-1 text-xs font-semibold text-red-600">{{ $errors->userDeletion->first('password') }}</p>
                @endif
            </div>

            <div class="flex justify-end gap-2.5 pt-2">
                <button type="button" x-on:click="$dispatch('close')" class="btn-secondary !py-2 !px-4 !text-xs">
                    Batal
                </button>
                <button type="submit" class="btn-danger-ghost !bg-red-600 !text-white !border-red-600 hover:!bg-red-700 !py-2 !px-4 !text-xs">
                    Hapus Permanen
                </button>
            </div>
        </form>
    </x-modal>
</section>
