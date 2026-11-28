/*
 * Tombol aktifkan pengingat webpush (pengguna terdaftar).
 * Markup: <button data-push data-vapid="..."> dan endpoint dikirim ke /push/subscribe.
 */
document.querySelectorAll('[data-push]').forEach((button) => {
    button.addEventListener('click', async () => {
        const publicKey = button.dataset.vapid;
        if (!('serviceWorker' in navigator) || !publicKey) return;

        button.disabled = true;

        try {
            const permission = await Notification.requestPermission();
            if (permission !== 'granted') {
                button.textContent = 'Izin notifikasi ditolak';
                return;
            }

            const registration = await navigator.serviceWorker.ready;
            const existing = await registration.pushManager.getSubscription();
            const subscription = existing || await registration.pushManager.subscribe({
                userVisibleOnly: true,
                applicationServerKey: urlBase64ToUint8Array(publicKey),
            });

            const json = subscription.toJSON();
            const response = await fetch('/push/subscribe', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                },
                body: JSON.stringify({ endpoint: subscription.endpoint, keys: json.keys }),
            });

            if (!response.ok) throw new Error('Gagal menyimpan subscription');

            button.textContent = 'Pengingat aktif ✓';
        } catch {
            button.disabled = false;
            button.textContent = 'Gagal, coba lagi';
        }
    });
});

function urlBase64ToUint8Array(base64String) {
    const padding = '='.repeat((4 - (base64String.length % 4)) % 4);
    const base64 = (base64String + padding).replace(/-/g, '+').replace(/_/g, '/');
    const raw = atob(base64);
    const output = new Uint8Array(raw.length);
    for (let i = 0; i < raw.length; i += 1) output[i] = raw.charCodeAt(i);
    return output;
}
