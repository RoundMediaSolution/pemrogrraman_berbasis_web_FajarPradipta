# My Journal

Aplikasi web personal journal berbasis PHP Native dan MySQL yang dilengkapi dengan halaman landing page publik, sistem autentikasi berbasis sesi (session) dan hashing password, manajemen konten CRUD (Create, Read, Update, Delete) untuk Artikel dan Galeri menggunakan Bootstrap Modal, serta pencarian real-time dan pagination menggunakan jQuery AJAX.

## Fitur Utama

1. **Halaman Publik (`index.php`)**
   - Menampilkan jam dan tanggal saat ini secara real-time.
   - Daftar artikel dinamis yang diambil dari database MySQL dengan fitur pencarian instan (jQuery AJAX) dan pagination.
   - Modal detail untuk membaca keseluruhan isi artikel beserta informasi penulis dan waktu publikasi.
   - Carousel galeri gambar dinamis yang terhubung ke tabel `gallery` (dilengkapi gambar bawaan apabila data galeri di database masih kosong).
   - Bagian jadwal kuliah, profil pengguna, tombol gulir ke atas (scroll to top), serta pengalih tema terang dan gelap (Light/Dark Mode).
   - Navigasi adaptif yang secara otomatis menampilkan tautan menuju panel **Admin** dan tombol **Logout** apabila pengguna telah masuk sebagai administrator.

2. **Sistem Autentikasi (`login.php` & `logout.php`)**
   - Validasi kredensial pengguna menggunakan `mysqli` prepared statements untuk mencegah SQL Injection.
   - Verifikasi kata sandi terenkripsi menggunakan fungsi standar PHP `password_verify()`.
   - Proteksi halaman panel admin menggunakan `$_SESSION`.

3. **Panel Administrasi (`admin.php`)**
   - **Dashboard**: Ringkasan statistik jumlah total artikel dan total gambar galeri yang tersimpan di database.
   - **Manajemen Artikel (`article.php` & `article_search.php`)**: Tambah, ubah, dan hapus artikel melalui pop-up modal Bootstrap, unggah gambar sampul, pencarian multi-kolom (judul, isi, tanggal, penulis) secara real-time dengan aturan minimal 3 karakter, serta pagination.
   - **Manajemen Galeri (`gallery.php`)**: Tambah, ubah, dan hapus gambar galeri beserta pembersihan otomatis file gambar lama di server saat diperbarui atau dihapus.
   - **Utilitas Unggah Gambar (`upload_foto.php`)**: Validasi ekstensi file (`jpg`, `jpeg`, `png`, `gif`), pembatasan ukuran maksimal file sebesar 500 KB, dan penamaan file unik berbasis stempel waktu (`YmdHis`).

## Teknologi yang Digunakan

- **Backend**: PHP 8.x (MySQLi Extension)
- **Database**: MySQL / MariaDB
- **Frontend**: HTML5, CSS3, JavaScript (ES6)
- **Framework & Library**: Bootstrap 5.3.3, Bootstrap Icons 1.11.3, jQuery 3.7.1
- **Web Server**: Apache (XAMPP)

## Struktur Direktori

```text
landing-fajar/
├── img/                        # Direktori penyimpanan aset dan gambar unggahan
├── admin.php                   # Kerangka utama halaman panel admin dan routing halaman
├── article.php                 # Tampilan dan logika CRUD manajemen artikel
├── article_search.php          # Endpoint AJAX untuk pencarian dan pagination artikel di admin
├── config.php                  # Konfigurasi koneksi database MySQL
├── gallery.php                 # Tampilan dan logika CRUD manajemen galeri
├── index.php                   # Halaman utama publik (Landing Page)
├── index_article_search.php    # Endpoint AJAX untuk pencarian dan pagination artikel di beranda
├── login.php                   # Halaman dan proses autentikasi pengguna
├── logout.php                  # Proses penghapusan sesi dan keluar dari sistem
├── upload_foto.php             # Fungsi pembantu untuk validasi dan pemindahan file gambar
└── README.md                   # Dokumentasi proyek
```

## Prasyarat Instalasi

- XAMPP (atau paket server lokal serupa dengan Apache, PHP, dan MySQL).
- Browser web modern.

## Panduan Instalasi dan Konfigurasi

### 1. Penempatan Proyek
Salin seluruh folder proyek ke dalam direktori root server web lokal Anda, misalnya:
```text
C:\xampp\htdocs\landing-fajar\
```
Pastikan folder `img/` tersedia di dalam direktori proyek dan memiliki izin tulis (write permission) untuk proses unggah gambar.

### 2. Pembuatan Database dan Tabel
Buka **phpMyAdmin** melalui `http://localhost/phpmyadmin`, buat database baru bernama `landing_fajar`, lalu jalankan perintah SQL berikut pada tab **SQL**:

```sql
CREATE DATABASE IF NOT EXISTS landing_fajar CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE landing_fajar;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS article (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(255) NOT NULL,
    isi TEXT NOT NULL,
    gambar VARCHAR(255) DEFAULT '',
    tanggal DATETIME NOT NULL,
    username VARCHAR(50) NOT NULL
);

CREATE TABLE IF NOT EXISTS gallery (
    id INT AUTO_INCREMENT PRIMARY KEY,
    judul VARCHAR(150) NOT NULL,
    gambar VARCHAR(255) NOT NULL,
    tanggal DATETIME NOT NULL,
    username VARCHAR(50) NOT NULL
);
```

### 3. Pembuatan Akun Administrator Awal
Untuk menambahkan akun `admin` dengan kata sandi `123456`, hasilkan hash kata sandi terlebih dahulu menggunakan PHP:

```php
<?php
echo password_hash("123456", PASSWORD_DEFAULT);
```

Salin string hash yang dihasilkan, kemudian jalankan perintah SQL berikut di phpMyAdmin:

```sql
USE landing_fajar;

INSERT INTO users (username, password_hash)
VALUES ('admin', 'TEMPEL_HASIL_HASH_PHP_DI_SINI')
ON DUPLICATE KEY UPDATE password_hash = VALUES(password_hash);
```

### 4. Konfigurasi Koneksi Database
Sesuaikan pengaturan koneksi database pada file `config.php` jika kredensial MySQL Anda berbeda dengan bawaan XAMPP:

```php
<?php
$host = "localhost";
$dbUser = "root";
$dbPass = "";
$dbName = "landing_fajar";
```

## Cara Penggunaan

1. Jalankan modul **Apache** dan **MySQL** pada XAMPP Control Panel.
2. Akses halaman utama melalui browser di alamat `http://localhost/landing-fajar/`.
3. Klik tombol **Login** pada bilah navigasi, lalu masuk menggunakan kredensial:
   - **Username**: `admin`
   - **Password**: `123456`
4. Setelah berhasil masuk, menu **Admin** akan muncul pada bilah navigasi halaman utama untuk mengakses `admin.php?page=article`.
5. Gunakan menu **Article** untuk menambah, mencari, mengubah, atau menghapus artikel, serta menu **Gallery** untuk mengelola gambar pada carousel beranda.
