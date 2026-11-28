# Identifikasi Masalah dan Objek — Objek Wisata Pakkalolo

> Langkah 1 dari rangka kerja analisis & perancangan (lihat `.archify/workflow-analisis-perancangan-*/analisis-perancangan.html`).
> Luaran langkah ini: **uraian masalah, tujuan, dan ruang lingkup** — ada di bagian 5.

## 1. Judul dan Objek

- **Judul skripsi:** Pengembangan Aplikasi Reservasi Fasilitas dan E-Ticketing Wisata Berbasis Progressive Web App Menggunakan Laravel 13 pada Objek Wisata Pakkalolo.
- **Objek/lokasi:** Objek Wisata Pakkalolo, Kecamatan Bua, Kabupaten Luwu, Sulawesi Selatan (zona waktu WITA).
- **Profil singkat:** destinasi wisata alam yang dikelola oleh pengelola setempat dengan tiket masuk dan fasilitas tambahan (mis. gazebo) yang dapat disewa; kapasitas dan jam operasional harian `[diisi: kapasitas & jam operasional dari pengelola]`.

## 2. Proses Saat Ini dan Masalah

### 2.1 Proses kunjungan yang berjalan

Saat ini kunjungan berlangsung **langsung (walk-in)**:

1. Pengunjung datang ke lokasi pada hari kunjungan tanpa reservasi terlebih dahulu.
2. Petugas melayani di gerbang, menghitung biaya tiket dan/atau fasilitas, dan menerima **pembayaran tunai di lokasi**.
3. Data kunjungan **dicatat manual** (tulis tangan) oleh petugas.
4. Rekapitulasi kunjungan untuk keperluan laporan dilakukan manual dari catatan tersebut.

### 2.2 Daftar masalah

| Kode | Masalah | Dampak |
|------|---------|--------|
| M-01 | Pencatatan kunjungan dilakukan manual (tulis tangan). | Rentan lupa/salah catat, sulit ditelusuri ulang, tidak terstruktur. |
| M-02 | Tidak ada kuota kunjungan harian yang terukur dan terkontrol. | Jumlah pengunjung saat ramai tidak terkendali, berisiko melebihi kapasitas destinasi. |
| M-03 | Pengunjung tidak dapat mengetahui ketersediaan kuota sebelum berangkat. | Pengunjung berpotensi datang saat penuh atau saat tutup, perjalanan sia-sia. |
| M-04 | Pembayaran hanya tunai di gerbang tanpa bukti digital. | Antrean di gerbang saat ramai, tidak ada tanda terima/resi yang dapat ditunjukkan kembali. |
| M-05 | Data kunjungan tidak siap untuk laporan. | Rekapitulasi manual memakan waktu dan mudah tidak akurat. |
| M-06 | Ketersediaan jaringan internet di area destinasi terbatas. | Aplikasi web biasa gagal digunakan di gerbang saat sinyal lemah. |

## 3. Solusi yang Diusulkan dan Batasan Proyek

### 3.1 Solusi yang diusulkan

Aplikasi web berbasis **Progressive Web App (PWA)** dengan Laravel 13 yang menyediakan:

- **Reservasi daring dengan kuota per tanggal** — pengunjung memesan tiket/fasilitas untuk tanggal kunjungan; sisa kuota berkurang otomatis dan dapat dilihat real-time (menjawab M-01, M-02, M-03).
- **Pembayaran transfer manual + verifikasi admin** — pengunjung mengunggah bukti transfer, admin memverifikasi sebelum tiket aktif; e-ticket dengan kode & QR sebagai bukti digital (menjawab M-04).
- **E-ticket + check-in digital** — operator gerbang memindai QR untuk check-in; status tiket tercatat otomatis pada database (menjawab M-01, M-05).
- **Lapisan PWA offline** — e-ticket tersimpan offline di perangkat (IndexedDB) sehingga tetap dapat ditampilkan saat sinyal lemah, plus pengingat kunjungan H-1 via webpush (menjawab M-06).

Rancangan teknis lengkap merujuk `docs/rancangan-sistem.md` (arsitektur §2.1, modul & rute §2.2, alur inti §2.3, lapisan PWA §2.4, database §3).

### 3.2 Batasan proyek

| Batasan | Keterangan |
|---------|------------|
| Satu destinasi | Hanya Objek Wisata Pakkalolo; tidak menangani multi-destinasi. |
| Tanpa payment gateway | Pembayaran transfer manual dengan verifikasi admin; tanpa integrasi pembayaran otomatis. |
| Web, bukan aplikasi native | PWA (installable di Android/iOS via browser), bukan aplikasi Android/iOS terpisah. |
| Platform pengembangan | Laravel 13 (PHP 8.3), MySQL, Blade + Alpine.js + Tailwind CSS. |

## 4. Sumber Informasi

| Sumber | Keterangan |
|--------|------------|
| Observasi lapangan | Pengamatan proses layanan di gerbang dan pencatatan kunjungan. `[diisi: tanggal observasi]` |
| Wawancara pengelola | Narasumber pengelola Objek Wisata Pakkalolo. `[diisi: nama/jabatan & tanggal wawancara]` |
| Studi dokumen | Catatan kunjungan milik pengelola serta dokumen rancangan sistem internal (`docs/rancangan-sistem.md`). `[diisi: dokumen lain bila ada]` |

## 5. Luaran Langkah 1

### 5.1 Uraian masalah

Layanan kunjungan Objek Wisata Pakkalolo saat ini sepenuhnya manual: pengunjung datang langsung, membayar tunai di gerbang, dan petugas mencatat kunjungan dengan tulisan tangan. Cara ini menimbulkan enam masalah (M-01 s.d. M-06): pencatatan tidak terstruktur, kuota harian tidak terkontrol sehingga berisiko melebihi kapasitas, ketersediaan tidak dapat diketahui sebelum berangkat, tidak ada bukti pembayaran digital, data kunjungan tidak siap untuk laporan, dan keterbatasan jaringan internet di area destinasi membuat aplikasi web biasa tidak andal di gerbang.

### 5.2 Tujuan

| Kode | Tujuan | Menjawab |
|------|--------|----------|
| T-01 | Menyediakan pencatatan kunjungan digital yang terstruktur dan siap direkap menjadi laporan. | M-01, M-05 |
| T-02 | Menerapkan kuota tiket per tanggal yang berkurang otomatis pada setiap reservasi dan melepas kuota saat pembatalan. | M-02 |
| T-03 | Menyediakan informasi ketersediaan kuota yang dapat dilihat pengunjung sebelum berangkat. | M-03 |
| T-04 | Menyediakan reservasi daring dengan pembayaran transfer yang terverifikasi admin serta e-ticket ber-QR sebagai bukti. | M-04 |
| T-05 | Merancang PWA yang tetap menampilkan e-ticket secara offline dan mengirim pengingat kunjungan. | M-06 |

### 5.3 Ruang lingkup

- **Termasuk:** aplikasi web PWA untuk satu destinasi; peran Wisatawan (tamu), Admin, dan Operator gerbang; reservasi tiket & fasilitas per tanggal; verifikasi pembayaran transfer manual; e-ticket ber-QR dan check-in digital; laporan kunjungan; pengumuman destinasi.
- **Tidak termasuk:** integrasi payment gateway, aplikasi mobile native, manajemen multi-destinasi, penginapan/paket wisata.

## 6. Konsistensi Masalah → Tujuan → Modul

| Masalah | Tujuan | Modul di `docs/rancangan-sistem.md` |
|---------|--------|--------------------------------------|
| M-01 Pencatatan manual | T-01 | Reservasi & database booking/items (§2.2, §3); check-in operator (§2.3) |
| M-02 Kuota tak terkontrol | T-02 | Kuota per tanggal + `BookingService` anti-overbooking (§2.3, §3.3) |
| M-03 Ketersediaan tak diketahui | T-03 | Halaman informasi/ketersediaan real-time (§2.2) |
| M-04 Pembayaran tanpa bukti | T-04 | Unggah bukti + verifikasi admin + e-ticket QR (§2.2, §2.3) |
| M-05 Laporan manual | T-01 | Laporan kunjungan (§2.2) |
| M-06 Jaringan terbatas | T-05 | Lapisan PWA: offline e-ticket & webpush (§2.4) |
