# Bloomé Flower Shop – Sistem Informasi Penjualan Bunga

Bloomé Flower Shop merupakan aplikasi web penjualan bunga berbasis Laravel yang dibuat untuk memenuhi tugas Ujian Akhir Semester (UAS) mata kuliah Pemrograman Internet, Program Studi Pendidikan Sistem dan Teknologi Informasi, UPI Kampus Purwakarta.

Aplikasi ini menyediakan layanan katalog bunga, keranjang belanja, checkout, dan riwayat pesanan bagi pengunjung, serta pengelolaan produk, kategori, dan transaksi bagi administrator.

## Fitur Aplikasi

### 1. Pengunjung

- Registrasi dan login akun.
- Melihat halaman utama Bloomé Flower Shop.
- Melihat katalog dan detail produk bunga.
- Melakukan pencarian produk.
- Menambahkan produk ke keranjang belanja.
- Melakukan checkout dengan metode pembayaran COD.
- Melihat riwayat dan detail pesanan.
- Mengelola profil akun.

### 2. Administrator

- Login sebagai administrator.
- Melihat dashboard dan informasi penjualan.
- Mengelola data produk bunga (Create, Read, Update, Delete).
- Mengelola kategori bunga.
- Melihat data transaksi dan detail pesanan.
- Memperbarui status pesanan.

## Teknologi yang Digunakan

| Teknologi       | Keterangan                  |
| --------------- | --------------------------- |
| Laravel 12      | Framework aplikasi web      |
| PHP 8.2         | Bahasa pemrograman backend  |
| MySQL / MariaDB | Sistem manajemen basis data |
| HTML            | Struktur halaman web        |
| CSS             | Pengaturan tampilan         |
| Bootstrap       | Framework antarmuka         |
| JavaScript      | Interaksi halaman web       |
| Blade           | Template engine Laravel     |
| Git & GitHub    | Pengelolaan kode sumber     |

## Struktur Aplikasi

| Bagian                     | Keterangan                                 |
| -------------------------- | ------------------------------------------ |
| `app/Http/Controllers`     | Mengatur proses dan logika aplikasi        |
| `app/Models`               | Mengelola model dan hubungan database      |
| `app/Http/Middleware`      | Mengatur pembatasan akses berdasarkan role |
| `database/migrations`      | Struktur tabel database                    |
| `database/seeders`         | Data awal aplikasi                         |
| `resources/views`          | Halaman antarmuka menggunakan Blade        |
| `routes/web.php`           | Pengaturan rute aplikasi                   |
| `public/assetsUser`        | Aset tampilan pengunjung                   |
| `public/assetsAdmin`       | Aset tampilan administrator                |
| `storage/app/public/cover` | Penyimpanan foto produk bunga              |

## Hak Akses Pengguna

Aplikasi memiliki dua jenis hak akses:

- **Admin:** memiliki akses untuk mengelola produk, kategori, dashboard, dan transaksi.
- **Pengunjung:** memiliki akses untuk melihat katalog, berbelanja, melakukan checkout, melihat riwayat pesanan, dan mengelola profil.

## Persyaratan Sistem

- XAMPP (Apache dan MySQL).
- PHP 8.2 atau lebih baru.
- Composer.
- Node.js dan NPM (jika diperlukan untuk pengembangan aset).
- Git.
- Visual Studio Code atau editor kode lainnya.

## Cara Instalasi dan Menjalankan Aplikasi

### 1. Clone Repository

Buka CMD, lalu jalankan:

```bash
cd C:\xampp\htdocs
git clone https://github.com/nasywaamawaddatul-design/Bloome-Flower-Shop.git
cd Bloome-Flower-Shop
```

### 2. Instal Dependency

```bash
composer install
```

### 3. Membuat File Environment

```bash
copy .env.example .env
php artisan key:generate
```

### 4. Konfigurasi Database

Buat database melalui phpMyAdmin, kemudian sesuaikan konfigurasi database pada file `.env`.

Contoh konfigurasi:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bloome_flower_shop
DB_USERNAME=root
DB_PASSWORD=
```

Nama database dapat disesuaikan dengan database yang dibuat.

### 5. Migrasi dan Seeder

Jalankan perintah:

```bash
php artisan migrate --seed
```

### 6. Membuat Storage Link

```bash
php artisan storage:link
```

### 7. Menjalankan Server

```bash
php artisan serve
```

Buka aplikasi melalui browser:

```text
http://127.0.0.1:8000
```

## Catatan

- Pastikan Apache dan MySQL sudah aktif melalui XAMPP.
- Sesuaikan konfigurasi database pada file `.env`.
- File `.env` tidak disertakan dalam repository karena berisi konfigurasi lokal.
- Folder `vendor` dibuat kembali dengan menjalankan `composer install`.
- Jika foto produk belum muncul, pastikan storage link sudah dibuat.
- Jangan menjalankan `migrate:fresh` pada database yang berisi data penting karena perintah tersebut menghapus tabel beserta datanya.

---

**Bloomé Flower Shop**

Ujian Akhir Semester – Pemrograman Internet

Pendidikan Sistem dan Teknologi Informasi

UPI Kampus Purwakarta
