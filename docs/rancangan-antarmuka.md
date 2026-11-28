# Rancangan Antarmuka — Wisata Pakkalolo

> Langkah 5 dari rangka kerja analisis & perancangan. Menjelaskan **rancangan layar, navigasi per peran, dan tampilan desktop/mobile**.
> Luaran langkah ini: **rancangan layar yang diberi keterangan** — 13 baris layar di bagian 4 (14 halaman; minimal 4).

## 1. Diagram & Wireframe Antarmuka

Visual Wireframe Mockup & Peta Navigasi Interaktif: [`docs/wireframe-antarmuka.html`](wireframe-antarmuka.html).
Halaman ini memuat **6 rancangan wireframe visual resolusi tinggi (desktop & mobile) dan 1 peta navigasi peran pengguna** lengkap dengan tombol unduh PNG (1-klik) dan penjelasan anotasi bernomor:
1. **Layar 1 — Login Multi-Peran** (Desktop split-screen lanskap alam & kartu mobile).
2. **Layar 2 — Dasbor Admin Terpadu** (Desktop: alert kerusakan fasilitas UC-12, 4 kartu metrik, tren 14 hari, live booking).
3. **Layar 3 — Form Reservasi Tiket & Fasilitas** (Modul Inti Publik: stepper tanggal H+30, counter tiket, sewa gazebo/tenda live quota).
4. **Layar 4 — E-Ticket & Pembayaran** (Modul Inti Wisatawan: mobile-first, QR HMAC anti-pemalsuan, upload bukti, cache PWA offline).
5. **Layar 5 — Halaman Pos Gerbang** (Modul Inti Operator: scanner kamera viewfinder reticle, input manual, lapor unit rusak UC-12).
6. **Layar 6 — Daftar Data & Modal Verifikasi** (Modul Inti Admin: tabel data booking, popup pratinjau bukti transfer, form edit).
7. **Peta Navigasi Peran** (Alur pengguna untuk Wisatawan tanpa akun, Administrator, dan Operator).

> Diagram navigasi lama: [`.archify/workflow-rancangan-antarmuka-20261117-153346/antarmuka.html`](../.archify/workflow-rancangan-antarmuka-20261117-153346/antarmuka.html).

## 2. Prinsip Antarmuka & Design System

- **Design System Alami (Pakkalolo Nature Reserve / Ecotourism)** — dibangun menggunakan prinsip Material Design 3 terintegrasi Stitch:
  - **Tipografi:** Google Font modern *Plus Jakarta Sans* (hierarki display hingga label) dan ikonografi *Material Symbols Outlined*.
  - **Palet Warna Alam:** *Primary* hijau hutan lindung (`#0F5238` / `#2D6A4F`), *Secondary* hijau zamrud (`#116C4A` / `#40916C`), *Tertiary* aksen bumi/pasir (`#663E16` / `#92F7C3`), serta *Surface Container* bertingkat (`#F8FAF4`, `#EDFE9`, `#EFF4FF`) dengan micro-elevation dan border halus.
- **Satu layout inti publik** — komponen `public-layout` dipakai semua halaman pengunjung: header transparan dengan efek *backdrop blur*, logo alam Pakkalolo, navigasi desktop, dan *Mobile Bottom Navigation Bar* di ponsel.
- **Layout admin terpadu** — komponen `admin-layout` dengan sidebar hijau pekat (`bg-primary`), status zona konservasi, lencana peringatan unit rusak terintegrasi, dan topbar jam operasional WITA.
- **Mobile-first, responsif** — semua layar mengikuti lebar perangkat; grid kartu dasbor beradaptasi 1 → 2 → 4 kolom; tata letak split screen di layar lebar dan kartu terpusat di layar ponsel.
- **Tanpa akun untuk wisatawan** — seluruh layanan reservasi bisa dipakai tamu; login khusus untuk Admin dan Operator.
- **PWA & Offline Ready** — e-ticket tersimpan di IndexedDB perangkat (halaman "Tiket Saya") dan tetap tampil saat sinyal lemah; verifikasi QR offline dengan validasi HMAC di sisi browser.

## 3. Navigasi per Peran

| Peran | Navigasi |
|-------|----------|
| **Wisatawan** (tanpa akun) | Bilah atas publik / Mobile Bottom Bar: Beranda, Informasi, Pesan Tiket, Tarif, Tiket Saya; form reservasi → e-ticket (kode booking & QR) tersimpan offline |
| **Admin** | Login (split screen) → Dasbor (banner kerusakan, 4 kartu statistik, tren 14 hari, kondisi fasilitas, booking terbaru, akses cepat) → Verifikasi Pembayaran · Master Data (ber-badge kerusakan) · Kalender Kuota · Laporan Booking · Pengguna |
| **Operator Gerbang** | Login (split screen) → Halaman Gerbang (pemindai QR reticle, input kode manual, riwayat verifikasi sesi, formulir lapor unit fasilitas rusak) |

## 4. Keterangan Layar

Semua elemen di bawah adalah isi halaman yang nyata di aplikasi.

| # | Layar | Peran | Elemen utama | Tampilan |
|---|-------|-------|--------------|----------|
| 1 | **Login** | Umum | Split screen: panel hero lanskap perbukitan Pakkalolo + 3 kartu keunggulan sistem di kiri; form login di kanan dengan role switcher (Petugas Gerbang & Admin), autofill demo credentials ("Gunakan Akun Demo"), dropdown seleksi lokasi pos penugasan, toggle visibilitas sandi, checkbox ingat perangkat sinkron WITA | Responsif (split lg, kartu sm) |
| 2 | **Beranda** | Wisatawan | Hero dengan foto lanskap + status buka/tutup + jam operasional & alamat, 3 kartu ringkas kuota & fasilitas, kartu tarif tiket, langkah "Cara Reservasi", strip galeri foto, pengumuman aktif, CTA reservasi tiket | Responsif |
| 3 | **Informasi, Tarif & Galeri** | Wisatawan | Informasi: tentang destinasi, lokasi & rute, ketersediaan fasilitas (unit siap vs penuh), panel status hari ini/jam/kuota. Tarif: kartu harga tiket & kartu fasilitas + panduan pembayaran transfer. Galeri: grid foto dengan keterangan overlay | Responsif |
| 4 | **Form Reservasi** | Wisatawan | Stepper tanggal kunjungan, counter seleksi tiket dewasa/anak, kartu fasilitas sewa, data pemesan (nama, No. WhatsApp, email), ringkasan harga dinamis; kuota dicek real-time | Responsif |
| 5 | **E-Ticket** (detail) | Wisatawan | Kartu e-tiket: lencana status (PENDING, PAID, CHECKED_IN), **QR Code canvas + kode booking**, detail pemesan & tanggal kunjungan, rincian item tiket/fasilitas; instruksi transfer bank & rekening, form unggah bukti transfer (JPG/PNG/WebP), tombol batal booking; izin web push notification | Ponsel-first; tersimpan offline |
| 6 | **Tiket Saya** | Wisatawan | Daftar e-ticket tersimpan di IndexedDB browser (dapat dibuka tanpa sinyal internet di gerbang masuk) | Ponsel-first |
| 7 | **Dasbor Admin** | Admin | Alert banner laporan kerusakan fasilitas dari pos gerbang, 4 kartu statistik (kunjungan hari ini, menunggu verifikasi, booking pending, pendapatan bulan ini), grafik batang tren kunjungan 14 hari, seksi baru "Kondisi Fasilitas & Laporan Kerusakan" (total, siap pakai, perbaikan per fasilitas), tabel booking terbaru, dan menu akses cepat dengan indikator unit rusak | Desktop (grid responsif) |
| 8 | **Verifikasi Pembayaran** | Admin | Daftar tabel booking: Kode Booking (link preview), Nama Pemesan, Tanggal Kunjungan, Total Tagihan, Status Badge, Aksi Verifikasi (lihat modal bukti transfer, tombol verifikasi terima, tombol tolak dengan alasan) | Desktop (tabel) |
| 9 | **Master & Pengaturan** | Admin | Tab navigasi ber-badge (menampilkan badge unit rusak jika ada); Tab Fasilitas: banner pemantauan unit rusak dari lapangan, status badge kondisi per fasilitas ("X Unit Rusak / Perbaikan" vs "Kondisi Normal"), ketersediaan siap sewa, form edit dengan highlight pada unit perbaikan; Tab Tiket, Galeri, Pengumuman, dan Pengaturan umum | Desktop (tabbed form) |
| 10 | **Kalender Kuota** | Admin | Kalender kuota: Tanggal, Terpakai, Kuota harian, Saklar Tutup gerbang, Catatan alasan — simpan inline | Desktop (tabel) |
| 11 | **Laporan Booking** | Admin | Filter rentang tanggal Dari/Sampai, tabel rekap data booking & pendapatan, tombol unduh berkas CSV | Desktop (tabel) |
| 12 | **Halaman Gerbang** | Operator | 3 kartu metrik ringkasan (sudah masuk, tiket terpakai, tiket tersisa), badge status koneksi online/offline, pemindai kamera QR viewfinder dengan sudut reticle, input manual kode tiket, riwayat verifikasi sesi lokal, dan seksi lapor unit fasilitas dalam perbaikan langsung per item | Ponsel-first |
| 13 | **Kelola Akun Pengguna** | Admin | Form buat akun staf baru (nama, email, telepon, peran admin/operator, sandi) + tabel manajemen akun dengan fitur edit inline dan hapus akun | Desktop (tabel) |

> Layar no. 3 digabung satu baris karena berupa tiga halaman publik dengan pola sama; dengan hitungan halaman, total rancangan adalah **14 layar**.

## 5. Desktop vs Mobile

| Kelompok layar | Fokus perangkat | Alasan |
|----------------|-----------------|--------|
| Reservasi, e-ticket, Tiket Saya | Ponsel | Wisatawan memesan & menunjukkan tiket dari ponsel; e-ticket harus tampil offline di gerbang |
| Halaman gerbang | Ponsel | Operator memindai QR dengan kamera ponsel di lokasi |
| Dasbor, verifikasi, master, kuota, laporan, kelola akun | Desktop | Tabel & form lebar lebih nyaman; tetap dapat dibuka di ponsel melalui menu hamburger |

## 6. Konsistensi Layar → Use Case → Tujuan

| Layar | Use Case (langkah 2) | Mendukung |
|-------|----------------------|-----------|
| Beranda & Informasi/Tarif/Galeri | UC-01, UC-02 | M-03 · T-03 |
| Form Reservasi | UC-03 | M-01, M-02 · T-01, T-02 |
| E-Ticket | UC-04, UC-05, UC-06 | M-04 · T-04; M-06 · T-05 |
| Tiket Saya | UC-05 | M-06 · T-05 |
| Verifikasi Pembayaran | UC-07 | M-04 · T-04 |
| Master & Pengaturan, Kalender Kuota | UC-08, UC-09 | M-02 · T-02 |
| Laporan Booking | UC-10 | M-05 · T-01 |
| Halaman Gerbang | UC-11, UC-12 | M-01, M-05 · T-01 |
| Kelola Akun Pengguna | UC-13 | Pendukung operasional (akun admin/operator) |
