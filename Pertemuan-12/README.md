# Laporan Praktikum Pertemuan 12 — Implementasi CRUD pada ShopEase

**Nama:** Ananda Faris Ghazi Ramadhan  
**Departemen:** Teknik Informatika  
**Institusi:** Institut Teknologi Sepuluh Nopember (ITS)  
**Mata Kuliah:** Web Framework  
**Topik:** CRUD Kategori dan Produk menggunakan CodeIgniter 4

## 1. Pendahuluan

ShopEase merupakan aplikasi toko online berbasis web yang dikembangkan menggunakan CodeIgniter 4 dan MySQL. Pada Pertemuan 10, aplikasi telah dikembangkan dengan modul homepage, katalog, pencarian, dan detail produk. Pertemuan 11 menambahkan registrasi, login, logout, session, serta pembatasan akses berdasarkan role administrator dan customer.

Pada Pertemuan 12, pengembangan dilanjutkan dengan implementasi CRUD (Create, Read, Update, Delete) untuk kategori dan produk. Modul ini memungkinkan administrator mengelola data toko secara langsung melalui antarmuka web, tanpa harus mengubah data secara manual menggunakan phpMyAdmin. Data produk di dashboard administrator terintegrasi dengan katalog yang diakses pelanggan.

## 2. Tujuan Praktikum

1. Memahami konsep Create, Read, Update, dan Delete dalam aplikasi web.
2. Mengimplementasikan pengelolaan data kategori dan produk berbasis MVC.
3. Menggunakan model CodeIgniter 4 untuk mengakses database MySQL.
4. Mengelola relasi kategori dan produk serta menjaga konsistensi data.
5. Menerapkan validasi input, pengelolaan stok, harga, status, dan upload gambar.
6. Mengintegrasikan CRUD dengan autentikasi dan otorisasi administrator.
7. Mengintegrasikan perubahan produk dengan katalog pelanggan.

## 3. Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| CodeIgniter 4 | Framework PHP, routing, MVC, validasi, filter, session |
| PHP | Pemrosesan logika aplikasi di server |
| MySQL/MariaDB | Penyimpanan data kategori, produk, dan pengguna |
| HTML, CSS, Bootstrap 5 | Antarmuka web dan desain responsif |
| JavaScript | Konfirmasi penghapusan pada antarmuka |
| Composer | Instalasi framework dan dependensi untuk proyek baru |
| phpMyAdmin | Pengelolaan dan pemeriksaan database |
| Visual Studio Code | Penyuntingan source code |

## 4. Fitur Aplikasi

| Modul | Fitur | Hak akses |
|---|---|---|
| Homepage | Kategori, produk terbaru dan terlaris | Publik |
| Katalog | Daftar produk, pencarian, filter, pengurutan, pagination, detail | Publik |
| Autentikasi | Registrasi, login, logout | Sesuai status login |
| Dashboard | Ringkasan produk, kategori dan customer | Admin |
| CRUD kategori | Tambah, tampil, ubah, hapus kategori | Admin |
| CRUD produk | Tambah, tampil, ubah, hapus produk | Admin |
| Pengelolaan stok | Mengubah jumlah persediaan produk | Admin |
| Pengelolaan foto | Upload dan penggantian gambar produk | Admin |
| Status produk | Mengatur produk aktif/nonaktif | Admin |
| Akun customer | Menampilkan informasi akun pelanggan | Customer |

Fitur keranjang, checkout, pembayaran, dan pemesanan tidak termasuk cakupan modul Pertemuan 12.

## 5. Arsitektur Model-View-Controller

Aplikasi menerapkan arsitektur MVC untuk memisahkan pengelolaan data, logika pemrosesan, dan tampilan. Request dari browser diterima oleh routing. Filter memeriksa hak akses sebelum controller memvalidasi data dan berinteraksi dengan model. Model berkomunikasi dengan database, sementara view menampilkan hasil kepada pengguna.

```mermaid
flowchart TD
    A[Browser Administrator] --> B[Routes]
    B --> C[Filter Role Admin]
    C -->|Diizinkan| D[Controller]
    C -->|Ditolak| E[Login atau HTTP 403]
    D --> F[Validasi Input]
    F -->|Valid| G[Model]
    F -->|Tidak valid| H[Form dan Pesan Error]
    G <--> I[(db_shopease)]
    D --> J[View atau Redirect]
    I --> K[Katalog Publik]
```

- **Model:** bertanggung jawab atas akses ke tabel database.
- **View:** menyajikan tabel, formulir, navigasi, dan pesan status.
- **Controller:** menghubungkan request, validasi, model, dan view.
- **Filter:** membatasi akses halaman CRUD hanya untuk administrator.

## 6. Struktur Proyek

```text
app/
├── Config/
│   ├── Routes.php
│   └── Filters.php
├── Controllers/
│   ├── Admin/
│   │   ├── CategoryController.php
│   │   └── ProductController.php
│   ├── AdminController.php
│   ├── AuthController.php
│   ├── AccountController.php
│   ├── HomeController.php
│   └── ProductController.php
├── Models/
│   ├── CategoryModel.php
│   ├── ProductModel.php
│   └── UserModel.php
├── Filters/
│   ├── GuestFilter.php
│   └── RoleFilter.php
└── Views/
    ├── admin/
    │   ├── dashboard.php
    │   ├── menu.php
    │   ├── categories/
    │   │   ├── index.php
    │   │   └── form.php
    │   └── products/
    │       ├── index.php
    │       └── form.php
    ├── frontend/
    ├── auth/
    ├── account/
    ├── layouts/
    └── partials/
public/
├── assets/
│   ├── css/shop.css
│   └── img/catalog.png
└── uploads/products/.htaccess
database/
├── db_shopease.sql
└── db_shopease_auth.sql
```

Struktur di atas menunjukkan file terkait ShopEase, bukan seluruh kerangka aplikasi CI4. Controller produk publik berbeda dengan controller produk admin yang berada dalam namespace `App\Controllers\Admin`.

## 7. Implementasi Database

Modul CRUD menggunakan kembali database `db_shopease` dari Pertemuan 11. Tidak diperlukan penambahan tabel atau perubahan skema database selama struktur tabel sebelumnya masih sesuai.

### 7.1 Tabel categories

| Kolom | Tipe data | Keterangan |
|---|---|---|
| id | INT UNSIGNED | Primary key, auto increment |
| name | VARCHAR(100) | Nama kategori |
| slug | VARCHAR(120) | Identitas URL unik |

### 7.2 Tabel products

| Kolom | Tipe data | Keterangan |
|---|---|---|
| id | INT UNSIGNED | Primary key, auto increment |
| category_id | INT UNSIGNED | Foreign key ke categories.id |
| name | VARCHAR(150) | Nama produk |
| slug | VARCHAR(180) | Identitas URL unik |
| description | TEXT | Deskripsi produk |
| price | DECIMAL(12,2) UNSIGNED | Harga produk |
| stock | INT UNSIGNED | Jumlah stok, default 0 |
| image | VARCHAR(255) | Nama file foto, default kosong |
| status | ENUM('active','inactive') | Status produk, default active |
| created_at | DATETIME | Waktu pembuatan |
| sold_count | INT UNSIGNED | Jumlah terjual, default 0 |

Tabel `users` yang digunakan untuk autentikasi memiliki kolom id, name, email, password_hash, role, created_at, dan updated_at. Role membedakan administrator dan customer.

### 7.3 Relasi database

```mermaid
erDiagram
    CATEGORIES ||--o{ PRODUCTS : memiliki
    CATEGORIES {
        int id PK
        varchar name
        varchar slug UK
    }
    PRODUCTS {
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

Relasi antara kategori dan produk adalah one-to-many. Satu kategori dapat memiliki banyak produk, sedangkan satu produk terhubung ke satu kategori. Penghapusan kategori yang masih digunakan oleh produk ditolak untuk menjaga integritas referensial.

## 8. Implementasi CRUD

### 8.1 Create — Menambahkan Data

Administrator mengisi formulir kategori atau produk. Data dikirim melalui request POST, divalidasi pada server, kemudian disimpan menggunakan method `insert()` pada model. Untuk data baru, slug dibuat secara otomatis dari nama dan diberikan akhiran angka apabila slug tersebut telah digunakan.

Pada produk, administrator dapat memilih kategori, memasukkan nama, harga, stok, deskripsi, status, dan foto opsional.

### 8.2 Read — Menampilkan Data

Kategori ditampilkan berdasarkan nama. Produk pada halaman administrator ditampilkan bersama nama kategori melalui JOIN, diurutkan berdasarkan ID terbaru, dan dibagi menjadi 15 produk per halaman.

```php
$model = new ProductModel();
$products = $model->select('products.*, categories.name AS category_name')
    ->join('categories', 'categories.id = products.category_id')
    ->orderBy('products.id', 'DESC')
    ->paginate(15);
```

Data diteruskan ke view admin, sehingga administrator dapat melihat informasi produk dan memilih aksi edit atau hapus.

### 8.3 Update — Mengubah Data

Controller mengambil data berdasarkan ID dan menampilkannya pada formulir edit. Setelah administrator mengirim formulir, input divalidasi kembali dan disimpan melalui method `update()`.

Slug lama dipertahankan agar tautan produk atau kategori yang sudah tersedia tetap berfungsi. Jika foto baru tidak diunggah, foto yang lama tetap digunakan.

### 8.4 Delete — Menghapus Data

Penghapusan menggunakan request POST dan token CSRF, disertai konfirmasi pada antarmuka.

Kategori yang memiliki produk tidak dapat dihapus. Controller mengecek jumlah produk terkait sebelum menjalankan penghapusan.

```php
if ((new ProductModel())->where('category_id', $id)->countAllResults() > 0) {
    return redirect()->to(site_url('admin/categories'))
        ->with('error', 'Kategori masih digunakan oleh produk.');
}
```

Produk dapat dihapus dari database. Foto hasil upload modul ini juga dibersihkan apabila tidak direferensikan lagi oleh produk lain, sedangkan aset gambar bawaan dipertahankan. Penghapusan fisik bersifat permanen; status nonaktif dapat digunakan apabila produk hanya perlu disembunyikan dari pelanggan.

### 8.5 Routing

| Metode | URL | Method controller |
|---|---|---|
| GET | /admin/categories | index() |
| GET | /admin/categories/new | create() |
| POST | /admin/categories | store() |
| GET | /admin/categories/{id}/edit | edit(id) |
| POST | /admin/categories/{id}/update | update(id) |
| POST | /admin/categories/{id}/delete | delete(id) |
| GET | /admin/products | index() |
| GET | /admin/products/new | create() |
| POST | /admin/products | store() |
| GET | /admin/products/{id}/edit | edit(id) |
| POST | /admin/products/{id}/update | update(id) |
| POST | /admin/products/{id}/delete | delete(id) |

Semua route CRUD berada dalam grup `admin` dengan filter `role:admin`. Auto-routing dinonaktifkan untuk mencegah akses method melalui route otomatis yang tidak memiliki filter.

### 8.6 Fungsi File Utama

| File | Tanggung jawab |
|---|---|
| Admin/CategoryController.php | CRUD kategori, validasi nama, slug, dan pengecekan relasi |
| Admin/ProductController.php | CRUD produk, validasi, upload, pagination, dan penanganan foto |
| CategoryModel.php | Akses database kategori |
| ProductModel.php | Akses database produk dan query katalog aktif |
| Routes.php | Mendefinisikan URL, metode HTTP, controller dan filter |
| Filters.php | Mendaftarkan filter autentikasi, role dan CSRF global |
| RoleFilter.php | Memeriksa hak akses pengguna dari session dan database |
| admin/menu.php | Menampilkan navigasi pengelolaan admin |
| admin/categories/index.php | Menampilkan tabel kategori |
| admin/categories/form.php | Form tambah dan edit kategori |
| admin/products/index.php | Menampilkan tabel produk |
| admin/products/form.php | Form tambah dan edit produk |
| admin/dashboard.php | Statistik toko dan tautan pengelolaan |
| partials/flash.php | Menampilkan pesan sukses, gagal dan validasi |
| shop.css | Desain antarmuka CRUD |

## 9. Validasi dan Keamanan

| Aspek | Implementasi |
|---|---|
| Kategori | Nama wajib, maksimal 100 karakter, pemeriksaan nama duplikat |
| Nama produk | Wajib, maksimal 150 karakter |
| Kategori produk | ID kategori wajib valid dan tersedia |
| Deskripsi | Wajib, maksimal 10.000 karakter |
| Harga | Tidak negatif, maksimal 10 digit bilangan bulat dan 2 desimal |
| Stok | Bilangan bulat tidak negatif, sesuai kapasitas INT UNSIGNED |
| Status | Hanya active atau inactive |
| Foto | Opsional, JPG/JPEG, PNG atau WebP, maksimal 2 MB |
| File upload | Validasi tipe gambar, MIME, ekstensi, ukuran dan nama acak |
| Otorisasi | Role admin wajib untuk route CRUD |
| CSRF | Token pada formulir POST dan filter global |
| XSS | Escaping data yang ditampilkan pada view |
| Relasi data | Kategori yang masih digunakan produk tidak boleh dihapus |

Apabila upload baru berhasil tetapi penyimpanan data gagal, controller berupaya membersihkan file baru. Jika pembaruan produk berhasil, file lama hasil upload modul dibersihkan bila tidak digunakan lagi. Folder upload harus dapat ditulis oleh PHP dan dikonfigurasi sebagai lokasi file statis, tanpa eksekusi skrip.

## 10. Integrasi dengan Katalog Pelanggan

Data yang ditambahkan atau diperbarui administrator dibaca oleh model katalog melalui database yang sama. Produk berstatus `active` dapat ditampilkan pada katalog, homepage, dan halaman detail publik sesuai query masing-masing; produk berstatus `inactive` tidak ditampilkan.

Perubahan harga dan stok akan digunakan oleh halaman publik. Produk aktif dengan stok nol tetap dapat tampil dengan informasi ketersediaan yang sesuai. Modul ini belum mengurangi stok secara otomatis melalui transaksi penjualan karena checkout belum diimplementasikan.

## 11. Instalasi dan Cara Menjalankan

### 11.1 Jika melanjutkan proyek Pertemuan 11

1. Backup folder proyek serta database melalui phpMyAdmin.
2. Ekstrak paket ShopEase CRUD.
3. Salin isi folder app dan public ke proyek CI4 yang sudah tersedia.
4. Jika Routes.php, Filters.php, dashboard atau CSS telah dikustomisasi, gabungkan perubahan yang diperlukan daripada menimpa modifikasi lokal.
5. Pertahankan file .env yang sudah berfungsi.
6. Pastikan folder public/uploads/products dapat ditulis oleh PHP.

**Tidak perlu mengimpor ulang SQL** apabila categories, products dan users sudah tersedia dengan skema yang sesuai. File db_shopease.sql berisi INSERT data contoh sehingga impor ulang dapat menimbulkan duplikasi atau konflik primary key.

### 11.2 Jika memulai proyek baru

Jika belum memiliki CI4, buat proyek:

```bash
composer create-project codeigniter4/appstarter shopease
cd shopease
```

Salin app, public, dan database dari paket ke folder proyek. Paket modul bukan instalasi framework lengkap. Untuk database baru, import file SQL berikut secara berurutan:

1. database/db_shopease.sql
2. database/db_shopease_auth.sql

Salin file env bawaan menjadi .env dan sesuaikan pengaturan server lokal:

```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'
database.default.hostname = localhost
database.default.database = db_shopease
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
security.csrfProtection = 'session'
```

Gunakan username, password, dan port yang sesuai dengan konfigurasi MySQL sendiri.

### 11.3 Menjalankan proyek

```bash
php spark routes
php spark serve
```

| Halaman | URL |
|---|---|
| Homepage | http://localhost:8080/ |
| Katalog | http://localhost:8080/products |
| Registrasi | http://localhost:8080/register |
| Login | http://localhost:8080/login |
| Dashboard | http://localhost:8080/admin/dashboard |
| Data kategori | http://localhost:8080/admin/categories |
| Data produk | http://localhost:8080/admin/products |

Login dengan akun administrator dari Pertemuan 11. Untuk instalasi baru, registrasikan akun melalui halaman register lalu tetapkan role admin melalui phpMyAdmin:

```sql
UPDATE users
SET role = 'admin'
WHERE email = 'admin@example.com';
```

Ganti email dengan akun milik sendiri. Tidak ada password default dalam paket. Lakukan logout dan login kembali setelah role diubah.

## 12. Pengujian Fungsional

Tabel berikut merupakan skenario dan hasil yang diharapkan. Pengujian runtime pada instalasi PHP dan MySQL lokal belum dikonfirmasi.

| No. | Skenario pengujian | Hasil yang diharapkan | Status |
|---|---|---|---|
| 1 | Login sebagai administrator | Dashboard dapat diakses | Belum diverifikasi |
| 2 | Tambah kategori valid | Kategori tersimpan dan tampil pada daftar | Belum diverifikasi |
| 3 | Tambah kategori tanpa nama | Validasi menolak data | Belum diverifikasi |
| 4 | Edit nama kategori | Nama berubah dan slug tetap | Belum diverifikasi |
| 5 | Hapus kategori berisi produk | Penghapusan ditolak | Belum diverifikasi |
| 6 | Hapus kategori kosong | Kategori terhapus | Belum diverifikasi |
| 7 | Tambah produk dengan data valid | Produk tersimpan | Belum diverifikasi |
| 8 | Upload foto valid | Gambar produk tampil | Belum diverifikasi |
| 9 | Upload file selain gambar atau di atas 2 MB | File ditolak | Belum diverifikasi |
| 10 | Edit harga dan stok | Data produk diperbarui | Belum diverifikasi |
| 11 | Edit tanpa foto baru | Foto sebelumnya tetap digunakan | Belum diverifikasi |
| 12 | Masukkan harga atau stok negatif | Validasi menolak data | Belum diverifikasi |
| 13 | Nonaktifkan produk | Produk tidak tampil pada katalog publik | Belum diverifikasi |
| 14 | Hapus produk | Produk hilang dari database dan katalog | Belum diverifikasi |
| 15 | Guest membuka halaman CRUD | Redirect ke login | Belum diverifikasi |
| 16 | Customer membuka halaman CRUD admin | HTTP 403 | Belum diverifikasi |
| 17 | Request POST tanpa CSRF valid | Request ditolak | Belum diverifikasi |
| 18 | Logout lalu mengakses halaman CRUD | Harus login kembali | Belum diverifikasi |

Integritas arsip ZIP telah diperiksa saat pembuatan paket. Pemeriksaan tersebut tidak menggantikan pengujian fungsional di browser dan database.

## 13. Kendala dan Solusi

| Kendala potensial | Solusi |
|---|---|
| Route 404 | Periksa Routes.php dan jalankan php spark routes |
| Gagal koneksi database | Periksa host, nama database, username, password dan port pada .env |
| Error duplicate entry saat import | Jangan impor ulang data awal jika tabel sudah berisi data |
| Halaman admin menampilkan HTTP 403 | Pastikan akun mempunyai role admin, kemudian login ulang |
| Foto produk tidak tersimpan | Periksa tipe file, ukuran dan izin folder public/uploads/products |
| Kategori tidak dapat dihapus | Pindahkan atau hapus produk terkait terlebih dahulu |
| Produk tidak tampil pada katalog | Periksa status produk, kategori dan filter katalog |
| Request POST ditolak | Periksa token CSRF, session dan muat ulang formulir |

## 14. Kesimpulan

Pada Pertemuan 12, ShopEase dikembangkan dengan modul CRUD kategori dan produk yang terintegrasi dengan sistem autentikasi sebelumnya. Modul memungkinkan administrator mengelola data, foto, harga, stok, serta status produk melalui antarmuka web. Penerapan pola MVC, validasi server-side, filter role, CSRF, dan relasi database mendukung pengelolaan data yang terstruktur dan menjaga konsistensi informasi pelanggan. Pengembangan ini menjadi fondasi bagi modul keranjang, checkout dan transaksi pada tahap berikutnya. Keberhasilan operasi sistem perlu dipastikan melalui pengujian fungsional di lingkungan lokal.

## Referensi

- CodeIgniter 4 User Guide: https://codeigniter.com/user_guide/
- Dokumentasi internal ShopEase Pertemuan 11 dan paket implementasi CRUD Pertemuan 12.
