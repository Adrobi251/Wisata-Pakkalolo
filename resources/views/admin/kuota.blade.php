<x-admin-layout>
    <x-slot name="header">Kalender Kuota</x-slot>

    {{-- Page Header --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <div class="flex flex-wrap items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed text-[11px] font-bold uppercase tracking-wider">
                    Daya Dukung Lingkungan
                </span>
                <span class="text-xs text-on-surface-variant">&bull; Standar Default: {{ $default }} tiket/hari</span>
            </div>
            <h1 class="text-2xl font-extrabold text-on-surface tracking-tight">Kalender &amp; Batas Kuota Harian</h1>
            <p class="text-xs text-on-surface-variant mt-0.5">Atur batasan jumlah pengunjung harian atau tandai tanggal penutupan kawasan wisata.</p>
        </div>
    </div>

    @if (session('status'))
        <div class="mb-6 p-4 rounded-2xl bg-primary-fixed/50 border border-primary/20 text-xs font-bold text-on-primary-fixed flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px]">check_circle</span>
            <span>{{ session('status') }}</span>
        </div>
    @endif

    <div class="card !p-0 overflow-hidden">
        <div class="overflow-x-auto">
            {{-- Form per baris harus di luar tabel: <form> tidak valid di dalam <tr>. --}}
            @foreach ($rows as $row)
                <form id="kuota-{{ $loop->index }}" method="POST" action="{{ route('admin.kuota.update') }}">
                    @csrf
                    <input type="hidden" name="date" value="{{ $row['date'] }}">
                </form>
            @endforeach

            <table class="w-full min-w-[760px] text-xs">
                <thead>
                    <tr class="text-left text-on-surface-variant bg-surface-container-low/70 border-b border-outline-variant/30 font-bold uppercase tracking-wider">
                        <th class="py-3 px-4">Tanggal Kunjungan</th>
                        <th class="py-3 px-4 text-right">Tiket Terpakai</th>
                        <th class="py-3 px-4">Batas Kuota</th>
                        <th class="py-3 px-4 text-center">Status Tutup</th>
                        <th class="py-3 px-4">Alasan / Catatan Tutup</th>
                        <th class="py-3 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant/20">
                    @foreach ($rows as $row)
                        @php $tanggal = \Carbon\Carbon::parse($row['date']); @endphp
                        <tr class="hover:bg-surface-container-low/40 transition-colors {{ $row['is_closed'] ? 'bg-red-50/60' : '' }}">
                            <td class="py-3 px-4 whitespace-nowrap">
                                <span class="font-bold text-on-surface">{{ $tanggal->isoFormat('ddd, D MMMM Y') }}</span>
                                @if ($tanggal->isToday())
                                    <span class="ml-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-primary-fixed text-on-primary-fixed">HARI INI</span>
                                @endif
                            </td>

                            <td class="py-3 px-4 text-right font-bold text-on-surface tabular-nums">
                                {{ $row['used'] }} <span class="text-on-surface-variant font-normal">/ {{ $row['quota'] !== null ? $row['quota'] : $default }}</span>
                            </td>

                            <td class="py-3 px-4">
                                <input type="number" name="ticket_quota" form="kuota-{{ $loop->index }}" value="{{ $row['quota'] }}" min="0" placeholder="Default {{ $default }}"
                                       class="w-24 field !mt-0 text-xs py-1.5 px-2.5 font-bold" aria-label="Batas kuota {{ $row['date'] }}">
                            </td>

                            <td class="py-3 px-4 text-center">
                                <label class="inline-flex items-center gap-1.5 cursor-pointer text-xs font-semibold {{ $row['is_closed'] ? 'text-red-700' : 'text-on-surface-variant' }}">
                                    <input type="checkbox" name="is_closed" value="1" form="kuota-{{ $loop->index }}" {{ $row['is_closed'] ? 'checked' : '' }}
                                           class="rounded border-outline-variant text-red-600 focus:ring-red-500">
                                    <span>Tutup</span>
                                </label>
                            </td>

                            <td class="py-3 px-4">
                                <input name="close_note" form="kuota-{{ $loop->index }}" value="{{ $row['close_note'] }}" maxlength="255" placeholder="Alasan jika tutup"
                                       class="w-48 field !mt-0 text-xs py-1.5 px-2.5" aria-label="Catatan penutupan {{ $row['date'] }}">
                            </td>

                            <td class="py-3 px-4 text-right">
                                <button type="submit" form="kuota-{{ $loop->index }}" class="btn-primary !py-1.5 !px-3.5 !text-xs">
                                    Simpan
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
