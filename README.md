<div align="center">

# EventSphere

**Sistem Informasi Penyelenggaraan Event Berbasis Web**

Katalog event, pendaftaran online, tiket digital, dan dasbor pengelolaan event dalam satu platform.

[Aplikasi Publik](https://eventkita.infinityfreeapp.com/) · [Fitur](#fitur-utama) · [Teknologi](#teknologi) · [Instalasi](#instalasi) · [Akun Demo](#akun-demo) · [Pengujian](#pengujian)

</div>

## Tentang Proyek

EventSphere menghubungkan peserta dengan penyelenggara event. Pengunjung dapat menelusuri
katalog event, peserta mendaftar dan memperoleh tiket digital, penyelenggara mengelola event
dan memverifikasi kehadiran, sedangkan administrator memoderasi event, kategori, pengguna,
dan melihat laporan global.

Aplikasi dibangun dengan Laravel 13 dan Tailwind CSS 4, menggunakan tema gelap
**Midnight Gold** (lihat [DESIGN.md](DESIGN.md)), serta seluruh antarmuka berbahasa Indonesia.

## Peran Pengguna

| Peran | Hak Akses |
| --- | --- |
| Pengunjung | Melihat beranda, mencari dan memfilter event, melihat detail event, registrasi dan login |
| Peserta | Mendaftar event, melihat tiket digital, membatalkan atau mengaktifkan kembali pendaftaran, mengelola profil |
| Penyelenggara | Membuat, mengubah, dan menghapus event sendiri, melihat pendaftar, mencatat kehadiran, melihat pendapatan |
| Administrator | Mengelola kategori, memoderasi seluruh event, mengelola pengguna dan peran, melihat seluruh pendaftaran dan statistik |

## Fitur Utama

- **Katalog publik** dengan pencarian, filter kategori/kota, dan pengurutan (terdekat, terbaru, termurah, terpopuler).
- **Pendaftaran event** dengan pencegahan pendaftaran ganda, pengecekan kuota, pembatalan, dan pengaktifan kembali pendaftaran yang dibatalkan.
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
| Basis data | MySQL 8 (default) atau SQLite |
| Build aset | Tailwind CSS 4 + esbuild melalui `scripts/build-assets.mjs` (Vite 8 tersedia sebagai alternatif) |
| Pengujian | PHPUnit 12 (SQLite in-memory) |
| Formatter | Laravel Pint |

## Instalasi

### Prasyarat

- PHP 8.3 atau lebih baru beserta ekstensi `pdo_mysql` (aplikasi) dan `pdo_sqlite` (pengujian)
- Composer 2
- Node.js 20+ dan npm
- MySQL 8, atau SQLite bila ingin basis data berbasis file

### Langkah

```bash
git clone https://github.com/si-oss08/event-sphere.git
cd event-sphere

composer install
cp .env.example .env        # Windows: copy .env.example .env
php artisan key:generate
```

Sesuaikan koneksi basis data pada `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=eventsphere
DB_USERNAME=root
DB_PASSWORD=
```

Buat basis data tersebut, misalnya melalui MySQL CLI:

```bash
mysql -u root -p -e "CREATE DATABASE eventsphere CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

Lalu siapkan basis data, penyimpanan, dan aset frontend:

```bash
php artisan migrate --seed
php artisan storage:link

npm install
npm run build
```

> Ingin memakai SQLite? Set `DB_CONNECTION=sqlite` pada `.env`, buat file
> `database/database.sqlite`, lalu jalankan kembali `php artisan migrate --seed`.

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

Terdapat **59 test fitur** yang mencakup autentikasi, pembatasan akses peran, katalog publik,
pendaftaran dan pembatalan pendaftaran, kepemilikan tiket, pengelolaan profil, pengelolaan
event oleh penyelenggara, serta moderasi administrator.

## Struktur Proyek

```text
app/
├── Http/
│   ├── Controllers/          # Publik, Auth, Admin, Organizer, Participant
│   ├── Middleware/           # EnsureUserHasRole
│   └── Requests/             # Validasi form event
├── Models/                   # User, Category, Event, Registration
├── Policies/                 # EventPolicy
├── EventStatus.php           # Enum status event
├── RegistrationStatus.php    # Enum status pendaftaran
└── UserRole.php              # Enum peran pengguna
database/
├── factories/
├── migrations/
└── seeders/                  # Data demo siap pakai
resources/
├── css/app.css               # Design system Midnight Gold
├── js/
└── views/                    # Blade per peran
routes/web.php
scripts/
└── build-assets.mjs          # Build CSS/JS ke public/build
tests/
├── Feature/
└── Unit/
DESIGN.md                     # Panduan gaya Midnight Gold
```

## Dokumentasi

| Dokumen | Isi |
| --- | --- |
| [DESIGN.md](DESIGN.md) | Panduan gaya Midnight Gold: palet warna, tipografi, dan komponen antarmuka |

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
