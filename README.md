<div align="center">

# EventSphere

**Sistem Informasi Penyelenggaraan Event Berbasis Web**

Katalog event, pendaftaran online, tiket digital, dan dasbor pengelolaan event dalam satu platform.

[Dokumentasi](#dokumentasi) · [Instalasi](#instalasi) · [Akun Demo](#akun-demo) · [Pengujian](#pengujian)

</div>

![Beranda EventSphere](RPL2_2026_ErrorWeb_EventSphere/03_Desain_UI_UX/Screenshot/01-beranda.png)

## Tentang Proyek

EventSphere menghubungkan peserta dengan penyelenggara event. Pengunjung dapat menelusuri
katalog event, peserta mendaftar dan memperoleh tiket digital, penyelenggara mengelola event
dan memverifikasi kehadiran, sedangkan administrator memoderasi event, kategori, pengguna,
dan melihat laporan global.

Aplikasi dibangun dengan Laravel 13 dan Tailwind CSS 4, menggunakan tema gelap
**Midnight Gold**, serta seluruh antarmuka berbahasa Indonesia.

| Katalog Event | Detail Event |
| --- | --- |
| ![Katalog event](RPL2_2026_ErrorWeb_EventSphere/03_Desain_UI_UX/Screenshot/02-katalog-event.png) | ![Detail event](RPL2_2026_ErrorWeb_EventSphere/03_Desain_UI_UX/Screenshot/03-detail-event.png) |

## Peran Pengguna

| Peran | Hak Akses |
| --- | --- |
| Pengunjung | Melihat beranda, mencari dan memfilter event, melihat detail event, registrasi dan login |
| Peserta | Mendaftar event, melihat tiket digital, membatalkan atau mengaktifkan pendaftaran, mengelola profil |
| Penyelenggara | Membuat, mengubah, dan menghapus event sendiri, melihat pendaftar, mencatat kehadiran, melihat pendapatan |
| Administrator | Mengelola kategori, memoderasi seluruh event, mengelola pengguna dan peran, melihat seluruh pendaftaran dan statistik |

## Fitur Utama

- **Katalog publik** dengan pencarian, filter kategori/kota, dan pengurutan (terdekat, terbaru, termurah, terpopuler).
- **Pendaftaran event** dengan pencegahan pendaftaran ganda, pengecekan kuota, dan pembatalan sebelum event dimulai.
- **Tiket digital** dengan kode unik `EVS-XXXXXXXX` dan visual QR.
- **Dasbor peserta** berisi statistik, event mendatang, riwayat, dan rekomendasi event.
- **Dasbor penyelenggara** berisi jumlah event, pendaftaran, pendapatan terkonfirmasi, dan aktivitas terbaru.
- **Manajemen pendaftar** dengan pencarian kode tiket/nama/email, filter status, dan verifikasi kehadiran.
- **Moderasi administrator** untuk event, kategori, pengguna, dan seluruh pendaftaran.
- **Keamanan berlapis** melalui middleware peran, `EventPolicy`, Form Request, CSRF, dan hashing kata sandi.

## Teknologi

| Kategori | Teknologi |
| --- | --- |
| Bahasa | PHP 8.3+ (diuji pada PHP 8.4) |
| Framework | Laravel 13 |
| Tampilan | Blade, Tailwind CSS 4, Montserrat & Inter |
| Basis data | SQLite (default) atau MySQL |
| Build aset | Vite 8 + script `scripts/build-assets.mjs` |
| Pengujian | PHPUnit 12 |
| Formatter | Laravel Pint |

## Instalasi

### Prasyarat

- PHP 8.3 atau lebih baru beserta ekstensi `pdo_sqlite` (atau `pdo_mysql`)
- Composer 2
- Node.js 20+ dan npm

### Langkah

```bash
git clone https://github.com/si-oss08/event-sphere.git
cd event-sphere

composer install
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate

# SQLite (default)
touch database/database.sqlite   # Windows: New-Item database/database.sqlite

php artisan migrate --seed
php artisan storage:link

npm install
npm run build
```

### Menjalankan Aplikasi

Cara termudah, menjalankan server, queue, dan pemantau aset sekaligus:

```bash
composer run dev
```

Atau secara terpisah:

```bash
php artisan serve
npm run dev
```

Pengguna **Laravel Herd** cukup meletakkan folder proyek di direktori Herd, lalu membuka
`http://eventsphere.test` tanpa menjalankan `php artisan serve`.

> Aset frontend dibangun ke `public/build`. Jika tampilan tidak berubah atau muncul
> *"Unable to locate file in Vite manifest"*, jalankan `npm run build`.

## Akun Demo

Data contoh dibuat oleh `php artisan migrate --seed`:

| Peran | Email | Kata sandi |
| --- | --- | --- |
| Administrator | `admin@eventsphere.test` | `password` |
| Penyelenggara | `organizer@eventsphere.test` | `password` |
| Peserta | `participant@eventsphere.test` | `password` |

## Pengujian

```bash
php artisan test --compact
```

Saat ini terdapat **58 test** dengan **180 assertion** yang mencakup autentikasi,
pembatasan akses peran, katalog publik, pendaftaran event, pembatalan pendaftaran,
kepemilikan tiket, serta pengelolaan event oleh penyelenggara.

## Struktur Proyek

```text
app/
├── Http/
│   ├── Controllers/          # Publik, Auth, Admin, Organizer, Participant
│   ├── Middleware/           # EnsureUserHasRole
│   └── Requests/             # Validasi form event
├── Models/                   # User, Category, Event, Registration
├── Policies/                 # EventPolicy
├── EventStatus.php
├── RegistrationStatus.php
└── UserRole.php
database/
├── factories/
├── migrations/
└── seeders/                  # Data demo siap pakai
RPL2_2026_ErrorWeb_EventSphere/
├── 01_Analisis_Kebutuhan/    # Latar belakang, kebutuhan, SRS
├── 02_Rancangan_Sistem/      # Rancangan, diagram DFD/ERD/UML
├── 03_Desain_UI_UX/          # Wireframe dan screenshot
├── 04_Pengembangan_Aplikasi/ # Tautan repositori GitHub
├── 05_Pengujian_Sistem/      # Laporan black box testing
├── 06_Aplikasi_Final/        # Tautan aplikasi hosting
└── 07_Laporan_Akhir/         # Panduan penggunaan aplikasi
resources/
├── css/app.css               # Design system Midnight Gold
└── views/                    # Blade per peran
routes/web.php
tests/Feature/
```

## Dokumentasi

| Tahapan | Dokumen |
| --- | --- |
| Analisis kebutuhan | [01_Analisis_Kebutuhan/analisis-kebutuhan.md](RPL2_2026_ErrorWeb_EventSphere/01_Analisis_Kebutuhan/analisis-kebutuhan.md) |
| Rancangan sistem | [02_Rancangan_Sistem/rancangan-sistem.md](RPL2_2026_ErrorWeb_EventSphere/02_Rancangan_Sistem/rancangan-sistem.md) · [PDF](RPL2_2026_ErrorWeb_EventSphere/02_Rancangan_Sistem/rancangan-sistem.pdf) |
| Pengembangan aplikasi | [github.com/si-oss08/event-sphere](https://github.com/si-oss08/event-sphere) |
| Diagram sistem | [diagram-mermaid.md](RPL2_2026_ErrorWeb_EventSphere/02_Rancangan_Sistem/diagram-mermaid.md), [Diagram](RPL2_2026_ErrorWeb_EventSphere/02_Rancangan_Sistem/Diagram) |
| Desain UI/UX | [DESIGN.md](DESIGN.md), [Wireframe](RPL2_2026_ErrorWeb_EventSphere/03_Desain_UI_UX/Wireframe), [Screenshot](RPL2_2026_ErrorWeb_EventSphere/03_Desain_UI_UX/Screenshot) |
| Pengujian sistem | [05_Pengujian_Sistem/laporan-pengujian.md](RPL2_2026_ErrorWeb_EventSphere/05_Pengujian_Sistem/laporan-pengujian.md) · [PDF](RPL2_2026_ErrorWeb_EventSphere/05_Pengujian_Sistem/laporan-pengujian.pdf) |
| Aplikasi final | [06_Aplikasi_Final/README.md](RPL2_2026_ErrorWeb_EventSphere/06_Aplikasi_Final/README.md) |
| Panduan penggunaan | [07_Laporan_Akhir/panduan-penggunaan-aplikasi.md](RPL2_2026_ErrorWeb_EventSphere/07_Laporan_Akhir/panduan-penggunaan-aplikasi.md) · [PDF](RPL2_2026_ErrorWeb_EventSphere/07_Laporan_Akhir/panduan-penggunaan-aplikasi.pdf) |

## Tim

**Kelompok ErrorWeb — Kelas 5.2**

| Nama | NIM |
| --- | --- |
| Ozra Ferdian | 20105111054 |
| Muhammed Ferdy | 20105111058 |

Dosen Pengampu: **Zikrul Khalid**

## Rencana Pengembangan

- Integrasi payment gateway dan status pembayaran tiket.
- QR tiket yang dapat dipindai dan halaman pemindaian tiket untuk panitia.
- Notifikasi email transaksional, verifikasi email, dan reset kata sandi.
- Ekspor laporan pendaftaran dan pendapatan (CSV/PDF).
