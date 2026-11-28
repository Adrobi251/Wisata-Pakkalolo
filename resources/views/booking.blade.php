<x-public-layout>
    <div class="max-w-3xl mx-auto">
        <div class="mb-6">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1 text-xs font-semibold text-primary hover:underline mb-2">
                <span class="material-symbols-outlined text-[16px]">arrow_back</span>
                Kembali ke Beranda
            </a>
            <h1 class="text-2xl font-bold text-on-surface">Pesan Tiket Kunjungan</h1>
            <p class="text-sm text-on-surface-variant">Pilih tanggal, tiket masuk, fasilitas, dan lengkapi data pemesanan.</p>
        </div>

        <form method="POST" action="{{ route('booking.store') }}" class="space-y-6" id="booking-form">
            @csrf

            {{-- Step 1: Tanggal Kunjungan --}}
            <section class="card space-y-3">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center font-bold text-xs">1</span>
                    <h2 class="text-base font-bold text-on-surface">Pilih Tanggal Kunjungan</h2>
                </div>

                <div>
                    <label for="visit_date" class="block text-xs font-semibold text-on-surface-variant mb-1">Tanggal Kunjungan</label>
                    <div class="relative">
                        <input type="date" id="visit_date" name="visit_date" value="{{ old('visit_date', now()->addDay()->toDateString()) }}"
                               min="{{ now()->toDateString() }}" max="{{ $maxDate }}" required
                               class="field py-3 px-4 font-medium text-sm {{ $errors->has('visit_date') ? 'border-red-400 focus:border-red-500' : '' }}">
                    </div>
                    <p class="mt-1.5 text-xs text-on-surface-variant flex items-center gap-1">
                        <span class="material-symbols-outlined text-[14px] text-primary">event_available</span>
                        Pemesanan daring dibuka hingga {{ \Carbon\Carbon::parse($maxDate)->isoFormat('D MMMM Y') }}.
                    </p>
                    @error('visit_date') <p class="text-xs text-red-600 mt-1 font-semibold">{{ $message }}</p> @enderror
                </div>
            </section>

            {{-- Step 2: Tiket Masuk --}}
            <section class="card space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="w-7 h-7 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center font-bold text-xs">2</span>
                        <h2 class="text-base font-bold text-on-surface">Pilih Tiket Masuk</h2>
                    </div>
                    <span class="text-xs text-on-surface-variant font-medium">Wajib minimal 1 tiket</span>
                </div>

                <div class="space-y-3">
                    @forelse ($ticketTypes as $type)
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-4 rounded-2xl bg-surface-container-low border border-outline-variant/30">
                            <div class="flex items-start gap-3">
                                <div class="w-10 h-10 rounded-xl bg-surface-container-lowest flex items-center justify-center text-primary shrink-0 shadow-xs">
                                    <span class="material-symbols-outlined text-[22px]">
                                        {{ str_contains(strtolower($type->name), 'anak') ? 'child_care' : 'person' }}
                                    </span>
                                </div>
                                <div>
                                    <h3 class="text-sm font-bold text-on-surface">{{ $type->name }}</h3>
                                    <p class="text-xs text-on-surface-variant">Akses gardu pandang &amp; asuransi</p>
                                    <p class="text-sm font-extrabold text-primary tabular-nums mt-0.5">
                                        Rp {{ number_format($type->price, 0, ',', '.') }}
                                        <span class="text-xs font-normal text-on-surface-variant">/ orang</span>
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center self-end sm:self-center gap-2 bg-surface-container-lowest rounded-full p-1 border border-outline-variant/40">
                                <button type="button" class="w-10 h-10 rounded-full bg-surface-container-low text-on-surface flex items-center justify-center hover:bg-surface-container active:scale-95 transition-transform focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                                        aria-label="Kurangi jumlah tiket {{ $type->name }}"
                                        onclick="changeQty('ticket_{{ $type->id }}', -1)">
                                    <span class="material-symbols-outlined text-[20px]">remove</span>
                                </button>
                                <input type="number" id="ticket_{{ $type->id }}" name="tickets[{{ $type->id }}]"
                                       value="{{ old('tickets.'.$type->id, 0) }}" min="0" max="50" inputmode="numeric"
                                       class="w-12 text-center font-bold text-sm border-0 p-0 focus:ring-0 bg-transparent tabular-nums"
                                       data-price="{{ $type->price }}" onchange="updateTotals()" aria-label="Jumlah tiket {{ $type->name }}">
                                <button type="button" class="w-10 h-10 rounded-full bg-primary-container text-on-primary flex items-center justify-center hover:bg-primary active:scale-95 transition-transform focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                                        aria-label="Tambah jumlah tiket {{ $type->name }}"
                                        onclick="changeQty('ticket_{{ $type->id }}', 1)">
                                    <span class="material-symbols-outlined text-[20px]">add</span>
                                </button>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-on-surface-variant">Belum ada jenis tiket aktif.</p>
                    @endforelse
                </div>
                @error('tickets') <p class="text-xs text-red-600 font-semibold">{{ $message }}</p> @enderror
            </section>

            {{-- Step 3: Sewa Fasilitas --}}
            <section class="card space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <span class="w-7 h-7 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center font-bold text-xs">3</span>
                        <h2 class="text-base font-bold text-on-surface">Sewa Fasilitas (Opsional)</h2>
                    </div>
                    <span class="text-xs text-on-surface-variant">Bisa dilewati</span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @forelse ($facilities as $facility)
                        <div class="rounded-2xl border border-outline-variant/30 bg-surface-container-lowest overflow-hidden flex flex-col justify-between shadow-xs">
                            @if ($facility->photo_path)
                                <img src="{{ Storage::disk(config('filesystems.uploads'))->url($facility->photo_path) }}" alt="{{ $facility->name }}" class="h-32 w-full object-cover">
                            @else
                                <div class="h-28 w-full bg-gradient-to-br from-primary-fixed to-secondary-container flex items-center justify-center text-primary">
                                    <span class="material-symbols-outlined text-[36px]">
                                        {{ $facility->type === 'camping' ? 'camping' : 'deck' }}
                                    </span>
                                </div>
                            @endif

                            <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                                <div>
                                    <div class="flex items-start justify-between gap-2">
                                        <h3 class="text-sm font-bold text-on-surface">{{ $facility->name }}</h3>
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-secondary-container text-on-secondary-container whitespace-nowrap">
                                            {{ $facility->availableUnits() }} unit siap
                                        </span>
                                    </div>
                                    @if ($facility->description)
                                        <p class="mt-1 text-xs text-on-surface-variant line-clamp-2">{{ $facility->description }}</p>
                                    @endif
                                    <p class="mt-2 text-sm font-extrabold text-primary tabular-nums">
                                        Rp {{ number_format($facility->price, 0, ',', '.') }}
                                        <span class="text-xs font-normal text-on-surface-variant">/ unit</span>
                                    </p>
                                </div>

                                <div class="flex items-center justify-between pt-2 border-t border-outline-variant/20">
                                    <span class="text-xs text-on-surface-variant font-medium">Jumlah sewa:</span>
                                    <div class="flex items-center gap-1.5 bg-surface-container-low rounded-full p-1 border border-outline-variant/40">
                                        <button type="button" class="w-10 h-10 rounded-full bg-surface-container-lowest text-on-surface flex items-center justify-center hover:bg-surface-container active:scale-95 transition-transform focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                                                aria-label="Kurangi jumlah sewa {{ $facility->name }}"
                                                onclick="changeQty('facility_{{ $facility->id }}', -1)">
                                            <span class="material-symbols-outlined text-[18px]">remove</span>
                                        </button>
                                        <input type="number" id="facility_{{ $facility->id }}" name="facilities[{{ $facility->id }}]"
                                               value="{{ old('facilities.'.$facility->id, 0) }}" min="0" max="{{ $facility->availableUnits() }}" inputmode="numeric"
                                               class="w-10 text-center font-bold text-xs border-0 p-0 focus:ring-0 bg-transparent tabular-nums"
                                               data-price="{{ $facility->price }}" onchange="updateTotals()" aria-label="Jumlah sewa {{ $facility->name }}">
                                        <button type="button" class="w-10 h-10 rounded-full bg-primary-container text-on-primary flex items-center justify-center hover:bg-primary active:scale-95 transition-transform focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                                                aria-label="Tambah jumlah sewa {{ $facility->name }}"
                                                onclick="changeQty('facility_{{ $facility->id }}', 1)">
                                            <span class="material-symbols-outlined text-[18px]">add</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-on-surface-variant col-span-full">Belum ada fasilitas sewa.</p>
                    @endforelse
                </div>
            </section>

            {{-- Step 4: Data Pengunjung --}}
            <section class="card space-y-4">
                <div class="flex items-center gap-2">
                    <span class="w-7 h-7 rounded-full bg-primary-fixed text-on-primary-fixed flex items-center justify-center font-bold text-xs">4</span>
                    <h2 class="text-base font-bold text-on-surface">Data Pemesan / Pengunjung</h2>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3.5">
                    <div>
                        <label for="customer_name" class="block text-xs font-semibold text-on-surface-variant mb-1">Nama Lengkap *</label>
                        <input id="customer_name" name="customer_name" value="{{ old('customer_name') }}" required maxlength="100"
                               placeholder="Nama sesuai KTP"
                               class="field py-2.5 px-3 {{ $errors->has('customer_name') ? 'border-red-400' : '' }}">
                        @error('customer_name') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="customer_phone" class="block text-xs font-semibold text-on-surface-variant mb-1">Nomor WhatsApp *</label>
                        <input id="customer_phone" name="customer_phone" value="{{ old('customer_phone') }}" required maxlength="20"
                               inputmode="tel" placeholder="08xxxxxxxxxx"
                               class="field py-2.5 px-3 {{ $errors->has('customer_phone') ? 'border-red-400' : '' }}">
                        @error('customer_phone') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="sm:col-span-2 lg:col-span-1">
                        <label for="customer_email" class="block text-xs font-semibold text-on-surface-variant mb-1">Email (opsional)</label>
                        <input type="email" id="customer_email" name="customer_email" value="{{ old('customer_email') }}"
                               placeholder="nama@email.com"
                               class="field py-2.5 px-3 {{ $errors->has('customer_email') ? 'border-red-400' : '' }}">
                        @error('customer_email') <p class="text-xs text-red-600 mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>
            </section>

            {{-- Summary & Submit Card --}}
            <section class="card bg-surface-container-low border-primary/20 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-outline-variant/30">
                    <span class="text-sm font-bold text-on-surface">Total Estimasi Pembayaran:</span>
                    <span class="text-2xl font-extrabold text-primary tabular-nums text-right" id="grand-total" aria-live="polite" aria-atomic="true">Rp 0</span>
                </div>

                <div class="p-3.5 rounded-xl bg-surface-container-lowest border border-outline-variant/30 flex items-start gap-3">
                    <span class="material-symbols-outlined text-primary text-[20px] shrink-0 mt-0.5">account_balance</span>
                    <div class="text-xs text-on-surface-variant leading-relaxed">
                        Pembayaran via transfer bank ke <strong>{{ $bankAccount }}</strong>.
                        E-ticket dengan kode booking akan langsung diterbitkan setelah formulir dikirim.
                    </div>
                </div>

                <button type="submit" class="btn-primary w-full !py-3.5 shadow-lg flex items-center justify-center gap-2">
                    <span class="material-symbols-outlined text-[20px]">send</span>
                    <span>Pesan Tiket Sekarang</span>
                </button>
            </section>
        </form>
    </div>

    <script>
        function changeQty(id, delta) {
            const input = document.getElementById(id);
            if (!input) return;
            const current = parseInt(input.value) || 0;
            const min = parseInt(input.min) || 0;
            const max = parseInt(input.max) || 999;
            const next = Math.max(min, Math.min(max, current + delta));
            input.value = next;
            updateTotals();
        }

        function updateTotals() {
            let total = 0;
            document.querySelectorAll('input[data-price]').forEach((input) => {
                const qty = parseInt(input.value) || 0;
                const price = parseInt(input.dataset.price) || 0;
                total += qty * price;
            });
            const grandTotalEl = document.getElementById('grand-total');
            if (grandTotalEl) {
                grandTotalEl.textContent = 'Rp ' + total.toLocaleString('id-ID');
            }
        }

        document.addEventListener('DOMContentLoaded', updateTotals);
    </script>
</x-public-layout>
