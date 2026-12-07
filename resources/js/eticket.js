/*
 * E-ticket offline: simpan tiket yang dibuka ke IndexedDB, render daftar di /tiket.
 */
const DB_NAME = 'pakkalolo';
const STORE = 'etickets';

function openDb() {
    return new Promise((resolve, reject) => {
        const request = indexedDB.open(DB_NAME, 1);
        request.onupgradeneeded = () => {
            if (!request.result.objectStoreNames.contains(STORE)) {
                request.result.createObjectStore(STORE, { keyPath: 'code' });
            }
        };
        request.onsuccess = () => resolve(request.result);
        request.onerror = () => reject(request.error);
    });
}

async function saveTicket(data) {
    const db = await openDb();
    await new Promise((resolve, reject) => {
        const tx = db.transaction(STORE, 'readwrite');
        tx.objectStore(STORE).put(data);
        tx.oncomplete = resolve;
        tx.onerror = () => reject(tx.error);
    });
    db.close();
}

async function listTickets() {
    const db = await openDb();
    const tickets = await new Promise((resolve, reject) => {
        const request = db.transaction(STORE, 'readonly').objectStore(STORE).getAll();
        request.onsuccess = () => resolve(request.result);
        request.onerror = () => reject(request.error);
    });
    db.close();
    return tickets.sort((a, b) => (a.visit_date < b.visit_date ? 1 : -1));
}

function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function formatVisitDate(isoDate) {
    if (!isoDate) return '-';
    const parsed = new Date(`${isoDate}T00:00:00`);
    if (Number.isNaN(parsed.getTime())) return escapeHtml(isoDate);
    return parsed.toLocaleDateString('id-ID', {
        weekday: 'short',
        day: 'numeric',
        month: 'short',
        year: 'numeric',
    });
}

function statusMeta(status) {
    switch (status) {
        case 'paid':
            return { pill: 'bg-primary-fixed text-on-primary-fixed', label: 'LUNAS · SIAP PAKAI' };
        case 'checked_in':
            return { pill: 'bg-secondary-container text-on-secondary-container', label: 'SUDAH CHECK-IN' };
        case 'cancelled':
            return { pill: 'bg-red-100 text-red-800', label: 'DIBATALKAN' };
        case 'expired':
            return { pill: 'bg-red-100 text-red-800', label: 'KEDALUWARSA' };
        case 'no_show':
            return { pill: 'bg-red-100 text-red-800', label: 'TIDAK HADIR' };
        default:
            return { pill: 'bg-sand text-primary', label: 'MENUNGGU BAYAR' };
    }
}

// Simpan e-ticket yang sedang dibuka.
document.querySelectorAll('[data-eticket]').forEach((el) => {
    saveTicket({
        code: el.dataset.code,
        visit_date: el.dataset.date,
        status: el.dataset.status,
        total: el.dataset.total,
        url: el.dataset.url,
        saved_at: Date.now(),
    });
});

// Render daftar tiket di halaman /tiket.
const list = document.querySelector('[data-my-tickets]');
if (list) {
    listTickets().then((tickets) => {
        list.innerHTML = tickets.map((t) => {
            const meta = statusMeta(t.status);
            return `
                <a href="${escapeHtml(t.url)}" class="group block rounded-2xl border border-outline-variant/40 bg-surface-container-lowest p-5 transition-colors hover:border-primary/50 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-start gap-3.5">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-primary-fixed text-on-primary-fixed">
                                <span class="material-symbols-outlined text-[22px]" aria-hidden="true">confirmation_number</span>
                            </div>
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="font-mono text-base font-bold tracking-wider text-primary">${escapeHtml(t.code)}</p>
                                    <span class="rounded-full px-2.5 py-0.5 text-[10px] font-bold ${meta.pill}">${meta.label}</span>
                                </div>
                                <p class="mt-1 text-xs text-on-surface-variant">Tanggal kunjungan: <strong class="text-on-surface">${formatVisitDate(t.visit_date)}</strong></p>
                            </div>
                        </div>
                        <div class="flex items-center justify-between gap-3 border-t border-outline-variant/25 pt-2.5 sm:border-0 sm:pt-0 sm:justify-end">
                            <span class="font-display text-lg font-semibold tabular-nums text-on-surface">Rp ${Number(t.total || 0).toLocaleString('id-ID')}</span>
                            <span class="material-symbols-outlined text-[20px] text-primary transition-transform group-hover:translate-x-0.5" aria-hidden="true">chevron_right</span>
                        </div>
                    </div>
                </a>
            `;
        }).join('');
        const empty = document.querySelector('[data-no-tickets]');
        if (empty) empty.classList.toggle('hidden', tickets.length > 0);
    });
}
