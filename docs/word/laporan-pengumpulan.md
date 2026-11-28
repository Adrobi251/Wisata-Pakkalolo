<!--
Sumber gabungan laporan pengumpulan — dibangun dari docs/identifikasi-masalah.md,
docs/alur-dan-use-case.md, docs/perancangan-database.md, docs/rancangan-antarmuka.md,
docs/petakan-implementasi.md, dan docs/rancangan-sistem.md.
Konversi: pandoc laporan-pengumpulan.md -o laporan-pengumpulan.docx --toc --toc-depth=2
-->

# PENGEMBANGAN APLIKASI RESERVASI FASILITAS DAN E-TICKETING WISATA BERBASIS PROGRESSIVE WEB APP MENGGUNAKAN LARAVEL 13 PADA OBJEK WISATA PAKKALOLO

- **Tema:** [diisi: tema mata kuliah/proyek]
- **Mata Kuliah:** [diisi: nama mata kuliah]
- **Nama:** [diisi: nama lengkap]
- **NIM:** [diisi: NIM]
- **Kelas:** [diisi: kelas]
- **Tahun:** [diisi: tahun akademik]

# DAFTAR GAMBAR

| Gambar | Judul | Sumber diagram (buka di browser, screenshot, lalu tempel di tanda yang tersedia) |
|--------|-------|----------------------------------------------------------------------------------|
| 1 | Diagram Alur Reservasi & Check-In (Activity Diagram) | [`docs/activity-diagram.html`](../activity-diagram.html) |
| 2 | Use Case Diagram Sistem Reservasi & E-Ticketing | [`docs/use-case-diagram.html`](../use-case-diagram.html) |
| 3 | ERD Database Aplikasi Reservasi | [`erd-database-20261117-151515/erd-database.html`](../../.archify/erd-database-20261117-151515/erd-database.html) |
| 4 | Rancangan Antarmuka, Wireframe & Peta Navigasi | [`docs/wireframe-antarmuka.html`](../wireframe-antarmuka.html) |
| 5 | Diagram Pemetaan Arsitektur & Komponen Laravel 13 | [`docs/pemetaan-implementasi-diagram.html`](../pemetaan-implementasi-diagram.html) |

> Catatan: daftar isi otomatis di dokumen Word perlu diperbarui saat pertama dibuka (klik kanan → *Update Field*, atau tekan F9).

# BAB I — PENDAHULUAN

## 1.1 Latar Belakang Masalah

Objek Wisata Pakkalolo adalah destinasi wisata alam yang dikelola oleh pengelola setempat di Kecamatan Bua, Kabupaten Luwu, Sulawesi Selatan. Tiket masuk dan fasilitas tambahan (antara lain gazebo) dapat disewa oleh pengunjung, dengan kapasitas dan jam operasional yang ditetapkan pengelola.

Saat ini layanan kunjungan berlangsung sepenuhnya manual: pengunjung datang langsung (walk-in) tanpa reservasi terlebih dahulu, membayar tunai di gerbang, dan petugas mencatat kunjungan dengan tulisan tangan. Cara kerja ini menimbulkan enam masalah utama:

| Kode | Masalah | Dampak |
|------|---------|--------|
| M-01 | Pencatatan kunjungan dilakukan manual (tulis tangan). | Rentan lupa/salah catat, sulit ditelusuri ulang, tidak terstruktur. |
| M-02 | Tidak ada kuota kunjungan harian yang terukur dan terkontrol. | Jumlah pengunjung saat ramai tidak terkendali, berisiko melebihi kapasitas destinasi. |
| M-03 | Pengunjung tidak dapat mengetahui ketersediaan kuota sebelum berangkat. | Pengunjung berpotensi datang saat penuh atau saat tutup, perjalanan sia-sia. |
| M-04 | Pembayaran hanya tunai di gerbang tanpa bukti digital. | Antrean di gerbang saat ramai, tidak ada tanda terima yang dapat ditunjukkan kembali. |
| M-05 | Data kunjungan tidak siap untuk laporan. | Rekapitulasi manual memakan waktu dan mudah tidak akurat. |
| M-06 | Ketersediaan jaringan internet di area destinasi terbatas. | Aplikasi web biasa gagal digunakan di gerbang saat sinyal lemah. |

Atas dasar itu dikembangkan aplikasi web berbasis **Progressive Web App (PWA)** menggunakan **Laravel 13** yang menyediakan reservasi daring dengan kuota per tanggal, pembayaran transfer yang terverifikasi admin, e-ticket ber-QR dengan check-in digital, serta lapisan PWA yang tetap menampilkan e-ticket secara offline di wilayah sinyal lemah.

## 1.2 Rumusan Masalah

1. Bagaimana membangun pencatatan kunjungan digital yang terstruktur dan siap direkap menjadi laporan? (menjawab M-01, M-05)
2. Bagaimana menerapkan kuota tiket per tanggal yang berkurang otomatis pada setiap reservasi dan melepas kuota saat pembatalan? (menjawab M-02)
3. Bagaimana menyediakan informasi ketersediaan kuota yang dapat dilihat pengunjung sebelum berangkat? (menjawab M-03)
4. Bagaimana menyediakan reservasi daring dengan pembayaran transfer yang terverifikasi admin serta e-ticket ber-QR sebagai bukti? (menjawab M-04)
5. Bagaimana merancang PWA yang tetap menampilkan e-ticket secara offline dan mengirim pengingat kunjungan? (menjawab M-06)

## 1.3 Tujuan

| Kode | Tujuan | Menjawab |
|------|--------|----------|
| T-01 | Menyediakan pencatatan kunjungan digital yang terstruktur dan siap direkap menjadi laporan. | M-01, M-05 |
| T-02 | Menerapkan kuota tiket per tanggal yang berkurang otomatis pada setiap reservasi dan melepas kuota saat pembatalan. | M-02 |
| T-03 | Menyediakan informasi ketersediaan kuota yang dapat dilihat pengunjung sebelum berangkat. | M-03 |
| T-04 | Menyediakan reservasi daring dengan pembayaran transfer yang terverifikasi admin serta e-ticket ber-QR sebagai bukti. | M-04 |
| T-05 | Merancang PWA yang tetap menampilkan e-ticket secara offline dan mengirim pengingat kunjungan. | M-06 |

## 1.4 Manfaat

- **Bagi pengelola** — pencatatan kunjungan menjadi digital dan terstruktur, kuota harian terkontrol, pembayaran terverifikasi dengan bukti tersimpan, dan laporan kunjungan dapat direkap cepat.
- **Bagi wisatawan** — reservasi dapat dilakukan sebelum berangkat dengan informasi ketersediaan real-time, pembayaran transfer terdokumentasi, dan e-ticket ber-QR menjadi bukti kunjungan yang tersimpan di ponsel.
- **Bagi operator gerbang** — check-in menjadi cepat melalui pindai QR dan verifikasi dilakukan otomatis termasuk saat koneksi internet terputus.
- **Bagi penulis dan pembaca** — menjadi contoh penerapan Laravel 13 dan PWA untuk digitalisasi layanan destinasi wisata lokal.

## 1.5 Batasan Sistem

| Batasan | Keterangan |
|---------|------------|
| Satu destinasi | Hanya Objek Wisata Pakkalolo; tidak menangani multi-destinasi. |
| Tanpa payment gateway | Pembayaran transfer manual dengan verifikasi admin; tanpa integrasi pembayaran otomatis. |
| Web, bukan aplikasi native | PWA (installable di Android/iOS via browser), bukan aplikasi Android/iOS terpisah. |
| Platform pengembangan | Laravel 13 (PHP 8.3), MySQL, Blade + Alpine.js + Tailwind CSS. |

# BAB II — ANALISIS KEBUTUHAN

## 2.1 Deskripsi Objek

Objek Wisata Pakkalolo berada di Kecamatan Bua, Kabupaten Luwu, Sulawesi Selatan (zona waktu WITA). Destinasi dikelola pengelola setempat dengan tiket masuk dan fasilitas tambahan (gazebo, area camping) yang dapat disewa. Kapasitas harian dan jam operasional `[diisi: kapasitas & jam operasional dari pengelola]`.

## 2.2 Proses Berjalan

Saat ini kunjungan berlangsung **langsung (walk-in)**:

1. Pengunjung datang ke lokasi pada hari kunjungan tanpa reservasi terlebih dahulu.
2. Petugas melayani di gerbang, menghitung biaya tiket dan/atau fasilitas, dan menerima pembayaran tunai di lokasi.
3. Data kunjungan dicatat manual (tulis tangan) oleh petugas.
4. Rekapitulasi kunjungan untuk keperluan laporan dilakukan manual dari catatan tersebut.

## 2.3 Aktor dan Hak Akses

| Aktor | Akses | Halaman/fungsi utama |
|-------|-------|----------------------|
| **Wisatawan** | Tanpa akun (tamu) | Beranda, informasi, tarif, galeri, cek ketersediaan, form reservasi, e-ticket (kode booking), unggah bukti, batalkan booking, halaman "Tiket Saya" |
| **Admin** | Akun admin | Dasbor (pantau kunjungan, pendapatan, verifikasi, dan laporan kerusakan fasilitas lapangan), verifikasi/tolak bukti transfer, kelola kuota harian, master data (tiket, fasilitas & pemeliharaan, galeri, pengumuman, pengaturan), laporan kunjungan (+ unduh CSV) |
| **Operator Gerbang** | Akun operator | Halaman gerbang: pindai QR untuk check-in, input manual, lapor kerusakan / pemeliharaan unit fasilitas di lapangan |
 
## 2.4 Kebutuhan Fungsional

| Kode | Kebutuhan | Aktor |
|------|-----------|-------|
| F1 | Autentikasi & peran (admin / operator / customer), guest checkout diizinkan | Semua |
| F2 | Informasi destinasi: profil, rute akses, tarif, galeri, pengumuman & status buka/tutup | Wisatawan |
| F3 | Cek ketersediaan real-time: sisa tiket per tanggal, sisa unit gazebo/slot camping per tanggal (endpoint JSON) | Wisatawan |
| F4 | Pemesanan tiket masuk: pilih tanggal, jumlah per jenis tiket, validasi kuota otomatis | Wisatawan |
| F5 | Reservasi fasilitas per tanggal dengan anti double-booking (transaksi + lock) | Wisatawan |
| F6 | Upload bukti transfer → admin verifikasi → status paid (bisa ditolak → kirim ulang) | Wisatawan, Admin |
| F7 | Penerbitan E-Ticket otomatis: kode booking unik + QR | Sistem |
| F8 | Validasi gerbang: scan QR / input kode → cek tanggal & status → check-in; fallback verifikasi offline + sinkronisasi hasil saat online | Operator |
| F9 | Update status fasilitas di lapangan (unit rusak/perbaikan memotong ketersediaan otomatis dan dilaporkan ke dasbor admin) | Operator, Admin |
| F10 | Manajemen master data: jenis tiket, fasilitas, kuota harian & penutupan hari, galeri, pengumuman, pengaturan | Admin |
| F11 | Dasbor & laporan: kunjungan harian, tren 14 hari, booking terbaru, kondisi fasilitas & pemeliharaan, pendapatan; export CSV | Admin |
| F12 | Web Push: pengingat kunjungan H-1 + hasil verifikasi pembayaran (user terdaftar yang subscribe) | Sistem |
| F13 | Manajemen akun internal: admin membuat/mengubah/menghapus akun admin & operator; registrasi publik hanya untuk wisatawan | Admin |

## 2.5 Kebutuhan Non-Fungsional

| Kode | Kebutuhan | Target |
|------|-----------|--------|
| N1 | PWA installable (Web App Manifest + Service Worker, Add to Home Screen) | Lolos checklist Lighthouse PWA |
| N2 | E-Ticket terakhir tetap terbuka & QR tetap tampil tanpa internet | IndexedDB + render QR sisi klien |
| N3 | Ringan di jaringan lemah (perbukitan) | Total CSS+JS publik ± 200 KB, gambar WebP + lazy |
| N4 | Keamanan: middleware role, FormRequest, rate-limit endpoint booking/scan, CSRF, token QR bertanda tangan (HMAC) | OWASP dasar |
| N5 | Kompatibilitas | Chrome/Android + iOS Safari 16.4+ (push butuh add-to-homescreen di iOS) |
| N6 | Respons cek ketersediaan < 1 detik | Query terindeks |

# BAB III — PERANCANGAN SISTEM

## 3.1 Diagram Alur Proses

**[Gambar 1 — tempel screenshot: Diagram Alur Reservasi & Check-In (lihat Daftar Gambar)]**

Diagram alur per aktor dengan tiga fase (Reservasi → Pembayaran & Verifikasi → Kunjungan) dan lane pengecualian.

Alur utama:

1. Wisatawan membuka halaman reservasi: memilih tanggal kunjungan (maks. 30 hari ke depan), jumlah tiket & fasilitas, serta mengisi nama dan kontak.
2. Aplikasi memeriksa kuota tanggal terpilih dan menyimpan booking berstatus PENDING; sisa kuota berkurang otomatis.
3. Wisatawan membuka e-ticket: melihat kode booking, rincian item, total, dan nomor rekening; melakukan transfer bank.
4. Wisatawan mengunggah bukti transfer di halaman e-ticket.
5. Admin memeriksa bukti di dasbor: diterima → status menjadi PAID; ditolak → booking tetap PENDING dan wisatawan mengunggah ulang.
6. E-ticket aktif (PAID): QR dan kode booking siap ditunjukkan; tiket tersimpan offline di perangkat melalui PWA.
7. Pada hari kunjungan, Operator memindai QR di gerbang; aplikasi memvalidasi kode, tanggal, dan tanda tangan digital.
8. Status menjadi CHECKED_IN — kunjungan tercatat dan menjadi data laporan.

Jalur pengecualian:

| Status | Pemicu | Efek |
|--------|--------|------|
| EXPIRED | Tidak ada bukti transfer hingga 2 jam setelah booking | Booking kedaluwarsa, kuota dilepas (otomatis oleh scheduler) |
| CANCELLED | Wisatawan membatalkan booking | Hanya saat PENDING; kuota tanggal dilepas |
| Bukti ditolak | Admin menolak keabsahan bukti | Status tetap PENDING; wisatawan unggah ulang |

## 3.2 Use Case Diagram dan Deskripsi

**[Gambar 2 — tempel screenshot: Use Case Diagram (lihat Daftar Gambar)]**

Tiga aktor dengan 10 use case:

| Kode | Aktor | Use Case | Rute/halaman |
|------|-------|----------|--------------|
| UC-01 | Admin, Wisatawan, Operator | Login | `/login` |
| UC-02 | Wisatawan | Membuat Reservasi Tiket & Fasilitas | `/booking` |
| UC-03 | Wisatawan | Mengunggah Bukti Transfer | `/ticket/{kode}/pembayaran` |
| UC-04 | Wisatawan | Batalkan Booking | `/ticket/{kode}/batal` |
| UC-05 | Wisatawan | Lihat E-Ticket QR | `/ticket/{kode}`, `/tiket` |
| UC-06 | Operator | Scan QR Check-In | `/operator` |
| UC-07 | Operator | Input Unit Rusak | `/operator` |
| UC-08 | Admin | Verifikasi Pembayaran | `/admin/bookings` |
| UC-09 | Admin | Pantau Dashboard & Laporan | `/admin`, `/admin/laporan` |
| UC-10 | Admin, Wisatawan, Operator | Logout | `/logout` |

Deskripsi setiap use case:

- **UC-01 Login** — Admin, Wisatawan, dan Operator Gerbang masuk melalui `/login` dengan email dan sandi; sistem memverifikasi kredensial lalu mengarahkan ke dasbor sesuai peran. Alternatif: kredensial salah atau akun tidak aktif → pesan kesalahan, sesi tidak dibuat.
- **UC-02 Membuat Reservasi Tiket & Fasilitas** — Wisatawan memilih tanggal kunjungan, jumlah tiket per jenis, dan unit fasilitas, lalu mengisi nama & kontak; sistem memeriksa kuota dalam transaksi database, menyimpan booking berstatus PENDING, dan menerbitkan e-ticket. Alternatif: kuota habis atau data tidak valid → pesan kesalahan, tidak ada booking dibuat.
- **UC-03 Mengunggah Bukti Transfer** — Wisatawan mengunggah bukti pembayaran (JPG/PNG/WebP) pada booking PENDING; bukti tersimpan dan menunggu verifikasi admin. Alternatif: berkas bukan gambar atau melebihi batas ukuran → unggahan ditolak.
- **UC-04 Batalkan Booking** — Wisatawan membatalkan booking yang masih PENDING melalui `/ticket/{kode}/batal`; status berubah menjadi CANCELLED dan kuota tanggal dilepas. Alternatif: booking sudah PAID atau CHECKED_IN → pembatalan ditolak.
- **UC-05 Lihat E-Ticket QR** — Wisatawan membuka e-ticket dengan kode booking; sistem menampilkan QR bertanda tangan HMAC, rincian item, dan status; tiket dapat disimpan ke IndexedDB agar tetap terbuka tanpa internet. Alternatif: kode tidak ditemukan → halaman tidak ditemukan.
- **UC-06 Scan QR Check-In** — Operator memindai QR di pos gerbang; sistem memvalidasi tanda tangan, status PAID, dan tanggal kunjungan; status berubah menjadi CHECKED_IN dan kunjungan tercatat. Alternatif: kode tidak valid, sudah dipakai, atau tanggal tidak sesuai → check-in ditolak.
- **UC-07 Input Unit Rusak** — Operator mencatat unit fasilitas yang rusak; sistem menambah `units_maintenance` sehingga kuota sewa publik otomatis berkurang dan peringatan tampil di dasbor admin. Alternatif: jumlah unit rusak melebihi total unit → input ditolak.
- **UC-08 Verifikasi Pembayaran** — Admin memeriksa bukti transfer dan total tagihan pada `/admin/bookings`, lalu menerima (PAID) atau menolak (tetap PENDING dengan catatan). Alternatif: bukti tidak sesuai → booking tetap PENDING dan wisatawan dapat mengunggah ulang.
- **UC-09 Pantau Dashboard & Laporan** — Admin memantau statistik kunjungan, kondisi fasilitas, dan booking terbaru pada dasbor, lalu memfilter rentang tanggal dan mengunduh laporan kunjungan dalam format CSV. Alternatif: rentang tanggal kosong → tabel kosong dengan pesan informatif.
- **UC-10 Logout** — Pengguna keluar dari sistem melalui `/logout`; sesi diakhiri dan pengguna diarahkan kembali ke halaman login.

## 3.3 Entity-Relationship Diagram (ERD)

**[Gambar 3 — tempel screenshot: ERD Database (lihat Daftar Gambar)]**

Database berisi 19 tabel: 11 tabel domain + 8 tabel bawaan Laravel. ERD menggambar 11 tabel domain dalam tiga kelompok (katalog · reservasi · pengguna); tabel bawaan (`sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `migrations`, `password_reset_tokens`) tidak digambar karena bukan bagian rancangan domain.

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

Relasi dan kardinalitas:

| # | Relasi | Kardinalitas | FK & aturan hapus |
|---|--------|--------------|-------------------|
| 1 | `bookings` → `users` (`user_id`) | N : 1 | nullable, ON DELETE SET NULL |
| 2 | `bookings` → `users` (`checked_in_by`) | N : 1 | nullable, ON DELETE SET NULL |
| 3 | `payments` → `bookings` | N : 1 | NOT NULL, ON DELETE CASCADE |
| 4 | `payments` → `users` (`verified_by`) | N : 1 | nullable, ON DELETE SET NULL |
| 5 | `booking_items` → `bookings` | N : 1 | NOT NULL, ON DELETE CASCADE |
| 6 | `booking_items` → `ticket_types` | N : 1 | nullable, ON DELETE SET NULL |
| 7 | `booking_items` → `facilities` | N : 1 | nullable, ON DELETE SET NULL |
| 8 | `bookings` ↔ `daily_quotas` (`visit_date` = `date`) | N : 1 | logis, tanpa FK database — digambar putus-putus |

Catatan: `push_subscriptions` terhubung ke model pemilik melalui pasangan polimorfik `subscribable_type` + `subscribable_id` tanpa foreign key database.

## 3.4 Struktur Tabel (Kamus Data)

Keterangan kunci: **PK** primary key, **FK** foreign key, **UK** unique. Hanya nullable/default yang bermakna desain yang dicatat.

### 3.4.1 `ticket_types`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint unsigned | PK, auto increment |
| name | varchar(255) | Nama jenis tiket |
| price | int unsigned | Harga per unit |
| is_active | tinyint(1), default 1 | Aktif ditampilkan |
| created_at / updated_at | timestamp | nullable, otomatis |

### 3.4.2 `facilities`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint unsigned | PK |
| name | varchar(255) | Nama fasilitas |
| type | enum(`gazebo`, `camping`) | Jenis fasilitas |
| price | int unsigned | Harga sewa per unit |
| total_units | int unsigned | Jumlah unit tersedia |
| units_maintenance | int unsigned, default 0 | Unit dalam perawatan / rusak (dilaporkan operator / admin) |
| capacity | int unsigned | nullable |
| photo_path | varchar(255) | nullable |
| description | text | nullable |
| is_active | tinyint(1), default 1 | Aktif disewakan |
| created_at / updated_at | timestamp | nullable |

### 3.4.3 `galleries`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint unsigned | PK |
| title | varchar(255) | Judul foto |
| caption | varchar(255) | nullable |
| image_path | varchar(255) | Lokasi berkas gambar |
| sort_order | int unsigned, default 0 | Urutan tampil |
| created_at / updated_at | timestamp | nullable |

### 3.4.4 `announcements`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint unsigned | PK |
| title | varchar(255) | Judul pengumuman |
| body | text | Isi pengumuman |
| is_active | tinyint(1), default 1 | Aktif ditampilkan |
| created_at / updated_at | timestamp | nullable |

### 3.4.5 `settings`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| key | varchar(255) | **PK** — kunci pengaturan (bukan kolom id) |
| value | text | nullable — nilai pengaturan |

### 3.4.6 `bookings`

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

### 3.4.7 `booking_items`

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

### 3.4.8 `payments`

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

### 3.4.9 `daily_quotas`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint unsigned | PK |
| date | date | **UK** — satu baris per tanggal |
| ticket_quota | int unsigned | nullable — kuota tiket tanggal tersebut |
| is_closed | tinyint(1), default 0 | Tanggal ditutup |
| close_note | varchar(255) | nullable — alasan penutupan |
| created_at / updated_at | timestamp | nullable |

### 3.4.10 `users`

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

### 3.4.11 `push_subscriptions`

| Kolom | Tipe | Keterangan |
|-------|------|------------|
| id | bigint unsigned | PK |
| subscribable_type / subscribable_id | varchar(255) / bigint unsigned | Relasi polimorfik, tanpa FK |
| endpoint | varchar(1024) | **UK** — URL langganan push |
| public_key / auth_token / content_encoding | varchar(255) | Kunci enkripsi Web Push |
| created_at / updated_at | timestamp | nullable |

### 3.4.12 Aturan Bisnis Inti

1. **Kuota per tanggal** — `daily_quotas` menyimpan satu baris per tanggal (kolom `date` unik). Reservasi untuk `visit_date` tertentu mengurangi kuota tanggal tersebut.
2. **Anti-overbooking** — pembuatan reservasi lewat `BookingService::create()` di dalam `DB::transaction` dengan `lockForUpdate` pada baris kuota, sehingga pemesanan bersamaan tidak dapat melebihi kuota.
3. **Status aktif mengurangi kuota** — hanya status `pending`, `paid`, `checked_in` yang mengunci kuota; `cancelled` dan `expired` melepaskannya.
4. **Alur status** — PENDING → PAID → CHECKED_IN. EXPIRED diatur scheduler bila bukti transfer tidak masuk dalam 2 jam; CANCELLED hanya boleh dipicu wisatawan saat PENDING.
5. **Jendela reservasi** — tanggal kunjungan maksimal 30 hari ke depan.
6. **Kode unik & QR** — `bookings.code` unik; payload QR = `kode|tanggal|tanda tangan HMAC`.
7. **Verifikasi pembayaran** — `payments.status` berjalan pending → verified/rejected oleh admin; `verified_by` dan `verified_at` mencatat siapa dan kapan.
8. **Kapasitas fasilitas dinamis** — ketersediaan unit sewa publik dihitung dinamis dengan `availableUnits() = max(0, total_units - units_maintenance)`. Unit rusak yang dilaporkan operator pos gerbang otomatis memotong kuota sewa dan memunculkan notifikasi pemeliharaan di Dasbor Admin.

## 3.5 Rancangan Antarmuka (Wireframe) & Navigasi Peran

**[Gambar 4 — tempel screenshot: Rancangan Antarmuka, Wireframe & Peta Navigasi (buka `docs/wireframe-antarmuka.html` di browser, gunakan tombol Unduh PNG)]**

Rancangan antarmuka aplikasi Wisata Pakkalolo mencakup visual wireframe beranotasi lengkap untuk modul-modul inti pada format tampilan desktop dan mobile, disesuaikan dengan peran pengguna:
1. **Wireframe Login Multi-Peran** — split-screen (desktop) dengan visual lanskap perbukitan Pakkalolo di kiri dan form otentikasi di kanan; dilengkapi tab switcher peran cepat (Petugas Gerbang & Admin), pemilih lokasi pos loket penugasan, tombol autofill akun demo instan, dan indikator waktu operasional WITA.
2. **Wireframe Dasbor Administrator** — tata letak desktop terpadu yang memuat banner peringatan kerusakan unit fasilitas lapangan (sinkronisasi UC-07), 4 kartu statistik metrik, visualisasi grafik batang tren kunjungan 14 hari, pemantauan kondisi fasilitas siap sewa vs perbaikan, serta tabel transaksi booking terbaru.
3. **Wireframe Form Reservasi (Modul Inti Publik)** — antarmuka pemesanan mandiri responsif dengan stepper tanggal (maksimal H+30), kalkulasi ketersediaan kuota real-time, counter tiket dewasa/anak, kartu sewa gazebo & tenda camping, form kontak pemesan, serta sticky order summary dengan kalkulasi harga otomatis.
4. **Wireframe E-Ticket & Pembayaran (Modul Inti Wisatawan - Mobile First)** — tampilan kartu ponsel dengan lencana status dinamis (PENDING/PAID/CHECKED_IN), QR Code canvas terenkripsi tanda tangan digital HMAC-SHA256 untuk verifikasi offline di gerbang, panel instruksi transfer rekening bank, form upload bukti struk, tombol pembatalan mandiri, dan integrasi penyimpanan offline di IndexedDB (PWA "Tiket Saya").
5. **Wireframe Halaman Pos Gerbang (Modul Inti Operator - Mobile First)** — antarmuka loket masuk dengan 3 kartu ringkasan sesi (sudah masuk, terpakai, tersisa), kamera scanner QR viewfinder dengan sudut reticle dan garis scan laser, kolom darurat input kode manual, riwayat verifikasi sesi lokal, dan form pelaporan unit fasilitas rusak di lapangan (UC-07).
6. **Wireframe Daftar Data & Modal Verifikasi (Modul Inti Admin)** — tabel antrean verifikasi bukti transfer bank dengan popup modal pratinjau struk mutasi rekening, tombol terima pembayaran lunas, serta tombol penolakan ber-alasan.
7. **Peta Navigasi Per Peran** — bagan alur pengguna: Wisatawan tanpa registrasi akun (Beranda → Reservasi → E-Ticket → Gerbang Masuk), Administrator (Login → Dasbor → Verifikasi · Master Data & Kuota · Laporan CSV), dan Operator Gerbang (Login Petugas → Pos Masuk → Scan QR → Lapor Kerusakan Fasilitas).

| # | Layar | Peran | Elemen utama | Tampilan |
|---|-------|-------|--------------|----------|
| 1 | Login | Umum | Split screen: panel hero lanskap perbukitan Pakkalolo + 3 kartu keunggulan di kiri; form login di kanan dengan role switcher (Petugas & Admin), akun demo instan, seleksi pos gerbang, toggle sandi, status WITA | Responsif (split lg, kartu sm) |
| 2 | Beranda | Wisatawan | Hero foto lanskap + status buka/tutup + jam operasional & alamat, 3 kartu ringkas kuota & fasilitas, kartu tarif, langkah reservasi, strip galeri, pengumuman aktif, CTA reservasi | Responsif |
| 3 | Informasi, Tarif & Galeri | Wisatawan | Profil destinasi, lokasi & rute, ketersediaan fasilitas (unit siap vs penuh), status hari ini/jam/kuota, tarif tiket & sewa, grid galeri foto | Responsif |
| 4 | Form Reservasi | Wisatawan | Stepper tanggal kunjungan, counter seleksi tiket dewasa/anak, kartu fasilitas sewa, data pemesan (nama, WhatsApp, email), ringkasan harga dinamis; kuota dicek real-time | Responsif |
| 5 | E-Ticket (detail) | Wisatawan | Pil status (PENDING, PAID, CHECKED_IN), QR canvas + kode booking, detail pemesan & tanggal, rincian item; instruksi transfer bank, upload bukti, tombol batal, izin web push | Ponsel-first; tersimpan offline |
| 6 | Tiket Saya | Wisatawan | Daftar e-ticket tersimpan di IndexedDB browser (dapat dibuka tanpa sinyal internet di gerbang) | Ponsel-first |
| 7 | Dasbor Admin | Admin | Alert banner laporan kerusakan fasilitas dari pos gerbang, 4 kartu statistik, grafik batang tren 14 hari, seksi "Kondisi Fasilitas & Laporan Kerusakan", tabel booking terbaru, menu cepat berindikator | Desktop (grid responsif) |
| 8 | Verifikasi Pembayaran | Admin | Daftar tabel booking: Kode Booking, Nama, Kunjungan, Total, Status, Aksi (modal bukti transfer, tombol verifikasi terima/tolak ber-alasan) | Desktop (tabel) |
| 9 | Master & Pengaturan | Admin | Tab navigasi ber-badge; Tab Fasilitas dengan banner unit rusak lapangan, status badge kondisi ("X Unit Rusak" vs "Normal"), ketersediaan siap sewa; Tab Tiket, Galeri, Pengumuman, Pengaturan | Desktop (tabbed form) |
| 10 | Kalender Kuota | Admin | Kalender kuota: Tanggal, Terpakai, Kuota harian, Saklar Tutup gerbang, Catatan alasan — simpan inline | Desktop (tabel) |
| 11 | Laporan Booking | Admin | Filter rentang tanggal Dari/Sampai, tabel rekap data booking & pendapatan, tombol unduh CSV | Desktop (tabel) |
| 12 | Halaman Gerbang | Operator | 3 kartu metrik ringkasan (sudah masuk, tiket terpakai, tiket tersisa), badge status koneksi online/offline, pemindai kamera QR viewfinder reticle sudut, input manual, riwayat verifikasi sesi, formulir lapor unit fasilitas rusak | Ponsel-first |
| 13 | Kelola Akun Pengguna | Admin | Form buat akun internal (nama, email, telepon, peran admin/operator, sandi) + tabel manajemen akun dengan edit inline dan hapus | Desktop (tabel) |

## 3.6 Matriks Implementasi Laravel

**[Gambar 5 — tempel screenshot: Diagram Pemetaan Arsitektur & Komponen Laravel 13 (buka `docs/pemetaan-implementasi-diagram.html` di browser, gunakan tombol Unduh PNG)]**

Pemetaan fitur sistem reservasi dan e-ticketing Wisata Pakkalolo ke komponen Laravel 13 mencakup 10 Model Eloquent, 13 Controller aplikasi, Service Layer (BookingService, AvailabilityService, TicketToken), middleware otorisasi, dan view Blade:

| Fitur (use case) | Rute | Controller | Model / Service | Validasi | View |
|------------------|------|------------|-----------------|----------|------|
| Informasi publik | `GET /`, `/informasi`, `/tarif`, `/galeri` | `PublicController` | `Gallery`, `Announcement`, `Setting`, `TicketType`, `Facility` | — | `home`, `informasi`, `tarif`, `galeri` |
| Cek ketersediaan | `GET api/ketersediaan` | `AvailabilityController` | `AvailabilityService`, `DailyQuota` | tanggal (throttle 60/menit) | JSON |
| Membuat reservasi (UC-02) | `GET`+`POST /booking` | `BookingController` | `BookingService`, `Booking`, `BookingItem` | `visit_date`, kontak, array tiket/fasilitas + closure cek id | `booking` |
| E-ticket & QR (UC-05) | `GET /ticket/{kode}` | `TicketController` | `Booking`, `TicketToken` | — | `ticket` |
| Unggah bukti transfer (UC-03) | `POST /ticket/{kode}/pembayaran` | `TicketController` | `Payment` | berkas gambar JPG/PNG/WebP (throttle 10/menit) | `ticket` (panel) |
| Pembatalan mandiri (UC-04) | `POST /ticket/{kode}/batal` | `BookingController::cancel` | `Booking` | status PENDING di layanan | — |
| Verifikasi / tolak bukti (UC-08) | `POST /admin/bookings/{b}/verifikasi`, `/tolak` | `Admin\BookingController` | `Payment`, `Booking` | — | `admin/bookings` |
| Kalender kuota | `GET`+`POST /admin/kuota` | `Admin\QuotaController` | `DailyQuota` | kuota, tutup, catatan | `admin/kuota` |
| Master data | `POST /admin/master/…` | `Admin\MasterDataController` | `TicketType`, `Facility`, `Gallery`, `Announcement` | `validate()` per entitas | `admin/master` |
| Pengaturan aplikasi | `POST /admin/pengaturan` | `Admin\MasterDataController::updatePengaturan` | `Setting` | nilai pengaturan | `admin/master` |
| Laporan & CSV (UC-09) | `GET /admin/laporan`, `/laporan/unduh` | `Admin\ReportController` | `Booking`, `BookingItem` | filter Dari–Sampai | `admin/laporan` |
| Check-in gerbang (UC-06) | `GET /operator`, `POST /operator/scan-sync` | `OperatorController` | `TicketToken`, `Booking` | payload QR / kode | `operator/index` |
| Unit fasilitas gerbang (UC-07) | `POST /operator/fasilitas/{f}` | `OperatorController::updateFasilitas` | `Facility` (`availableUnits`) | `units_maintenance` | `operator/index`, `admin/dashboard`, `admin/master` |
| Dasbor & pantauan fasilitas (UC-09) | `GET /admin` | `Admin\DashboardController` | `Booking`, `Payment`, `Facility` | — | `admin/dashboard` |
| Kelola akun pengguna | `GET`+`POST /admin/pengguna`, `/{user}`, `/{user}/hapus` | `Admin\UserController` | `User` | nama/email unik, peran, sandi | `admin/pengguna` |
| Webpush & pengingat (pendukung T-05) | `POST /push/subscribe`, `/push/unsubscribe` | `PushController` | tabel `push_subscriptions` | endpoint & kunci | — |
| Autentikasi (UC-01, UC-10) | `/login`, `/register`, `/forgot-password`, dst. | `Auth\*` (Breeze) | `User` | `validate()` auth | `auth/*` |
| Profil | `/profile` | `ProfileController` | `User` | `ProfileUpdateRequest` | `profile/*` |

Komponen pendukung: 10 model (`Booking`, `BookingItem`, `Payment`, `DailyQuota`, `TicketType`, `Facility`, `Gallery`, `Announcement`, `Setting`, `User`); service `BookingService` (transaksi + `lockForUpdate`), `AvailabilityService`, `TicketToken` (HMAC QR); middleware `EnsureUserHasRole` (alias `role:admin`, `role:operator,admin`); scheduler `bookings:expire` tiap 15 menit dan `bookings:remind` pukul 07:00.

Autentikasi, otorisasi, dan validasi:

- **Autentikasi** — scaffolding Breeze berbasis sesi: register, login, logout, lupa & atur ulang kata sandi, verifikasi email, konfirmasi sandi; kata sandi disimpan sebagai hash.
- **Otorisasi** — middleware `EnsureUserHasRole` mengunci `/admin/*` hanya untuk admin dan `/operator/*` untuk operator+admin; layanan wisatawan terbuka tanpa akun; jejak aktor tersimpan (`payments.verified_by`, `bookings.checked_in_by`).
- **Validasi** — `$request->validate()` di controller; contoh reservasi: `visit_date` wajib, bertanggal, dalam rentang hari ini s.d. hari ini + `booking_window_days`; nama & No. WhatsApp wajib; jumlah tiket/fasilitas array integer ≥ 0 dengan closure cek id; unggah bukti memvalidasi berkas gambar; profil memakai Form Request `ProfileUpdateRequest`.

Modul CRUD: **Master Data** (create/read/update/delete penuh untuk 4 entitas di `/admin/master/*`), **Kalender Kuota** (create-or-update per tanggal di `/admin/kuota`), dan **Kelola Akun Pengguna** (create/read/update/delete akun admin & operator di `/admin/pengguna`) — tiga modul CRUD penuh.

# BAB IV — RENCANA IMPLEMENTASI

## 4.1 Prioritas Fitur dan Urutan Pengembangan

| Tahap | Fitur yang dikerjakan | Prioritas | Status |
|-------|----------------------|-----------|--------|
| 1 | Scaffold Laravel 13 + Breeze (Blade), middleware role, migrasi & seeder master data | Tinggi — fondasi semua modul | ✓ Terlaksana |
| 2 | Modul publik: informasi, galeri, tarif, status kuota + endpoint ketersediaan JSON | Tinggi — menjawab M-03 | ✓ Terlaksana |
| 3 | `BookingService` (transaksi + lock), halaman e-ticket, unggah bukti, verifikasi admin | Tinggi — menjawab M-01, M-02, M-04 | ✓ Terlaksana |
| 4 | Operator: pindai QR, check-in, antrean offline, pembaruan fasilitas | Tinggi — menjawab M-01 di gerbang | ✓ Terlaksana |
| 5 | Admin: dasbor (statistik, tren 14 hari, booking terbaru), kalender kuota, laporan + ekspor CSV, kelola akun admin/operator | Tinggi — menjawab M-05 | ✓ Terlaksana |
| 6 | PWA: manifest, service worker, penyimpanan tiket offline, webpush + pengingat H-1 | Sedang — menjawab M-06 | ✓ Terlaksana |
| 7 | Pengujian: unit test anti double-booking (konkurensi) + feature test alur booking | Tinggi — jaminan kualitas | ✓ Terlaksana |

## 4.2 Rencana Pengujian Awal

| Aspek | Metode | Hasil/Status |
|-------|--------|--------------|
| Anti-overbooking & kuota per tanggal | Unit test konkurensi: beberapa pemesanan bersamaan pada kuota terbatas | ✓ Terlaksana — pemesanan bersamaan tidak melebihi kuota |
| Alur reservasi → verifikasi → check-in | Feature test alur utama & jalur pengecualian (batal, kedaluwarsa, bukti ditolak) | ✓ Terlaksana |
| Validasi form reservasi (jendela tanggal, jumlah item, kontak) | Feature test aturan validasi | ✓ Terlaksana |
| E-ticket offline & tampil QR tanpa internet | Uji manual PWA di perangkat (mode offline) | Rencana berkala |
| Pengingat webpush H-1 | Uji manual langganan & notifikasi | Rencana berkala (fitur pendukung, pengguna terautentikasi) |
| Keseluruhan regresi | PHPUnit — 96 test / 293 assertion | ✓ Hijau |

Prasyarat pemeriksaan yang belum terpenuhi di luar dokumen: kolom identitas pada halaman judul (`[diisi]`) dan fakta lapangan yang ditandai `[diisi: …]` pada deskripsi objek.
