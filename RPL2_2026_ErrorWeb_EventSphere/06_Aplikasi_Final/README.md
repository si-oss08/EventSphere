# Aplikasi Final — EventSphere

**Sistem Informasi Penyelenggaraan Event Berbasis Web**

| Atribut | Keterangan |
| --- | --- |
| Status | Siap demo; URL publik menunggu proses hosting kelompok |
| URL lokal (Herd) | <http://eventsphere.test> |
| URL hosting | _diisi setelah hosting selesai_ |
| Repositori | <https://github.com/si-oss08/event-sphere> |
| Branch | `main` |
| Versi aplikasi | Laravel 13.40.0, PHP 8.4.27 |
| Versi dokumen | 1.0 |
| Tanggal | 17 November 2026 |

## Akun Demo

Data dibuat melalui `php artisan migrate --seed`.

| Peran | Email | Kata sandi |
| --- | --- | --- |
| Administrator | `admin@eventsphere.test` | `password` |
| Penyelenggara | `organizer@eventsphere.test` | `password` |
| Peserta | `participant@eventsphere.test` | `password` |

## Checklist Hosting

| Langkah | Perintah / Nilai | Status |
| --- | --- | :---: |
| Dependensi PHP | `composer install --no-dev --optimize-autoloader` | Siap |
| Kunci aplikasi | `php artisan key:generate --force` | Siap |
| Variabel lingkungan | `APP_ENV=production`, `APP_URL`, `APP_DEBUG=false` | Siap |
| Migrasi | `php artisan migrate --force` | Siap |
| Data demo | `php artisan db:seed --force` | Opsional |
| Build aset | `npm ci && npm run build` | Siap |
| Tautan storage | `php artisan storage:link` | Siap |
| Cache produksi | `php artisan optimize` | Siap |

> Catatan: pada hosting dengan filesystem sementara, poster dan avatar perlu dipindahkan
> ke object storage. Detail rencana deployment ada pada
> `../02_Rancangan_Sistem/rancangan-sistem.md` bagian 8.

## Tautan Terkait

- Repositori: <https://github.com/si-oss08/event-sphere>
- Laporan pengujian: `../05_Pengujian_Sistem/laporan-pengujian.md`
- Panduan penggunaan: `../07_Laporan_Akhir/panduan-penggunaan-aplikasi.md`
