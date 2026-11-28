<x-admin-layout>
    <x-slot name="header">Kelola Pengguna</x-slot>

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed text-[11px] font-bold uppercase tracking-wider">
                    Hak Akses &amp; Keamanan
                </span>
                <span class="text-xs text-on-surface-variant">&bull; Akun Staf &amp; Pengelola</span>
            </div>
            <h1 class="text-2xl font-extrabold text-on-surface tracking-tight">Kelola Akun Pengguna</h1>
            <p class="text-xs text-on-surface-variant mt-0.5">Tambah akun operator gerbang, admin, atau perbarui kredensial pengguna.</p>
        </div>
    </div>

    @if (session('status'))
        <div class="mb-6 p-4 rounded-2xl bg-primary-fixed/50 border border-primary/20 text-xs font-bold text-on-primary-fixed flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">check_circle</span>
            <span>{{ session('status') }}</span>
        </div>
    @endif
    @if ($errors->any())
        <div class="mb-6 p-4 rounded-2xl bg-red-50 border border-red-200 text-xs font-bold text-red-800 flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">error</span>
            <span>{{ $errors->first() }}</span>
        </div>
    @endif

    {{-- Form Tambah Pengguna --}}
    <section class="card mb-6 space-y-4">
        <div class="flex items-center gap-2">
            <span class="material-symbols-outlined text-primary text-[20px]">person_add</span>
            <h2 class="text-base font-bold text-on-surface">Tambah Akun Internal</h2>
        </div>
        <p class="text-xs text-on-surface-variant">Buat kredensial login untuk petugas gerbang atau administrator tambahan.</p>

        <form method="POST" action="{{ route('admin.pengguna.store') }}" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
            @csrf
            <div>
                <label for="new_name" class="block text-xs font-bold text-on-surface mb-1">Nama Lengkap *</label>
                <input id="new_name" name="name" value="{{ old('name') }}" required maxlength="255" class="field text-xs py-2 px-3">
            </div>
            <div>
                <label for="new_email" class="block text-xs font-bold text-on-surface mb-1">Alamat Email *</label>
                <input id="new_email" type="email" name="email" value="{{ old('email') }}" required maxlength="255" class="field text-xs py-2 px-3">
            </div>
            <div>
                <label for="new_phone" class="block text-xs font-bold text-on-surface mb-1">No. Telepon / WA</label>
                <input id="new_phone" name="phone" value="{{ old('phone') }}" maxlength="20" class="field text-xs py-2 px-3">
            </div>
            <div>
                <label for="new_role" class="block text-xs font-bold text-on-surface mb-1">Hak Akses / Peran</label>
                <select id="new_role" name="role" class="field text-xs py-2 px-3">
                    <option value="operator">Operator Gerbang</option>
                    <option value="admin">Administrator</option>
                </select>
            </div>
            <div>
                <label for="new_password" class="block text-xs font-bold text-on-surface mb-1">Kata Sandi *</label>
                <input id="new_password" type="password" name="password" required class="field text-xs py-2 px-3">
            </div>
            <div>
                <label for="new_password_confirmation" class="block text-xs font-bold text-on-surface mb-1">Ulangi Sandi *</label>
                <input id="new_password_confirmation" type="password" name="password_confirmation" required class="field text-xs py-2 px-3">
            </div>
            <div class="sm:col-span-2 lg:col-span-3 flex justify-end pt-2">
                <button type="submit" class="btn-primary !py-2.5 !px-6 !text-xs flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-[16px]">add</span>
                    <span>Buat Akun Baru</span>
                </button>
            </div>
        </form>
    </section>

    {{-- Daftar Pengguna --}}
    <section class="card space-y-4">
        <div class="flex items-center justify-between pb-2 border-b border-outline-variant/20">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-primary text-[20px]">manage_accounts</span>
                <h2 class="text-base font-bold text-on-surface">Daftar Akun Terdaftar</h2>
            </div>
            <span class="text-xs font-bold text-on-surface-variant">{{ $users->count() }} Akun</span>
        </div>

        <div class="space-y-3">
            @foreach ($users as $user)
                <div class="p-4 rounded-2xl bg-surface-container-low border border-outline-variant/30 space-y-3">
                    <form method="POST" action="{{ route('admin.pengguna.update', $user) }}" class="space-y-3">
                        @csrf
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                            <div>
                                <label class="text-[10px] font-bold text-on-surface-variant uppercase">Nama</label>
                                <input name="name" value="{{ $user->name }}" required maxlength="255" class="field text-xs py-1.5 px-2.5 font-bold" aria-label="Nama {{ $user->email }}">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-on-surface-variant uppercase">Email</label>
                                <input type="email" name="email" value="{{ $user->email }}" required maxlength="255" class="field text-xs py-1.5 px-2.5" aria-label="Email {{ $user->name }}">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-on-surface-variant uppercase">Telepon</label>
                                <input name="phone" value="{{ $user->phone }}" maxlength="20" class="field text-xs py-1.5 px-2.5" aria-label="Telepon {{ $user->name }}">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-on-surface-variant uppercase">Peran</label>
                                <select name="role" class="field text-xs py-1.5 px-2.5" aria-label="Peran {{ $user->name }}">
                                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                                    <option value="operator" {{ $user->role === 'operator' ? 'selected' : '' }}>Operator</option>
                                    <option value="customer" {{ $user->role === 'customer' ? 'selected' : '' }}>Wisatawan</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 items-end pt-1">
                            <div>
                                <label class="text-[10px] font-bold text-on-surface-variant uppercase">Sandi Baru (Kosongkan jika tak diubah)</label>
                                <input type="password" name="password" placeholder="Sandi baru" class="field text-xs py-1.5 px-2.5" aria-label="Sandi baru {{ $user->name }}">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-on-surface-variant uppercase">Ulangi Sandi Baru</label>
                                <input type="password" name="password_confirmation" placeholder="Ulangi sandi" class="field text-xs py-1.5 px-2.5" aria-label="Ulangi sandi baru {{ $user->name }}">
                            </div>
                            <div class="flex items-center gap-2">
                                <button type="submit" class="btn-secondary !py-2 !px-4 !text-xs w-full">Simpan</button>
                            </div>
                        </div>
                    </form>

                    @if ($user->id !== auth()->id())
                        <div class="flex justify-end pt-2 border-t border-outline-variant/15">
                            <form method="POST" action="{{ route('admin.pengguna.destroy', $user) }}" onsubmit="return confirm('Hapus akun {{ $user->email }}?')">
                                @csrf
                                <button type="submit" class="btn-danger-ghost !py-1.5 !px-2.5 !text-xs">Hapus Akun</button>
                            </form>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </section>
</x-admin-layout>
