# Alur dan Use Case — Wisata Pakkalolo

> Langkah 2 dari rangka kerja analisis & perancangan. Menjelaskan **siapa melakukan apa** dan **bagaimana proses berjalan**.
> Luaran langkah ini: **diagram alur proses, Use Case Diagram, dan deskripsi proses**.

## 1. Aktor dan Hak Akses

| Aktor | Akses | Halaman/fungsi utama |
|-------|-------|----------------------|
| **Wisatawan** | Tanpa akun (tamu) | Beranda, informasi, tarif, galeri, cek ketersediaan, form reservasi, e-ticket (kode booking), unggah bukti, batalkan booking, halaman "Tiket Saya" |
| **Admin** | Akun admin | Dasbor (pantau kunjungan, pendapatan, verifikasi pembayaran, dan laporan kerusakan fasilitas lapangan), verifikasi/tolak bukti transfer, kelola kuota harian, master data (tiket, fasilitas & pemeliharaan, galeri, pengumuman, pengaturan), laporan kunjungan (+ unduh CSV) |
| **Operator Gerbang** | Akun operator | Halaman gerbang: pindai QR untuk check-in, input kode manual, lapor kerusakan / unit perbaikan fasilitas di lapangan |

## 2. Diagram Alur Proses (Activity Diagram)

Diagram alur lengkap (swimlane 4 aktor/komponen: Wisatawan, Aplikasi, Admin, Operator): [`docs/activity-diagram.html`](activity-diagram.html).
Fitur diagram: ekspor ke PNG (1-klik), cetak PDF, tooltip penjelasan logis per node, pembagian 3 fase, dan sub-alur pemeliharaan fasilitas (UC-12).

> Diagram lama: [`.archify/workflow-alur-reservasi-20261117-150507/alur-reservasi.html`](../.archify/workflow-alur-reservasi-20261117-150507/alur-reservasi.html).

## 3. Alur Utama

1. **Wisatawan** membuka halaman reservasi: memilih tanggal kunjungan (maks. 30 hari ke depan), jumlah tiket & fasilitas, serta mengisi nama dan kontak.
2. **Aplikasi** memeriksa kuota tanggal terpilih dan menyimpan booking berstatus **PENDING**; sisa kuota berkurang otomatis.
3. **Wisatawan** membuka e-ticket: melihat kode booking, rincian item, total, dan nomor rekening; melakukan **transfer bank**.
4. **Wisatawan** mengunggah **bukti transfer** di halaman e-ticket.
5. **Admin** memeriksa bukti di dasbor: **diterima** → status menjadi **PAID**; **ditolak** → booking tetap **PENDING** dan wisatawan mengunggah ulang.
6. E-ticket aktif (PAID): QR dan kode booking siap ditunjukkan; tiket tersimpan offline di perangkat melalui PWA.
7. Pada hari kunjungan, **Operator** memindai QR di gerbang; aplikasi memvalidasi kode, tanggal, dan tanda tangan digital.
8. Status menjadi **CHECKED_IN** — kunjungan tercatat dan menjadi data laporan.

## 4. Jalur Pengecualian

| Status | Pemicu | Efek |
|--------|--------|------|
| **EXPIRED** | Tidak ada bukti transfer hingga 2 jam setelah booking | Booking kedaluwarsa, kuota dilepas (otomatis oleh scheduler) |
| **CANCELLED** | Wisatawan membatalkan booking | Hanya saat PENDING; kuota tanggal dilepas |
| Bukti ditolak | Admin menolak keabsahan bukti | Status tetap PENDING; wisatawan unggah ulang |

## 5. Use Case Diagram

Diagram peran → use case (interaktif, 3 aktor, 13 use case): [`docs/use-case-diagram.html`](use-case-diagram.html).

> Diagram lama (tree-view): [`.archify/tree-use-case-20261117-150507/use-case.html`](../.archify/tree-use-case-20261117-150507/use-case.html).

## 6. Daftar Use Case

| Kode | Aktor | Use Case | Rute/halaman |
|------|-------|----------|--------------|
| UC-01 | Wisatawan | Melihat informasi, tarif & galeri | `/informasi`, `/tarif`, `/galeri` |
| UC-02 | Wisatawan | Memeriksa ketersediaan kuota | `/` (kartu kuota), `api/ketersediaan` |
| UC-03 | Wisatawan | Membuat reservasi tiket & fasilitas | `/booking` |
| UC-04 | Wisatawan | Mengunggah bukti transfer | `/ticket/{kode}/pembayaran` |
| UC-05 | Wisatawan | Melihat & menyimpan e-ticket offline | `/ticket/{kode}`, `/tiket` |
| UC-06 | Wisatawan | Membatalkan reservasi (PENDING) | `/ticket/{kode}/batal` |
| UC-07 | Admin | Memverifikasi / menolak bukti transfer | `/admin/bookings` |
| UC-08 | Admin | Mengelola kuota harian | `/admin/kuota` |
| UC-09 | Admin | Mengelola master data (tiket, fasilitas, galeri, pengumuman, pengaturan) | `/admin/master` |
| UC-10 | Admin | Melihat & mengunduh laporan kunjungan | `/admin/laporan` |
| UC-11 | Operator | Memindai QR & melakukan check-in | `/operator` |
| UC-12 | Operator & Admin | Lapor & kelola kerusakan unit fasilitas lapangan | `/operator`, `/admin/master` |
| UC-13 | Admin | Mengelola akun pengguna (admin, operator) | `/admin/pengguna` |

> Fitur pendukung PWA di luar use case utama: pengingat kunjungan H-1 via webpush untuk pengguna terautentikasi.
> Registrasi mandiri (`/register`) hanya menghasilkan akun **wisatawan** (role `customer`); akun admin/operator dibuat oleh admin melalui UC-13.

## 7. Deskripsi Use Case Inti

### UC-03 Membuat Reservasi Tiket & Fasilitas

- **Aktor:** Wisatawan
- **Prasyarat:** tanggal kunjungan berada dalam jendela reservasi (hari ini s.d. 30 hari ke depan) dan kuota tersedia.
- **Alur utama:** isi tanggal, jumlah tiket per jenis, jumlah fasilitas, nama & kontak → kirim → aplikasi memeriksa kuota dalam transaksi database → booking tersimpan berstatus PENDING → e-ticket ditampilkan.
- **Alternatif:** kuota habis atau data tidak valid → pesan kesalahan ditampilkan, tidak ada booking dibuat.
- **Hasil:** booking PENDING, kuota tanggal berkurang, e-ticket dengan kode booking diterbitkan.

### UC-04 Mengunggah Bukti Transfer

- **Aktor:** Wisatawan
- **Prasyarat:** booking berstatus PENDING; bukti berupa gambar (JPG/PNG/WebP).
- **Alur utama:** buka e-ticket → unggah bukti transfer → bukti tersimpan dan menunggu verifikasi.
- **Alternatif:** bukti ditolak admin → status tetap PENDING, wisatawan dapat mengunggah ulang.
- **Hasil:** bukti pembayaran terkirim; status menunggu verifikasi admin.

### UC-06 Membatalkan Reservasi

- **Aktor:** Wisatawan
- **Prasyarat:** booking berstatus PENDING.
- **Alur utama:** buka e-ticket → tekan "Batalkan Booking" → konfirmasi → status menjadi CANCELLED.
- **Alternatif:** status bukan PENDING (mis. PAID) → pembatalan mandiri dibatasi.
- **Hasil:** booking dibatalkan dan kuota tanggal kunjungan dilepas.

### UC-07 Memverifikasi Bukti Transfer

- **Aktor:** Admin
- **Prasyarat:** terdapat bukti unggahan pada booking PENDING.
- **Alur utama:** buka daftar verifikasi → periksa bukti dan total tagihan → terima (status PAID) atau tolak (tetap PENDING, dengan catatan).
- **Alternatif:** bukti tidak jelas/tidak sesuai → ditolak beserta alasan.
- **Hasil:** PAID → e-ticket aktif untuk check-in; ditolak → wisatawan mengunggah ulang.

### UC-11 Memindai QR & Check-In

- **Aktor:** Operator Gerbang
- **Prasyarat:** status PAID dan tanggal kunjungan sesuai hari pindai.
- **Alur utama:** pindai QR (memuat `kode|tanggal|tanda tangan HMAC`) → aplikasi memvalidasi → status CHECKED_IN, kunjungan tercatat.
- **Alternatif:** kode tidak valid, sudah dipakai, atau tanggal tidak sesuai → check-in ditolak di gerbang.
- **Hasil:** kunjungan tercatat otomatis untuk laporan.

### UC-12 Lapor & Kelola Kerusakan Unit Fasilitas

- **Aktor:** Operator Gerbang & Admin
- **Prasyarat:** petugas gerbang (operator) atau admin sudah terautentikasi; data fasilitas terdaftar di sistem.
- **Alur utama:**
  1. Operator memeriksa kondisi fasilitas (gazebo, camping ground) di lapangan.
  2. Bila ditemukan unit rusak/perbaikan, operator menginput jumlah `units_maintenance` pada panel pos gerbang (`/operator`).
  3. Aplikasi otomatis memotong ketersediaan publik (`availableUnits = max(0, total_units - units_maintenance)`) sehingga pengunjung tidak memesan unit yang rusak.
  4. Laporan kerusakan langsung tersinkronisasi ke Dasbor Admin (`/admin`) dalam bentuk banner peringatan operasional dan seksi visual "Kondisi Fasilitas & Laporan Kerusakan".
  5. Admin dapat meninjau detail dan mengembalikan unit ke status siap sewa melalui Master Data (`/admin/master`) setelah unit selesai diperbaiki.
- **Alternatif:** jumlah rusak melebihi total unit → ditolak validasi.
- **Hasil:** sinkronisasi kondisi riil fasilitas lapangan dengan sistem reservasi publik dan dasbor pengawas admin.

### UC-13 Mengelola Akun Pengguna

- **Aktor:** Admin
- **Prasyarat:** admin sudah masuk.
- **Alur utama:** buka Kelola Akun → isi nama, email, telepon, peran (admin/operator), sandi awal → simpan → akun dapat dipakai login sesuai peran.
- **Alternatif:** email sudah terpakai atau sandi tidak memenuhi syarat → validasi menolak; admin mengubah data akun tanpa mengganti sandi (sandi lama dipertahankan); admin tidak dapat menurunkan peran atau menghapus akunnya sendiri.
- **Hasil:** akun internal bertambah/berubah/terhapus; wisatawan cukup mendaftar sendiri melalui `/register` (selalu berperan `customer`).

## 8. Konsistensi Masalah → Tujuan → Use Case

| Masalah (langkah 1) | Tujuan | Use Case |
|---------------------|--------|----------|
| M-01 Pencatatan manual | T-01 | UC-03, UC-11 (data kunjungan digital) |
| M-02 Kuota tak terkontrol | T-02 | UC-02, UC-03, UC-06 (kuota berkurang & dilepas) |
| M-03 Ketersediaan tak diketahui | T-03 | UC-01, UC-02 |
| M-04 Pembayaran tanpa bukti | T-04 | UC-04, UC-05, UC-07 |
| M-05 Laporan manual | T-01 | UC-10 |
| M-06 Jaringan terbatas | T-05 | UC-05 (e-ticket offline), UC-11 (validasi lokal per pindai) |
