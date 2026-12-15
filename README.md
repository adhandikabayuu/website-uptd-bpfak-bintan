# Website UPTD Balai Pengelolaan Farmasi dan Alat Kesehatan Kabupaten Bintan

Laravel 12 · MySQL/MariaDB · Blade · Bootstrap 5 · Vanilla JS · AOS · Swiper · CKEditor 5.
Semua pustaka sudah disertakan (folder `vendor/` dan `public/vendor/`), jadi **Composer dan Node tidak diperlukan** untuk menjalankan.

## A. Instalasi di komputer lokal (WAMP)

**Syarat:** WampServer dengan PHP **8.2 atau lebih baru**, MySQL 8 atau MariaDB 10.4+.
Ekstensi PHP yang harus aktif: `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `curl`, `zip` (ikon WAMP → PHP → PHP extensions).

1. Ekstrak ZIP ke `C:\wamp64\www\bintan`.
2. Jalankan WampServer sampai ikonnya **hijau**.
3. Buka `http://localhost/phpmyadmin` → **Databases** → buat database `bpfak_bintan`, collation `utf8mb4_unicode_ci`.
4. Buka **Command Prompt**, lalu pastikan versi PHP yang dipakai:
   ```
   cd C:\wamp64\www\bintan
   php -v
   ```
   Jika `php` tidak dikenali atau versinya lama, ganti `php` pada perintah berikut dengan path lengkap, misalnya `C:\wamp64\bin\php\php8.3.6\php.exe`.
5. Siapkan konfigurasi:
   ```
   copy .env.example .env
   php artisan key:generate
   ```
6. Buka `.env` dengan Notepad. Sesuaikan `DB_USERNAME`, `DB_PASSWORD` (bawaan WAMP: `root` tanpa kata sandi), dan `DB_PORT` (MariaDB di WAMP sering memakai `3307`). Isi `ADMIN_PASSWORD` dengan kata sandi admin, atau kosongkan agar dibuatkan acak.
7. Buat tabel dan isi data awal:
   ```
   php artisan migrate --seed
   ```
   Catat email dan kata sandi admin yang ditampilkan.
8. Jalankan website:
   ```
   php artisan serve
   ```
   - Website: `http://127.0.0.1:8000`
   - Admin: `http://127.0.0.1:8000/admin/login`
9. Setelah selesai, hapus isi `ADMIN_PASSWORD` di `.env`.

### Alternatif tanpa `artisan serve` (VirtualHost WAMP)
Klik ikon WAMP → **Your VirtualHosts** → **VirtualHost Management**. Nama: `bintan.local`, path: `C:/wamp64/www/bintan/public`. Lalu **Restart DNS** dan buka `http://bintan.local`. Ubah `APP_URL` di `.env` menjadi alamat tersebut.

### Batas unggah berkas
Di `php.ini` (ikon WAMP → PHP → php.ini) atur, lalu restart WAMP:
```
upload_max_filesize = 12M
post_max_size = 16M
```
Jika memakai `php artisan serve`, ubah juga `php.ini` milik PHP command line (cek lokasinya dengan `php --ini`).

## B. Mengelola konten

| Menu admin | Mengatur |
|---|---|
| Profil Instansi | Ringkasan, profil, sejarah, komitmen, dasar pembentukan, foto |
| Riwayat Sejarah | Daftar pimpinan dan perubahan nama |
| Nilai Organisasi, Visi Misi Motto | Sesuai namanya |
| Struktur Organisasi | Jabatan, **atasan langsung** (membentuk garis bagan), urutan |
| Data Pegawai, Pembagian Tugas | Nama, foto, uraian tugas |
| Alur Operasional | Tahapan, penjelasan, ilustrasi, **SOP resmi** (teks atau PDF) |
| Berita, Pengumuman | Artikel, draf/terbit, lampiran |
| Dokumen PDF | Unggah PDF (maks. 10 MB). Tanpa file, tombol unduh tidak muncul |
| Galeri Foto, Video | Foto (maks. 4 MB), tautan YouTube |
| Informasi Kontak | Alamat, telepon, email, media sosial, jam layanan, titik peta |
| Pengaturan Website | Nama, subjudul, logo resmi, foto beranda, footer |

Profil, Kontak, dan Pengaturan hanya satu data, sehingga hanya bisa diubah.

**Lupa kata sandi admin / menambah admin:** `php artisan admin:sandi email@contoh.com`

## C. Yang perlu dilengkapi atau dikonfirmasi UPTD
- Logo resmi, foto kegiatan asli, nomor telepon, media sosial.
- File PDF Peraturan Bupati Bintan Nomor 13 Tahun 2018.
- Uraian pembagian tugas, SOP resmi, dan hubungan hierarki antarjabatan.
- Penjelasan tahap operasional yang ada sekarang adalah **rancangan awal**, bukan SOP.
- Titik peta baru perkiraan area; isi koordinat kantor yang tepat.
- Redaksi visi ditulis persis seperti sumber ("BERSERI. Bermutu, ..."); periksa tanda bacanya.
- Tanggal Perbup (18 Maret 2018) jatuh pada hari Minggu; cocokkan dengan dokumen asli.

## D. Struktur proyek (MVC)
```
app/Models/                    Model Eloquent beserta relasi
app/Http/Controllers/          HalamanController, PublikasiController, PencarianController
app/Http/Controllers/Admin/    FormController → CrudController / SingletonController → per modul
app/Support/helpers.php        URL berkas dan pembersih HTML
database/migrations, seeders/  Tabel dan data awal
resources/views/               Halaman publik, partials, admin
routes/web.php                 Seluruh rute
public/css, js, img, vendor/   Aset
public/uploads/                Berkas unggahan (ikut dicadangkan)
```
**Relasi:** `jabatan` → `jabatan` (atasan), `pegawai` dan `pembagian_tugas` → `jabatan`; `alur_operasional` dan `pengumuman` → `dokumen`; `berita` → `users`.
Menambah modul: buat migration, model, satu controller turunan `CrudController`, lalu daftarkan di `routes/web.php` dan menu `admin/layout.blade.php`.

## E. Sebelum dipasang di server publik
- `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://domain-anda`, `SESSION_SECURE_COOKIE=true`.
- Document root harus mengarah ke folder `public/`, gunakan HTTPS, dan pakai user database khusus (bukan `root`).
- Cadangkan database dan `public/uploads/` secara berkala.
- Perbarui pustaka: `composer update`.

## F. Menjalankan pengujian (opsional, untuk pengembang)
```
composer install
```
Buat database `bpfak_test` (isinya akan dikosongkan setiap pengujian), lalu `vendor\bin\phpunit`.

CKEditor 5 dipakai dengan lisensi GPL.
