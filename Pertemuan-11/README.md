# Laporan Praktikum Pertemuan 11 — Sistem Autentikasi ShopEase

**Nama:** Ananda Faris Ghazi Ramadhan  
**Departemen:** Teknik Informatika  
**Institusi:** Institut Teknologi Sepuluh Nopember (ITS)  
**Topik:** Implementasi Registrasi, Login, Logout, dan Role-Based Access Control dengan CodeIgniter 4

## 1. Pendahuluan

ShopEase merupakan aplikasi toko online berbasis web yang dikembangkan menggunakan framework CodeIgniter 4 dan arsitektur Model-View-Controller (MVC). Pada Pertemuan 10, proyek ini berfokus pada pembuatan landing page, katalog, pencarian, kategori, dan detail produk. Pada Pertemuan 11, aplikasi dikembangkan dengan menambahkan sistem autentikasi yang memungkinkan pengguna membuat akun, masuk, keluar, serta mengakses halaman sesuai dengan hak aksesnya.

Implementasi autentikasi bertujuan untuk membedakan pengunjung yang belum masuk, pengguna berperan customer, dan administrator. Dengan demikian, halaman yang bersifat privat tidak dapat diakses oleh pengguna yang tidak memiliki izin.

## 2. Tujuan Praktikum

1. Mengimplementasikan registrasi pengguna dan validasi data.
2. Mengimplementasikan proses login menggunakan email dan password.
3. Memanfaatkan session untuk menyimpan status autentikasi.
4. Mengimplementasikan logout untuk menghapus session pengguna.
5. Menerapkan pembatasan halaman berdasarkan role admin dan customer menggunakan filter CI4.
6. Mengintegrasikan autentikasi dengan landing page ShopEase dari Pertemuan 10.
7. Menerapkan pengamanan dasar berupa hashing password, CSRF, dan regenerasi ID session.

## 3. Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| CodeIgniter 4 | Framework PHP dengan arsitektur MVC, routing, validation, session, dan filter |
| PHP | Logika aplikasi sisi server |
| MySQL/MariaDB | Penyimpanan data pengguna, kategori, dan produk |
| HTML | Struktur tampilan |
| Bootstrap 5 dan CSS lokal | Tampilan dan responsivitas antarmuka |
| Composer | Instalasi framework dan dependensi |
| phpMyAdmin | Pengelolaan database lokal |

## 4. Fitur Aplikasi

| Fitur | Deskripsi |
|---|---|
| Homepage | Menampilkan kategori, produk terbaru, dan produk terlaris |
| Katalog produk | Menampilkan daftar produk, pencarian, filter kategori, pengurutan, dan pagination |
| Detail produk | Menampilkan nama, foto, harga, stok, dan deskripsi produk |
| Registrasi | Membuat akun customer dengan nama, email, dan password |
| Login | Memverifikasi email dan password, membuat session, dan mengarahkan pengguna berdasarkan role |
| Logout | Mengakhiri session pengguna melalui request POST |
| Halaman akun | Menampilkan identitas pengguna customer |
| Dashboard admin | Menampilkan jumlah produk, kategori, dan customer |
| Pembatasan akses | Mengarahkan guest ke halaman login dan menolak role yang tidak sesuai dengan HTTP 403 |
| Navbar dinamis | Menampilkan Masuk/Daftar atau Akun/Dashboard dan Keluar sesuai session |

## 5. Arsitektur MVC

Pada ShopEase, request dari browser dipetakan oleh Routes ke controller. Controller melakukan validasi dan berinteraksi dengan model. Model mengakses database, sedangkan view menampilkan data kepada pengguna. Filter bertugas memeriksa hak akses sebelum controller halaman privat dijalankan.

```mermaid
flowchart TD
    A[Browser] --> B[Routes]
    B --> C[Filter autentikasi dan role]
    C --> D[Controller]
    D --> E[Model]
    E <--> F[(MySQL)]
    D --> G[View]
    G --> A
    C --> H[Redirect login atau HTTP 403]
```

Untuk halaman publik, request dapat diteruskan kepada controller tanpa filter pembatasan role. Filter CSRF global tetap melindungi request yang mengubah data.

## 6. Struktur File

```text
app/
├── Config/
│   ├── Routes.php
│   └── Filters.php
├── Controllers/
│   ├── HomeController.php
│   ├── ProductController.php
│   ├── AuthController.php
│   ├── AccountController.php
│   └── AdminController.php
├── Models/
│   ├── CategoryModel.php
│   ├── ProductModel.php
│   └── UserModel.php
├── Filters/
│   ├── GuestFilter.php
│   └── RoleFilter.php
└── Views/
    ├── frontend/
    │   ├── home.php
    │   ├── catalog.php
    │   └── detail.php
    ├── auth/
    │   ├── login.php
    │   └── register.php
    ├── account/index.php
    ├── admin/dashboard.php
    ├── errors/forbidden.php
    ├── layouts/frontend.php
    └── partials/
        ├── navbar.php
        ├── footer.php
        ├── product_card.php
        ├── product_image.php
        └── flash.php

public/assets/
├── css/shop.css
└── img/catalog.png

database/
├── db_shopease.sql
└── db_shopease_auth.sql
```

Struktur ini menunjukkan file modul ShopEase, bukan seluruh file bawaan framework CI4. Paket autentikasi bersifat kumulatif: file homepage yang diperlukan sudah disertakan. Tidak perlu menyalin file tambahan dari ZIP Pertemuan 10.

## 7. Implementasi Database

Database `db_shopease` terdiri atas tiga tabel utama:

| Tabel | Fungsi |
|---|---|
| categories | Menyimpan kategori produk |
| products | Menyimpan informasi produk dan relasi kategori |
| users | Menyimpan identitas, hash password, dan role pengguna |

Struktur tabel `users`:

| Kolom | Tipe data | Keterangan |
|---|---|---|
| id | INT UNSIGNED | Primary key, auto increment |
| name | VARCHAR(100) | Nama pengguna |
| email | VARCHAR(191) | Email unik |
| password_hash | VARCHAR(255) | Hash password |
| role | ENUM('admin','customer') | Default customer |
| created_at | DATETIME | Waktu data dibuat |
| updated_at | DATETIME | Waktu data diperbarui |

Akun admin dan customer disimpan dalam satu tabel. Perbedaan hak akses ditentukan oleh kolom role. File autentikasi SQL membuat tabel users tanpa menghapus data produk atau kategori.

## 8. Implementasi Sistem Autentikasi

### 8.1 Registrasi

Halaman registrasi menyediakan input nama, email, password, dan konfirmasi password. Formulir mengirim request POST ke route /register dan diproses oleh method `registerAction()` pada AuthController.

Validasi memastikan nama terdiri atas 2–100 karakter, email valid dan unik, password minimal 8 karakter serta maksimal 72 byte, dan konfirmasi password sesuai. Password diproses menggunakan `password_hash()` sebelum disimpan melalui UserModel.

```php
$created = $users->insert([
    'name'          => $data['name'],
    'email'         => $data['email'],
    'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
]);
```

Role customer diberikan oleh nilai default pada database. Input role tidak tersedia dalam formulir dan tidak diizinkan pada field registrasi model. Registrasi berhasil mengarahkan pengguna ke halaman login.

### 8.2 Login

Formulir login mengirim email dan password melalui POST /login. AuthController mencari akun melalui UserModel, lalu memeriksa kecocokan password menggunakan `password_verify()`. Jika tidak valid, aplikasi menampilkan pesan generik bahwa email atau password salah.

Setelah login valid, aplikasi meregenerasi ID session dan menyimpan identitas pengguna:

```php
$session = session();
$session->regenerate(true);
$session->set([
    'user_id'    => (int) $user['id'],
    'user_name'  => $user['name'],
    'user_email' => $user['email'],
    'role'       => $user['role'],
    'logged_in'  => true,
]);
```

Customer diarahkan ke /account, sedangkan admin diarahkan ke /admin/dashboard. Percobaan login dibatasi secara sederhana dengan throttler berbasis IP dan cache CI4.

### 8.3 Pembatasan Halaman

RoleFilter dijalankan pada route privat. Filter memeriksa status login, identitas pengguna, dan role terbaru dari database. Jika pengguna belum masuk, request diarahkan ke login. Apabila sudah masuk tetapi role tidak sesuai, aplikasi mengembalikan HTTP 403. GuestFilter mencegah pengguna yang sudah masuk membuka kembali halaman login dan registrasi.

Contoh route yang diberi pembatasan:

```php
$routes->get('account', 'AccountController::index', ['filter' => 'role:customer']);
$routes->get('admin/dashboard', 'AdminController::dashboard', ['filter' => 'role:admin']);
$routes->post('logout', 'AuthController::logout', ['filter' => 'role:admin,customer']);
```

Auto-routing dinonaktifkan agar method controller privat tidak dapat dibuka melalui route otomatis yang menghindari filter.

| Halaman | Guest | Customer | Admin |
|---|---|---|---|
| Homepage, katalog, detail | Diizinkan | Diizinkan | Diizinkan |
| Login dan registrasi | Diizinkan | Redirect akun | Redirect dashboard |
| /account | Redirect login | Diizinkan | 403 |
| /admin/dashboard | Redirect login | 403 | Diizinkan |
| POST /logout | Redirect login* | Diizinkan* | Diizinkan* |

\* Request POST memerlukan token CSRF valid.

### 8.4 Logout

Tombol Keluar pada navbar mengirim POST /logout disertai token CSRF. AuthController menghapus session pengguna dengan:

```php
session()->destroy();
return redirect()->to(site_url('login'));
```

Setelah logout, akses halaman privat kembali memerlukan autentikasi.

### 8.5 Fungsi File Utama

| File | Tanggung jawab |
|---|---|
| AuthController.php | Menampilkan formulir, memvalidasi registrasi, memeriksa login, dan logout |
| UserModel.php | Akses tabel users dan pembatasan field yang dapat disimpan |
| GuestFilter.php | Pembatasan halaman khusus guest |
| RoleFilter.php | Pemeriksaan session, akun, dan role aktual |
| AccountController.php | Menampilkan halaman identitas customer |
| AdminController.php | Menampilkan dashboard admin dan statistik database |
| Routes.php | Mengatur URL, metode HTTP, controller, dan filter |
| Filters.php | Mendaftarkan alias guest, role, dan mengaktifkan CSRF global |
| navbar.php | Menyesuaikan navigasi berdasarkan status autentikasi |
| flash.php | Menampilkan pesan keberhasilan maupun kesalahan |

## 9. Langkah Instalasi

### 9.1 Proyek baru

Pastikan PHP, Composer, dan MySQL tersedia. Buat instalasi CodeIgniter 4:

```bash
composer create-project codeigniter4/appstarter shopease
cd shopease
```

Ekstrak ZIP Authentication dan salin isi folder app, public, dan database ke proyek CI4. Gunakan konfigurasi paket untuk proyek standar; apabila Routes.php atau Filters.php sudah dikustomisasi, gabungkan agar konfigurasi tambahan tidak hilang.

### 9.2 Database

Aktifkan MySQL, buka phpMyAdmin, lalu import file berikut secara berurutan:

1. database/db_shopease.sql
2. database/db_shopease_auth.sql

Keduanya menggunakan database db_shopease. Jika database dari Pertemuan 10 sudah ada, cukup import db_shopease_auth.sql.

### 9.3 Konfigurasi lingkungan

Salin file env bawaan menjadi .env. Contoh konfigurasi untuk server lokal:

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

Sesuaikan username, password, dan port dengan konfigurasi MySQL setempat. Pastikan folder writable/session dan writable/cache dapat ditulis PHP. Jangan mengunggah .env yang berisi kredensial ke repository Git.

### 9.4 Menjalankan aplikasi

```bash
php spark routes
php spark serve
```

| URL | Halaman |
|---|---|
| http://localhost:8080/ | Homepage |
| http://localhost:8080/products | Katalog |
| http://localhost:8080/register | Registrasi |
| http://localhost:8080/login | Login |
| http://localhost:8080/account | Akun customer |
| http://localhost:8080/admin/dashboard | Dashboard admin |

### 9.5 Membuat akun admin

Registrasikan dua akun melalui halaman /register, misalnya customer@example.com dan admin@example.com. Gunakan password pilihan sendiri. Logout terlebih dahulu jika masih masuk saat akan membuat akun kedua.

Pada phpMyAdmin, buka db_shopease dan jalankan SQL berikut untuk akun administrator yang telah didaftarkan:

```sql
UPDATE users
SET role = 'admin'
WHERE email = 'admin@example.com';
```

Tidak ada akun atau password default dalam paket. Login kembali dengan kredensial akun yang didaftarkan. Jangan menyediakan pilihan role admin dalam registrasi publik.

## 10. Pengujian dan Evaluasi

Pengujian berikut perlu dilakukan pada instalasi lokal. Tabel menunjukkan skenario dan hasil yang diharapkan, bukan klaim bahwa seluruh pengujian telah berhasil.

| No. | Skenario | Hasil yang diharapkan |
|---|---|---|
| 1 | Buka homepage dan katalog | Data produk dan kategori tampil |
| 2 | Registrasi data valid | Akun baru tersimpan dengan role customer |
| 3 | Registrasi email duplikat | Registrasi ditolak |
| 4 | Konfirmasi password berbeda | Validasi menolak input |
| 5 | Login password salah | Pesan error, tidak terbentuk session login |
| 6 | Login customer | Dialihkan ke /account |
| 7 | Login admin | Dialihkan ke /admin/dashboard |
| 8 | Guest membuka dashboard admin | Dialihkan ke /login |
| 9 | Customer membuka dashboard admin | HTTP 403 |
| 10 | Admin membuka halaman customer | HTTP 403 |
| 11 | Logout | Session dihapus dan diarahkan ke login |
| 12 | Mengakses halaman privat setelah logout | Dialihkan ke login |
| 13 | POST tanpa token CSRF valid | Request ditolak |
| 14 | Periksa password pada tabel users | Password tersimpan sebagai hash |
| 15 | Login berulang melampaui batas throttler | Percobaan sementara dibatasi |

**Observasi dari proses debugging:** screenshot yang diberikan menunjukkan homepage berhasil menampilkan data produk, kategori, serta tautan Masuk dan Daftar. Namun, layout belum sesuai desain karena CSS lokal diduga tidak termuat. Status perbaikan CSS serta keberhasilan registrasi, login, logout, dan pembatasan role belum dikonfirmasi. Laporan tidak menyatakan skenario tersebut lulus sebelum pengujian lokal selesai.

## 11. Kendala dan Solusi

| Kendala | Pemeriksaan dan solusi |
|---|---|
| Homepage tampil tanpa desain | Periksa public/assets/css/shop.css, alamat baseURL, dan respons HTTP di Network browser; coba buka http://localhost:8080/assets/css/shop.css |
| Gambar produk tidak tampil | Pastikan public/assets/img/catalog.png tersedia dan CSS termuat |
| Tabel users tidak ditemukan | Import db_shopease_auth.sql ke database db_shopease |
| Gagal terhubung ke database | Periksa host, port, username, dan password pada .env |
| Route tidak ditemukan | Pastikan Routes.php sesuai versi paket, periksa php spark routes |
| Admin masih diarahkan ke akun customer | Periksa role pada tabel users, logout kemudian login kembali |
| Request POST ditolak | Periksa token CSRF, konfigurasi session, dan muat ulang formulir |

## 12. Keamanan dan Batasan

- Password tidak disimpan sebagai plaintext, tetapi sebagai hash yang diverifikasi saat login.
- Session ID diregenerasi setelah login.
- Formulir POST menggunakan token CSRF, termasuk logout.
- Role admin ditetapkan secara terpercaya oleh pengelola database.
- Filter memeriksa role yang tersimpan di database saat halaman privat diakses.
- Output identitas pengguna di-escape sebelum ditampilkan.
- Pembatasan percobaan login bergantung pada cache yang berfungsi.
- Dashboard admin saat ini merupakan demonstrasi otorisasi. CRUD produk, keranjang belanja, checkout, reset password, verifikasi email, dan MFA belum menjadi bagian modul ini.
- Untuk penggunaan produksi, diperlukan HTTPS, cookie aman, konfigurasi session/cache yang sesuai, serta penonaktifan mode development.

## 13. Kesimpulan

Proyek ShopEase Pertemuan 11 mengembangkan modul homepage Pertemuan 10 dengan rancangan dan implementasi sistem autentikasi menggunakan CodeIgniter 4. Sistem mencakup registrasi, login, logout, penyimpanan session, serta pembatasan akses berbasis role admin dan customer. Integrasi MVC memisahkan pengelolaan database, logika aplikasi, pemeriksaan akses, dan tampilan antarmuka sehingga struktur program lebih terorganisasi dan mudah dikembangkan.

Implementasi ini menjadi dasar untuk menambahkan fitur transaksi dan pengelolaan toko pada tahap berikutnya. Keberhasilan operasional seluruh fitur harus divalidasi dengan checklist pengujian pada lingkungan CI4 dan MySQL lokal.

## Referensi

- Dokumentasi CodeIgniter 4: https://codeigniter.com/user_guide/
- Controller Filters: https://codeigniter.com/user_guide/incoming/filters.html
- Security: https://codeigniter.com/user_guide/libraries/security.html
- Throttler: https://codeigniter.com/user_guide/libraries/throttler.html

