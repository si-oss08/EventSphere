# Panduan Penggunaan Aplikasi

## EventSphere — Sistem Informasi Penyelenggaraan Event Berbasis Web

| Atribut | Keterangan |
| --- | --- |
| Aplikasi | EventSphere |
| Kelompok | ErrorWeb — Kelas 5.2 |
| Penyusun | Ozra Ferdian (20105111054), Muhammed Ferdy (20105111058) |
| Dosen Pengampu | Zikrul Khalid |
| Versi panduan | 1.1 |
| Tanggal | 18 November 2026 |
| Repositori | <https://github.com/si-oss08/event-sphere> |
| URL lokal | <http://eventsphere.test> |
| URL hosting | <https://eventkita.infinityfreeapp.com/> |

---

## Daftar Isi

| Bagian | Cakupan |
| --- | --- |
| 1 | Tentang aplikasi dan peran pengguna |
| 2 | Memulai: akses, akun demo, login, logout, registrasi |
| 3 | Panduan pengunjung publik |
| 4 | Panduan peserta |
| 5 | Panduan penyelenggara |
| 6 | Panduan administrator |
| 7 | Pengelolaan profil |
| 8 | Arti status dan istilah |
| 9 | Penanganan masalah umum |
| 10 | Batasan aplikasi dan rekomendasi |
| Lampiran | Daftar tangkapan layar, wireframe, dan tautan |

---

# 1. Tentang Aplikasi

EventSphere adalah aplikasi web untuk mengelola penyelenggaraan event, mulai dari publikasi
katalog, pendaftaran peserta, penerbitan tiket digital, pengelolaan event oleh penyelenggara,
hingga moderasi oleh administrator. Seluruh antarmuka menggunakan Bahasa Indonesia dan tema
gelap *Midnight Gold*.

## 1.1 Fitur Utama

| Fitur | Keterangan |
| --- | --- |
| Katalog event | Pencarian, filter kategori/kota, pengurutan, dan halaman detail event |
| Pendaftaran online | Pendaftaran peserta dengan pengecekan kuota dan pencegahan data ganda |
| Tiket digital | Kode tiket unik berformat `EVS-XXXXXXXX` beserta visual QR |
| Dasbor peserta | Statistik pendaftaran, tiket mendatang, riwayat, dan rekomendasi |
| Dasbor penyelenggara | Statistik event, pendaftar, pendapatan, dan aktivitas terbaru |
| Manajemen peserta | Pencarian pendaftar, filter status, dan verifikasi kehadiran |
| Panel administrator | Moderasi event, kategori, pengguna, dan seluruh pendaftaran |
| Profil | Perubahan data diri, unggah avatar, dan data organisasi |

## 1.2 Peran Pengguna

| Peran | Akses utama |
| --- | --- |
| Pengunjung | Beranda, katalog, pencarian/filter, detail event, registrasi, login |
| Peserta | Mendaftar event, tiket digital, pembatalan, aktivasi ulang, profil |
| Penyelenggara | Membuat dan mengelola event, melihat pendaftar, verifikasi kehadiran, pendapatan |
| Administrator | Mengelola kategori, memoderasi event, mengelola pengguna dan peran, melihat semua pendaftaran |

## 1.3 Kebutuhan untuk Menggunakan Aplikasi

| Komponen | Kebutuhan |
| --- | --- |
| Perangkat | Komputer, laptop, tablet, atau ponsel |
| Browser | Chrome, Edge, Firefox, atau Safari versi terbaru |
| Koneksi | Diperlukan untuk membuka aplikasi yang di-hosting |
| Akun | Akun peserta atau penyelenggara; akun admin disediakan pengelola |

---

# 2. Memulai

## 2.1 Membuka Aplikasi

| Lingkungan | Alamat |
| --- | --- |
| Hosting (publik) | <https://eventkita.infinityfreeapp.com/> |
| Lokal (Laravel Herd) | <http://eventsphere.test> |

Buka alamat hosting di browser. Halaman beranda akan menampilkan event unggulan, kategori,
event mendatang, dan ringkasan statistik platform. Data demo sudah tersedia di server hosting.

## 2.2 Akun Demo

Data demo dibuat melalui `php artisan migrate --seed`.

| Peran | Email | Kata sandi |
| --- | --- | --- |
| Administrator | `admin@eventsphere.test` | `password` |
| Penyelenggara | `organizer@eventsphere.test` | `password` |
| Peserta | `participant@eventsphere.test` | `password` |

## 2.3 Login

1. Klik tombol **Masuk** pada navigasi kanan atas, atau buka `/login`.
2. Isi **Alamat email** dan **Kata sandi**.
3. Centang **Ingat saya di perangkat ini** bila ingin sesi tetap aktif.
4. Klik **Masuk ke Dashboard**.
5. Sistem mengarahkan pengguna ke dasbor sesuai peran:
   - Administrator → Ringkasan Sistem
   - Penyelenggara → Ringkasan Penyelenggara
   - Peserta → Ringkasan Peserta

![Halaman login EventSphere](../03_Desain_UI_UX/Screenshot/04-login.png)

## 2.4 Logout

1. Pada tampilan desktop, lihat sidebar kiri bagian bawah.
2. Klik ikon keluar di samping nama pengguna.
3. Sesi berakhir dan pengguna kembali ke halaman publik.

> Pada layar kecil, buka menu dasbor melalui ikon hamburger. Jika ikon keluar tidak tampil,
> buka aplikasi pada lebar desktop atau gunakan tombol kembali ke beranda sebelum keluar.

## 2.5 Registrasi Akun Baru

1. Klik **Daftar Sekarang** pada navigasi atau tautan **Daftar gratis** di halaman event.
2. Pilih jenis akun: **Peserta** atau **Penyelenggara**.
3. Isi **Nama lengkap**, **Alamat email**, **Kata sandi**, dan **Ulangi kata sandi**.
4. Jika memilih Penyelenggara, isi **Nama organisasi / komunitas**.
5. Klik **Buat Akun**. Pengguna langsung masuk dan diarahkan ke dasbor sesuai peran.

![Halaman registrasi akun](../03_Desain_UI_UX/Screenshot/05-register.png)

---

# 3. Panduan Pengunjung Publik

Pengunjung dapat menelusuri event tanpa memiliki akun. Pendaftaran event tetap memerlukan
akun peserta.

## 3.1 Beranda

Halaman beranda menampilkan:

1. **Event unggulan** pilihan editor.
2. **Kategori** populer beserta jumlah event.
3. **Event mendatang** yang masih membuka pendaftaran.
4. Ringkasan statistik platform: event aktif, penyelenggara, peserta, dan pendaftaran.

Gunakan kolom pencarian di bagian atas untuk mencari event berdasarkan nama, kota, atau lokasi.

![Tampilan beranda EventSphere](../03_Desain_UI_UX/Screenshot/01-beranda.png)

## 3.2 Menjelajahi Katalog Event

1. Klik menu **Jelajahi Event**.
2. Isi **Kata kunci** (nama event atau lokasi) bila diperlukan.
3. Pilih **Kategori** dan **Kota** untuk mempersempit hasil.
4. Pilih **Urutkan**: Terdekat, Terbaru, Termurah, atau Terpopuler.
5. Klik **Filter**.
6. Untuk menghapus semua filter, klik **Reset** pada baris filter aktif.

Jika tidak ada hasil, halaman menampilkan pesan **Event tidak ditemukan** dan tombol
**Lihat semua event**.

![Halaman katalog event](../03_Desain_UI_UX/Screenshot/02-katalog-event.png)

## 3.3 Melihat Detail Event

Halaman detail menampilkan poster, kategori, status, jadwal, kota, deskripsi, lokasi,
kapasitas, harga tiket, penyelenggara, dan event serupa.

| Informasi | Keterangan |
| --- | --- |
| Harga tiket | Menampilkan harga atau label **Gratis** |
| Kuota terisi | Persentase kursi terisi dan sisa kursi |
| Status pendaftaran | Tombol berubah sesuai kondisi pengguna |
| Penyelenggara | Nama organisasi dan tanda terverifikasi |

Tombol pada panel harga:

| Kondisi | Tombol yang tampil |
| --- | --- |
| Belum login | **Masuk untuk Mendaftar** |
| Peserta, belum terdaftar | **Daftar Sekarang** |
| Peserta, sudah terdaftar | **Lihat Tiket Saya** |
| Peserta, pendaftaran dibatalkan | **Aktifkan Kembali Pendaftaran** |
| Event selesai/dibatalkan | Keterangan pendaftaran ditutup |
| Kuota penuh | Keterangan **Kuota penuh** |
| Login sebagai penyelenggara/admin | Keterangan hanya peserta yang dapat mendaftar |

![Halaman detail event](../03_Desain_UI_UX/Screenshot/03-detail-event.png)

---

# 4. Panduan Peserta

## 4.1 Dasbor Peserta

Setelah login, peserta melihat **Ringkasan Peserta** berisi:

| Kartu | Arti |
| --- | --- |
| Total pendaftaran | Seluruh pendaftaran sepanjang waktu |
| Event mendatang | Tiket aktif untuk event yang belum berlangsung |
| Sudah hadir | Pendaftaran yang telah check-in |
| Dibatalkan | Pendaftaran yang tidak aktif |

Di bawah kartu terdapat **Tiket mendatang** dan **Rekomendasi** event. Klik salah satu tiket
untuk membuka detailnya, atau **Semua tiket** untuk melihat seluruh riwayat.

Menu sidebar peserta: **Ringkasan**, **Tiket Saya**, dan **Jelajahi Event**.

## 4.2 Mendaftar Event

1. Buka event yang diinginkan dari katalog atau beranda.
2. Pastikan event berstatus **Terbit**, belum berakhir, dan masih memiliki kuota.
3. Klik **Daftar Sekarang**.
4. Sistem memeriksa peran, status event, jadwal, kuota, dan kemungkinan pendaftaran ganda.
5. Setelah berhasil, sistem membuat tiket dengan kode `EVS-XXXXXXXX` dan status
   **Terkonfirmasi**.
6. Klik **Lihat Tiket Saya** atau buka menu **Tiket Saya**.

Ketentuan pendaftaran:

- Hanya akun **Peserta** yang dapat mendaftar.
- Event harus berstatus **Terbit** atau **Selesai** dan belum melewati waktu berakhir.
- Kuota dihitung dari pendaftaran berstatus Menunggu Konfirmasi, Terkonfirmasi, dan Hadir.
- Satu peserta hanya memiliki satu pendaftaran per event.
- Pendaftaran yang dibatalkan dapat diaktifkan kembali melalui halaman event.

## 4.3 Melihat dan Mencetak Tiket

1. Klik menu **Tiket Saya**.
2. Pilih tiket yang ingin dibuka.
3. Halaman detail tiket menampilkan nama peserta, kode tiket, tanggal, waktu, lokasi,
   status, dan visual QR.
4. Klik **Cetak Tiket** untuk mencetak atau menyimpan halaman sebagai PDF.
5. Tunjukkan kode tiket atau QR kepada panitia saat check-in.

> Kode tiket bersifat unik dan hanya dapat dilihat oleh pemiliknya.

## 4.4 Membatalkan Pendaftaran

1. Buka detail tiket.
2. Klik **Batalkan Pendaftaran** pada panel kanan.
3. Konfirmasi dialog yang muncul.
4. Status berubah menjadi **Dibatalkan** dan kursi kembali tersedia.

Pembatalan hanya dapat dilakukan sebelum waktu mulai event. Setelah event dimulai, tombol
pembatalan tidak ditampilkan.

## 4.5 Mengaktifkan Kembali Pendaftaran

1. Buka kembali halaman event yang sebelumnya dibatalkan.
2. Klik **Aktifkan Kembali Pendaftaran**.
3. Status pendaftaran kembali menjadi **Terkonfirmasi** dengan kode tiket yang sama.

## 4.6 Melihat Riwayat dan Rekomendasi

- **Tiket Saya** menampilkan seluruh pendaftaran, termasuk yang sudah dibatalkan atau selesai.
- **Rekomendasi** pada dasbor menampilkan event yang relevan dan masih tersedia.
- Gunakan **Jelajahi Event** untuk mencari event baru berdasarkan kata kunci, kategori, dan kota.

---

# 5. Panduan Penyelenggara

## 5.1 Dasbor Penyelenggara

Setelah login, penyelenggara melihat **Ringkasan Penyelenggara** berisi:

| Kartu | Arti |
| --- | --- |
| Total event | Seluruh event milik penyelenggara |
| Event terbit | Event yang tampil di katalog publik |
| Total pendaftar | Pendaftaran dari seluruh event miliknya |
| Estimasi pendapatan | Harga tiket dikali pendaftaran terkonfirmasi/hadir |

Di bawahnya terdapat **Event terdekat** dan **Pendaftaran terbaru**. Tombol **Buat Event Baru**
tersedia pada banner dan menu sidebar.

Menu sidebar penyelenggara: **Ringkasan**, **Event Saya**, **Buat Event**, dan **Jelajahi Event**.

## 5.2 Membuat Event

1. Klik **Buat Event** pada sidebar atau **Buat Event Baru** pada dasbor.
2. Lengkapi tiga kelompok form berikut.

**Informasi dasar**

| Field | Keterangan |
| --- | --- |
| Judul event | Wajib, maksimal 120 karakter |
| Kategori | Opsional; dapat dikosongkan |
| Status publikasi | Draf, Terbit, atau Dibatalkan |
| Deskripsi | Wajib, minimal 20 karakter, maksimal 5.000 karakter |
| Event unggulan | Centang agar diprioritaskan di beranda |

**Waktu & lokasi**

| Field | Keterangan |
| --- | --- |
| Waktu mulai | Wajib, harus setelah waktu sekarang |
| Waktu selesai | Wajib, harus setelah waktu mulai |
| Nama lokasi | Wajib, maksimal 160 karakter |
| Kota | Wajib, maksimal 80 karakter |
| Alamat lengkap | Opsional, maksimal 255 karakter |

**Tiket & media**

| Field | Keterangan |
| --- | --- |
| Kuota peserta | Wajib, 1 sampai 100.000 |
| Harga tiket | Wajib, isi 0 untuk event gratis |
| Poster event | Opsional; JPG, PNG, atau WebP, maksimal 4 MB, rasio ideal 16:9 |

3. Klik **Simpan Event**.
4. Jika status **Terbit**, event langsung muncul di katalog publik dan dapat didaftari.

## 5.3 Mengelola Event

1. Buka menu **Event Saya**.
2. Gunakan kolom pencarian atau filter status untuk menemukan event.
3. Setiap kartu event menampilkan status, kategori, jadwal, kuota terisi, harga, dan persentase
   keterisian.
4. Pilih aksi yang tersedia:

| Aksi | Fungsi |
| --- | --- |
| **Peserta** | Membuka daftar pendaftar event |
| **Edit** | Mengubah detail event dan poster |
| **Lihat** | Membuka halaman publik event |
| **Hapus** | Menghapus event beserta seluruh pendaftarannya |

> Penghapusan bersifat permanen dan menghapus semua pendaftaran terkait. Sistem meminta
> konfirmasi sebelum menghapus.

## 5.4 Mengelola Peserta dan Kehadiran

1. Buka menu **Event Saya**, lalu klik **Peserta** pada event yang diinginkan.
2. Halaman **Kelola Peserta** menampilkan total pendaftar, terkonfirmasi, sudah check-in,
   dan menunggu konfirmasi.
3. Cari peserta berdasarkan nama, email, atau kode tiket.
4. Filter berdasarkan status bila diperlukan, lalu klik **Terapkan**.
5. Pada kolom **Aksi**, pilih status baru dari dropdown:

| Status | Arti |
| --- | --- |
| Menunggu Konfirmasi | Pendaftaran belum dikonfirmasi |
| Terkonfirmasi | Peserta siap hadir |
| Dibatalkan | Pendaftaran tidak aktif |
| Hadir | Peserta telah check-in; waktu check-in dicatat otomatis |

6. Klik **Simpan** untuk menerapkan perubahan.

> Status **Hadir** mengisi `checked_in_at`. Gunakan status ini saat peserta tiba di lokasi.

## 5.5 Edit dan Hapus Event

- **Edit event:** buka **Event Saya** → **Edit**, ubah data, lalu klik **Simpan Perubahan**.
  Perubahan langsung terlihat pada halaman publik.
- **Hapus event:** klik **Hapus** pada daftar event, lalu konfirmasi. Event dan seluruh
  pendaftarannya dihapus permanen.

## 5.6 Memahami Pendapatan

Estimasi pendapatan dihitung dari harga tiket dikali jumlah pendaftaran berstatus
**Terkonfirmasi** dan **Hadir**. Aplikasi belum terintegrasi dengan payment gateway, sehingga
angka ini bersifat informatif dan bukan bukti transaksi pembayaran.

---

# 6. Panduan Administrator

## 6.1 Dasbor Administrator

Halaman **Ringkasan Sistem** menampilkan:

| Kartu | Arti |
| --- | --- |
| Total pengguna | Jumlah pengguna beserta rincian penyelenggara dan peserta |
| Total event | Jumlah event dan event terbit |
| Total pendaftaran | Seluruh pendaftaran di platform |
| Estimasi pendapatan | Pendapatan dari tiket terkonfirmasi |

Tersedia daftar **Event terbaru**, **Pendaftaran terbaru**, dan **Kategori teratas**.
Menu sidebar admin: **Ringkasan**, **Kelola Event**, **Kategori**, **Pengguna**, dan
**Pendaftaran**.

## 6.2 Mengelola Kategori

1. Buka menu **Kategori**.
2. Klik **Tambah Kategori**.
3. Isi **Nama kategori** (wajib), **Deskripsi** (opsional), dan **Warna kategori**.
4. Klik **Simpan**.
5. Untuk mengubah, klik **Edit** pada baris kategori. Untuk menghapus, klik **Hapus** dan
   konfirmasi.

> Kategori yang dihapus membuat event terkait menjadi **Tanpa kategori**, tetapi event tetap ada.

## 6.3 Memoderasi Event

1. Buka menu **Kelola Event**.
2. Cari event berdasarkan judul atau penyelenggara, dan filter berdasarkan status.
3. Klik **Detail** untuk melihat informasi lengkap dan daftar pendaftar terbaru.
4. Pada panel **Ubah status event**, pilih status baru:
   - **Draf**
   - **Terbit**
   - **Dibatalkan**
   - **Selesai**
5. Klik **Simpan Status**. Status menentukan visibilitas event di halaman publik.
6. Gunakan **Lihat Halaman Publik** untuk memeriksa tampilan event.
7. Gunakan **Hapus Event** pada zona berbahaya bila event harus dihapus permanen.

## 6.4 Mengelola Pengguna dan Peran

1. Buka menu **Pengguna**.
2. Cari pengguna berdasarkan nama atau email, lalu filter berdasarkan peran.
3. Untuk mengubah peran, pilih peran baru pada dropdown dan klik **Ubah**.
4. Untuk menghapus pengguna, klik **Hapus** dan konfirmasi.

> Administrator tidak dapat mengubah peran atau menghapus akunnya sendiri. Tombol hapus
> diganti tanda **—** pada baris akun yang sedang digunakan.

## 6.5 Melihat Seluruh Pendaftaran

1. Buka menu **Pendaftaran**.
2. Cari berdasarkan nama peserta, judul event, atau kode tiket.
3. Filter berdasarkan status pendaftaran.
4. Klik **Terapkan**.

Halaman ini bersifat pemantauan; perubahan status kehadiran dilakukan oleh penyelenggara
melalui menu **Kelola Peserta**.

## 6.6 Menetapkan Event Selesai

Setelah event berlangsung, administrator dapat membuka detail event dan mengubah status
menjadi **Selesai**. Status ini menjaga riwayat event tetap tampil sebagai event yang telah
berlangsung.

---

# 7. Pengelolaan Profil

Semua pengguna yang sudah login dapat membuka **Profil Saya** melalui kartu pengguna di kanan
atas atau menu profil pada tampilan mobile.

| Field | Keterangan |
| --- | --- |
| Nama lengkap | Wajib, maksimal 120 karakter |
| Alamat email | Wajib, unik untuk setiap pengguna |
| Nomor telepon | Opsional, maksimal 30 karakter |
| Foto profil | Opsional; berkas gambar maksimal 2 MB |
| Nama organisasi | Hanya untuk penyelenggara, maksimal 120 karakter |
| Bio singkat | Opsional, maksimal 1.000 karakter |

1. Ubah data yang diperlukan.
2. Klik **Simpan Perubahan**.
3. Klik **Batal** untuk kembali tanpa menyimpan.

> Jika email diubah menjadi email yang sudah digunakan akun lain, sistem menampilkan pesan
> validasi dan data tidak disimpan.

---

# 8. Arti Status dan Istilah

## 8.1 Status Event

| Status | Arti | Tampil di publik |
| --- | --- | --- |
| Draf | Event masih disiapkan | Tidak |
| Terbit | Event dipublikasikan | Ya |
| Dibatalkan | Event dibatalkan | Tidak |
| Selesai | Event telah berlangsung | Ya, sebagai riwayat |

## 8.2 Status Pendaftaran

| Status | Arti | Menempati kursi |
| --- | --- | --- |
| Menunggu Konfirmasi | Pendaftaran belum dikonfirmasi | Ya |
| Terkonfirmasi | Pendaftaran aktif | Ya |
| Dibatalkan | Pendaftaran tidak aktif | Tidak |
| Hadir | Peserta telah check-in | Ya |

## 8.3 Istilah Lain

| Istilah | Arti |
| --- | --- |
| Kode tiket | Kode unik `EVS-XXXXXXXX` untuk setiap pendaftaran |
| Kuota terisi | Jumlah kursi yang ditempati pendaftaran aktif |
| Kursi tersisa | Kapasitas dikurangi kuota terisi |
| Event unggulan | Event yang diprioritaskan pada beranda |
| Check-in | Proses mencatat kehadiran peserta saat event |

---

# 9. Penanganan Masalah Umum

| Masalah | Penyebab | Solusi |
| --- | --- | --- |
| Tidak bisa mendaftar event | Akun bukan peserta | Login dengan akun peserta |
| Tombol daftar tidak muncul | Event selesai, dibatalkan, atau kuota penuh | Pilih event lain yang masih tersedia |
| Muncul pesan sudah terdaftar | Pendaftaran aktif sudah ada | Buka **Tiket Saya** atau halaman event |
| Tidak bisa membatalkan | Event sudah dimulai | Pembatalan hanya sebelum waktu mulai |
| Tiket tidak ditemukan | Tiket milik akun lain atau URL salah | Pastikan login dengan akun pemilik tiket |
| Halaman 403 | Peran tidak sesuai dengan rute | Login dengan peran yang benar |
| Halaman 404 | URL salah atau event tidak publik | Periksa kembali tautan atau buka katalog |
| Halaman 419 | Sesi kedaluwarsa | Muat ulang halaman, lalu login kembali |
| Unggah poster/avatar gagal | Format atau ukuran tidak sesuai | Gunakan JPG/PNG/WebP dan ukuran di bawah batas |
| Lupa kata sandi | Fitur reset belum tersedia | Hubungi administrator untuk bantuan |
| Lupa email akun | Tidak ada fitur pemulihan | Hubungi administrator |
| Pembayaran tiket | Payment gateway belum tersedia | Harga tiket bersifat informatif |

---

# 10. Batasan Aplikasi dan Rekomendasi

## 10.1 Batasan

1. Belum ada integrasi payment gateway; harga tiket hanya informatif.
2. QR tiket masih berupa visual dan belum dapat dipindai perangkat standar.
3. Verifikasi email dan notifikasi email transaksional belum tersedia.
4. Reset kata sandi dan pembatasan laju login belum tersedia.
5. Ekspor laporan CSV/PDF belum tersedia.
6. Aplikasi berupa web *server-side rendered*; belum ada aplikasi mobile khusus.

## 10.2 Rekomendasi Pengembangan

1. Integrasikan payment gateway dan status pembayaran tiket.
2. Gunakan pustaka QR standar dan sediakan halaman pemindaian tiket untuk panitia.
3. Aktifkan verifikasi email, notifikasi transaksional, dan reset kata sandi.
4. Tambahkan pembatasan laju login untuk keamanan akun.
5. Tambahkan ekspor laporan untuk kebutuhan operasional.
6. Pindahkan poster dan avatar ke object storage saat hosting produksi.

---

# LAMPIRAN

## Lampiran A — Daftar Tangkapan Layar

| No | Berkas | Halaman |
| ---: | --- | --- |
| 1 | `../03_Desain_UI_UX/Screenshot/01-beranda.png` | Beranda |
| 2 | `../03_Desain_UI_UX/Screenshot/02-katalog-event.png` | Katalog event |
| 3 | `../03_Desain_UI_UX/Screenshot/03-detail-event.png` | Detail event |
| 4 | `../03_Desain_UI_UX/Screenshot/04-login.png` | Login |
| 5 | `../03_Desain_UI_UX/Screenshot/05-register.png` | Registrasi |

## Lampiran B — Daftar Wireframe

Wireframe 24 halaman tersedia pada `../03_Desain_UI_UX/Wireframe/`:

1. Beranda, katalog event, detail event.
2. Login dan registrasi.
3. Dasbor peserta, tiket saya, detail tiket.
4. Dasbor penyelenggara, event saya, buat event, edit event, kelola peserta.
5. Dasbor admin, kelola event, detail event admin, kategori, tambah/edit kategori.
6. Pengguna, pendaftaran, profil.
7. Halaman error 403 dan 404.

## Lampiran C — Peta Menu per Peran

| Peran | Menu Sidebar |
| --- | --- |
| Peserta | Ringkasan, Tiket Saya, Jelajahi Event |
| Penyelenggara | Ringkasan, Event Saya, Buat Event, Jelajahi Event |
| Administrator | Ringkasan, Kelola Event, Kategori, Pengguna, Pendaftaran |
| Semua pengguna | Profil Saya melalui kartu pengguna di kanan atas |

## Lampiran D — Tautan

- Repositori: <https://github.com/si-oss08/event-sphere>
- Aplikasi lokal: <http://eventsphere.test>
- Aplikasi publik: <https://eventkita.infinityfreeapp.com/>
- Laporan pengujian: `../05_Pengujian_Sistem/laporan-pengujian.md`
- Dokumen rancangan: `../02_Rancangan_Sistem/rancangan-sistem.md`

## Lampiran E — Bantuan

Jika mengalami kendala yang tidak tercantum pada bagian 9, hubungi administrator atau
penyelenggara event terkait. Sertakan informasi berikut agar penanganan lebih cepat:

1. Alamat email akun.
2. Halaman yang sedang dibuka.
3. Langkah yang dilakukan sebelum masalah muncul.
4. Tangkapan layar pesan kesalahan (bila ada).
