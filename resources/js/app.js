
import Alpine from 'alpinejs';
import QRCode from 'qrcode';

window.Alpine = Alpine;

document.querySelectorAll('canvas[data-qr]').forEach((canvas) => {
    QRCode.toCanvas(canvas, canvas.dataset.qr, { width: 160 }, (error) => {
        if (error) console.error(error);
    });
});

Alpine.start();

if (document.querySelector('[data-operator]')) {
    import('./operator');
}

if ('serviceWorker' in navigator) {
    navigator.serviceWorker.register('/sw.js').catch((error) => console.error('SW:', error));
}

if (document.querySelector('[data-eticket], [data-my-tickets]')) {
    import('./eticket');
}

if (document.querySelector('[data-push]')) {
    import('./push');
}
