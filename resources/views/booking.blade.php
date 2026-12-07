<x-public-layout title="Pesan Tiket Kunjungan">
    @php
        $requestedDate = request('visit_date');
        $defaultDate = now()->addDay()->toDateString();
        if (
            is_string($requestedDate)
            && preg_match('/^\d{4}-\d{2}-\d{2}$/', $requestedDate)
            && $requestedDate >= now()->toDateString()
            && $requestedDate <= $maxDate
        ) {
            $defaultDate = $requestedDate;
        }
        $initialDate = old('visit_date', $defaultDate);
    @endphp

    <div class="space-y-8">
        {{-- Editorial Header --}}
        <header class="border-b border-outline-variant/40 pb-6">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1 text-xs font-bold text-primary hover:underline">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">arrow_back</span>
                Kembali ke Beranda
            </a>
            <h1 class="mt-3 font-display text-3xl font-semibold tracking-tight text-on-surface sm:text-5xl">
                Pesan Tiket Kunjungan
            </h1>
            <p class="mt-2 max-w-2xl text-sm text-on-surface-variant sm:text-base">
                Pilih tanggal rencana kunjungan, tentukan jumlah tiket masuk serta fasilitas tambahan, lalu lengkapi identitas pemesan.
            </p>
        </header>

        <form method="POST" action="{{ route('booking.store') }}" id="booking-form" class="grid grid-cols-1 gap-8 lg:grid-cols-12 lg:items-start">
            @csrf

            {{-- Left Column: Steps 1-4 --}}
            <div class="space-y-6 lg:col-span-7 xl:col-span-8">
                {{-- Step 1: Tanggal Kunjungan --}}
                <section class="card space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-outline-variant/30 pb-3.5">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-primary text-xs font-bold text-on-primary">1</span>
                            <h2 class="text-base font-bold text-on-surface sm:text-lg">Tanggal Kunjungan</h2>
                        </div>
                        <span class="text-xs text-on-surface-variant">Maks. {{ \Carbon\Carbon::parse($maxDate)->isoFormat('D MMM Y') }}</span>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2 sm:items-start">
                        <div>
                            <label for="visit_date" class="block text-xs font-bold text-on-surface mb-1">Pilih Tanggal *</label>
                            <input type="date" id="visit_date" name="visit_date"
                                   value="{{ $initialDate }}"
                                   min="{{ now()->toDateString() }}" max="{{ $maxDate }}" required
                                   onchange="handleDateChange()"
                                   class="field py-3 px-4 font-semibold {{ $errors->has('visit_date') ? 'border-red-500 focus:border-red-500' : '' }}">
                            @error('visit_date')
                                <p class="mt-1.5 text-xs font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div id="quota-banner" class="rounded-xl border border-outline-variant/40 bg-surface-container-low p-3.5 text-xs" role="status" aria-live="polite">
                            <p class="font-bold text-on-surface" id="quota-status-title">Memeriksa kuota tanggal...</p>
                            <p class="mt-1 text-on-surface-variant leading-relaxed" id="quota-status-desc">
                                Ketersediaan tiket dan unit sewa diperbarui otomatis sesuai tanggal pilihan.
                            </p>
                        </div>
                    </div>
                </section>

                {{-- Step 2: Tiket Masuk --}}
                <section class="card space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-outline-variant/30 pb-3.5">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-primary text-xs font-bold text-on-primary">2</span>
                            <h2 class="text-base font-bold text-on-surface sm:text-lg">Tiket Masuk Pengunjung</h2>
                        </div>
                        <span class="rounded-full bg-sand px-3 py-0.5 text-xs font-bold text-primary">Wajib min. 1 tiket</span>
                    </div>

                    <div class="space-y-3">
                        @forelse ($ticketTypes as $type)
                            <div class="flex flex-col justify-between gap-4 rounded-2xl border border-outline-variant/40 bg-surface-container-low/50 p-4 sm:flex-row sm:items-center">
                                <div class="flex items-start gap-3.5">
                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-fixed text-on-primary-fixed">
                                        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">
                                            {{ str_contains(strtolower($type->name), 'anak') ? 'child_care' : 'person' }}
                                        </span>
                                    </div>
                                    <div>
                                        <h3 class="text-base font-bold text-on-surface">{{ $type->name }}</h3>
                                        <p class="text-xs text-on-surface-variant">Tiket masuk kawasan sungai &amp; perbukitan</p>
                                        <p class="mt-1 font-display text-xl font-semibold tabular-nums text-primary">
                                            <span class="mr-0.5 font-sans text-xs font-semibold text-on-surface-variant">Rp</span>{{ number_format($type->price, 0, ',', '.') }}
                                            <span class="font-sans text-xs font-normal text-on-surface-variant">/ orang</span>
                                        </p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 self-end rounded-full border border-outline-variant/50 bg-surface-container-lowest p-1 sm:self-center">
                                    <button type="button"
                                            class="flex h-10 w-10 items-center justify-center rounded-full bg-surface-container-low text-on-surface transition-colors hover:bg-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                                            aria-label="Kurangi jumlah tiket {{ $type->name }}"
                                            onclick="changeQty('ticket_{{ $type->id }}', -1)">
                                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">remove</span>
                                    </button>
                                    <input type="number" id="ticket_{{ $type->id }}" name="tickets[{{ $type->id }}]"
                                           value="{{ old('tickets.'.$type->id, 0) }}" min="0" max="50" inputmode="numeric"
                                           class="w-12 border-0 bg-transparent p-0 text-center text-sm font-bold tabular-nums focus:ring-0"
                                           data-price="{{ $type->price }}" data-label="Tiket {{ $type->name }}"
                                           onchange="updateTotals()" aria-label="Jumlah tiket {{ $type->name }}">
                                    <button type="button"
                                            class="flex h-10 w-10 items-center justify-center rounded-full bg-primary text-on-primary transition-colors hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                                            aria-label="Tambah jumlah tiket {{ $type->name }}"
                                            onclick="changeQty('ticket_{{ $type->id }}', 1)">
                                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add</span>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-on-surface-variant">Belum ada jenis tiket aktif.</p>
                        @endforelse
                    </div>
                    @error('tickets')
                        <p class="text-xs font-semibold text-red-600">{{ $message }}</p>
                    @enderror
                </section>

                {{-- Step 3: Sewa Fasilitas --}}
                <section class="card space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-outline-variant/30 pb-3.5">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-primary text-xs font-bold text-on-primary">3</span>
                            <h2 class="text-base font-bold text-on-surface sm:text-lg">Sewa Fasilitas Tambahan</h2>
                        </div>
                        <span class="text-xs text-on-surface-variant">Opsional &middot; Bisa dilewati</span>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        @forelse ($facilities as $facility)
                            @php
                                $photoUrl = $facility->photo_path
                                    ? Storage::disk(config('filesystems.uploads'))->url($facility->photo_path)
                                    : ($facility->type === 'camping' ? asset('images/facility-camping.jpg') : asset('images/facility-gazebo.jpg'));
                            @endphp
                            <div class="flex flex-col justify-between overflow-hidden rounded-2xl border border-outline-variant/40 bg-surface-container-lowest">
                                <div>
                                    <div class="relative aspect-[16/10] w-full overflow-hidden bg-sand">
                                        <img src="{{ $photoUrl }}" alt="{{ $facility->name }}" class="h-full w-full object-cover" loading="lazy">
                                        <span data-facility-badge="{{ $facility->id }}"
                                              class="absolute right-2.5 top-2.5 rounded-full bg-primary-fixed px-2.5 py-0.5 text-[11px] font-bold text-on-primary-fixed shadow-sm">
                                            {{ $facility->availableUnits() }} unit siap
                                        </span>
                                    </div>

                                    <div class="p-4 pb-3">
                                        <h3 class="text-base font-bold text-on-surface">{{ $facility->name }}</h3>
                                        @if ($facility->description)
                                            <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-on-surface-variant">{{ $facility->description }}</p>
                                        @endif
                                        <p class="mt-2 font-display text-lg font-semibold tabular-nums text-primary">
                                            <span class="mr-0.5 font-sans text-xs font-semibold text-on-surface-variant">Rp</span>{{ number_format($facility->price, 0, ',', '.') }}
                                            <span class="font-sans text-xs font-normal text-on-surface-variant">/ unit</span>
                                        </p>
                                    </div>
                                </div>

                                <div class="mx-4 mb-4 flex items-center justify-between border-t border-outline-variant/25 pt-3">
                                    <span class="text-xs font-medium text-on-surface-variant">Jumlah unit</span>
                                    <div class="flex items-center gap-1.5 rounded-full border border-outline-variant/50 bg-surface-container-low p-1">
                                        <button type="button"
                                                class="flex h-9 w-9 items-center justify-center rounded-full bg-surface-container-lowest text-on-surface transition-colors hover:bg-surface-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                                                aria-label="Kurangi jumlah sewa {{ $facility->name }}"
                                                onclick="changeQty('facility_{{ $facility->id }}', -1)">
                                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">remove</span>
                                        </button>
                                        <input type="number" id="facility_{{ $facility->id }}" name="facilities[{{ $facility->id }}]"
                                               value="{{ old('facilities.'.$facility->id, 0) }}" min="0" max="{{ $facility->availableUnits() }}" inputmode="numeric"
                                               class="w-10 border-0 bg-transparent p-0 text-center text-xs font-bold tabular-nums focus:ring-0"
                                               data-price="{{ $facility->price }}" data-label="{{ $facility->name }}"
                                               onchange="updateTotals()" aria-label="Jumlah sewa {{ $facility->name }}">
                                        <button type="button"
                                                class="flex h-9 w-9 items-center justify-center rounded-full bg-primary text-on-primary transition-colors hover:bg-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary"
                                                aria-label="Tambah jumlah sewa {{ $facility->name }}"
                                                onclick="changeQty('facility_{{ $facility->id }}', 1)">
                                            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-on-surface-variant sm:col-span-2">Belum ada fasilitas sewa aktif.</p>
                        @endforelse
                    </div>
                    @error('facilities')
                        <p class="text-xs font-semibold text-red-600">{{ $message }}</p>
                    @enderror
                </section>

                {{-- Step 4: Data Pemesan --}}
                <section class="card space-y-4">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-outline-variant/30 pb-3.5">
                        <div class="flex items-center gap-2.5">
                            <span class="flex h-7 w-7 items-center justify-center rounded-full bg-primary text-xs font-bold text-on-primary">4</span>
                            <h2 class="text-base font-bold text-on-surface sm:text-lg">Identitas Pemesan</h2>
                        </div>
                        <span class="text-xs text-on-surface-variant">Tersimpan ke akun <strong>{{ auth()->user()->name }}</strong></span>
                    </div>

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="customer_name" class="block text-xs font-bold text-on-surface mb-1">Nama Lengkap Pemesan *</label>
                            <input id="customer_name" name="customer_name" value="{{ old('customer_name', auth()->user()->name) }}" required maxlength="100"
                                   placeholder="Nama sesuai KTP / identitas"
                                   class="field {{ $errors->has('customer_name') ? 'border-red-500' : '' }}">
                            @error('customer_name') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="customer_phone" class="block text-xs font-bold text-on-surface mb-1">Nomor WhatsApp Aktif *</label>
                            <input id="customer_phone" name="customer_phone" value="{{ old('customer_phone', auth()->user()->phone) }}" required maxlength="20"
                                   inputmode="tel" placeholder="08xxxxxxxxxx"
                                   class="field {{ $errors->has('customer_phone') ? 'border-red-500' : '' }}">
                            @error('customer_phone') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="customer_email" class="block text-xs font-bold text-on-surface mb-1">Alamat Email (Opsional)</label>
                            <input type="email" id="customer_email" name="customer_email" value="{{ old('customer_email', auth()->user()->email) }}"
                                   placeholder="nama@email.com"
                                   class="field {{ $errors->has('customer_email') ? 'border-red-500' : '' }}">
                            @error('customer_email') <p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </section>
            </div>

            {{-- Right Column: Sticky Order Summary --}}
            <aside class="lg:col-span-5 xl:col-span-4 lg:sticky lg:top-24">
                <div class="overflow-hidden rounded-2xl border border-outline-variant/50 bg-surface-container-lowest">
                    <div class="bg-primary px-6 py-5 text-on-primary">
                        <h2 class="font-display text-xl font-semibold text-white">Ringkasan Reservasi</h2>
                        <p class="mt-1 text-xs text-on-primary-container" id="summary-date-label">Tanggal kunjungan dipilih</p>
                    </div>

                    <div class="p-6 space-y-5">
                        {{-- Itemized Breakdown --}}
                        <div id="summary-items" class="space-y-2.5 text-sm">
                            <p class="text-xs italic text-on-surface-variant">Belum ada tiket atau fasilitas yang dipilih.</p>
                        </div>

                        <div class="border-t border-dashed border-outline-variant pt-4 flex items-baseline justify-between gap-3">
                            <span class="text-sm font-bold text-on-surface">Total Pembayaran</span>
                            <span class="font-display text-3xl font-semibold tabular-nums text-primary" id="grand-total" aria-live="polite" aria-atomic="true">Rp 0</span>
                        </div>

                        <div class="rounded-xl bg-sand/70 p-4 text-xs leading-relaxed text-on-surface-variant space-y-1.5">
                            <p class="font-bold text-on-surface flex items-center gap-1.5">
                                <span class="material-symbols-outlined text-[16px] text-primary" aria-hidden="true">account_balance</span>
                                Pembayaran Transfer Bank
                            </p>
                            <p>Tujuan: <strong class="text-on-surface">{{ $bankAccount }}</strong></p>
                            <p class="text-[11px]">Kode booking &amp; QR e-tiket langsung diterbitkan setelah formulir dikirim. Batas unggah bukti bayar 2 jam.</p>
                        </div>

                        <button type="submit" id="submit-booking-btn" class="btn-primary w-full !py-3.5 text-sm justify-center">
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">confirmation_number</span>
                            <span>Buat Pesanan &amp; Terbitkan E-Tiket</span>
                        </button>
                    </div>
                </div>
            </aside>
        </form>
    </div>

    <script>
        function formatRupiah(amount) {
            return 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
        }

        function changeQty(id, delta) {
            const input = document.getElementById(id);
            if (!input) return;
            const current = parseInt(input.value, 10) || 0;
            const min = parseInt(input.min, 10) || 0;
            const max = parseInt(input.max, 10);
            const safeMax = Number.isNaN(max) ? 999 : max;
            input.value = Math.max(min, Math.min(safeMax, current + delta));
            updateTotals();
        }

        function updateTotals() {
            let total = 0;
            const lines = [];

            document.querySelectorAll('input[data-price]').forEach((input) => {
                const qty = parseInt(input.value, 10) || 0;
                const price = parseInt(input.dataset.price, 10) || 0;
                if (qty > 0) {
                    const sub = qty * price;
                    total += sub;
                    lines.push({
                        label: input.dataset.label || 'Item',
                        qty,
                        sub,
                    });
                }
            });

            const grandTotalEl = document.getElementById('grand-total');
            if (grandTotalEl) {
                grandTotalEl.textContent = formatRupiah(total);
            }

            const summaryItemsEl = document.getElementById('summary-items');
            if (summaryItemsEl) {
                if (lines.length === 0) {
                    summaryItemsEl.innerHTML = '<p class="text-xs italic text-on-surface-variant">Belum ada tiket atau fasilitas yang dipilih.</p>';
                } else {
                    summaryItemsEl.innerHTML = lines.map((item) => `
                        <div class="flex items-baseline justify-between gap-3">
                            <span class="text-on-surface font-medium">${item.label} <span class="text-xs text-on-surface-variant">&times; ${item.qty}</span></span>
                            <span class="font-semibold tabular-nums text-on-surface shrink-0">${formatRupiah(item.sub)}</span>
                        </div>
                    `).join('');
                }
            }

            const dateInput = document.getElementById('visit_date');
            const summaryDateEl = document.getElementById('summary-date-label');
            if (dateInput && summaryDateEl && dateInput.value) {
                const parsed = new Date(dateInput.value + 'T00:00:00');
                if (!Number.isNaN(parsed.getTime())) {
                    summaryDateEl.textContent = 'Kunjungan: ' + parsed.toLocaleDateString('id-ID', {
                        weekday: 'long',
                        day: 'numeric',
                        month: 'long',
                        year: 'numeric',
                    });
                }
            }
        }

        async function handleDateChange() {
            updateTotals();
            const dateInput = document.getElementById('visit_date');
            const titleEl = document.getElementById('quota-status-title');
            const descEl = document.getElementById('quota-status-desc');
            const bannerEl = document.getElementById('quota-banner');
            if (!dateInput || !dateInput.value || !titleEl || !descEl || !bannerEl) return;

            titleEl.textContent = 'Memeriksa ketersediaan...';
            descEl.textContent = 'Mengambil sisa kuota tiket dan fasilitas...';

            try {
                const res = await fetch(`{{ route('ketersediaan') }}?tanggal=${encodeURIComponent(dateInput.value)}`, {
                    headers: { 'Accept': 'application/json' },
                });

                if (!res.ok) {
                    bannerEl.className = 'rounded-xl border border-red-200 bg-red-50 p-3.5 text-xs';
                    titleEl.className = 'font-bold text-red-800';
                    titleEl.textContent = 'Tanggal di luar jendela pemesanan';
                    descEl.textContent = 'Pilih tanggal mulai hari ini hingga batas pemesanan aktif.';
                    return;
                }

                const data = await res.json();
                if (!data.is_open) {
                    bannerEl.className = 'rounded-xl border border-red-200 bg-red-50 p-3.5 text-xs';
                    titleEl.className = 'font-bold text-red-800';
                    titleEl.textContent = 'Kawasan tutup pada tanggal ini';
                    descEl.textContent = data.close_note || 'Silakan pilih tanggal kunjungan lainnya.';
                } else {
                    bannerEl.className = 'rounded-xl border border-primary/25 bg-primary-fixed/40 p-3.5 text-xs';
                    titleEl.className = 'font-bold text-on-primary-fixed';
                    titleEl.textContent = `Tersedia · Sisa ${data.ticket_remaining} dari ${data.ticket_quota} tiket`;
                    descEl.textContent = 'Kuota tiket dan unit sewa fasilitas siap dipesan pada tanggal ini.';
                }

                if (Array.isArray(data.facilities)) {
                    data.facilities.forEach((fac) => {
                        const badge = document.querySelector(`[data-facility-badge="${fac.id}"]`);
                        const input = document.getElementById(`facility_${fac.id}`);
                        if (badge) {
                            badge.textContent = fac.remaining > 0 ? `${fac.remaining} unit siap` : 'Penuh';
                            badge.className = fac.remaining > 0
                                ? 'absolute right-2.5 top-2.5 rounded-full bg-primary-fixed px-2.5 py-0.5 text-[11px] font-bold text-on-primary-fixed shadow-sm'
                                : 'absolute right-2.5 top-2.5 rounded-full bg-red-100 px-2.5 py-0.5 text-[11px] font-bold text-red-800 shadow-sm';
                        }
                        if (input) {
                            input.max = fac.remaining;
                            if ((parseInt(input.value, 10) || 0) > fac.remaining) {
                                input.value = fac.remaining;
                            }
                        }
                    });
                    updateTotals();
                }
            } catch (e) {
                titleEl.textContent = 'Informasi kuota siap saat dikirim';
                descEl.textContent = 'Sistem akan memvalidasi sisa kuota saat pesanan disimpan.';
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            updateTotals();
            handleDateChange();
        });
    </script>
</x-public-layout>
