<section class="space-y-5">
    <header>
        <h2 class="text-lg font-bold text-on-surface">Ubah Kata Sandi</h2>
        <p class="mt-1 text-xs text-on-surface-variant sm:text-sm">
            Gunakan kombinasi kata sandi yang kuat dan tidak mudah ditebak untuk menjaga keamanan akun.
        </p>
    </header>

    <form method="post" action="{{ route('password.update') }}" class="space-y-4 max-w-xl">
        @csrf
        @method('put')

        <div>
            <label for="update_password_current_password" class="block text-xs font-bold text-on-surface mb-1">Kata Sandi Saat Ini</label>
            <input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password"
                   class="field {{ $errors->updatePassword->has('current_password') ? 'border-red-500' : '' }}">
            @if ($errors->updatePassword->has('current_password'))
                <p class="mt-1 text-xs font-semibold text-red-600">{{ $errors->updatePassword->first('current_password') }}</p>
            @endif
        </div>

        <div>
            <label for="update_password_password" class="block text-xs font-bold text-on-surface mb-1">Kata Sandi Baru</label>
            <input id="update_password_password" name="password" type="password" autocomplete="new-password"
                   class="field {{ $errors->updatePassword->has('password') ? 'border-red-500' : '' }}">
            @if ($errors->updatePassword->has('password'))
                <p class="mt-1 text-xs font-semibold text-red-600">{{ $errors->updatePassword->first('password') }}</p>
            @endif
        </div>

        <div>
            <label for="update_password_password_confirmation" class="block text-xs font-bold text-on-surface mb-1">Ulangi Kata Sandi Baru</label>
            <input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                   class="field">
            @if ($errors->updatePassword->has('password_confirmation'))
                <p class="mt-1 text-xs font-semibold text-red-600">{{ $errors->updatePassword->first('password_confirmation') }}</p>
            @endif
        </div>

        <div class="flex items-center gap-3 pt-1">
            <button type="submit" class="btn-primary !py-2.5 !px-5 !text-xs">Perbarui Kata Sandi</button>

            @if (session('status') === 'password-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2500)"
                   class="text-xs font-bold text-primary">
                    Kata sandi diperbarui.
                </p>
            @endif
        </div>
    </form>
</section>
