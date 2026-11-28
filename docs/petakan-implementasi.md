# Petakan Implementasi Laravel 13 — Wisata Pakkalolo

> Langkah 6 dari rangka kerja analisis & perancangan. Menjelaskan **pemetaan fitur ke komponen Laravel** pada tahap implementasi.
> Visual Diagram Arsitektur & Matriks Implementasi: [`docs/pemetaan-implementasi-diagram.html`](pemetaan-implementasi-diagram.html) (dilengkapi tombol Unduh PNG resolusi tinggi dan 5 tab visual).
> Luaran langkah ini: **matriks fitur dan komponen Laravel** (bagian 2), modul CRUD (bagian 3), autentikasi/otorisasi/validasi (bagian 4), urutan pengerjaan (bagian 5).

## 1. Struktur Komponen Laravel 13

| Komponen | Isi |
|----------|-----|
| **Model** (10) | `Booking`, `BookingItem`, `Payment`, `DailyQuota`, `TicketType`, `Facility`, `Gallery`, `Announcement`, `Setting`, `User` |
| **Controller aplikasi** (13) | `PublicController`, `AvailabilityController`, `BookingController`, `TicketController`, `OperatorController`, `PushController`, `ProfileController` + Admin: `DashboardController`, `BookingController`, `QuotaController`, `ReportController`, `MasterDataController`, `UserController` |
| **Controller auth (Breeze)** | `AuthenticatedSessionController`, `RegisteredUserController`, `PasswordResetLinkController`, `NewPasswordController`, `VerifyEmailController`, `EmailVerificationNotificationController`, `ConfirmablePasswordController` |
| **Migration domain** (11) | `ticket_types`, `facilities`, `daily_quotas`, `bookings`, `booking_items`, `payments`, `push_subscriptions` (+adaptasi paket webpush), `galleries`, `announcements`, `settings` |
| **Service** | `BookingService` (buat reservasi: transaksi + `lockForUpdate`), `AvailabilityService` (sisa kuota), `TicketToken` (payload & tanda tangan HMAC QR) |
| **Middleware** | `EnsureUserHasRole` (alias `role:admin`, `role:operator,admin`), `auth`, `verified`, `throttle` |
| **Scheduler** (`routes/console.php`) | `bookings:expire` tiap 15 menit (kedaluwarsa booking tanpa bukti), `bookings:remind` pukul 07:00 (pengingat H-1) |

## 2. Matriks Fitur → Komponen Laravel

| Fitur (use case) | Rute | Controller | Model / Service | Validasi | View |
|------------------|------|------------|-----------------|----------|------|
| Informasi publik (UC-01) | `GET /`, `/informasi`, `/tarif`, `/galeri` | `PublicController` | `Gallery`, `Announcement`, `Setting`, `TicketType`, `Facility` | — | `home`, `informasi`, `tarif`, `galeri` |
| Cek ketersediaan (UC-02) | `GET api/ketersediaan` | `AvailabilityController` | `AvailabilityService`, `DailyQuota` | tanggal (throttle 60/menit) | JSON |
| Membuat reservasi (UC-03) | `GET`+`POST /booking` | `BookingController` | `BookingService`, `Booking`, `BookingItem` | `visit_date`, kontak, array tiket/fasilitas + closure cek id | `booking` |
| E-ticket & QR (UC-05) | `GET /ticket/{kode}` | `TicketController` | `Booking`, `TicketToken` | — | `ticket` |
| Unggah bukti transfer (UC-04) | `POST /ticket/{kode}/pembayaran` | `TicketController` | `Payment` | berkas gambar JPG/PNG/WebP (throttle 10/menit) | `ticket` (panel) |
| Pembatalan mandiri (UC-06) | `POST /ticket/{kode}/batal` | `BookingController::cancel` | `Booking` | status PENDING di layanan | — |
| Verifikasi / tolak bukti (UC-07) | `POST /admin/bookings/{b}/verifikasi`, `/tolak` | `Admin\BookingController` | `Payment`, `Booking` | — | `admin/bookings` |
| Kalender kuota (UC-08) | `GET`+`POST /admin/kuota` | `Admin\QuotaController` | `DailyQuota` | kuota, tutup, catatan | `admin/kuota` |
| Master data (UC-09) | `POST /admin/master/…` | `Admin\MasterDataController` | `TicketType`, `Facility`, `Gallery`, `Announcement` | `validate()` per entitas | `admin/master` |
| Pengaturan aplikasi (UC-09) | `POST /admin/pengaturan` | `Admin\MasterDataController::updatePengaturan` | `Setting` | nilai pengaturan | `admin/master` |
| Laporan & CSV (UC-10) | `GET /admin/laporan`, `/laporan/unduh` | `Admin\ReportController` | `Booking`, `BookingItem` | filter Dari–Sampai | `admin/laporan` |
| Check-in gerbang (UC-11) | `GET /operator`, `POST /operator/scan-sync` | `OperatorController` | `TicketToken`, `Booking` | payload QR / kode | `operator/index` |
| Unit fasilitas gerbang (UC-12) | `POST /operator/fasilitas/{f}` | `OperatorController::updateFasilitas` | `Facility` (`availableUnits`) | `units_maintenance` | `operator/index`, `admin/dashboard`, `admin/master` |
| Dasbor & pantauan fasilitas | `GET /admin` | `Admin\DashboardController` | `Booking`, `Payment`, `Facility` | — | `admin/dashboard` |
| Kelola akun pengguna (UC-13) | `GET`+`POST /admin/pengguna`, `/{user}`, `/{user}/hapus` | `Admin\UserController` | `User` | nama/email unik, peran, sandi (konfirmasi) | `admin/pengguna` |
| Webpush & pengingat (pendukung T-05) | `POST /push/subscribe`, `/push/unsubscribe` | `PushController` | tabel `push_subscriptions` | endpoint & kunci | — |
| Autentikasi | `/login`, `/register`, `/forgot-password`, dst. | `Auth\*` (Breeze) | `User` | `validate()` auth | `auth/*` |
| Profil | `/profile` | `ProfileController` | `User` | `ProfileUpdateRequest` | `profile/*` |

## 3. Modul CRUD

| Modul | Create | Read | Update | Delete | Rute |
|-------|:------:|:----:|:------:|:------:|------|
| **Master Data** — jenis tiket, fasilitas, galeri, pengumuman | ✓ (store per entitas) | ✓ (daftar di satu halaman) | ✓ (update per entitas) | ✓ (hapus per entitas) | `/admin/master/*` |
| **Kalender Kuota** — kuota harian per tanggal | ✓ (upsert per tanggal) | ✓ (tabel tanggal) | ✓ (kuota, tutup, catatan) | — | `/admin/kuota` |
| **Kelola Akun Pengguna** — admin/operator | ✓ (buat akun) | ✓ (daftar akun) | ✓ (data akun + peran, sandi opsional) | ✓ (hapus akun lain) | `/admin/pengguna` |
| Verifikasi Pembayaran | — | ✓ (daftar booking) | ✓ (terima/tolak bukti) | — | `/admin/bookings` |
| Laporan Booking | — | ✓ (rekap + unduh CSV) | — | — | `/admin/laporan` |

Tiga modul di atas merupakan **CRUD penuh** (Master Data: create/read/update/delete empat entitas; Kalender Kuota: create-or-update per tanggal; Kelola Akun: create/read/update/delete akun internal) — melampaui syarat minimal 2 modul CRUD.

## 4. Autentikasi, Otorisasi, dan Validasi

- **Autentikasi** — scaffolding Breeze berbasis sesi: register, login, logout, lupa & atur ulang kata sandi, verifikasi email, dan konfirmasi sandi; kata sandi disimpan sebagai hash.
- **Otorisasi** — middleware `EnsureUserHasRole` (alias `role:`) mengunci grup rute: `/admin/*` hanya `role:admin`; `/operator/*` untuk `role:operator,admin`. Layanan wisatawan (beranda, reservasi, e-ticket) terbuka tanpa akun. Jejak aktor tersimpan di database: `payments.verified_by` (admin verifikator) dan `bookings.checked_in_by` (operator). Registrasi publik selalu menghasilkan `role=customer`; akun admin/operator hanya dibuat admin lewat `/admin/pengguna`, dengan pengaman: admin tidak dapat menurunkan peran atau menghapus akunnya sendiri.
- **Validasi form** — dilakukan `$request->validate()` di controller. Contoh nyata pada reservasi (`BookingController::store`): `visit_date` wajib, bertanggal, dan berada dalam rentang hari ini s.d. hari ini + `booking_window_days` (dibaca dari `settings`); nama & No. WhatsApp wajib (maks 100/20 karakter); email opsional; jumlah tiket/fasilitas berupa array integer ≥ 0 dengan closure yang memastikan id yang dikirim benar-benar ada di database. Unggah bukti memvalidasi berkas gambar (JPG/PNG/WebP); profil memakai Form Request `ProfileUpdateRequest`. Aturan di luar form — pemeriksaan kuota & anti-overbooking — ditegakkan di `BookingService` dengan transaksi dan `lockForUpdate` (lihat `docs/perancangan-database.md` §5).

## 5. Urutan Pengerjaan Fitur pada Tahap Implementasi

Urutan mengikuti usulan milestone di `docs/rancangan-sistem.md` §4; ketujuh tahap sudah **terlaksana**.

| Tahap | Fitur yang dikerjakan | Status |
|-------|----------------------|--------|
| 1 | Scaffold Laravel 13 + Breeze (Blade), middleware role, migrasi & seeder master data | ✓ |
| 2 | Modul publik: informasi, galeri, tarif, status kuota + endpoint ketersediaan JSON | ✓ |
| 3 | `BookingService` (transaksi + lock), halaman e-ticket, unggah bukti, verifikasi admin | ✓ |
| 4 | Operator: pindai QR, check-in, antrean offline, pembaruan fasilitas | ✓ |
| 5 | Admin: dasbor, kalender kuota, laporan + ekspor CSV | ✓ |
| 6 | PWA: manifest, service worker, penyimpanan tiket offline, webpush + pengingat H-1 | ✓ |
| 7 | Pengujian: unit test anti double-booking (konkurensi) + feature test alur booking | ✓ (96 test / 293 assertion) |
