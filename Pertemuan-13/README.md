# Laporan Praktikum — Instalasi Laravel dan Implementasi Hello World serta Halo Bro

**Nama:** Ananda Faris Ghazi Ramadhan  
**Departemen:** Teknik Informatika  
**Institusi:** Institut Teknologi Sepuluh Nopember (ITS)

## 1. Pendahuluan

Laravel merupakan framework PHP yang digunakan untuk mengembangkan aplikasi web dengan struktur kode yang terorganisasi. Praktikum ini membahas instalasi Laravel menggunakan Composer serta penerapan routing dasar untuk menampilkan pesan Hello World dan Halo Bro pada dua halaman berbeda.

## 2. Tujuan Praktikum

- Memahami proses instalasi dan konfigurasi awal Laravel.
- Menjalankan server pengembangan menggunakan Artisan CLI.
- Memahami penggunaan routing dan HTTP GET pada Laravel.
- Mengimplementasikan respons teks sederhana pada alamat URL yang berbeda.

## 3. Perangkat yang Digunakan

- PHP (versi yang kompatibel dengan versi Laravel yang terpasang)
- Composer
- XAMPP (opsional, sebagai penyedia PHP)
- Visual Studio Code
- Web browser

## 4. Tahapan Implementasi

### 4.1. Memeriksa PHP dan Composer

Buka terminal dan jalankan perintah:

```bash
php -v
composer -V
```

Kedua perintah digunakan untuk memastikan PHP dan Composer dapat diakses melalui terminal.

### 4.2. Membuat Proyek Laravel

Masuk ke direktori tempat proyek akan disimpan, misalnya direktori htdocs pada Windows dengan XAMPP:

```bash
cd C:\xampp\htdocs
composer create-project laravel/laravel LaravelHelloWorld
cd LaravelHelloWorld
code .
```

Composer mengunduh Laravel beserta dependensi yang dibutuhkan. Nama proyek yang digunakan dalam laporan ini adalah LaravelHelloWorld.

### 4.3. Menjalankan Server Laravel

```bash
php artisan --version
php artisan serve
```

Perintah pertama menampilkan versi Laravel. Perintah kedua menjalankan server pengembangan lokal, yang secara default dapat diakses melalui http://localhost:8000.

### 4.4. Implementasi Hello World

Buka file `routes/web.php`. Gunakan routing berikut untuk menampilkan teks Hello World pada halaman utama.

```php
Route::get('/', function () {
    return 'Hello World';
});
```

Alamat akses: http://localhost:8000/

### 4.5. Implementasi Halo Bro

Tambahkan route yang berbeda untuk menampilkan teks Halo Bro.

```php
Route::get('/halobro', function () {
    return 'Halo Bro';
});
```

Alamat akses: http://localhost:8000/halobro

### 4.6. Source Code Akhir

File: `routes/web.php`

```php
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return 'Hello World';
});

Route::get('/halobro', function () {
    return 'Halo Bro';
});
```

## 5. Struktur File Proyek

```text
LaravelHelloWorld/
├── app/
├── bootstrap/
├── config/
├── public/
├── resources/
├── routes/
│   └── web.php
├── storage/
├── vendor/
├── .env
├── artisan
└── composer.json
```

Struktur tersebut disederhanakan agar berfokus pada file yang relevan dengan praktikum.

## 6. Cara Kerja Program

Ketika pengguna mengakses halaman melalui browser, browser mengirimkan HTTP GET request kepada server Laravel. Laravel mencocokkan URL dengan route yang telah didefinisikan pada file `routes/web.php`, kemudian menjalankan fungsi closure sesuai alamat yang diminta. Nilai yang dikembalikan melalui perintah `return` menjadi respons yang ditampilkan oleh browser.

| Komponen | Fungsi |
| --- | --- |
| Route::get() | Mendefinisikan route untuk HTTP GET. |
| / | Alamat halaman utama. |
| /halobro | Alamat halaman Halo Bro. |
| function () | Closure yang dijalankan saat route diakses. |
| return | Mengembalikan respons kepada browser. |

Implementasi menggunakan closure route tanpa Controller, Model, View, atau akses data aplikasi secara langsung.

## 7. Pengujian

Daftar route dapat diperiksa melalui perintah berikut:

```bash
php artisan route:list
```

| No. | Skenario | Hasil yang Diharapkan |
| --- | --- | --- |
| 1 | Menjalankan php artisan serve | Server Laravel berjalan. |
| 2 | Mengakses http://localhost:8000/ | Browser menampilkan Hello World. |
| 3 | Mengakses http://localhost:8000/halobro | Browser menampilkan Halo Bro. |
| 4 | Menjalankan php artisan route:list | Kedua route GET tercantum. |

**Catatan:** Tabel memuat skenario dan hasil yang diharapkan, bukan hasil pengujian terverifikasi pada komputer pengguna.

## 8. Cara Menjalankan Proyek

Jika proyek telah tersedia dan dependensi belum terpasang, buka direktori proyek dan jalankan:

```bash
composer install
```

Jika file .env belum tersedia, salin .env.example menjadi .env dan jalankan:

```bash
php artisan key:generate
```

Pastikan konfigurasi session dan database bawaan sesuai dengan lingkungan lokal. Jika proyek menggunakan SQLite untuk session, database dan migrasi mungkin perlu disiapkan terlebih dahulu. Untuk praktikum tanpa database, session dapat menggunakan driver file melalui konfigurasi `SESSION_DRIVER=file` pada .env.

Selanjutnya jalankan:

```bash
php artisan serve
```

Akses halaman utama dan halaman Halo Bro melalui URL pada bagian pengujian.

## 9. Kesimpulan

Melalui praktikum ini, konsep dasar instalasi Laravel, penggunaan Composer dan Artisan CLI, serta mekanisme routing dapat dipahami. Implementasi Hello World dan Halo Bro menunjukkan bahwa Laravel dapat menghubungkan URL dengan respons yang berbeda melalui closure route. Pemahaman tersebut menjadi dasar sebelum mempelajari Controller, Blade Template, Model, serta pengembangan aplikasi berbasis database.

## Referensi

- Dokumentasi instalasi Laravel: https://laravel.com/docs/installation
- Dokumentasi routing Laravel: https://laravel.com/docs/routing
