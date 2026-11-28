# Perancangan Database — Wisata Pakkalolo

> Langkah 3 dari rangka kerja analisis & perancangan. Menjelaskan **tabel, kunci, dan relasi** database aplikasi.
> Luaran langkah ini: **ERD (Entity-Relationship Diagram) dan kamus data ringkas**.

## 1. ERD

Diagram relasi antartabel: [`.archify/erd-database-20261117-151515/erd-database.html`](../.archify/erd-database-20261117-151515/erd-database.html) — 11 tabel domain dalam tiga kelompok kolom (katalog · reservasi · pengguna), kunci primer/unik/asing dan kardinalitas setiap relasi.

> Catatan tampilan: diagram memakai *quality profile* `standard` (11 tabel ≈ 90 kolom — peta padat yang memang detail); antarmuka penampil berbahasa Inggris (locale Indonesia tidak tersedia di katalog); semua label isi diagram berbahasa Indonesia. Nilai enum yang dipangkas di diagram (mis. `enum(5 nilai)`) tercantum lengkap di kamus data bagian 3.

## 2. Tabel Domain dan Tabel Bawaan Framework

Database berisi **19 tabel**: 11 tabel domain milik aplikasi + 8 tabel bawaan Laravel. ERD hanya menggambar **11 tabel domain**; tabel bawaan framework (sesi, cache, antrean, migrasi) bukan bagian rancangan domain sehingga tidak digambar.

| Kelompok | Tabel domain | Peran |
|----------|--------------|-------|
| Katalog | `ticket_types` | Jenis tiket masuk dan harga per unit |
| Katalog | `facilities` | Fasilitas (gazebo, camping), harga, unit, foto |
| Katalog | `galleries` | Galeri foto destinasi |
| Katalog | `announcements` | Pengumuman destinasi |
| Katalog | `settings` | Nilai pengaturan aplikasi (key–value) |
| Reservasi | `bookings` | Reservasi: kode, tanggal kunjungan, kontak, status |
| Reservasi | `booking_items` | Rincian item tiket/fasilitas per reservasi |
| Reservasi | `payments` | Bukti transfer dan hasil verifikasi |
| Reservasi | `daily_quotas` | Kuota tiket per tanggal kunjungan |
| Pengguna | `users` | Akun admin/operator/customer |
| Pengguna | `push_subscriptions` | Langganan webpush (polimorfik) |

Tabel bawaan Laravel yang tidak digambar: `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `migrations`, `password_reset_tokens`.

## 3. Kamus Data Ringkas

Keterangan kunci: **PK** primary key, **FK** foreign key, **UK** unique. Hanya nullable/default yang bermakna desain yang dicatat.

### 3.1 `ticket_types`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint unsigned | PK, auto increment |
| name | varchar(255) | Nama jenis tiket |
| price | int unsigned | Harga per unit |
| is_active | tinyint(1), default 1 | Aktif ditampilkan |
| created_at / updated_at | timestamp | nullable, otomatis |

### 3.2 `facilities`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint unsigned | PK |
| name | varchar(255) | Nama fasilitas |
| type | enum(`gazebo`, `camping`) | Jenis fasilitas |
| price | int unsigned | Harga sewa per unit |
| total_units | int unsigned | Jumlah unit tersedia |
| units_maintenance | int unsigned, default 0 | Unit dalam perawatan / rusak (dilaporkan operator pos gerbang / admin) |
| capacity | int unsigned | nullable |
| photo_path | varchar(255) | nullable |
| description | text | nullable |
| is_active | tinyint(1), default 1 | Aktif disewakan |
| created_at / updated_at | timestamp | nullable |

### 3.3 `galleries`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint unsigned | PK |
| title | varchar(255) | Judul foto |
| caption | varchar(255) | nullable |
| image_path | varchar(255) | Lokasi berkas gambar |
| sort_order | int unsigned, default 0 | Urutan tampil |
| created_at / updated_at | timestamp | nullable |

### 3.4 `announcements`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint unsigned | PK |
| title | varchar(255) | Judul pengumuman |
| body | text | Isi pengumuman |
| is_active | tinyint(1), default 1 | Aktif ditampilkan |
| created_at / updated_at | timestamp | nullable |

### 3.5 `settings`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| key | varchar(255) | **PK** — kunci pengaturan (bukan kolom id) |
| value | text | nullable — nilai pengaturan |

### 3.6 `bookings`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint unsigned | PK |
| code | varchar(32) | **UK** — kode booking, acuan e-ticket |
| user_id | bigint unsigned | FK → `users.id`; nullable — reservasi dapat tanpa akun; ON DELETE SET NULL |
| visit_date | date | Tanggal kunjungan |
| customer_name / customer_phone / customer_email | varchar | Kontak pemesan |
| total_amount | bigint unsigned | Total tagihan |
| status | enum(`pending`, `paid`, `checked_in`, `cancelled`, `expired`) | Siklus status reservasi |
| checked_in_at | timestamp | nullable — diisi saat check-in |
| checked_in_by | bigint unsigned | FK → `users.id` (operator); nullable, ON DELETE SET NULL |
| created_at / updated_at | timestamp | nullable |

### 3.7 `booking_items`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint unsigned | PK |
| booking_id | bigint unsigned | FK → `bookings.id`; NOT NULL, ON DELETE CASCADE |
| item_type | enum(`ticket`, `facility`) | Menentukan kolom acuan item |
| ticket_type_id | bigint unsigned | FK → `ticket_types.id`; nullable, SET NULL — terisi saat item_type = ticket |
| facility_id | bigint unsigned | FK → `facilities.id`; nullable, SET NULL — terisi saat item_type = facility |
| quantity | int unsigned | Jumlah unit |
| unit_price | int unsigned | Harga saat dipesan |
| subtotal | bigint unsigned | quantity × unit_price |
| created_at / updated_at | timestamp | nullable |

### 3.8 `payments`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint unsigned | PK |
| booking_id | bigint unsigned | FK → `bookings.id`; NOT NULL, ON DELETE CASCADE |
| amount | bigint unsigned | Nominal transfer |
| proof_image_path | varchar(255) | Berkas bukti transfer |
| status | enum(`pending`, `verified`, `rejected`), default `pending` | Hasil verifikasi admin |
| verified_by | bigint unsigned | FK → `users.id` (admin); nullable, SET NULL |
| verified_at | timestamp | nullable — diisi saat verifikasi |
| note | varchar(255) | nullable — catatan bila ditolak |
| created_at / updated_at | timestamp | nullable |

### 3.9 `daily_quotas`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint unsigned | PK |
| date | date | **UK** — satu baris per tanggal |
| ticket_quota | int unsigned | nullable — kuota tiket tanggal tersebut |
| is_closed | tinyint(1), default 0 | Tanggal ditutup |
| close_note | varchar(255) | nullable — alasan penutupan |
| created_at / updated_at | timestamp | nullable |

### 3.10 `users`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint unsigned | PK |
| name | varchar(255) | Nama |
| email | varchar(255) | **UK** |
| email_verified_at | timestamp | nullable |
| password | varchar(255) | Hash kata sandi |
| phone | varchar(20) | Nomor telepon |
| role | enum(`admin`, `operator`, `customer`) | Peran akun |
| remember_token | varchar(100) | Sesi "ingat saya" |
| created_at / updated_at | timestamp | nullable |

### 3.11 `push_subscriptions`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint unsigned | PK |
| subscribable_type / subscribable_id | varchar(255) / bigint unsigned | Relasi polimorfik, **tanpa FK** |
| endpoint | varchar(1024) | **UK** — URL langganan push |
| public_key / auth_token / content_encoding | varchar(255) | Kunci enkripsi Web Push |
| created_at / updated_at | timestamp | nullable |

## 4. Relasi dan Kardinalitas

| # | Relasi | Kardinalitas | FK & aturan hapus |
|---|--------|--------------|-------------------|
| 1 | `bookings` → `users` (`user_id`) | N : 1 | nullable, ON DELETE SET NULL |
| 2 | `bookings` → `users` (`checked_in_by`) | N : 1 | nullable, ON DELETE SET NULL |
| 3 | `payments` → `bookings` | N : 1 | NOT NULL, ON DELETE CASCADE |
| 4 | `payments` → `users` (`verified_by`) | N : 1 | nullable, ON DELETE SET NULL |
| 5 | `booking_items` → `bookings` | N : 1 | NOT NULL, ON DELETE CASCADE |
| 6 | `booking_items` → `ticket_types` | N : 1 | nullable, ON DELETE SET NULL |
| 7 | `booking_items` → `facilities` | N : 1 | nullable, ON DELETE SET NULL |
| 8 | `bookings` ↔ `daily_quotas` (`visit_date` = `date`) | N : 1 | **logis, tanpa FK database** — digambar putus-putus di ERD |

Catatan: `push_subscriptions` terhubung ke model pemilik melalui pasangan polimorfik `subscribable_type` + `subscribable_id` tanpa foreign key database — mengikuti pola bawaan Laravel.

## 5. Aturan Bisnis Inti

1. **Kuota per tanggal** — `daily_quotas` menyimpan satu baris per tanggal (kolom `date` unik). Reservasi untuk `visit_date` tertentu mengurangi kuota tanggal tersebut.
2. **Anti-overbooking** — pembuatan reservasi lewat `BookingService::create()` di dalam `DB::transaction` dengan `lockForUpdate` pada baris kuota, sehingga pemesanan bersamaan tidak dapat melebihi kuota (teruji dengan pengujian konkurensi).
3. **Status aktif mengurangi kuota** — hanya status `pending`, `paid`, `checked_in` yang mengunci kuota; `cancelled` dan `expired` melepaskannya.
4. **Alur status** — PENDING → PAID → CHECKED_IN. EXPIRED diatur scheduler bila bukti transfer tidak masuk dalam 2 jam; CANCELLED hanya boleh dipicu wisatawan saat PENDING. Bukti transfer ditolak: booking tetap PENDING dan dapat mengunggah ulang.
5. **Jendela reservasi** — tanggal kunjungan maksimal 30 hari ke depan.
6. **Kode unik & QR** — `bookings.code` unik; payload QR = `kode|tanggal|tanda tangan HMAC` (helper `TicketToken`).
7. **Verifikasi pembayaran** — `payments.status` berjalan pending → verified/rejected oleh admin; `verified_by` dan `verified_at` mencatat siapa dan kapan.
8. **Kapasitas fasilitas dinamis** — ketersediaan unit fasilitas publik dihitung melalui `availableUnits() = max(0, total_units - units_maintenance)`. Unit yang dilaporkan rusak oleh petugas pos gerbang otomatis memotong kapasitas sewa dan memunculkan peringatan langsung di Dasbor Admin.

## 6. Konsistensi Masalah → Tujuan → Tabel

| Masalah (langkah 1) | Tujuan | Tabel pendukung |
|---------------------|--------|-----------------|
| M-01 Pencatatan manual | T-01 | `bookings`, `booking_items` (tercatat digital, termasuk `checked_in_at/by`) |
| M-02 Kuota tak terkontrol | T-02 | `daily_quotas` + `bookings` (status aktif mengunci kuota) |
| M-03 Ketersediaan tak diketahui | T-03 | `daily_quotas`, `ticket_types`, `facilities` |
| M-04 Pembayaran tanpa bukti | T-04 | `payments` + `bookings` (`status`, `code` untuk e-ticket QR) |
| M-05 Laporan manual | T-01 | `bookings`, `booking_items`, `daily_quotas` — siap direkap |
| M-06 Jaringan terbatas | T-05 | `push_subscriptions` (pengingat), `bookings.code` (QR e-ticket offline) |
