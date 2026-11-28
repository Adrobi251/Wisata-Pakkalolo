# Rancangan Sistem — Aplikasi Reservasi Fasilitas & E-Ticketing Wisata Pakkalolo

**Judul:** Pengembangan Aplikasi Reservasi Fasilitas dan E-Ticketing Wisata Berbasis Progressive Web App Menggunakan Laravel 13 pada Objek Wisata Pakkalolo
**Lokasi objek:** Kecamatan Bua, Kabupaten Luwu, Sulawesi Selatan
**Tanggal rancangan:** 16 November 2026

**Keputusan desain (terkonfirmasi):**

- Framework: **Laravel 13** (rilis 17 Maret 2026, wajib **PHP ≥ 8.3** — cek versi PHP Laragon) + **MySQL 8**
- Frontend sisi wisatawan: **Blade + Tailwind CSS** terintegrasi Stitch Design System ("Pakkalolo Nature Reserve", Plus Jakarta Sans, Material Symbols Outlined, palet alam `#0F5238`/`#116C4A`) + **Alpine.js**
- Dashboard admin & operator: **Blade custom responsif** dengan alert monitoring kerusakan fasilitas dan sidebar terpadu
- Autentikasi: **Split-screen layout** dengan panel hero lanskap alam, role switcher (petugas gerbang & admin), akun demo interaktif, dan seleksi pos gerbang
- Pembayaran: **transfer manual + verifikasi admin**
- Reservasi gazebo/camping: **kuota per tanggal** dengan pengurangan otomatis jika terdapat unit dalam perbaikan (`units_maintenance`)

---

## 1. Identifikasi Kebutuhan Sistem

### 1.1 Aktor dan Peran

| Aktor | Peran | Catatan |
|---|---|---|
| Wisatawan | Lihat informasi & ketersediaan, pesan tiket/reservasi, upload bukti bayar, simpan E-Ticket | Boleh **tanpa akun** (guest checkout); opsional daftar akun untuk riwayat + notifikasi |
| Admin / Pengelola | Master data, verifikasi pembayaran, kuota & penutupan hari, laporan | Login wajib |
| Operator / Gerbang | Scan/validasi E-Ticket, check-in, update status fasilitas lapangan | Login wajib; harus tetap jalan **offline** |

### 1.2 Kebutuhan Fungsional

| Kode | Kebutuhan | Aktor |
|---|---|---|
| F1 | Autentikasi & peran (admin / operator / customer), guest checkout diizinkan | Semua |
| F2 | Informasi destinasi: profil, rute akses, tarif, galeri, pengumuman & status buka/tutup | Wisatawan |
| F3 | Cek ketersediaan **real-time**: sisa tiket per tanggal, sisa unit gazebo/slot camping per tanggal (endpoint JSON) | Wisatawan |
| F4 | Pemesanan tiket masuk: pilih tanggal, jumlah per jenis tiket, validasi kuota otomatis | Wisatawan |
| F5 | Reservasi fasilitas per tanggal dengan **anti double-booking** (transaksi + lock) | Wisatawan |
| F6 | Upload bukti transfer → admin verifikasi → status `paid` (bisa ditolak → kirim ulang) | Wisatawan, Admin |
| F7 | Penerbitan **E-Ticket otomatis**: kode booking unik + QR | Sistem |
| F8 | Validasi gerbang: scan QR / input kode → cek tanggal & status → check-in; **fallback verifikasi offline** + sinkronisasi hasil saat online | Operator |
| F9 | Update status fasilitas di lapangan (unit rusak/perbaikan memotong ketersediaan otomatis dan dilaporkan ke dasbor admin) | Operator, Admin |
| F10 | Manajemen master data: jenis tiket, fasilitas, kuota harian & penutupan hari, galeri, pengumuman, pengaturan (jam buka, rekening, batas pesan) | Admin |
| F11 | Dasbor & laporan: kunjungan harian, tren 14 hari, booking terbaru, kondisi fasilitas & pemeliharaan, pendapatan; **export CSV** | Admin |
| F12 | Web Push: pengingat kunjungan H-1 + hasil verifikasi pembayaran (user terdaftar yang subscribe) | Sistem |
| F13 | Manajemen akun internal: admin membuat/mengubah/menghapus akun admin & operator; registrasi publik hanya untuk wisatawan (`customer`) | Admin |

### 1.3 Kebutuhan Non-Fungsional

| Kode | Kebutuhan | Target |
|---|---|---|
| N1 | PWA installable (Web App Manifest + Service Worker, *Add to Home Screen*) | Lolos checklist Lighthouse PWA |
| N2 | E-Ticket terakhir tetap terbuka & QR tetap tampil **tanpa internet** | IndexedDB + render QR sisi klien |
| N3 | Ringan di jaringan lemah (perbukitan) | Total CSS+JS publik < ±200 KB, gambar WebP + lazy |
| N4 | Keamanan: middleware role, FormRequest, rate-limit endpoint booking/scan, CSRF, token QR bertanda tangan (HMAC) | OWASP dasar |
| N5 | Kompatibilitas | Chrome/Android + iOS Safari 16.4+ (push butuh add-to-homescreen di iOS) |
| N6 | Respons cek ketersediaan < 1 detik | Query terindeks |

---

## 2. Rancangan Aplikasi

### 2.1 Arsitektur (monolit, satu codebase)

```mermaid
flowchart TB
    W["Wisatawan<br/>(PWA: Blade + Alpine,<br/>Service Worker, IndexedDB)"]
    O["Operator Gerbang<br/>(PWA + antrean scan offline)"]
    A["Admin / Pengelola<br/>(Blade custom)"]
    L["Laravel 13<br/>Controllers → Services:<br/>AvailabilityService · BookingService · ReportService"]
    DB[("MySQL 8")]
    S["Scheduler:<br/>expire pending · reminder H-1"]
    P["Web Push (VAPID)"]
    W -->|HTTPS| L
    O -->|HTTPS / offline fallback| L
    A -->|HTTPS| L
    L --> DB
    L --> S
    S --> P
    P -.->|notifikasi| W
```

### 2.2 Modul dan Rute Utama

| Modul | Endpoint (ringkas) | Akses |
|---|---|---|
| Publik | `/` · `/informasi` · `/galeri` · `/tarif` · `/status` | Semua orang |
| Ketersediaan | `GET /api/ketersediaan?tanggal=…` (JSON: sisa tiket, sisa gazebo/camping) | Semua orang |
| Pemesanan | `POST /booking` (validasi kuota) · `/ticket/{kode}` (e-ticket) · `POST /ticket/{kode}/pembayaran` (upload bukti) | Semua orang |
| Akun | Login/register (Breeze Blade) · `/akun` (riwayat, subscribe push) | Customer |
| Operator | `/operator` (kamera scan/input kode) · `POST /operator/scan` · `POST /operator/scan-sync` (hasil offline) · `POST /operator/fasilitas` | Operator |
| Admin | `/admin` (dasbor) · `/admin/bookings` + verifikasi · CRUD master data (tiket, fasilitas, galeri, pengumuman) · `/admin/kuota` (kalender kuota/tutup hari) · `/admin/laporan` + export CSV · `/admin/pengaturan` · `/admin/users` | Admin |

### 2.3 Alur Inti Pemesanan → Gerbang

```mermaid
flowchart TD
    A["Pilih tanggal, tiket, fasilitas"] --> B{"Sisa kuota cukup?<br/>(transaksi DB + lockForUpdate)"}
    B -->|tidak| B2["Tolak: sarankan tanggal lain"]
    B -->|ya| C["Booking PENDING<br/>(kode unik, kuota tertahan)"]
    C --> D["Upload bukti transfer"]
    D --> E{"Verifikasi admin"}
    E -->|ditolak| C
    E -->|terverifikasi| F["PAID — E-Ticket QR terbit<br/>(QR = kode + tanggal + token HMAC)"]
    F --> G["Operator scan di gerbang"]
    G --> H{"Tanggal cocok & status PAID?"}
    H -->|ya| I["CHECKED-IN"]
    H -->|tidak| J["Tolak masuk"]
    C -.->|" > 2 jam tanpa bukti (scheduler)"| K["EXPIRED — kuota lepas otomatis"]
```

### 2.4 Lapisan PWA (jawaban atas masalah jaringan perbukitan)

| Mekanisme | Implementasi |
|---|---|
| Installable | `public/manifest.json` (nama, ikon 192/512 maskable, `display: standalone`) + tombol "Instal Aplikasi" (`beforeinstallprompt`) |
| Service Worker | `public/sw.js` (vanilla): precache shell halaman tiket, *cache-first* untuk aset statis, *network-first* untuk JSON ketersediaan |
| E-Ticket offline | Data tiket aktif disimpan ke **IndexedDB** saat halaman dibuka; QR dirender **sisi klien** (pustaka qrcode JS) → tampil tanpa internet |
| Check-in offline | QR berisi `{kode, tanggal, token HMAC-SHA256}`; saat offline operator memverifikasi token **lokal di browser**, hasil masuk antrean IndexedDB, disinkronkan ke `/operator/scan-sync` saat online |
| Push | Paket `laravel-notification-channels/webpush` + VAPID; job scheduler kirim pengingat H-1 (jam 08.00) ke booking user terdaftar |

---

## 3. Rancangan Database (MySQL 8)

### 3.1 ERD

```mermaid
erDiagram
    USERS ||--o{ BOOKINGS : "membuat (opsional)"
    USERS ||--o{ BOOKINGS : "check-in oleh (operator)"
    USERS ||--o{ PAYMENTS : "memverifikasi"
    BOOKINGS ||--|{ BOOKING_ITEMS : "berisi"
    BOOKINGS ||--o{ PAYMENTS : "dibayar"
    BOOKING_ITEMS }o--o| TICKET_TYPES : "tiket"
    BOOKING_ITEMS }o--o| FACILITIES : "fasilitas"
    DAILY_QUOTAS ||--o{ BOOKINGS : "tanggal kunjungan"
    USERS |o--o{ PUSH_SUBSCRIPTIONS : "berlangganan"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string phone
        enum role "admin|operator|customer"
    }
    DAILY_QUOTAS {
        bigint id PK
        date date UK
        int ticket_quota "NULL = pakai default settings"
        bool is_closed
        string close_note
    }
    TICKET_TYPES {
        bigint id PK
        string name
        decimal price
        bool is_active
    }
    FACILITIES {
        bigint id PK
        string name
        enum type "gazebo|camping"
        decimal price
        int total_units
        int units_maintenance "dinaikkan operator"
        int capacity
    }
    BOOKINGS {
        bigint id PK
        string code UK
        bigint user_id FK
        date visit_date FK
        string customer_name
        string customer_phone
        decimal total_amount
        enum status "pending|paid|checked_in|cancelled|expired"
        timestamp checked_in_at
        bigint checked_in_by FK
    }
    BOOKING_ITEMS {
        bigint id PK
        bigint booking_id FK
        enum item_type "ticket|facility"
        bigint ticket_type_id FK
        bigint facility_id FK
        int quantity
        decimal unit_price
        decimal subtotal
    }
    PAYMENTS {
        bigint id PK
        bigint booking_id FK
        decimal amount
        string proof_image_path
        enum status "pending|verified|rejected"
        bigint verified_by FK
        timestamp verified_at
    }
    PUSH_SUBSCRIPTIONS {
        bigint id PK
        bigint user_id FK
        string endpoint UK
        string p256dh
        string auth
    }
    GALLERIES {
        bigint id PK
        string title
        string image_path
        int sort_order
    }
    ANNOUNCEMENTS {
        bigint id PK
        string title
        text body
        bool is_active
    }
    SETTINGS {
        string key PK "jam_buka, default_kuota, rekening, dst"
        text value
    }
```

### 3.2 Catatan Desain Tabel

- **`booking_items` tunggal** menampung tiket *dan* fasilitas (`item_type`); constraint: tepat satu dari `ticket_type_id`/`facility_id` yang terisi. Laporan pendapatan cukup dari tabel ini.
- **`daily_quotas` per tanggal** sekaligus menjadi saklar buka/tutup kawasan (F2/F10) — tidak perlu tabel operasional terpisah.
- **`payments` 1→N**: booking yang ditolak bisa upload ulang tanpa menimpa riwayat.
- **`settings` key–value**: jam buka, kuota tiket default, batas pesan ke depan (mis. 30 hari), durasi kedaluwarsa pending (mis. 2 jam), nomor rekening tujuan.

### 3.3 Aturan Bisnis Inti

**Anti double-booking (F5)** — di dalam satu transaksi DB:

```sql
-- 1. Kunci baris kuota & fasilitas untuk tanggal tsb
SELECT ticket_quota FROM daily_quotas WHERE date = ? FOR UPDATE;
-- 2. Hitung terpakai (pending ikut mengurangi sisa)
SELECT SUM(bi.quantity) FROM booking_items bi
JOIN bookings b ON b.id = bi.booking_id
WHERE b.visit_date = ? AND b.status IN ('pending','paid','checked_in') AND ...;
-- 3. Validasi sisa >= jumlah pesanan, baru INSERT booking + items, COMMIT
```

Booking `EXPIRED`/`CANCELLED` otomatis melepas kuota karena hanya status aktif yang dihitung. Job `booking:expire` (tiap 15 menit) menutup booking pending tanpa bukti bayar.

**Alur status:** `pending → paid → checked_in` · cabang: `pending → expired` (scheduler) / `cancelled` (wisatawan) · pembayaran ditolak → tetap `pending`, kirim ulang bukti.

**Index kunci:** `bookings(code)` UNIQUE · `bookings(visit_date, status)` · `daily_quotas(date)` UNIQUE · `booking_items(booking_id)` · `booking_items(facility_id)` · `payments(booking_id)` · `push_subscriptions(endpoint)` UNIQUE.

---

## 4. Tahap Implementasi (usulan milestone)

1. Scaffold Laravel 13 + Breeze (Blade) + middleware role + migrasi & seeder master data
2. Modul publik: informasi, galeri, tarif, status + endpoint ketersediaan JSON
3. BookingService (transaksi + lock) + halaman e-ticket + upload bukti + verifikasi admin
4. Operator: scan QR, check-in, antrean offline, update fasilitas
5. Admin: dasbor (statistik + tren 14 hari + booking terbaru), kalender kuota, laporan + export CSV (fputcsv, tanpa dependensi), kelola akun admin/operator
6. PWA: manifest, service worker, IndexedDB, web push + pengingat H-1
7. Uji: unit test kunci anti double-booking (concurrency), feature test alur booking

---

## Catatan

- Yang tidak dimasukkan: payment gateway otomatis (Midtrans), export PDF (cukup CSV; dompdf opsional), log audit scan, reservasi per-unit gazebo spesifik.
- Risiko: push notification di iOS wajib add-to-homescreen dulu; verifikasi offline di gerbang memakai token HMAC yang kuncinya ada di perangkat operator — aman selama hanya perangkat operator yang login.
- Env: pastikan PHP Laragon ≥ 8.3 sebelum `laravel new`.
