# Aplikasi Final — EventSphere

**Sistem Informasi Penyelenggaraan Event Berbasis Web**

| Atribut | Keterangan |
| --- | --- |
| Status | Aktif — dapat diakses publik |
| URL lokal (Herd) | <http://eventsphere.test> |
| URL hosting | <https://eventkita.infinityfreeapp.com/> |
| Repositori | <https://github.com/si-oss08/event-sphere> |
| Branch | `main` |
| Versi aplikasi | Laravel 13.40.0, PHP 8.4.28 |
| Versi dokumen | 1.1 |
| Tanggal | 18 November 2026 |

## Akun Demo

Data dibuat melalui `php artisan migrate --seed`.

| Peran | Email | Kata sandi |
| --- | --- | --- |
| Administrator | `admin@eventsphere.test` | `password` |
| Penyelenggara | `organizer@eventsphere.test` | `password` |
| Peserta | `participant@eventsphere.test` | `password` |

## Verifikasi Hosting

Diperiksa pada 18 November 2026.

| Pemeriksaan | Hasil |
| --- | :---: |
| Halaman beranda | OK |
| Katalog event | OK |
| Halaman login | OK |
| Login peserta | OK |
| Login penyelenggara | OK |
| Login administrator | OK |
| Aset CSS/JS dan poster event | OK |
| Basis data dan data demo | OK |

## Checklist Hosting

| Langkah | Perintah / Nilai | Status |
| --- | --- | :---: |
| Dependensi PHP | `composer install --no-dev --optimize-autoloader` | Siap |
| Kunci aplikasi | `php artisan key:generate --force` | Siap |
| Variabel lingkungan | `APP_ENV=production`, `APP_URL`, `APP_DEBUG=false` | Siap |
| Migrasi | `php artisan migrate --force` | Siap |
| Data demo | `php artisan db:seed --force` | Sudah di-seed |
| Build aset | `npm ci && npm run build` | Siap |
| Tautan storage | `php artisan storage:link` | Siap |
| Cache produksi | `php artisan optimize` | Siap |

> Catatan: pada hosting dengan filesystem sementara, poster dan avatar perlu dipindahkan
> ke object storage. Detail rencana deployment ada pada
> `../02_Rancangan_Sistem/rancangan-sistem.md` bagian 8.

## Tautan Terkait

- Aplikasi publik: <https://eventkita.infinityfreeapp.com/>
- Repositori: <https://github.com/si-oss08/event-sphere>
- Laporan pengujian: `../05_Pengujian_Sistem/laporan-pengujian.md`
- Panduan penggunaan: `../07_Laporan_Akhir/panduan-penggunaan-aplikasi.md`
