/*
 * Service Worker Wisata Pakkalolo.
 * - Aset build & ikon: cache-first.
 * - Navigasi halaman: network-first dengan fallback cache/offline.
 * - Webpush: tampilkan notifikasi, klik membuka URL e-ticket.
 */
const VERSION = 'pakkalolo-v4';
const ASSET_CACHE = `${VERSION}-assets`;
const PAGE_CACHE = `${VERSION}-pages`;

self.addEventListener('install', (event) => {
    event.waitUntil(caches.open(ASSET_CACHE).then((cache) => cache.addAll([
        '/manifest.webmanifest',
        '/icons/icon-192.png',
        '/icons/icon-512.png',
    ])).then(() => self.skipWaiting()));
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) => Promise.all(
            keys.filter((key) => !key.startsWith(VERSION)).map((key) => caches.delete(key)),
        )).then(() => self.clients.claim()),
    );
});

self.addEventListener('fetch', (event) => {
    const url = new URL(event.request.url);

    if (event.request.method !== 'GET' || url.origin !== self.location.origin) {
        return;
    }

    // Aset build (Vite), gambar statis & ikon: cache-first.
    if (url.pathname.startsWith('/build/') || url.pathname.startsWith('/icons/') || url.pathname.startsWith('/images/')) {
        event.respondWith(
            caches.match(event.request).then((cached) => cached || fetch(event.request).then((response) => {
                const copy = response.clone();
                caches.open(ASSET_CACHE).then((cache) => cache.put(event.request, copy));
                return response;
            })),
        );
        return;
    }

    // Navigasi halaman: network-first, fallback cache, lalu halaman terakhir.
    if (event.request.mode === 'navigate') {
        event.respondWith(networkFirst(event.request));
    }
});

async function networkFirst(request) {
    try {
        const response = await fetch(request);
        const copy = response.clone();
        caches.open(PAGE_CACHE).then((cache) => cache.put(request, copy));
        return response;
    } catch {
        const cached = await caches.match(request);
        if (cached) return cached;

        const pages = await caches.open(PAGE_CACHE);
        const keys = await pages.keys();
        if (keys.length > 0) return pages.match(keys[0]);

        return new Response('Offline', { status: 503, headers: { 'Content-Type': 'text/plain; charset=utf-8' } });
    }
}

self.addEventListener('push', (event) => {
    let payload = {};
    try {
        payload = event.data ? event.data.json() : {};
    } catch {
        payload = { body: event.data ? event.data.text() : '' };
    }

    event.waitUntil(self.registration.showNotification(payload.title || 'Wisata Pakkalolo', {
        body: payload.body || '',
        icon: payload.icon || '/icons/icon-192.png',
        badge: '/icons/icon-192.png',
        data: payload.data || {},
    }));
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();

    const target = event.notification.data && event.notification.data.url;
    event.waitUntil(self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then((clients) => {
        for (const client of clients) {
            if (target && client.url === target) return client.focus();
            if (!target) return client.focus();
        }
        return target ? self.clients.openWindow(target) : self.clients.openWindow('/tiket');
    }));
});
