# Laporan Proyek Toko Online
## Implementasi CodeIgniter 4 dan Template SB Admin 2

**Nama:** Ananda Faris Ghazi Ramadhan  
**Program Studi:** Teknik Informatika  
**Universitas:** Institut Teknologi Sepuluh Nopember (ITS)  
**Mata Kuliah:** Pemrograman Berbasis Kerangka Kerja (PBKK)

---

## Daftar Isi

1. [Pendahuluan](#1-pendahuluan)
2. [Tujuan Proyek](#2-tujuan-proyek)
3. [Teknologi yang Digunakan](#3-teknologi-yang-digunakan)
4. [Fitur dan Hak Akses](#4-fitur-dan-hak-akses)
5. [Arsitektur dan Struktur Proyek](#5-arsitektur-dan-struktur-proyek)
6. [Perancangan Database](#6-perancangan-database)
7. [Implementasi Fitur](#7-implementasi-fitur)
8. [Alur Transaksi](#8-alur-transaksi)
9. [Routing dan Keamanan](#9-routing-dan-keamanan)
10. [Instalasi dan Penggunaan](#10-instalasi-dan-penggunaan)
11. [Pengujian Sistem](#11-pengujian-sistem)
12. [Keterbatasan dan Pengembangan](#12-keterbatasan-dan-pengembangan)
13. [Kesimpulan](#13-kesimpulan)

## 1. Pendahuluan

Perkembangan teknologi informasi memungkinkan aktivitas jual beli dilakukan secara daring. Pengelolaan produk, persediaan barang, pesanan, dan pencatatan transaksi secara manual dapat menyulitkan administrator ketika jumlah data semakin besar. Oleh karena itu, diperlukan sistem toko online yang mampu mengintegrasikan katalog produk, pengelolaan stok, keranjang belanja, serta invoice penjualan dalam satu aplikasi.

Proyek Toko Online merupakan aplikasi berbasis web yang dikembangkan menggunakan framework CodeIgniter 4 dengan arsitektur Model-View-Controller (MVC). Tampilan aplikasi menggunakan template SB Admin 2, sedangkan penyimpanan data menggunakan MySQL/MariaDB. Aplikasi menyediakan akses bagi pelanggan dan administrator dengan fungsi yang berbeda sesuai tanggung jawab masing-masing.

## 2. Tujuan Proyek

- Menerapkan pola arsitektur MVC menggunakan CodeIgniter 4.
- Mengintegrasikan template SB Admin 2 ke dalam sistem berbasis web.
- Mengimplementasikan pengelolaan data produk dan kategori.
- Menyediakan katalog, pencarian, detail produk, keranjang belanja, serta checkout.
- Mengintegrasikan proses transaksi dengan pengelolaan persediaan dan invoice.
- Menerapkan autentikasi, registrasi, sesi, dan pembatasan akses berdasarkan role.
- Menyediakan dokumentasi instalasi serta skenario pengujian fungsional.

## 3. Teknologi yang Digunakan

| Teknologi | Fungsi |
|---|---|
| CodeIgniter 4.6.x | Framework PHP dan arsitektur MVC |
| PHP 8.1+ | Pemrosesan logika bisnis pada server |
| MySQL / MariaDB (InnoDB) | Penyimpanan data relasional dan transaksi |
| SB Admin 2 v4.1.4 | Template antarmuka dashboard dan toko |
| Bootstrap 4.6 | Komponen dan layout responsif |
| HTML, CSS, JavaScript | Implementasi antarmuka |
| Font Awesome | Ikon navigasi dan aksi |
| jQuery | Dependensi interaksi template |
| Composer | Manajemen dependensi PHP |
| XAMPP dan phpMyAdmin | Lingkungan pengembangan serta pengelolaan database |

Asset template disertakan di `public/assets/` sehingga tidak diperlukan instalasi npm.

## 4. Fitur dan Hak Akses

Sistem memiliki dua role: **admin** dan **customer** (pelanggan). Pengunjung yang belum login dapat mengakses katalog dan detail produk, serta login atau registrasi.

| Fitur | Pengunjung | Pelanggan | Admin |
|---|:---:|:---:|:---:|
| Katalog, pencarian, filter kategori | Ya | Ya | Ya |
| Detail produk | Ya | Ya | Ya |
| Login | Ya | — | — |
| Registrasi pelanggan | Ya | — | — |
| Logout | — | Ya | Ya |
| Dashboard administrator | — | — | Ya |
| Input, edit, unggah foto, nonaktifkan produk | — | — | Ya |
| Pengelolaan kategori | — | — | Ya |
| Penyesuaian stok dan riwayat stok | — | — | Ya |
| Tambah, detail, update, hapus item keranjang | — | Ya | — |
| Checkout COD atau transfer manual | — | Ya | — |
| Daftar, detail, dan cetak invoice | — | Milik sendiri | Semua |
| Konfirmasi pembayaran dan pembatalan invoice | — | — | Ya |

## 5. Arsitektur dan Struktur Proyek

### 5.1 Arsitektur MVC

- **Model:** Mengelola akses data pengguna, produk, dan kategori melalui database.
- **View:** Menampilkan halaman katalog, autentikasi, keranjang, dashboard, serta invoice dengan layout SB Admin 2.
- **Controller:** Menerima request, memvalidasi input, memproses logika bisnis, menggunakan model atau Query Builder, dan mengirim respons.
- **Filter:** Memeriksa sesi dan role sebelum request memasuki controller yang dilindungi.

```mermaid
flowchart LR
    U[Pengguna / Browser] --> R[Routing CI4]
    R --> F[Filter akses dan CSRF]
    F --> C[Controller]
    C --> M[Model / Query Builder]
    M <--> D[(MySQL / MariaDB)]
    C --> V[View SB Admin 2]
    V --> U
```

### 5.2 Struktur direktori utama

```text
TokoOnline_CI4/
├── app/
│   ├── Commands/
│   │   └── CreateAdmin.php
│   ├── Config/
│   │   ├── Routes.php
│   │   ├── Database.php
│   │   ├── Filters.php
│   │   └── Security.php
│   ├── Controllers/
│   │   ├── BaseController.php
│   │   ├── Auth.php
│   │   ├── Shop.php
│   │   ├── Cart.php
│   │   ├── Admin.php
│   │   └── Invoices.php
│   ├── Models/
│   │   ├── UserModel.php
│   │   ├── ProductModel.php
│   │   └── CategoryModel.php
│   ├── Filters/
│   │   ├── AdminFilter.php
│   │   └── CustomerFilter.php
│   ├── Helpers/
│   │   └── toko_helper.php
│   └── Views/
│       ├── layouts/
│       ├── auth/
│       ├── shop/
│       ├── admin/
│       └── invoices/
├── database/
│   ├── toko_online.sql
│   └── akun_demo_opsional.sql
├── public/
│   ├── assets/
│   ├── uploads/
│   └── index.php
├── writable/
├── .env.example
├── composer.json
├── README.md
├── TESTING.md
└── spark
```

### 5.3 Controller utama

| Controller | Tanggung jawab |
|---|---|
| `Auth.php` | Login, registrasi, verifikasi password, sesi dan logout |
| `Shop.php` | Katalog, filter kategori, pencarian dan detail produk |
| `Cart.php` | Pengelolaan keranjang, validasi stok, checkout dan pembuatan invoice |
| `Admin.php` | Dashboard, input dan update produk, kategori serta penyesuaian stok |
| `Invoices.php` | Daftar dan detail invoice, konfirmasi pembayaran dan pembatalan |
| `BaseController.php` | Konfigurasi dasar controller dan pemuatan helper |

## 6. Perancangan Database

Database menggunakan nama `toko_online` dengan enam tabel utama.

| Tabel | Kolom penting | Fungsi |
|---|---|---|
| `users` | id, name, email, password, role, created_at | Menyimpan akun dan hak akses |
| `categories` | id, name | Menyimpan kategori produk |
| `products` | id, category_id, name, description, price, stock, image, active | Menyimpan informasi produk dan stok |
| `invoices` | id, code, user_id, customer_name, recipient, address, phone, payment_method, status, total, created_at, paid_at | Menyimpan identitas transaksi dan pembayaran |
| `invoice_items` | id, invoice_id, product_id, product_name, unit_price, quantity, subtotal | Menyimpan rincian barang pada invoice |
| `stock_movements` | id, product_id, delta, reason, created_at | Mencatat perubahan stok barang |

### 6.1 Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    USERS ||--o{ INVOICES : membuat
    CATEGORIES ||--o{ PRODUCTS : mengelompokkan
    INVOICES ||--o{ INVOICE_ITEMS : memuat
    PRODUCTS ||--o{ INVOICE_ITEMS : tercatat
    PRODUCTS ||--o{ STOCK_MOVEMENTS : memiliki
```

Relasi menggunakan foreign key untuk menjaga integritas data. Produk dapat dinonaktifkan tanpa dihapus dari database agar referensi invoice sebelumnya tetap tersedia. Keranjang sementara disimpan dalam session, sehingga tidak memiliki tabel tersendiri.

Invoice menyimpan salinan nama dan harga produk pada waktu transaksi. Dengan demikian, pergantian harga atau nama produk berikutnya tidak mengubah riwayat penjualan.

## 7. Implementasi Fitur

### 7.1 Katalog dan Detail Produk

Halaman utama menampilkan produk aktif, harga, kategori, dan jumlah stok. Pengguna dapat mencari produk melalui kata kunci atau memilih kategori pada sidebar. Halaman detail menampilkan informasi produk secara lebih lengkap, termasuk deskripsi, foto apabila tersedia, dan pilihan jumlah yang akan dibeli.

### 7.2 Login, Registrasi, dan Logout

Pada registrasi, pelanggan memasukkan nama, email, password, dan konfirmasi password. Sistem memvalidasi input serta menolak email yang telah digunakan. Password disimpan dalam bentuk hash. Setiap registrasi publik memperoleh role customer.

Login memeriksa kecocokan email dan password. Jika berhasil, sistem menyimpan identitas dan role pengguna dalam session. Administrator diarahkan ke dashboard admin, sedangkan pelanggan diarahkan ke katalog. Logout menghancurkan session pengguna.

### 7.3 Dashboard Administrator

Dashboard menyajikan informasi mengenai jumlah produk aktif, produk dengan stok menipis (maksimal lima unit), jumlah invoice pending, pendapatan dari invoice lunas, dan invoice terbaru. Menu navigasi menyediakan akses ke pengelolaan data produk, kategori, stok, serta invoice penjualan.

### 7.4 Pengelolaan Produk

Administrator dapat menambah produk dengan nama, kategori, harga, deskripsi, stok awal, dan foto. Data produk dapat diperbarui melalui halaman edit. Foto produk menerima format JPG, PNG, dan WEBP dengan ukuran maksimal 2 MB.

Penghapusan produk dari katalog dilakukan melalui status nonaktif, bukan penghapusan fisik, agar data historis transaksi tetap terjaga.

### 7.5 Pengelolaan Kategori

Administrator dapat menambahkan, memperbarui, dan menghapus kategori yang tidak sedang digunakan produk. Kategori membantu pelanggan menemukan produk melalui filter katalog.

Kategori awal terdiri dari Elektronik, Pakaian Pria, Pakaian Wanita, Pakaian Anak-anak, dan Peralatan Olahraga.

### 7.6 Keranjang Belanja

Pelanggan dapat menambahkan produk, menentukan jumlah, melihat detail item, memperbarui kuantitas, serta menghapus item dari keranjang. Sistem memeriksa stok yang tersedia sebelum menyimpan perubahan jumlah.

Rumus perhitungan:

```text
Subtotal = Harga Satuan × Jumlah Barang
Total Belanja = Jumlah Seluruh Subtotal
```

### 7.7 Checkout dan Pembayaran

Pelanggan mengisi nama penerima, nomor telepon, alamat pengiriman, serta memilih metode COD atau transfer manual. Sistem memvalidasi data pengiriman dan menghitung ulang harga berdasarkan database. Setelah stok divalidasi, sistem mengurangi stok, mencatat pergerakan stok, dan membuat invoice berstatus pending dalam satu transaksi database.

Pembayaran bersifat simulasi/manual. Administrator menandai invoice lunas setelah pembayaran dikonfirmasi. Aplikasi tidak memproses dana atau melakukan transfer otomatis.

### 7.8 Invoice Penjualan

Invoice memuat kode transaksi, data pelanggan, rincian pengiriman, daftar barang, jumlah, harga satuan, subtotal, total, metode pembayaran, dan status. Pelanggan hanya dapat melihat invoice miliknya sendiri, sedangkan administrator dapat memeriksa seluruh invoice.

| Status | Keterangan |
|---|---|
| `pending` | Pesanan dibuat dan menunggu konfirmasi pembayaran |
| `paid` | Pembayaran telah dikonfirmasi administrator |
| `cancelled` | Pesanan pending dibatalkan dan stok barang dikembalikan |

Invoice dapat dicetak melalui fitur print browser.

### 7.9 Pengelolaan Stok

Administrator dapat menambah atau mengurangi stok dengan memasukkan nilai penyesuaian positif atau negatif serta alasannya. Sistem menolak perubahan yang menyebabkan stok di bawah nol atau melampaui batas yang ditentukan.

Setiap penyesuaian, pengurangan akibat checkout, serta pengembalian stok akibat pembatalan pesanan dicatat dalam tabel `stock_movements`.

## 8. Alur Transaksi

```mermaid
flowchart TD
    A[Login pelanggan] --> B[Pilih produk]
    B --> C[Masukkan ke keranjang]
    C --> D[Periksa dan checkout]
    D --> E{Stok mencukupi?}
    E -->|Tidak| C
    E -->|Ya| F[Kurangi stok dan buat invoice pending]
    F --> G{Tindakan administrator}
    G -->|Konfirmasi pembayaran| H[Invoice lunas]
    G -->|Batalkan pesanan pending| I[Kembalikan stok]
    I --> J[Invoice dibatalkan]
```

Sebagai ilustrasi, produk dengan harga Rp100.000 dan stok 10 dibeli sebanyak 3 unit. Total invoice menjadi Rp300.000 dan stok berkurang menjadi 7 setelah checkout berhasil. Jika administrator mengonfirmasi pembayaran, stok tetap 7. Jika invoice pending dibatalkan, stok kembali menjadi 10.

## 9. Routing dan Keamanan

### 9.1 Routing utama

| Method | URL | Fungsi |
|---|---|---|
| GET | `/` | Katalog produk |
| GET | `/produk/{id}` | Detail produk |
| GET/POST | `/login` | Form dan proses login |
| GET/POST | `/register` | Form dan proses registrasi |
| POST | `/logout` | Logout |
| GET | `/keranjang` | Daftar keranjang |
| GET | `/keranjang/detail/{id}` | Inspect item keranjang |
| POST | `/keranjang/tambah/{id}` | Tambah barang |
| POST | `/keranjang/update/{id}` | Ubah jumlah |
| POST | `/keranjang/hapus/{id}` | Hapus item |
| GET/POST | `/checkout` | Form dan proses checkout |
| GET | `/invoice/{id}` | Detail invoice pelanggan |
| GET | `/admin` | Dashboard admin |
| GET | `/admin/produk` | Daftar produk |
| GET/POST | `/admin/produk/tambah` | Form dan simpan produk |
| GET/POST | `/admin/produk/edit/{id}` | Form dan update produk |
| POST | `/admin/produk/status/{id}` | Ubah status produk |
| GET | `/admin/kategori` | Pengelolaan kategori |
| GET | `/admin/stok` | Informasi dan riwayat stok |
| POST | `/admin/stok/{id}` | Penyesuaian stok |
| GET | `/admin/invoice/{id}` | Detail invoice penjualan |
| POST | `/admin/invoice/{id}/bayar` | Konfirmasi pembayaran |
| POST | `/admin/invoice/{id}/batal` | Batalkan invoice pending |

### 9.2 Keamanan sistem

- Password hashing dengan `password_hash()` dan verifikasi dengan `password_verify()`.
- Regenerasi session ID ketika login.
- Pembatasan akses menggunakan AdminFilter dan CustomerFilter.
- Proteksi CSRF pada request yang mengubah data serta penggunaan metode POST.
- Validasi input, file unggahan, dan escaping keluaran.
- Pemeriksaan kepemilikan invoice pelanggan berdasarkan ID pengguna.
- Transaksi dan penguncian baris database pada checkout untuk mengurangi risiko penjualan melebihi stok.
- Penyimpanan konfigurasi database di file `.env` yang tidak diunggah ke repository.

Mekanisme ini merupakan keamanan dasar aplikasi latihan, bukan jaminan keamanan produksi.

## 10. Instalasi dan Penggunaan

### 10.1 Persiapan

Siapkan PHP 8.1 atau lebih baru, Composer, MySQL/MariaDB, serta XAMPP apabila menggunakan Windows. Pastikan ekstensi PHP intl, mbstring, mysqli, dan fileinfo aktif.

Ekstrak paket proyek, buka folder `TokoOnline_CI4` dengan VS Code, kemudian jalankan:

```powershell
composer install --no-dev
Copy-Item .env.example .env
```

### 10.2 Import database

1. Aktifkan Apache dan MySQL di XAMPP.
2. Buka http://localhost/phpmyadmin.
3. Import `database/toko_online.sql`.
4. Import `database/akun_demo_opsional.sql` apabila ingin menguji akun demo.

Sesuaikan file `.env`:

```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'
app.indexPage = ''
database.default.hostname = localhost
database.default.database = toko_online
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

### 10.3 Menjalankan aplikasi

```powershell
php spark serve
```

Akses http://localhost:8080/ atau http://localhost:8080/admin setelah login administrator.

### 10.4 Akun demo

| Role | Email | Password |
|---|---|---|
| Administrator | admin@toko.test | Admin123! |
| Pelanggan | user@toko.test | User123! |

Akun tersebut hanya diperuntukkan bagi demo lokal dan tersedia setelah import SQL opsional. Admin baru juga dapat dibuat melalui `php spark toko:admin admin@toko.test` pada database yang belum memiliki email tersebut. Jangan gunakan kredensial demo pada produksi.

### 10.5 Publikasi ke GitHub

Setelah pengujian lokal, buka terminal pada folder proyek:

```powershell
git init
git add .
git commit -m "Implementasi toko online CodeIgniter 4"
git branch -M main
git remote add origin https://github.com/USERNAME/NAMA-REPOSITORY.git
git push -u origin main
```

Ganti URL dengan repository milik sendiri. Jika repository sudah memiliki remote, periksa dengan `git remote -v` sebelum mengubahnya. Pastikan `.env`, folder dependensi `vendor/` root, file session/log, dan unggahan pribadi tidak ikut terunggah. Asset SB Admin 2 dalam `public/assets/` tetap diperlukan.

## 11. Pengujian Sistem

Pengujian yang direncanakan menggunakan metode black-box, dengan memeriksa kesesuaian hasil dari setiap input dan aksi pengguna.

### 11.1 Pemeriksaan yang sudah dilakukan

| Pemeriksaan | Hasil |
|---|---|
| Lint PHP terhadap 84 file di app dan public | Lolos pemeriksaan sintaks |
| Pemeriksaan referensi route, controller, dan view | Referensi ditemukan |
| Verifikasi hash password akun demo | Kedua hash sesuai password demo |

### 11.2 Skenario pengujian fungsional

| No. | Skenario | Hasil yang diharapkan | Status |
|---:|---|---|---|
| 1 | Buka katalog dan filter kategori | Produk sesuai kategori tampil | Belum diuji runtime |
| 2 | Buka detail produk | Data produk tampil benar | Belum diuji runtime |
| 3 | Registrasi pelanggan baru dan email duplikat | Akun baru tersimpan; duplikat ditolak | Belum diuji runtime |
| 4 | Login dengan password benar/salah | Login valid berhasil; password salah ditolak | Belum diuji runtime |
| 5 | Pelanggan membuka halaman admin | Akses ditolak (403) | Belum diuji runtime |
| 6 | Tambah, update, inspect dan hapus item keranjang | Isi keranjang serta subtotal sesuai | Belum diuji runtime |
| 7 | Tambah barang melebihi stok | Jumlah ditolak | Belum diuji runtime |
| 8 | Checkout dengan stok cukup | Invoice pending dibuat, stok berkurang, keranjang kosong | Belum diuji runtime |
| 9 | Pelanggan mengakses invoice milik akun lain | Akses ditolak (404) | Belum diuji runtime |
| 10 | Admin menambah dan mengedit produk | Perubahan tampil pada katalog | Belum diuji runtime |
| 11 | Admin menonaktifkan produk | Produk tersembunyi, riwayat invoice tetap tersedia | Belum diuji runtime |
| 12 | Admin mengelola kategori | Perubahan kategori tersimpan sesuai aturan relasi | Belum diuji runtime |
| 13 | Admin menambah/mengurangi stok | Stok dan riwayat perubahan diperbarui | Belum diuji runtime |
| 14 | Mengurangi stok melewati nol | Perubahan ditolak | Belum diuji runtime |
| 15 | Admin mengonfirmasi pembayaran | Invoice menjadi lunas tanpa mengurangi stok lagi | Belum diuji runtime |
| 16 | Admin membatalkan invoice pending | Status dibatalkan dan stok kembali tepat satu kali | Belum diuji runtime |
| 17 | Membatalkan invoice lunas | Aksi ditolak | Belum diuji runtime |
| 18 | Cetak invoice | Invoice ditampilkan pada dialog cetak | Belum diuji runtime |
| 19 | Logout dan mengakses halaman terlindungi | Pengguna diarahkan untuk login kembali | Belum diuji runtime |
| 20 | POST tanpa token CSRF | Request ditolak | Belum diuji runtime |
| 21 | Dua pelanggan checkout stok terakhir | Hanya transaksi dengan stok mencukupi yang berhasil | Belum diuji runtime |
| 22 | Unggah file PHP sebagai foto | File ditolak | Belum diuji runtime |

Checklist yang lebih terperinci tersedia pada `TESTING.md` dalam paket proyek. Pemeriksaan sintaks tidak membuktikan bahwa seluruh fitur bekerja ketika aplikasi dijalankan. Pengujian integrasi database dan browser masih harus dilakukan pada instalasi lokal.

## 12. Keterbatasan dan Pengembangan

- Pembayaran masih berupa COD dan transfer manual; belum terintegrasi dengan payment gateway seperti Midtrans.
- Belum tersedia fitur pelacakan pengiriman, perhitungan ongkir, atau pajak.
- Keranjang disimpan dalam session, bukan database permanen.
- Belum tersedia reset password dan verifikasi email.
- Invoice yang sudah lunas belum mendukung refund.
- Penggunaan produksi memerlukan HTTPS, pengaturan sesi dan rate limiting tambahan, backup database, audit keamanan, serta pengujian transaksi dan integrasi yang menyeluruh.

## 13. Kesimpulan

Proyek Toko Online mengimplementasikan aplikasi perdagangan elektronik sederhana dengan memanfaatkan framework CodeIgniter 4, template SB Admin 2, dan database MySQL/MariaDB. Sistem mengintegrasikan pengelolaan produk, kategori, stok, autentikasi, keranjang belanja, checkout, dan invoice melalui pemisahan akses administrator dan pelanggan.

Penerapan arsitektur MVC membantu memisahkan tanggung jawab antara pengelolaan data, logika aplikasi, dan antarmuka. Transaksi database serta pencatatan riwayat stok dirancang untuk menjaga konsistensi pesanan dan persediaan. Dengan pengujian runtime lebih lanjut, proyek dapat menjadi dasar pengembangan sistem toko online yang lebih lengkap.

## Referensi

- [Dokumentasi CodeIgniter 4](https://codeigniter4.github.io/userguide/)
- [SB Admin 2 — Start Bootstrap (v4.1.4)](https://github.com/StartBootstrap/startbootstrap-sb-admin-2/tree/v4.1.4)
- [Dokumentasi Bootstrap 4](https://getbootstrap.com/docs/4.6/)
- [Composer](https://getcomposer.org/)
- [Dokumentasi MySQL](https://dev.mysql.com/doc/)
