import jsQR from 'jsqr';

const root = document.querySelector('[data-operator]');

if (root) {
    const VERIFY_KEY = root.dataset.verifyKey;
    const SCAN_URL = root.dataset.scanUrl;
    const CSRF = document.querySelector('meta[name="csrf-token"]').content;
    const resultsEl = document.getElementById('scan-results');
    const resultsEmpty = document.getElementById('results-empty');
    const video = document.getElementById('scan-video');
    const manualForm = document.getElementById('manual-form');
    const manualInput = document.getElementById('manual-payload');
    const startBtn = document.getElementById('scan-start');
    const stopBtn = document.getElementById('scan-stop');
    const scanError = document.getElementById('scan-error');
    const insecureNotice = document.getElementById('insecure-context-notice');
    const scanFile = document.getElementById('scan-file');

    if (!window.isSecureContext && insecureNotice) {
        insecureNotice.classList.remove('hidden');
    }
    const connBadge = document.getElementById('conn-badge');
    const connText = document.getElementById('conn-text');

    let stream = null;
    let lastCode = null;

    // --- Status koneksi + indikator antrean ---

    async function refreshConnBadge() {
        const queue = await getQueue().catch(() => []);
        const pending = queue.length;

        if (navigator.onLine) {
            connBadge.className = 'text-xs font-semibold px-3 py-1.5 rounded-full bg-green-100 text-green-800';
            connText.textContent = pending ? `Daring — ${pending} antrean disinkronkan` : 'Daring — tersambung';
        } else {
            connBadge.className = 'text-xs font-semibold px-3 py-1.5 rounded-full bg-amber-100 text-amber-800';
            connText.textContent = pending ? `Luring — ${pending} tiket menunggu sinkron` : 'Luring — verifikasi lokal aktif';
        }
    }

    window.addEventListener('online', refreshConnBadge);
    window.addEventListener('offline', refreshConnBadge);

    // --- Verifikasi HMAC offline (crypto.subtle) ---

    const hexToBytes = (hex) => new Uint8Array(hex.match(/.{2}/g).map((b) => parseInt(b, 16)));
    const bytesToHex = (bytes) => [...bytes].map((b) => b.toString(16).padStart(2, '0')).join('');

    async function hmac(payload) {
        const key = await crypto.subtle.importKey(
            'raw',
            hexToBytes(VERIFY_KEY),
            { name: 'HMAC', hash: 'SHA-256' },
            false,
            ['sign'],
        );
        return bytesToHex(new Uint8Array(await crypto.subtle.sign('HMAC', key, new TextEncoder().encode(payload))));
    }

    async function verifyLocally(payload) {
        const parts = payload.trim().split('|');
        if (parts.length !== 3) {
            // Kode booking saja tidak bisa diverifikasi offline; serahkan ke server.
            if (/^PKL-[A-Z0-9-]+$/i.test(payload.trim())) {
                return { ok: true, message: 'Kode manual — menunggu verifikasi server…' };
            }

            return { ok: false, message: 'Format QR tidak dikenal' };
        }

        const [code, date, token] = parts;

        if (!window.crypto?.subtle) {
            // Konteks HTTP tidak aman: crypto.subtle tidak tersedia, verifikasi tanda tangan diserahkan ke server.
            if (date !== new Date().toLocaleDateString('sv')) {
                return { ok: false, message: 'Bukan kunjungan hari ini' };
            }

            return { ok: true, message: 'Mengirim ke server untuk verifikasi (aktifkan HTTPS untuk verifikasi luring)…' };
        }

        if ((await hmac(`${code}|${date}`)) !== token) {
            return { ok: false, message: 'Token QR tidak valid' };
        }

        // toLocaleDateString('sv') menghasilkan YYYY-MM-DD zona waktu lokal.
        if (date !== new Date().toLocaleDateString('sv')) {
            return { ok: false, message: 'Bukan kunjungan hari ini' };
        }

        return { ok: true, message: 'Menunggu sinkronisasi…' };
    }

    // --- Antrean IndexedDB + sinkronisasi ---

    function openDb() {
        return new Promise((resolve, reject) => {
            const req = indexedDB.open('operator-gerbang', 1);
            req.onupgradeneeded = () => req.result.createObjectStore('scans', { keyPath: 'id', autoIncrement: true });
            req.onsuccess = () => resolve(req.result);
            req.onerror = () => reject(req.error);
        });
    }

    async function enqueue(payload) {
        const db = await openDb();
        await new Promise((resolve, reject) => {
            const tx = db.transaction('scans', 'readwrite');
            tx.objectStore('scans').add({ payload, at: Date.now() });
            tx.oncomplete = resolve;
            tx.onerror = () => reject(tx.error);
        });
        sync();
    }

    async function getQueue() {
        const db = await openDb();
        return new Promise((resolve, reject) => {
            const req = db.transaction('scans', 'readonly').objectStore('scans').getAll();
            req.onsuccess = () => resolve(req.result);
            req.onerror = () => reject(req.error);
        });
    }

    async function clearQueue(ids) {
        const db = await openDb();
        const tx = db.transaction('scans', 'readwrite');
        const store = tx.objectStore('scans');
        ids.forEach((id) => store.delete(id));
        await new Promise((resolve) => {
            tx.oncomplete = resolve;
        });
    }

    async function sync() {
        if (!navigator.onLine) return;

        const items = (await getQueue()).slice(0, 500);
        if (!items.length) return;

        try {
            const res = await fetch(SCAN_URL, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, Accept: 'application/json' },
                body: JSON.stringify({ scans: items.map((item) => item.payload) }),
            });
            if (!res.ok) return; // antrean dipertahankan, dicoba lagi nanti

            const { results } = await res.json();
            await clearQueue(items.map((item) => item.id));
            items.forEach((item) => {
                resultsEl.querySelectorAll(`[data-queued="${CSS.escape(item.payload)}"]`).forEach((el) => el.remove());
            });
            results.forEach((result) => addRow(result.status, result.payload, result.message ?? `${result.name} (${result.code})`));
            syncEmptyHint();
        } catch {
            // offline / jaringan gagal — antrean dipertahankan
        }

        refreshConnBadge();
    }

    window.addEventListener('online', sync);
    setInterval(sync, 15000); // ulangi sinkronisasi berkala
    sync();
    refreshConnBadge();

    // --- Tampilan hasil ---

    function addRow(kind, payload, message) {
        const li = document.createElement('li');
        const badge = kind === 'checked_in' ? 'bg-green-100 text-green-800' : kind === 'rejected' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800';
        const label = kind === 'checked_in' ? 'MASUK' : kind === 'rejected' ? 'DITOLAK' : 'MENUNGGU';
        li.dataset.queued = payload;
        li.className = 'flex flex-wrap items-center gap-2 rounded px-3 py-2 bg-gray-50 border-l-4 ' + (kind === 'checked_in' ? 'border-green-500' : kind === 'rejected' ? 'border-red-500' : 'border-amber-500');
        li.innerHTML = `<span class="text-xs font-semibold px-2 py-1 rounded-full ${badge}">${label}</span><span class="font-mono text-xs break-all">${escapeHtml(payload)}</span><span class="text-gray-600">${escapeHtml(message)}</span>`;
        resultsEl.prepend(li);
    }

    const escapeHtml = (text) => text.replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' })[c]);

    function syncEmptyHint() {
        resultsEmpty.classList.toggle('hidden', resultsEl.children.length > 0);
    }

    // --- Pemicu scan ---

    async function handle(payload) {
        payload = payload.trim();
        if (!payload) return;

        const verdict = await verifyLocally(payload);

        if (verdict.ok) {
            addRow('pending', payload, verdict.message);
            await enqueue(payload);
            refreshConnBadge();
        } else {
            addRow('rejected', payload, verdict.message);
        }

        syncEmptyHint();
    }

    manualForm.addEventListener('submit', (event) => {
        event.preventDefault();
        handle(manualInput.value);
        manualInput.value = '';
        manualInput.focus();
    });

    document.getElementById('clear-results').addEventListener('click', () => {
        resultsEl.replaceChildren();
        syncEmptyHint();
    });

    function showScanError(message) {
        scanError.textContent = message;
        scanError.classList.remove('hidden');
    }

    function cameraErrorMessage(err) {
        switch (err?.name) {
            case 'NotAllowedError':
            case 'PermissionDeniedError':
                return 'Izin kamera ditolak. Klik ikon gembok/pengaturan di bilah alamat browser, izinkan Kamera, lalu muat ulang halaman.';
            case 'NotFoundError':
            case 'DevicesNotFoundError':
                return 'Perangkat kamera tidak ditemukan. Pastikan webcam terpasang atau gunakan "Pindai dari Foto QR".';
            case 'NotReadableError':
            case 'TrackStartError':
                return 'Kamera sedang dipakai aplikasi lain (Zoom, Meet, dll.). Tutup aplikasi tersebut lalu coba lagi.';
            default:
                return 'Kamera tidak dapat diakses. Periksa izin kamera browser atau gunakan "Pindai dari Foto QR".';
        }
    }

    startBtn.addEventListener('click', async () => {
        scanError.classList.add('hidden');

        if (!window.isSecureContext || !navigator.mediaDevices?.getUserMedia) {
            showScanError('Kamera langsung diblokir browser karena halaman dibuka lewat HTTP. Gunakan https:// (aktifkan SSL di Laragon), buka lewat http://localhost:8000, atau pakai tombol "Pindai dari Foto QR".');
            return;
        }

        try {
            try {
                stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: { ideal: 'environment' } } });
            } catch (firstError) {
                if (firstError?.name === 'OverconstrainedError' || firstError?.name === 'NotFoundError') {
                    stream = await navigator.mediaDevices.getUserMedia({ video: true });
                } else {
                    throw firstError;
                }
            }
        } catch (err) {
            showScanError(cameraErrorMessage(err));
            return;
        }
        video.srcObject = stream;
        await video.play();
        startBtn.disabled = true;
        stopBtn.disabled = false;
        tick();
    });

    stopBtn.addEventListener('click', stopCamera);

    function stopCamera() {
        stream?.getTracks().forEach((track) => track.stop());
        stream = null;
        video.srcObject = null;
        startBtn.disabled = false;
        stopBtn.disabled = true;
    }

    const canvas = document.createElement('canvas');
    const ctx = canvas.getContext('2d', { willReadFrequently: true });

    scanFile?.addEventListener('change', (event) => {
        scanError.classList.add('hidden');

        const file = event.target.files?.[0];
        if (!file) return;

        const url = URL.createObjectURL(file);
        const img = new Image();

        img.onload = () => {
            const scale = Math.min(1, 1600 / Math.max(img.naturalWidth, img.naturalHeight));
            canvas.width = Math.max(1, Math.round(img.naturalWidth * scale));
            canvas.height = Math.max(1, Math.round(img.naturalHeight * scale));
            ctx.drawImage(img, 0, 0, canvas.width, canvas.height);

            const code = jsQR(ctx.getImageData(0, 0, canvas.width, canvas.height).data, canvas.width, canvas.height);

            URL.revokeObjectURL(url);
            event.target.value = '';

            if (code?.data) {
                handle(code.data);
            } else {
                showScanError('QR Code tidak terbaca pada gambar tersebut. Pastikan foto QR jelas dan tidak terpotong.');
            }
        };

        img.onerror = () => {
            URL.revokeObjectURL(url);
            event.target.value = '';
            showScanError('Berkas gambar tidak dapat dibaca.');
        };

        img.src = url;
    });

    function tick() {
        if (!stream) return;

        if (video.readyState === video.HAVE_ENOUGH_DATA && video.videoWidth) {
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            ctx.drawImage(video, 0, 0);
            const code = jsQR(ctx.getImageData(0, 0, canvas.width, canvas.height).data, canvas.width, canvas.height);
            if (code?.data && code.data !== lastCode) {
                lastCode = code.data;
                handle(code.data);
                setTimeout(() => {
                    lastCode = null;
                }, 3000); // izinkan tiket yang sama dipindai ulang
            }
        }

        requestAnimationFrame(tick);
    }
}
