# SIPADU — Sistem Informasi Penerimaan Peserta Didik Baru

Aplikasi PPDB (Penerimaan Peserta Didik Baru) berbasis web yang dibangun dengan Laravel. Proyek ini dibuat sebagai **studi kasus akademik** untuk **SMP Wahid Hasyim 11 Buduran, Sidoarjo**.

> **Catatan penting:** SIPADU adalah **proyek akademik / studi kasus**. Aplikasi ini **bukan** sistem resmi sekolah dan tidak digunakan untuk penerimaan peserta didik baru yang sebenarnya. Data yang ada di dalamnya bersifat demonstrasi untuk keperluan pengembangan.

---

## Daftar Isi

- [Fitur Utama](#fitur-utama)
- [Teknologi](#teknologi)
- [Persyaratan Instalasi](#persyaratan-instalasi)
- [Panduan Instalasi Lokal](#panduan-instalasi-lokal)
- [Menjalankan Aplikasi](#menjalankan-aplikasi)
- [Peran Pengguna](#peran-pengguna)
- [Catatan Keamanan](#catatan-keamanan)

---

## Fitur Utama

- **Tiga peran pengguna:** Admin, Panitia PPDB, dan Calon Siswa.
- **Registrasi dan login** akun calon siswa.
- **Pendaftaran calon siswa** beserta pemilihan kelas yang tersedia.
- **Pengunggahan dan verifikasi berkas** persyaratan (Kartu Keluarga, Akta Kelahiran, Ijazah/SKL, Pas Foto, Rapor).
- **Tagihan otomatis** yang dibuat saat pendaftaran dan saat pendaftaran diterima (biaya pendaftaran, daftar ulang, uang pangkal).
- **Pembayaran bertahap (cicilan)** pada satu tagihan.
- **Pembayaran QRIS / transfer bank** dengan unggah bukti pembayaran.
- **Verifikasi pembayaran** oleh Panitia, termasuk riwayat verifikasi.
- **Daftar ulang** calon siswa yang diterima, dengan status *Belum Daftar Ulang*, *Proses*, dan *Selesai*.
- **Pengumuman** yang dikelola Admin dan dapat dibaca publik maupun calon siswa.
- **Pengelolaan tahun ajaran dan kelas** (kuota dan status) oleh Admin.
- **Manajemen akun operasional** Admin dan Panitia.

---

## Teknologi

Seluruh versi di bawah ini diambil langsung dari `composer.json`, `package.json`, dan konfigurasi proyek.

### Backend

| Komponen | Versi |
|---|---|
| PHP | `^8.3` |
| Laravel Framework | `^13.17` |
| Laravel Tinker | `^3.0` |
| Composer | 2.x |

### Frontend / Build

| Komponen | Versi |
|---|---|
| Tailwind CSS | `^4.0.0` |
| `@tailwindcss/vite` | `^4.0.0` |
| Vite | `^8.0.0` |
| `laravel-vite-plugin` | `^3.1` |

### Database & Layanan

| Komponen | Keterangan |
|---|---|
| MySQL / MariaDB | Basis data utama yang dipakai aplikasi (`DB_CONNECTION=mysql`) |
| Session, Cache, Queue | Driver `database` |

---

## Persyaratan Instalasi

Sebelum memulai, pastikan tersedia:

- **PHP 8.3** atau lebih baru, beserta ekstensi umum Laravel (`pdo_mysql`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`).
- **Composer** 2.x.
- **Node.js dan npm** untuk membangun aset frontend.
- **MySQL** atau **MariaDB** sebagai basis data.

---

## Panduan Instalasi Lokal

### 1. Clone repository

```bash
git clone <URL_REPOSITORY> SIPADU
cd SIPADU
```

### 2. Pasang dependensi backend

```bash
composer install
```

### 3. Siapkan berkas environment

```bash
cp .env.example .env
```

> **Catatan:** `.env.example` memakai `DB_CONNECTION=sqlite`. Untuk pengembangan dengan MySQL/MariaDB, sesuaikan bagian berikut pada `.env`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sipadu_db
DB_USERNAME=<username_database_anda>
DB_PASSWORD=<password_database_anda>
```

### 4. Buat kunci aplikasi

```bash
php artisan key:generate
```

### 5. Jalankan migrasi basis data

```bash
php artisan migrate
```

### 6. Pasang dependensi frontend

```bash
npm install
```

### 7. Bangun aset frontend

```bash
npm run build
```

### 8. (Opsional) Isi data contoh untuk pengembangan

```bash
php artisan db:seed
```

> Seeder demo **hanya berjalan pada environment `local`**. Jangan menjalankan seeder pada lingkungan yang akan diakses publik.

---

## Menjalankan Aplikasi

Jalankan server pengembangan Laravel:

```bash
php artisan serve
```

Aplikasi dapat diakses pada `http://localhost:8000` secara default (mengikuti `APP_URL`).

Untuk pengembangan aset dengan hot reload, dapat dijalankan secara terpisah:

```bash
npm run dev
```

### Catatan untuk pengguna XAMPP/Apache

Bila aplikasi dipasang di dalam `htdocs` XAMPP, **arahkan document root ke folder `public/`**. Untuk pemetaan melalui subdirektori (mis. `http://localhost/SIPADU/`), gunakan `Alias` Apache yang menunjuk ke folder `public/` tersebut. **Jangan** mengarahkan document root ke root proyek, karena berkas seperti `.env`, `storage/`, dan `vendor/` akan dapat diakses melalui HTTP.

---

## Peran Pengguna

### Admin
Mengelola data induk dan konfigurasi PPDB:
- Tahun ajaran (termasuk aktivasi, hanya satu yang aktif).
- Kelas dan kuota.
- Pengumuman.
- Manajemen akun Admin dan Panitia.
- Akses baca terhadap data pendaftar, verifikasi berkas, pembayaran, dan riwayat verifikasi.

### Panitia PPDB
Menjalankan operasional verifikasi:
- Verifikasi pendaftaran calon siswa.
- Verifikasi berkas persyaratan.
- Verifikasi pembayaran, termasuk bukti pembayaran.
- Memproses daftar ulang.

### Calon Siswa
Mengikuti alur PPDB:
- Registrasi akun dan login.
- Memilih kelas dan membuat pendaftaran.
- Mengisi formulir dan mengunggah berkas.
- Melihat tagihan dan melakukan pembayaran (cicilan, QRIS/transfer) dengan unggah bukti.
- Melihat status daftar ulang.
- Membaca pengumuman.

---

## Catatan Keamanan

Proyek ini bersifat publik. Perhatikan hal berikut:

- **Jangan mengunggah berkas `.env`.** Berkas ini berisi kredensial dan kunci aplikasi. Gunakan `.env.example` sebagai template.
- **Jangan mengunggah dokumen calon siswa.** Dokumen privat tersimpan di `storage/app/private` dan sudah dikecualikan dari Git. Jangan memindahkan atau mengunggahnya secara manual.
- **Jangan mengunggah log, cache, maupun hasil kompilasi** dari folder `storage/`.
- **Jangan menggunakan akun demo sebagai akun produksi.** Kata sandi akun demo hanya untuk keperluan pengembangan lokal.
- **Data demonstrasi** (calon siswa, pendaftaran, tagihan, pembayaran) bersifat fiktif dan **hanya untuk keperluan pengembangan**.
- Pada lingkungan produksi, setel `APP_ENV=production` dan `APP_DEBUG=false` agar pesan kesalahan tidak membocorkan informasi internal.

---

## Lisensi

Proyek ini dibuat untuk keperluan akademik. Framework Laravel yang digunakan berlisensi [MIT](https://opensource.org/licenses/MIT).