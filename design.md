# DESIGN — Wisata Pakkalolo

Sistem desain aplikasi reservasi & e-ticket Objek Wisata Pakkalolo.
Acuan implementasi: `tailwind.config.js` (token), `resources/css/app.css` (komponen), `resources/views/components/*-layout.blade.php` (shell).

## 1. Arah Desain

- **Tema:** "Jurnal Alam Luwu" — konservasi alam perbukitan Luwu dengan komposisi editorial: hijau hutan, kertas hangat, pasir, foto berbingkai tegas, dan banyak ruang kosong. Bukan dashboard, bukan template SaaS.
- **Metode:** Material Design 3 (token peran: `primary`, `surface`, `on-surface`, `outline`, dst.), diterapkan lewat Tailwind 3. Hampir semua warna lewat token; pengecualian yang disengaja hanya `text-white` di atas primary dan nuansa `red-*`/`amber-*` untuk bahaya atau peringatan (tidak ada token M3 yang cocok).
- **Tiga konteks, tiga shell:** publik (wisatawan), admin (pengelola), gerbang (operator). Masing-masing punya layout sendiri — halaman admin **tidak boleh** memakai `public-layout`. Beranda memakai `full` agar band bisa selebar layar; halaman publik lain tetap memakai kontainer `max-w-6xl`.

## 2. Palet

Sumber tunggal: `tailwind.config.js` → `theme.extend.colors`.

| Token | Hex | Pemakaian |
|---|---|---|
| `primary` | `#0f5238` | teks merek, tombol solid, sidebar admin, ring fokus |
| `primary-container` | `#2d6a4f` | latar CTA utama, item sidebar aktif |
| `on-primary` / `on-primary-container` | `#ffffff` / `#a8e7c5` | teks di atas primary |
| `primary-fixed` | `#b1f0ce` | badge lunas, chip lembut, logo mark |
| `primary-fixed-dim` | `#95d4b3` | ikon sidebar non-aktif |
| `on-primary-fixed` | `#002114` | teks badge lunas |
| `secondary` / `secondary-container` | `#116c4a` / `#a1f4c8` | status check-in, chip operator |
| `on-secondary-container` | `#794828` | teks chip check-in |
| `tertiary` / `tertiary-fixed` | `#663e16` / `#92f7c3` | status menunggu (pending) |
| `on-tertiary-fixed` | `#002113` | teks badge pending |
| `background` | `#f8f9ff` | kanvas aplikasi |
| `sand` | `#eae2d2` | band fakta, latar tarif, bingkai foto beranda |
| `surface` | `#f8faf4` | latar halaman |
| `surface-container-lowest` | `#ffffff` | kartu, input, header |
| `surface-container-low` / `container` / `high` / `highest` | `#f2f4ee` / `#edefe9` / `#e7e9e3` / `#e1e3dd` | panel berlapis, hover, garis |
| `on-surface` | `#191c19` | teks utama |
| `on-surface-variant` | `#404943` | teks sekunder, label |
| `outline` / `outline-variant` | `#707973` / `#bfc9c1` | ikon redup / garis pemisah |
| `error` / `error-container` | `#ba1a1a` / `#ffdad6` | tolak, hapus, gagal |
| `on-error-container` | `#93000a` | teks error |

Aturan: garis pakai `border-outline-variant/30`; latar redup `bg-surface-container-low`; teks sekunder `text-on-surface-variant`. Nilai amber/red mentah hanya untuk peringatan operasional (mis. badge "rusak" di sidebar).

## 3. Tipografi

- **Keluarga:** Plus Jakarta Sans (400/500/600/700/800) untuk body/UI, dimuat dari Google Fonts di setiap layout dan di `app.css`. **Fraunces** (opsz 9–144, wght 400–700, plus italic) untuk display/editorial di beranda; fallback Georgia, serif. Fallback body: Figtree, system sans.
- **Ikon:** Material Symbols Outlined (ligatur teks), ukuran via `text-[16px]`…`text-[24px]`. Ikon dekoratif diberi `aria-hidden="true"` pada markup baru.

| Peran | Kelas |
|---|---|
| Judul hero | `font-display text-6xl sm:text-7xl lg:text-8xl font-semibold leading-[0.9] tracking-[-0.03em]` |
| Subjudul hero | `font-display text-2xl sm:text-3xl italic leading-tight` |
| Judul seksi beranda | `font-display text-4xl sm:text-5xl font-semibold leading-[1.05] tracking-tight` |
| Harga | `font-display text-3xl sm:text-4xl font-semibold tabular-nums` |
| Judul halaman | `text-2xl sm:text-3xl font-extrabold tracking-tight` |
| Judul kartu / seksi | `text-lg font-bold` |
| Isi | `text-sm`, `leading-relaxed` untuk paragraf |
| Meta / keterangan | `text-xs text-on-surface-variant` |
| Eyebrow / label | `text-[11px] font-bold uppercase tracking-wider` |
| Angka metrik | `text-2xl font-extrabold tabular-nums` |
| Kode booking | `font-mono text-sm font-bold tracking-wider` |

## 4. Bentuk, Bayangan, Jarak

- Radius: kartu fungsional `rounded-2xl` (16 px), CTA & badge `rounded-full`, input `rounded-xl` (12 px), tombol sekunder/ikon `rounded-xl`, panel besar `rounded-3xl` (24 px), item sidebar `rounded-xl`. **Beranda memakai sudut tegas untuk foto dan band** — jangan membungkus semua seksi dengan kartu rounded.
- Bayangan: kartu `0 4px 16px -2px rgba(27,67,50,.06)`; CTA `0 8px 20px rgba(45,106,79,.3)`; header tanpa bayangan (hanya garis bawah). Beranda memakai scrim, bukan shadow, untuk kedalaman.
- Jarak: gutter `1.5rem` desktop / `1rem` mobile; padding kartu `p-6`; jarak antar-seksi `space-y-5`/`gap-4`; kontainer publik `max-w-6xl px-4 sm:px-6`. Beranda: seksi `py-16 sm:py-24`, band full-bleed dengan konten `max-w-6xl` di dalamnya.

## 5. Komponen (`resources/css/app.css`)

| Kelas | Isi | Dipakai |
|---|---|---|
| `.card` | `bg-surface-container-lowest rounded-2xl border border-outline-variant/30 p-6` + bayangan | semua panel data |
| `.btn-primary` | pil `bg-primary-container` teks putih, ring fokus 2 px, `active:scale-[0.98]` | aksi utama (simpan, pesan, verifikasi) |
| `.btn-secondary` | pil bergaris `border-primary-container/20`, latar `surface-container-low` | aksi pendamping (batal, unduh) |
| `.btn-danger-ghost` | pil putih bergaris merah, hover `bg-red-50` | tolak / hapus |
| `.field` | lebar penuh, `rounded-xl`, garis `outline-variant/60`, fokus ring `primary/20` | semua `input`/`select`/`textarea` |
| `.pill-open` / `.pill-closed` | badge status fasilitas (buka/tutup) | **belum dipakai** — operator memakai chip sendiri; hapus atau pakai saat status fasilitas diseragamkan |

Kartu status ringkas (metrik) memakai `.card` + angka besar + label eyebrow; jangan buat varian baru.

Utilitas dasar di luar tabel: `[x-cloak]` (sembunyikan elemen Alpine sebelum hidrasi — wajib, kalau tidak menu lipat berkedip terbuka), `.no-scrollbar` (strip horizontal tanpa scrollbar), `text-wrap: balance` untuk `h1`/`h2`, `-webkit-tap-highlight-color: transparent`, dan input 16 px di bawah `md`.

## 6. Layout & Navigasi

### `public-layout` — pengunjung
Header sticky 16 (64 px), maks `max-w-6xl`, `pt-[env(safe-area-inset-top)]`: wordmark serif "Pakkalolo", nav desktop (Beranda, Informasi, Tarif, Galeri, **Pesan Tiket**) yang baru tampil di `lg`, pil auth. Di bawah `lg` nav pindah ke menu lipat Alpine (`#public-menu`, tombol `aria-expanded`/`aria-controls`, tutup via Escape atau klik luar, `x-cloak`). Footer 3 kolom + kredit, wordmark serif. **Bottom nav** tetap di `< md`: Beranda, Informasi, Pesan, Tarif, Tiket Saya (h-16, `pb-[calc(4rem+env(safe-area-inset-bottom))]` pada body). Komponen menerima prop `full`; beranda memakainya untuk band full-bleed, halaman lain tetap dalam kontainer. Pil auth per peran:

| Peran | Pil kanan |
|---|---|
| Tamu | `Tiket Saya` + `Masuk` |
| Customer | `Tiket Saya` + keluar |
| Operator | `Gerbang` + keluar |
| Admin | `Dasbor` + keluar |

`Tiket Saya` hanya untuk customer/tamu. Operator & admin tidak melihatnya — termasuk di menu lipat dan bottom nav, yang keduanya digerbangi peran.

### Beranda — `home.blade.php`
Memakai `<x-public-layout full>` dan susunan editorial: hero full-bleed (foto galeri pertama, scrim gelap, h1 `Pakkalolo`, subjudul serif miring, 2 CTA), band fakta `sand` (jam, tiket minimum, sisa kuota + progress, lokasi), "Kenali Pakkalolo" (foto kedua + 4 aktivitas bernomor), tarif (daftar harga, bukan kartu), galeri (hanya tampil jika ≥ 2 foto sisa; 2 kolom bila hanya 2 foto, 3 kolom bila ≥ 3), "Cara Reservasi" (3 langkah), lokasi + peta, CTA penutup hijau. Pengumuman tampil sebagai strip inline di bawah band fakta, bukan toast. Tidak ada cuaca hardcoded, tidak ada CTA WhatsApp kosong. Foto HD diunggah lewat Master Data → Galeri; `sort_order` 1 = hero, 2 = foto intro, 3+ = galeri.

### `admin-layout` — pengelola
Sidebar tetap `w-72` (`lg` ke atas) berlatar `primary`, merek "Pakkalolo Admin", 6 menu (Dashboard, Verifikasi Booking, Kuota Harian, Laporan Kunjungan, Master Data, Pengguna), blok "Zona Konservasi", tombol keluar. Header sticky 16/20 dengan remah `Pakkalolo > {header}`, jam WITA (≥ md), tautan "Lihat Situs" (≥ sm), identitas admin; isi header dan `<main>` dibatasi `max-w-7xl` agar sejajar di desktop lebar. `< lg`: sidebar jadi drawer (`#sidebar-toggle` + `#sidebar-overlay`), `z-40` sidebar di atas overlay `z-30`, ada tombol tutup di kepala sidebar, tutup via Escape/overlay/resize ke desktop, kunci scroll body, fokus kembali ke tombol menu. Sidebar bisa di-scroll sendiri (`overflow-y-auto`). Konten `lg:pl-72` tanpa padding ganda. Semua halaman admin mengirim `header` slot agar remah konsisten.

### `operator-layout` — gerbang
Satu kolom `max-w-4xl`, header ringkas "Pos Gerbang Masuk", nama + chip peran, tombol keluar ikon, footer "Sistem Verifikasi Check-In Gerbang". Tidak ada navigasi publik — sengaja, agar petugas tidak keluar dari alur pindai. Catatan: belum ada tautan kembali ke dasbor; admin yang membuka `/operator` harus memakai tombol kembali peramban.

### Halaman auth & sisa Breeze
- `auth/login.blade.php` adalah halaman **kustom** (HTML mandiri, font Plus Jakarta Sans + Noto Sans, tanpa layout publik). Halaman masuk staf menyengaja tidak memakai nav wisatawan.
- `register`, `forgot-password`, `reset-password`, `verify-email`, `confirm-password`, dan `profile/edit` masih memakai `x-guest-layout` / `x-app-layout` (Breeze) — **di luar sistem token ini**. Perubahan di sana tidak mengikuti M3 kecuali dimigrasikan.
- `layouts/*`, `welcome.blade.php`, `dashboard.blade.php` adalah sisa Breeze. Jangan jadi acuan; jangan dipakai untuk halaman baru. `/dashboard` sudah berupa rute redirect per peran.

## 7. Ikonografi

- Material Symbols Outlined, satu set, bobot default. Ikon dekoratif ditulis sebagai `<span class="material-symbols-outlined">nama</span>`; ukuran mengikuti teks.
- Padanan makna: `forest` merek, `confirmation_number` tiket, `event_available` kuota, `bar_chart` laporan, `database` master data, `group` pengguna, `qr_code_scanner` gerbang, `paid`/`check_circle` lunas, `schedule` menunggu, `logout` keluar.
- QR tiket digambar ke `<canvas data-qr>` oleh `qrcode` (JS), bukan gambar server.

## 8. Semantik Status

Status booking (enum teks): `pending` → `paid` → `checked_in`; cabang `rejected`, `cancelled`, `expired`, `no_show`.

| Status | Warna | Label |
|---|---|---|
| `pending` | `tertiary-fixed` / `on-tertiary-fixed` | Menunggu Pembayaran / Menunggu Verifikasi |
| `paid` | `primary-fixed` / `on-primary-fixed` | Lunas / Siap Kunjungan |
| `checked_in` | `secondary-container` / `on-secondary-container` | Sudah Check-In |
| `cancelled`, `expired`, `no_show` | `surface-container` / `on-surface-variant` | Dibatalkan / Kedaluwarsa / Tidak Hadir |
| `rejected` (pembayaran) | `error-container` / `on-error-container` | Ditolak |

Aturan: badge selalu memuat teks, bukan warna saja; label status pada halaman tiket ditulis kapital dan status terminal (`cancelled`, `expired`, `no_show`) memakai `red-100` / `red-800`.

- Reschedule: booking `paid` boleh pindah tanggal **sekali** sebelum hari kunjungan, selama tanggal baru masih dalam jendela booking, kawasan buka, dan kuota tiket/fasilitas tersedia. `rescheduled_at` menyimpan waktu perubahan; QR otomatis berubah karena token menandatangani `kode|visit_date`.
- No-show: command `bookings:no-show` berjalan harian 00:05 dan mengubah booking `paid` yang tanggal kunjungannya sudah lewat menjadi `no_show`. Status ini tidak memakai kuota kunjungan (`Booking::ACTIVE_STATUSES`), tetapi total pembayarannya tetap dihitung sebagai pendapatan. Tidak ada refund.

## 9. Responsif

Breakpoint Tailwind baku: `sm` 640, `md` 768, `lg` 1024, `xl` 1280.

- Publik: 1 kolom → `sm:grid-cols-2` → `lg:grid-cols-3` untuk kartu/fasilitas/galeri; nav desktop muncul `lg` (di bawahnya menu lipat); bottom nav hilang `md`.
- Admin: sidebar muncul `lg`; grid metrik `sm:grid-cols-2 xl:grid-cols-4`; grid bawah dasbor `xl:grid-cols-3`; tabel dibungkus `overflow-x-auto` dengan `min-w` (40–48 rem) agar kolom tidak menghimpit.
- Gerbang: satu kolom; tiga penghitung dalam `grid-cols-3` (tetap, karena angkanya pendek); panel QR dan hasil pindai bertumpuk.
- Form: label di atas; tidak ada form dua kolom di bawah `md`; input/select/textarea `font-size: 16px` di bawah `md` agar iOS tidak auto-zoom saat fokus.
- Target sentuh utama (tombol qty, keluar, menu) minimal 40×40 px.
- Semua layout memakai `viewport-fit=cover` + `env(safe-area-inset-*)` pada header, footer, dan nav bawah untuk perangkat berponi. `user-scalable=no` dihapus agar zoom tetap boleh.

## 10. Aksesibilitas

- Ring fokus `focus-visible:ring-2 ring-primary ring-offset-2` pada komponen bersama; tautan nav memakai `focus-visible:ring`.
- `aria-label` pada `nav` (Navigasi utama / Menu admin / Navigasi gerbang / Navigasi ponsel) dan tombol ikon (Buka menu, Keluar).
- Badge koneksi memakai `role="status" aria-live="polite"`.
- Tombol aksi berbentuk teks, bukan ikon saja; ikon saja wajib `title`/`aria-label`.
- Kontras: `on-surface` dan `on-surface-variant` di atas `surface`/`surface-container*` memenuhi AA untuk teks normal; teks putih hanya di atas `primary`/`primary-container`.
- Input selalu berpasangan dengan `<label>`; pesan galat memakai `.text-red-*` + `aria-describedby` bila ditambahkan.
- `prefers-reduced-motion` belum ditangani (animasi hanya transisi warna/transformasi halus).

## 11. PWA & Offline

- `public/manifest.webmanifest`: `name` Wisata Pakkalolo, `start_url` `/`, `display` standalone, `theme_color` `#0f5238`, `background_color` `#ffffff`, ikon 192 & 512 `any maskable`. Disajikan lewat rute `manifest` dengan tipe `application/manifest+json`.
- `<meta name="theme-color" content="#0f5238">` di ketiga layout.
- `public/sw.js` (`VERSION = 'pakkalolo-v1'`):
  - `/build/` + `/icons/` → **cache-first** (aset Vite ber-hash).
  - navigasi → **network-first**, fallback cache halaman terakhir, lalu `503 Offline`.
  - `push` → notifikasi; `notificationclick` → fokus tab atau buka `/tiket`.
  - cache activation hanya menghapus kunci yang tidak berawalan `VERSION`.
- Registrasi: `resources/js/app.js`, hanya jika `serviceWorker` tersedia.
- E-ticket offline: `resources/js/eticket.js` menyimpan tiket ke IndexedDB `pakkalolo` / `etickets` (`keyPath: code`), halaman `/tiket` merender dari data lokal - karena itu tidak butuh login.
- Halaman `/ticket/{kode}` tetap publik agar tiket bisa dibagikan; aksi yang mengubah data (unggah bukti transfer, batalkan booking) wajib login dan hanya untuk pemilik booking (`user_id`).
- Naikkan `VERSION` saat perilaku cache berubah. Tanpa itu, HTML lama bisa tersaji offline.

## 12. Peta Berkas

| Path | Isi |
|---|---|
| `tailwind.config.js` | token warna, font, radius, gutter |
| `resources/css/app.css` | `@layer components`: `.card`, `.btn-*`, `.field`, `.pill-*` |
| `resources/js/app.js` | Alpine, QR canvas, registrasi SW, pemuatan modul per-halaman |
| `resources/js/eticket.js` | IndexedDB + render daftar tiket |
| `resources/js/operator.js` | kamera, pemindaian, sinkronisasi offline |
| `resources/js/push.js` | langganan web push |
| `resources/views/components/public-layout.blade.php` | shell pengunjung |
| `resources/views/components/admin-layout.blade.php` | shell admin + sidebar |
| `resources/views/components/operator-layout.blade.php` | shell gerbang |
| `resources/views/admin/*.blade.php` | 6 halaman admin |
| `resources/views/operator/index.blade.php` | pemindai gerbang |
| `resources/views/{home,informasi,tarif,galeri,booking,ticket,tiket-saya}.blade.php` | halaman publik |
| `public/manifest.webmanifest`, `public/sw.js` | PWA |
| `routes/web.php` | rute publik, `/admin/*`, `/operator/*`, `/dashboard` |

## 13. Aturan Perubahan

1. Warna/ukuran/font baru → tambah token di `tailwind.config.js`, jangan hex langsung di Blade.
2. Halaman admin wajib `<x-admin-layout>` + `header` slot; halaman gerbang wajib `<x-operator-layout>`.
3. Setiap edit Blade/JS → `npm run build`. Tailwind memindai view terkompilasi; CSS basi adalah bug nyata di proyek ini.
4. Setiap edit PHP → `vendor/bin/pint --dirty` (tanpa git: `vendor/bin/pint app routes tests database`).
5. Uji: `php artisan test --compact` (96 tes / 293 asersi) sebelum menyerahkan.
6. Menu baru: tambah di sidebar admin **dan** matriks peran di dokumen ini.
7. Jangan menaruh nav/footer publik di dalam shell admin atau gerbang.

## 14. Keterbatasan yang Diketahui

- Beranda memakai hero full-bleed; foto galeri lama hanya ~500 px sehingga akan lembut sampai foto HD (min. 1600 px, ideal 2400 px) diunggah.
- Tautan WhatsApp dihapus dari beranda karena belum ada nomor pengelola di pengaturan; tambahkan setting kontak sebelum menampilkan CTA WhatsApp.
- Verifikasi visual hanya lewat HTTP smoke test + kelas CSS; tangkapan layar/DOM/a11y tree butuh Chrome DevTools MCP.
- `sw.js` `VERSION` statis — belum terikat hash build.
- Admin dapat membuka `/operator`; tidak ada tautan kembali di shell gerbang.
- Ikon ligatur Material belum `aria-hidden`; pembaca layar dapat membacanya sebagai teks.
- `tertiary-container` (#006d48) bernuansa hijau, tumpang tindih makna dengan primary.
