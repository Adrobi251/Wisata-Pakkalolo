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
    return tickets.sort((a, b) => (a.visit_date < b.visit_date ? -1 : 1));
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
            const pill = t.status === 'paid' ? 'bg-primary-fixed text-on-primary-fixed'
                : t.status === 'checked_in' ? 'bg-secondary-container text-on-secondary-container'
                : 'bg-tertiary-fixed text-on-tertiary-fixed';

            return `
                <a href="${t.url}" class="block card !p-0 overflow-hidden transition-all hover:shadow-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary">
                    <div class="p-5 flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-primary-fixed flex items-center justify-center text-on-primary-fixed shadow-xs">
                                <span class="material-symbols-outlined text-[20px]">confirmation_number</span>
                            </div>
                            <div>
                                <p class="font-mono text-sm font-bold tracking-wider text-primary">${t.code}</p>
                                <p class="text-xs text-on-surface-variant">Kunjungan: ${t.visit_date}</p>
                                <p class="text-xs font-semibold text-on-surface tabular-nums">Total: Rp ${Number(t.total).toLocaleString('id-ID')}</p>
                            </div>
                        </div>
                        <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full ${pill}">${t.status.toUpperCase()}</span>
                    </div>
                </a>
            `;
        }).join('');
        const empty = document.querySelector('[data-no-tickets]');
        if (empty) empty.classList.toggle('hidden', tickets.length > 0);
    });
}
