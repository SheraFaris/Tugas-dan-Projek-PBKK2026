# TOKO ONLINE
## Aplikasi E-Commerce Berbasis CodeIgniter 4 dan SB Admin 2

![CodeIgniter](https://img.shields.io/badge/CodeIgniter-4-red)
![PHP](https://img.shields.io/badge/PHP-8.1%2B-blue)
![Bootstrap](https://img.shields.io/badge/Bootstrap-4-purple)
![MySQL](https://img.shields.io/badge/Database-MySQL-orange)

## 1. Deskripsi Project

Toko Online merupakan aplikasi berbasis web yang dikembangkan menggunakan framework **CodeIgniter 4 (CI4)** dan template dashboard **SB Admin 2**.

Aplikasi ini dibuat untuk mempermudah proses pengelolaan toko online, mulai dari pengelolaan produk, kategori, stok barang, transaksi pembelian, keranjang belanja, hingga pembuatan invoice penjualan.

Aplikasi memiliki dua hak akses pengguna, yaitu Admin dan User (Pelanggan).

Admin bertugas mengelola data produk, kategori, stok, dan transaksi penjualan. Sedangkan pelanggan dapat melihat produk, memasukkan produk ke keranjang, melakukan checkout, dan melihat invoice pembelian.

## 2. Tujuan Pengembangan

Tujuan pengembangan aplikasi ini adalah:

1. Mempermudah pengelolaan data produk secara digital.
2. Mempermudah pengelolaan kategori produk.
3. Mempermudah pengawasan stok barang.
4. Mempermudah pelanggan melakukan pembelian secara online.
5. Menyediakan sistem keranjang belanja.
6. Mengelola transaksi dan invoice penjualan.
7. Menerapkan sistem autentikasi dan hak akses pengguna.

## 3. Teknologi yang Digunakan

| Teknologi | Keterangan |
|---|---|
| PHP 8.1+ | Bahasa pemrograman backend |
| CodeIgniter 4 | Framework aplikasi |
| MySQL | Database |
| SB Admin 2 | Template dashboard |
| Bootstrap 4 | Framework CSS |
| HTML5 | Struktur halaman web |
| CSS3 | Desain tampilan |
| JavaScript | Interaksi halaman |
| jQuery | Library JavaScript |
| Font Awesome | Ikon aplikasi |
| Composer | Dependency management |

## 4. Fitur Aplikasi

### A. Halaman Admin

Admin memiliki akses untuk mengelola seluruh data toko.

Fitur yang tersedia:

- Dashboard admin.
- Melihat statistik produk.
- Melihat jumlah pesanan.
- Melihat jumlah pelanggan.
- Melihat pendapatan dari pesanan selesai.
- Mengelola data produk.
- Mengelola kategori produk.
- Mengelola stok barang.
- Melihat daftar pesanan.
- Melihat detail invoice.
- Memperbarui status pesanan.

### B. Manajemen Produk

Fitur manajemen produk meliputi:

- Menampilkan seluruh produk.
- Menambahkan produk baru.
- Mengubah informasi produk.
- Menghapus produk.
- Mengunggah gambar produk.
- Mengatur harga produk.
- Mengatur stok produk.
- Mengatur kategori produk.
- Mengaktifkan atau menonaktifkan produk.

### C. Manajemen Kategori

Fitur kategori meliputi:

- Menampilkan kategori produk.
- Menambahkan kategori.
- Menghapus kategori.
- Mengelompokkan produk berdasarkan kategori.

### D. Halaman Pelanggan

Pelanggan dapat menggunakan fitur:

- Registrasi akun.
- Login dan logout.
- Melihat daftar produk.
- Melihat detail produk.
- Mencari produk.
- Melihat kategori produk.
- Menambahkan produk ke keranjang.
- Mengubah jumlah produk di keranjang.
- Menghapus produk dari keranjang.
- Melakukan checkout.
- Melihat invoice pembelian.
- Melihat detail transaksi.

### E. Keranjang Belanja

Keranjang belanja digunakan untuk menyimpan produk yang akan dibeli pelanggan.

Fitur keranjang:

- Menambahkan produk.
- Melihat daftar produk.
- Mengubah jumlah pembelian.
- Menghitung subtotal produk.
- Menghitung total belanja.
- Menghapus produk dari keranjang.
- Melanjutkan ke halaman checkout.

### F. Checkout dan Pembayaran

Proses checkout meliputi:

1. Pelanggan mengisi nama penerima.
2. Pelanggan mengisi email.
3. Pelanggan mengisi nomor telepon.
4. Pelanggan mengisi alamat pengiriman.
5. Pelanggan memilih metode pembayaran.
6. Sistem memvalidasi ketersediaan stok.
7. Sistem menyimpan transaksi.
8. Sistem mengurangi stok produk.
9. Sistem membuat nomor invoice.

Metode pembayaran yang tersedia pada versi starter:

- Transfer Bank (simulasi).
- Cash on Delivery (COD).

**Catatan:** Aplikasi belum terhubung dengan payment gateway.

### G. Invoice Penjualan

Fitur invoice meliputi:

- Membuat nomor invoice otomatis.
- Menampilkan daftar transaksi.
- Menampilkan detail produk yang dibeli.
- Menampilkan jumlah produk.
- Menampilkan harga produk.
- Menampilkan subtotal.
- Menampilkan total transaksi.
- Menampilkan status pesanan.
- Mencetak invoice melalui browser.

## 5. Hak Akses Pengguna

### Admin

Admin mempunyai hak akses untuk:

- Mengakses dashboard admin.
- Mengelola produk.
- Mengelola kategori.
- Mengelola stok barang.
- Melihat seluruh transaksi.
- Melihat detail invoice.
- Mengubah status pesanan.

### User / Pelanggan

Pelanggan mempunyai hak akses untuk:

- Registrasi akun.
- Login dan logout.
- Melihat produk.
- Melihat detail produk.
- Mengelola keranjang belanja.
- Melakukan checkout.
- Melihat invoice miliknya sendiri.

## 6. Struktur Database

Database yang digunakan bernama:

` toko_online `

Database memiliki lima tabel utama.

### 1. Tabel users

Digunakan untuk menyimpan informasi akun admin dan pelanggan.

| Field | Tipe Data |
|---|---|
| id | INT |
| name | VARCHAR(120) |
| email | VARCHAR(160) |
| password | VARCHAR(255) |
| role | VARCHAR(20) |
| address | TEXT |
| phone | VARCHAR(30) |
| created_at | DATETIME |
| updated_at | DATETIME |

### 2. Tabel categories

Digunakan untuk menyimpan kategori produk.

| Field | Tipe Data |
|---|---|
| id | INT |
| name | VARCHAR(120) |
| slug | VARCHAR(140) |
| description | TEXT |
| created_at | DATETIME |
| updated_at | DATETIME |

### 3. Tabel products

Digunakan untuk menyimpan informasi produk dan stok.

| Field | Tipe Data |
|---|---|
| id | INT |
| category_id | INT |
| name | VARCHAR(180) |
| slug | VARCHAR(200) |
| description | TEXT |
| price | DECIMAL(14,2) |
| stock | INT |
| image | VARCHAR(255) |
| is_active | TINYINT |
| created_at | DATETIME |
| updated_at | DATETIME |

### 4. Tabel orders

Digunakan untuk menyimpan transaksi pembelian.

| Field | Tipe Data |
|---|---|
| id | INT |
| invoice_no | VARCHAR(40) |
| user_id | INT |
| customer_name | VARCHAR(120) |
| email | VARCHAR(160) |
| phone | VARCHAR(30) |
| address | TEXT |
| total | DECIMAL(14,2) |
| status | VARCHAR(30) |
| payment_method | VARCHAR(40) |
| notes | TEXT |
| created_at | DATETIME |
| updated_at | DATETIME |

### 5. Tabel order_items

Digunakan untuk menyimpan detail barang pada setiap transaksi.

| Field | Tipe Data |
|---|---|
| id | INT |
| order_id | INT |
| product_id | INT |
| product_name | VARCHAR(180) |
| price | DECIMAL(14,2) |
| qty | INT |
| subtotal | DECIMAL(14,2) |

## 7. Relasi Database

Relasi antar tabel:

- `users` memiliki relasi one-to-many dengan `orders`.
- `categories` memiliki relasi one-to-many dengan `products`.
- `orders` memiliki relasi one-to-many dengan `order_items`.
- `products` memiliki relasi one-to-many dengan `order_items`.

## 8. Struktur Folder Project

```text
toko-online/
│
├── app/
│   ├── Config/
│   │   ├── Routes.php
│   │   └── Filters.php
│   │
│   ├── Controllers/
│   │   ├── Admin/
│   │   │   ├── Dashboard.php
│   │   │   ├── Products.php
│   │   │   ├── Categories.php
│   │   │   └── Orders.php
│   │   │
│   │   ├── Auth.php
│   │   ├── Shop.php
│   │   ├── Cart.php
│   │   ├── Checkout.php
│   │   └── Orders.php
│   │
│   ├── Database/
│   │   ├── Migrations/
│   │   └── Seeds/
│   │
│   ├── Filters/
│   ├── Models/
│   └── Views/
│       ├── admin/
│       ├── auth/
│       ├── cart/
│       ├── checkout/
│       ├── layouts/
│       ├── orders/
│       └── shop/
│
├── public/
│   └── uploads/
│       └── products/
│
├── writable/
├── vendor/
├── .env
├── composer.json
└── spark
```

## 9. Instalasi dan Konfigurasi

### Persyaratan

Pastikan perangkat sudah memiliki:

- PHP versi 8.1 atau lebih baru.
- Composer.
- MySQL atau MariaDB.
- Apache atau server lokal XAMPP.
- Browser.

### Langkah 1: Membuat Project CI4

Jalankan perintah:

```bash
composer create-project codeigniter4/appstarter toko-online
```

### Langkah 2: Memasukkan Source Code

Ekstrak source code aplikasi dan gabungkan folder `app` ke dalam folder project CodeIgniter 4.

Pastikan file aplikasi masuk ke direktori yang benar.

### Langkah 3: Membuat Database

Buat database MySQL dengan nama:

```sql
CREATE DATABASE toko_online
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;
```

### Langkah 4: Konfigurasi Database

Buka file `.env` dan atur konfigurasi:

```ini
CI_ENVIRONMENT = development

database.default.hostname = localhost
database.default.database = toko_online
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

Sesuaikan username dan password dengan konfigurasi MySQL masing-masing.

### Langkah 5: Menjalankan Migration

Jalankan:

```bash
php spark migrate
```

Perintah ini akan membuat tabel database secara otomatis.

### Langkah 6: Menambahkan Data Demo

Jalankan:

```bash
php spark db:seed DemoSeeder
```

Data demo akan berisi akun admin, akun pelanggan, kategori, dan beberapa produk contoh.

### Langkah 7: Menjalankan Aplikasi

Jalankan:

```bash
php spark serve
```

Buka browser:

```text
http://localhost:8080
```

## 10. Akun Login Demo

### Admin

| Informasi | Data |
|---|---|
| Email | admin@toko.test |
| Password | password |
| Role | Admin |

### Pelanggan

| Informasi | Data |
|---|---|
| Email | user@toko.test |
| Password | password |
| Role | User |

Disarankan untuk mengganti password demo sebelum aplikasi digunakan secara nyata.

## 11. Alur Penggunaan Aplikasi

### Alur Admin

1. Admin melakukan login.
2. Admin masuk ke dashboard.
3. Admin mengelola kategori produk.
4. Admin menambahkan produk.
5. Admin mengatur harga dan stok.
6. Admin memantau transaksi pelanggan.
7. Admin melihat detail invoice.
8. Admin memperbarui status pesanan.

### Alur Pelanggan

1. Pelanggan melakukan registrasi.
2. Pelanggan login ke aplikasi.
3. Pelanggan melihat daftar produk.
4. Pelanggan memilih produk.
5. Pelanggan memasukkan produk ke keranjang.
6. Pelanggan mengatur jumlah pembelian.
7. Pelanggan melakukan checkout.
8. Sistem membuat transaksi dan invoice.
9. Pelanggan melihat detail invoice.

## 12. Keamanan Aplikasi

Fitur keamanan yang diterapkan pada starter aplikasi:

- Password disimpan menggunakan `password_hash()`.
- Password diverifikasi menggunakan `password_verify()`.
- Session digunakan untuk autentikasi.
- Filter digunakan untuk membatasi halaman admin.
- CSRF protection diaktifkan.
- Validasi input menggunakan fitur validasi CodeIgniter 4.
- Penggunaan `esc()` untuk menampilkan data dinamis pada view.

## 13. Pengembangan Selanjutnya

Fitur yang dapat dikembangkan pada versi berikutnya:

- Integrasi payment gateway.
- Upload bukti pembayaran.
- Konfirmasi pembayaran oleh admin.
- Riwayat perubahan stok.
- Laporan penjualan harian, bulanan, dan tahunan.
- Cetak invoice PDF.
- Manajemen profil pelanggan.
- Pengiriman email notifikasi transaksi.
- Integrasi layanan pengiriman.
- Pengelolaan diskon dan voucher.

## 14. Kesimpulan

Aplikasi Toko Online berbasis CodeIgniter 4 dan SB Admin 2 merupakan sistem informasi penjualan berbasis web yang menyediakan pengelolaan produk, kategori, stok barang, keranjang belanja, checkout, dan invoice penjualan.

Dengan adanya aplikasi ini, proses pengelolaan toko dan transaksi pembelian dapat dilakukan secara lebih terstruktur melalui sistem berbasis web.

---

**Project:** Toko Online  
**Framework:** CodeIgniter 4  
**Template:** SB Admin 2  
**Database:** MySQL  
**Bahasa:** PHP, HTML, CSS, JavaScript

