# Laporan Praktikum Pertemuan 10 — ShopEase Online Store

## Identitas Mahasiswa

| Keterangan | Informasi |
|---|---|
| Nama | Ananda Faris Ghazi Ramadhan |
| Departemen | Teknik Informatika |
| Institusi | Institut Teknologi Sepuluh Nopember (ITS) |
| Mata kuliah | Pemrograman Berbasis Kerangka Kerja (PBKK) |
| Pertemuan | 10 |
| Topik | Implementasi halaman awal toko online menggunakan MVC CodeIgniter 4 |

## 1. Pendahuluan

ShopEase merupakan aplikasi toko online berbasis web yang dirancang untuk memudahkan pelanggan dalam mencari dan melihat informasi produk. Pada Pertemuan 10, pengembangan difokuskan pada pembangunan fondasi aplikasi menggunakan framework CodeIgniter 4 dan penerapan pola arsitektur Model–View–Controller (MVC).

Halaman awal menampilkan banner promosi, kategori produk, produk terbaru, serta produk terlaris. Informasi kategori dan produk diambil dari database MySQL sehingga tampilan tidak bergantung pada daftar produk yang ditulis secara langsung dalam HTML. Pengembangan ini menjadi dasar untuk penambahan fitur pengelolaan produk dan autentikasi pada tahap selanjutnya.

## 2. Tujuan Praktikum

1. Membuat dan mengonfigurasi proyek CodeIgniter 4 menggunakan Composer.
2. Mengimplementasikan arsitektur MVC dengan memisahkan akses data, pengendalian alur aplikasi, dan tampilan.
3. Menghubungkan aplikasi dengan database MySQL.
4. Membuat halaman awal toko online yang responsif menggunakan Bootstrap 5 dan CSS.
5. Menampilkan data kategori, katalog, dan detail produk secara dinamis.
6. Mengimplementasikan routing, pencarian, filter kategori, pengurutan, serta pagination.

## 3. Teknologi yang Digunakan

| Teknologi | Fungsi |
|---|---|
| CodeIgniter 4 | Framework PHP untuk MVC, routing, dan akses database |
| PHP 8.x | Bahasa pemrograman backend, dengan versi yang kompatibel dengan CI4 |
| MySQL/MariaDB | Penyimpanan data kategori dan produk |
| Composer | Instalasi framework dan pengelolaan dependensi |
| Bootstrap 5 | Komponen antarmuka dan styling dasar |
| HTML dan CSS | Struktur halaman dan desain responsif |
| XAMPP | Lingkungan pengembangan PHP dan database lokal |
| phpMyAdmin | Pengelolaan dan import database |
| Visual Studio Code | Editor source code |

## 4. Fitur Aplikasi

| Fitur | Deskripsi |
|---|---|
| Homepage | Banner promosi, navigasi, kategori, produk terbaru, dan produk terlaris |
| Kategori produk | Menampilkan kategori dan jumlah produk aktif pada setiap kategori |
| Produk terbaru | Menampilkan maksimal empat produk aktif berdasarkan tanggal pembuatan |
| Produk terlaris | Menampilkan maksimal empat produk aktif dengan jumlah terjual tertinggi |
| Katalog produk | Menampilkan daftar produk aktif yang tersedia |
| Pencarian | Mencari produk berdasarkan nama atau deskripsi |
| Filter kategori | Membatasi hasil katalog berdasarkan kategori yang dipilih |
| Pengurutan | Mengurutkan produk berdasarkan waktu, harga, atau popularitas |
| Pagination | Membatasi tampilan katalog menjadi delapan produk setiap halaman |
| Detail produk | Menampilkan gambar, nama, kategori, harga, stok, dan deskripsi produk |
| Desain responsif | Menyesuaikan tata letak dengan ukuran layar desktop dan ponsel |

### Batasan Pengembangan

Pada tahap ini, ShopEase hanya menyediakan antarmuka publik dan operasi **Read** dari CRUD. Fitur berikut belum diimplementasikan:

- Create, Update, dan Delete melalui halaman aplikasi.
- Registrasi, login, logout, autentikasi, dan otorisasi berdasarkan role.
- Dashboard administrator.
- Keranjang, checkout, pembayaran, dan pengiriman.

Data produk dan jumlah penjualan masih menggunakan data simulasi. Kolom `sold_count` belum berasal dari transaksi pembelian yang sebenarnya.

## 5. Struktur Proyek

Berikut struktur file yang relevan dengan implementasi ShopEase. File bawaan framework lainnya tidak ditampilkan.

```text
Pertemuan-10/
└── shopease/
    ├── app/
    │   ├── Config/
    │   │   └── Routes.php
    │   ├── Controllers/
    │   │   ├── HomeController.php
    │   │   └── ProductController.php
    │   ├── Models/
    │   │   ├── CategoryModel.php
    │   │   └── ProductModel.php
    │   └── Views/
    │       ├── layouts/
    │       │   └── frontend.php
    │       ├── frontend/
    │       │   ├── home.php
    │       │   ├── catalog.php
    │       │   └── detail.php
    │       └── partials/
    │           ├── navbar.php
    │           ├── footer.php
    │           ├── product_card.php
    │           └── product_image.php
    ├── public/
    │   └── assets/
    │       ├── css/
    │       │   └── shop.css
    │       └── img/
    │           └── catalog.png
    ├── database/
    │   └── db_shopease.sql
    ├── vendor/
    ├── writable/
    ├── .env
    ├── composer.json
    ├── spark
    └── README.md
```

Folder `database/` digunakan untuk menyimpan file SQL apabila file tersebut disalin ke proyek. Folder `vendor/` dihasilkan melalui Composer, sedangkan `.env` dibuat dari file `env` bawaan framework.

## 6. Implementasi Model–View–Controller (MVC)

MVC merupakan pola arsitektur yang membagi aplikasi menjadi tiga komponen utama, yaitu Model, View, dan Controller. Pemisahan ini membuat kode lebih terstruktur, mudah dipelihara, dan dapat dikembangkan secara bertahap.

### 6.1 Model

Model bertanggung jawab mengakses dan mengolah data dari database melalui CodeIgniter Model dan Query Builder.

| Model | Fungsi | Keterangan |
|---|---|---|
| CategoryModel | `homepageCategories()` | Mengambil kategori beserta jumlah produk aktif |
| ProductModel | `activeProducts()` | Menyiapkan query produk aktif beserta kategori |
| ProductModel | `latest()` | Mengambil produk terbaru berdasarkan tanggal pembuatan |
| ProductModel | `bestsellers()` | Mengambil produk berdasarkan jumlah penjualan |
| ProductModel | `catalog()` | Mengambil katalog berdasarkan pencarian, filter, pengurutan, dan pagination |
| ProductModel | `bySlug()` | Mengambil detail produk aktif berdasarkan slug |

### 6.2 Controller

Controller menerima request dari pengguna, memanggil fungsi Model, kemudian mengirimkan data ke View.

| Controller | Fungsi | Keterangan |
|---|---|---|
| HomeController | `index()` | Mengambil kategori, produk terbaru, dan produk terlaris untuk homepage |
| ProductController | `index()` | Membaca parameter pencarian, kategori, dan pengurutan lalu menampilkan katalog |
| ProductController | `detail($slug)` | Menampilkan detail produk atau menghasilkan halaman 404 jika produk tidak ditemukan |

Contoh implementasi `HomeController`:

```php
<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class HomeController extends BaseController
{
    public function index(): string
    {
        helper('url');
        return view('frontend/home', [
            'title' => 'ShopEase | Belanja Online',
            'categories' => (new CategoryModel())->homepageCategories(),
            'latestProducts' => (new ProductModel())->latest(),
            'bestSellers' => (new ProductModel())->bestsellers(),
        ]);
    }
}
```

### 6.3 View

View bertanggung jawab menyajikan informasi dari Controller ke dalam halaman HTML.

| File | Keterangan |
|---|---|
| `layouts/frontend.php` | Layout utama halaman publik |
| `frontend/home.php` | Halaman awal ShopEase |
| `frontend/catalog.php` | Daftar produk dan form filter |
| `frontend/detail.php` | Informasi detail produk |
| `partials/navbar.php` | Navigasi dan form pencarian |
| `partials/footer.php` | Bagian bawah halaman |
| `partials/product_card.php` | Komponen kartu produk yang dapat digunakan kembali |
| `partials/product_image.php` | Penyajian gambar produk atau placeholder saat gambar tidak tersedia |

### 6.4 Routing

Konfigurasi routing pada `app/Config/Routes.php` menghubungkan URL dengan Controller yang sesuai.

```php
$routes->get('/', 'HomeController::index');
$routes->get('products', 'ProductController::index');
$routes->get('products/(:segment)', 'ProductController::detail/$1');
```

| Method | URL | Fungsi |
|---|---|---|
| GET | `/` | Homepage |
| GET | `/products` | Katalog produk |
| GET | `/products?category=fashion` | Katalog berdasarkan kategori |
| GET | `/products?q=headphone` | Hasil pencarian |
| GET | `/products?sort=price-low` | Katalog dengan harga terendah terlebih dahulu |
| GET | `/products/headphone-wireless` | Detail produk tertentu |

### 6.5 Alur Kerja MVC

```mermaid
flowchart TD
    A[Browser pengguna] --> B[Routes]
    B --> C[Controller]
    C --> D[Model]
    D --> E[(Database MySQL)]
    E --> D
    D --> C
    C --> F[View]
    F --> G[Halaman HTML]
    G --> A
```

Ketika pengguna membuka homepage, Routes memanggil HomeController. Controller mengambil data kategori dan produk melalui Model. Model menjalankan query terhadap MySQL dan mengembalikan hasilnya kepada Controller. Controller kemudian mengirim data tersebut ke View untuk ditampilkan di browser.

## 7. Desain Database

Nama database: `db_shopease`.

### Tabel categories

| Kolom | Tipe data | Keterangan |
|---|---|---|
| id | INT UNSIGNED | Primary key, auto increment |
| name | VARCHAR(100) | Nama kategori |
| slug | VARCHAR(120) | Identitas URL yang unik |

### Tabel products

| Kolom | Tipe data | Keterangan |
|---|---|---|
| id | INT UNSIGNED | Primary key, auto increment |
| category_id | INT UNSIGNED | Foreign key menuju categories.id |
| name | VARCHAR(150) | Nama produk |
| slug | VARCHAR(180) | Identitas URL yang unik |
| description | TEXT | Deskripsi produk |
| price | DECIMAL(12,2) UNSIGNED | Harga produk |
| stock | INT UNSIGNED | Jumlah stok |
| image | VARCHAR(255) | Nama file gambar |
| status | ENUM('active','inactive') | Status produk |
| created_at | DATETIME | Tanggal pembuatan data |
| sold_count | INT UNSIGNED | Jumlah terjual untuk simulasi |

### Relasi Database

```mermaid
erDiagram
    categories ||--o{ products : memiliki
    categories {
        int id PK
        varchar name
        varchar slug UK
    }
    products {
        int id PK
        int category_id FK
        varchar name
        varchar slug UK
        text description
        decimal price
        int stock
        varchar image
        enum status
        datetime created_at
        int sold_count
    }
```

Tabel `categories` dan `products` memiliki relasi **one-to-many**. Satu kategori dapat memiliki banyak produk, sedangkan satu produk hanya memiliki satu kategori.

Database awal berisi lima kategori dan enam produk contoh.

## 8. Langkah Instalasi dan Implementasi

### 8.1 Membuat proyek CodeIgniter 4

Buka folder `Pertemuan-10` pada VS Code, kemudian jalankan:

```powershell
composer create-project codeigniter4/appstarter shopease
cd shopease
```

### 8.2 Memasukkan source code ShopEase

Ekstrak paket source code ShopEase dan salin isi folder `app` dan `public` ke folder proyek yang sesuai. Gabungkan definisi route dengan `Routes.php` yang sudah ada dan ganti route beranda lama agar menggunakan `HomeController::index`.

Simpan juga file `db_shopease.sql` pada folder `database` jika ingin menyertakannya dalam repositori.

### 8.3 Import database

1. Jalankan MySQL dan Apache melalui XAMPP.
2. Buka http://localhost/phpmyadmin.
3. Import file `database/db_shopease.sql` pada lingkungan database baru.
4. Pastikan database `db_shopease` beserta tabel `categories` dan `products` tersedia.

Jangan mengimpor ulang data awal tanpa memeriksa database yang sebelumnya sudah terisi.

### 8.4 Konfigurasi environment

Salin file `env` menjadi `.env` jika belum tersedia.

```powershell
Copy-Item env .env
```

Ubah konfigurasi MySQL sesuai lingkungan lokal:

```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'

database.default.hostname = localhost
database.default.database = db_shopease
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

Password kosong di atas digunakan karena akun root pada lingkungan XAMPP lokal yang digunakan tidak memiliki password. Pada lingkungan lainnya, sesuaikan kredensial dan gunakan akun database dengan hak akses terbatas. Jangan menggunakan konfigurasi pengembangan ini sebagai konfigurasi produksi.

### 8.5 Menjalankan aplikasi

```powershell
php spark routes
php spark serve
```

Akses halaman aplikasi melalui http://localhost:8080.

## 9. Pengujian Fungsional

Tabel berikut merupakan skenario pengujian yang disiapkan berdasarkan implementasi. Status selain kendala database belum dikonfirmasi secara individual pada laptop pengguna.

| No. | Skenario | Hasil yang diharapkan | Status |
|---|---|---|---|
| 1 | Membuka homepage | Kategori, produk terbaru, dan produk terlaris ditampilkan | Perlu verifikasi |
| 2 | Membuka katalog | Daftar produk aktif tersedia | Perlu verifikasi |
| 3 | Mencari headphone | Produk dengan kata kunci yang sesuai muncul | Perlu verifikasi |
| 4 | Memilih kategori Fashion | Hanya produk kategori Fashion ditampilkan | Perlu verifikasi |
| 5 | Mengurutkan harga terendah | Produk diurutkan dari harga terendah | Perlu verifikasi |
| 6 | Membuka detail produk | Informasi harga, gambar, stok, dan deskripsi muncul | Perlu verifikasi |
| 7 | Membuka slug tidak valid | Aplikasi menampilkan halaman 404 | Perlu verifikasi |
| 8 | Membuka website pada layar ponsel | Layout menyesuaikan ukuran layar | Perlu verifikasi |
| 9 | Menggunakan password MySQL yang sesuai | Database dapat diakses | Kendala konfigurasi dilaporkan teratasi |

## 10. Kendala dan Solusi

### 10.1 Composer tidak dapat mengekstrak paket

Pesan error:

```text
The zip extension and unzip/7z commands are both missing, skipping.
```

Penyebabnya adalah ekstensi ZIP PHP belum aktif dan Composer tidak menemukan alat ekstraksi alternatif. Solusi yang disarankan adalah mengaktifkan `extension=zip` pada `C:\xampp\php\php.ini`, kemudian memverifikasinya dengan:

```powershell
php --ri zip
```

### 10.2 Koneksi database ditolak

Pesan error:

```text
CodeIgniter\Database\Exceptions\DatabaseException
Unable to connect to the database.
Main connection [MySQLi]: Access denied for user ... (using password: YES)
```

Penyebab pada lingkungan praktikum adalah konfigurasi password MySQL di `.env` belum dikosongkan, padahal akun root yang digunakan tidak memiliki password.

Solusinya adalah menyesuaikan konfigurasi:

```ini
database.default.username = root
database.default.password =
```

Mahasiswa mengonfirmasi bahwa kendala tersebut telah teratasi.

## 11. Pengumpulan Proyek melalui GitHub

Sebelum commit, pastikan file `.env` yang mengandung konfigurasi lokal dan folder `vendor/` tidak ikut diunggah. File SQL contoh, source code aplikasi, aset, `composer.json`, `composer.lock`, serta laporan ini dapat disertakan.

Jika folder `Tugas-dan-Projek-PBKK2026` telah menjadi repositori Git, buka terminal pada root repositori, kemudian jalankan:

```powershell
git status
git add Pertemuan-10
git diff --cached --stat
git commit -m "Pertemuan 10 - Implementasi MVC Homepage ShopEase"
git push
```

Periksa daftar file yang akan di-commit sebelum menjalankan commit. Perintah push mengasumsikan remote dan branch tujuan sudah dikonfigurasi.

## 12. Kesimpulan

Praktikum Pertemuan 10 menghasilkan fondasi aplikasi toko online ShopEase dengan penerapan CodeIgniter 4 dan arsitektur MVC. Model mengelola akses data kategori serta produk, Controller mengatur alur request, dan View menyajikan informasi kepada pengguna melalui halaman awal, katalog, serta detail produk. Penggunaan layout dan partial View mengurangi pengulangan kode sekaligus mempermudah pengembangan antarmuka.

Implementasi ini masih berfokus pada pembacaan serta penyajian data. Fitur CRUD lengkap, autentikasi, otorisasi, dan transaksi penjualan menjadi ruang lingkup pengembangan berikutnya. Dengan demikian, ShopEase dapat dikembangkan secara bertahap tanpa mengubah prinsip pemisahan tanggung jawab pada arsitektur MVC.
