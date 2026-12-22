# Laporan Proyek — Aplikasi Pemesanan Tiket Bus Online (BusTiket)

| Identitas | Keterangan |
| --- | --- |
| Nama | Ananda Faris Ghazi Ramadhan |
| Program Studi | Teknik Informatika |
| Institusi | Institut Teknologi Sepuluh Nopember (ITS) |
| Proyek | Aplikasi Pemesanan Tiket berbasis CodeIgniter 4 |

## 1. Pendahuluan

### Latar belakang

Pemesanan tiket bus secara konvensional mengharuskan calon penumpang menghubungi agen atau datang ke loket untuk mengetahui jadwal, ketersediaan kursi, dan harga tiket. Pengelolaan reservasi dan bukti pembayaran secara manual juga dapat menyulitkan petugas dalam memeriksa transaksi dan mencegah pemesanan kursi yang sama. BusTiket dikembangkan sebagai aplikasi berbasis web yang mengintegrasikan pencarian jadwal, pemilihan kursi, pemesanan, verifikasi pembayaran, penerbitan e-tiket, serta manajemen data perjalanan.

### Tujuan

- Menerapkan CodeIgniter 4 dan pola arsitektur MVC dalam pengembangan aplikasi web dengan akses database.
- Memudahkan pelanggan mencari jadwal bus, memilih tempat duduk, dan memesan tiket secara daring.
- Menyediakan mekanisme transfer bank dan penyerahan bukti pembayaran yang dapat diverifikasi administrator.
- Mengelola data bus, rute, jadwal, rekening, pengguna, dan laporan penjualan melalui panel administrator.
- Menerapkan autentikasi, otorisasi berbasis role, validasi input, dan mekanisme pencegahan reservasi kursi ganda.

## 2. Teknologi dan hak akses

| Teknologi | Kegunaan |
| --- | --- |
| CodeIgniter 4 | Framework backend dan routing, validasi, session, Query Builder |
| PHP 8.2+ | Logika aplikasi |
| MySQL / MariaDB | Penyimpanan data relasional dan transaksi |
| HTML, CSS, JavaScript | Antarmuka responsif dan interaksi pemilihan kursi |
| Composer | Pengelolaan dependensi |
| Endroid QR Code | Pembuatan QR Code e-tiket |
| Dompdf | Pembuatan dokumen PDF e-tiket |
| XAMPP | Lingkungan pengembangan lokal |

| Aktor | Hak akses |
| --- | --- |
| Pengunjung | Cari jadwal, lihat detail bus dan kursi, cek kode tiket, registrasi, login |
| Pelanggan | Booking, upload bukti, lihat riwayat, batalkan booking belum lunas, cetak/unduh e-tiket, kelola profil |
| Administrator | Dashboard, CRUD data master, pengelolaan pengguna, verifikasi pembayaran, laporan penjualan |

## 3. Implementasi fitur

| Modul | Fungsi |
| --- | --- |
| Publik | Cari jadwal berdasarkan kota asal, tujuan dan tanggal; deskripsi bus; cek tiket berdasarkan kode |
| Customer | Registrasi, login, logout, profil, ganti password, pemesanan online, pemilihan kursi checkbox dan kalkulasi harga |
| Booking | Identitas penanggung jawab, nomor telepon, identitas, pilihan bank; 1–12 kursi; harga disimpan saat booking; kursi terisi tidak bisa dipilih |
| Pembayaran | Instruksi transfer; upload JPEG/PNG max 2 MB; nama pengirim, bank, nomor rekening; riwayat pembayaran |
| E-tiket | QR unik menuju halaman pengecekan tiket, cetak browser dan unduh PDF setelah verifikasi |
| Pembatalan | Customer atau admin dapat membatalkan booking belum lunas; kursi dibebaskan |
| Admin | Dashboard, CRUD bus/rute/jadwal/rekening/pengguna, daftar pelanggan, pencarian, daftar booking, daftar pembayaran, verifikasi atau tolak, tiket lunas, laporan berdasarkan tanggal bayar dan ekspor CSV |

Status: pending (menunggu bayar) → review (bukti diajukan) → paid (lunas) atau rejected (ditolak). Customer dapat mengunggah ulang bukti setelah ditolak. Pending/review/rejected dapat dibatalkan. Tidak ada refund otomatis untuk tiket lunas.

Contoh data bank menggunakan rekening dummy **bukan rekening transfer nyata**. Uji dengan bukti simulasi dan data fiktif; admin menyetujui setelah mengecek bukti.

### Alur pemesanan dan pembayaran

1. Pelanggan mendaftar dan login.
2. Pelanggan mencari jadwal berdasarkan asal, tujuan, atau tanggal perjalanan.
3. Sistem menampilkan deskripsi bus, waktu, tarif, dan daftar kursi yang tersedia.
4. Pelanggan memilih kursi, mengisi identitas, dan memilih bank tujuan transfer.
5. Server memvalidasi kapasitas serta ketersediaan kursi, menghitung total, dan membuat booking berstatus `pending`.
6. Pelanggan melihat detail rekening dan mengunggah bukti transfer beserta nama pengirim, nama bank, dan nomor rekening.
7. Status menjadi `review`; admin memeriksa bukti pembayaran.
8. Jika disetujui, status berubah menjadi `paid`; jika ditolak, status menjadi `rejected` dan pelanggan dapat mengirim ulang bukti.
9. Tiket berstatus lunas dapat dibuka, dicetak, atau diunduh dalam bentuk PDF dengan QR Code menuju halaman pengecekan tiket.

### Status pemesanan

| Status | Penjelasan |
| --- | --- |
| `pending` | Kursi telah dipesan; menunggu bukti pembayaran |
| `review` | Bukti diterima dan menunggu keputusan administrator |
| `paid` | Pembayaran disetujui; e-tiket tersedia |
| `rejected` | Bukti ditolak dan dapat dikirim ulang |
| `cancelled` | Booking dibatalkan; kursi kembali tersedia |

## 4. Perancangan database

Database `db_bustiket` menggunakan delapan tabel.

| Tabel | Fungsi | Relasi utama |
| --- | --- | --- |
| users | Akun, role, password hash, status aktif | id → bookings.user_id |
| buses | Nama bus, nomor polisi, kapasitas, fasilitas | id → schedules.bus_id |
| routes | Kota asal, tujuan, deskripsi rute | id → schedules.route_id |
| schedules | Bus, rute, keberangkatan, kedatangan, harga | id → bookings.schedule_id, reserved_seats.schedule_id |
| banks | Bank, nama pemilik, nomor rekening | id → bookings.bank_id |
| bookings | Kode, identitas, nomor kursi, total, status | id → payments.booking_id, reserved_seats.booking_id |
| reserved_seats | Kursi yang telah dipesan | PK gabungan schedule_id dan seat |
| payments | Nama pengirim, bank, rekening, bukti, status | booking_id → bookings.id |

Keunikan kursi ditangani menggunakan primary key gabungan `(schedule_id, seat)` pada tabel reserved_seats serta transaksi database. Dengan demikian, pengecekan ketersediaan dilakukan pada server dan tidak hanya bergantung pada checkbox di browser.

## 5. Arsitektur dan struktur proyek

```text
BusTiket/
  app/
    Config/Routes.php
    Controllers/BaseController.php
    Controllers/Ticket.php
    Controllers/Admin.php
    Views/layout.php
    Views/pdf_ticket.php
    Views/screens/...
  public/assets/style.css
  database/db_bustiket.sql
  writable/payment_proofs/   # otomatis dibuat saat upload
  .env
  spark                   # dari Composer appstarter
  vendor/                 # dari Composer
```

Controller menggunakan CI4 Query Builder untuk operasi database dan Views untuk halaman antarmuka. Routes memetakan HTTP GET untuk baca dan POST untuk perubahan, dengan filter CSRF pada operasi POST. Password di-hash dan diverifikasi dengan password_hash/password_verify. Session memuat ID pengguna, role dan status dibaca kembali dari database; akses admin dan kepemilikan booking diperiksa server-side. Bukti pembayaran disimpan di luar public. Endpoint bukti hanya tersedia bagi admin atau pemilik booking.

Relasi basis data: users 1:N bookings; buses dan routes 1:N schedules; schedules 1:N bookings dan reserved_seats; bookings 1:N payments dan reserved_seats; banks 1:N bookings. Primary key (schedule_id, seat) dan transaksi InnoDB menjaga keunikan kursi. Pembayaran dan cancel dikunci menggunakan SELECT FOR UPDATE. Data bus/rute yang telah memiliki jadwal dan jadwal/bank yang telah memiliki booking tidak dapat diubah detail historisnya; jadwal/bank dapat dinonaktifkan. Data dengan FK tidak bisa dihapus sembarangan.

### Controller dan halaman

| File | Tanggung jawab |
| --- | --- |
| BaseController.php | Inisialisasi database, session, pemeriksaan role dan kepemilikan booking, query gabungan |
| Ticket.php | Pencarian jadwal, registrasi, login, profil, booking, pembayaran, pembatalan, cek tiket, QR dan PDF |
| Admin.php | Dashboard, CRUD data master, daftar pembayaran, keputusan pembayaran dan laporan CSV |
| Routes.php | Pemetaan URL dan metode HTTP, perlindungan CSRF pada POST |
| layout.php | Layout dan navigasi aplikasi |
| screens/ | Komponen tampilan tiap halaman |
| pdf_ticket.php | Template PDF e-tiket |
| style.css | Tampilan aplikasi yang responsif |

Aplikasi memanfaatkan struktur MVC CodeIgniter. Pada versi ini akses database diimplementasikan menggunakan Query Builder di controller, bukan class Model terpisah. Tampilan dipisahkan ke file View, sementara database mengatur entitas dan hubungan data.

## 6. Instalasi dan konfigurasi

### Prasyarat
- XAMPP dengan PHP 8.2 atau lebih baru. Aktifkan ekstensi PHP yang diperlukan CI4 (intl, mbstring, mysqli) dan Dompdf (dom, mbstring); pastikan Composer tersedia.
- MySQL/MariaDB aktif melalui XAMPP Control Panel.
- Composer 2 dan sambungan internet diperlukan agar framework dan paket QR/PDF dapat diunduh.
- Jalankan `php -v` dan `composer --version` di terminal.

ZIP distribusi berisi source kustom dan installer, **bukan vendor framework yang sudah terpasang**. Ekstrak terlebih dahulu.

### Opsi A: Installer PowerShell

Dari folder hasil ekstrak tempat install.ps1 berada, buka PowerShell:

```powershell
powershell -ExecutionPolicy Bypass -File .\install.ps1 -Target "C:\xampp\htdocs\BusTiket"
```

Target harus belum ada. Jika PHP/Composer tidak ditemukan, pastikan tersedia di PATH. Linux/macOS: `bash install.sh BusTiket`.

### Opsi B: Instalasi manual (tanpa menjalankan script)

```bash
composer create-project "codeigniter4/appstarter:^4.6" BusTiket
cd BusTiket
composer require "endroid/qr-code:^5.0" "dompdf/dompdf:^3.0"
```

Salin **isi** folder app dari ZIP ke folder app proyek baru (gabungkan, timpa BaseController.php dan Routes.php). Salin folder public/assets ke public/assets; lalu salin database ke root proyek. Salin env.example dari ZIP menjadi .env di root proyek baru. Gunakan file README ini juga.

### Database

1. Buka http://localhost/phpmyadmin.
2. Import database/db_bustiket.sql sekali ke server yang belum memiliki tabel proyek. Skrip membuat database db_bustiket dengan tabel dan contoh jadwal untuk 1–2 hari setelah tanggal impor. Jangan jalankan pada database proyek lama tanpa backup.
3. Di root proyek, periksa .env:

```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'
app.indexPage = ''
app.appTimezone = 'Asia/Jakarta'
database.default.hostname = localhost
database.default.database = db_bustiket
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

Jika password MySQL tidak kosong, isikan password milikmu. Gunakan root hanya untuk pengujian lokal. Jalankan dari folder proyek:

```bash
php spark serve
```

Buka http://localhost:8080. Jika port berbeda, ubah app.baseURL. Untuk deploy, document root wajib menunjuk **public/**, bukan root proyek. Jangan gunakan alamat localhost pada QR jika ingin memindainya dari HP; atur baseURL ke alamat server yang dapat diakses HP, gunakan HTTPS pada produksi.

### Membuat admin dan customer

Tidak ada password default. Daftar akun customer lewat /register. Daftar akun lain untuk admin dengan email sendiri, lalu ubah rolenya melalui SQL di phpMyAdmin:

```sql
USE db_bustiket;
UPDATE users SET role='admin' WHERE email='admin@example.com';
```

Ganti email dengan email akun admin yang telah didaftarkan. Login sesuai password yang dibuat. Admin diarahkan ke /admin; customer ke /account.

### Alternatif jika proyek CI4 sudah tersedia

Tidak perlu membuat ulang framework apabila sudah mempunyai **proyek CI4 khusus BusTiket** yang kompatibel. Cadangkan source terlebih dahulu. Dari root proyek tersebut, pasang library QR dan PDF, salin source kustom, lalu sesuaikan konfigurasi dan database sesuai langkah di atas. Hindari menimpa proyek lain seperti ShopEase.

```bash
composer require "endroid/qr-code:^5.0" "dompdf/dompdf:^3.0"
```

## 7. Halaman utama aplikasi

| URL | Fungsi |
| --- | --- |
| / | Halaman pencarian jadwal bus |
| /schedule/{id} | Detail jadwal dan pilihan kursi |
| /register | Registrasi |
| /login | Login |
| /account | Panel pelanggan dan riwayat booking |
| /profile | Profil dan ganti password |
| /booking/{id} | Detail booking dan pembayaran |
| /ticket/{id} | E-tiket lunas |
| /ticket/{id}/pdf | Unduh PDF e-tiket |
| /check | Cek tiket dengan kode |
| /admin | Dashboard admin |
| /admin/manage/buses | CRUD bus |
| /admin/manage/routes | CRUD rute |
| /admin/manage/schedules | CRUD jadwal |
| /admin/manage/banks | CRUD rekening |
| /admin/manage/users | Manajemen pengguna |
| /admin/bookings | Manajemen pemesanan |
| /admin/payments | Daftar pembayaran |
| /admin/report | Laporan penjualan |
| /admin/report/csv | Unduh laporan CSV |

## 8. Pengujian fungsional

Metode pengujian yang direncanakan adalah black-box testing berdasarkan input pengguna dan perilaku yang diharapkan.

| No | Langkah | Hasil yang diharapkan |
| --- | --- | --- |
| 1 | php spark routes | Route public, customer dan admin muncul |
| 2 | Daftar akun, login salah/benar, logout | Password salah ditolak, session aktif sesuai role |
| 3 | Customer membuka /admin | Akses ditolak; admin bisa masuk |
| 4 | Cari jadwal sesuai data contoh | Rute, jam, harga ditampilkan |
| 5 | Pilih 2 kursi, pesan | Total 2 × harga, muncul di pesanan |
| 6 | Akun customer kedua memilih kursi sama | Kursi terisi / konflik ditolak server |
| 7 | Upload gambar simulasi | Status review; file selain JPG/PNG atau >2 MB ditolak |
| 8 | Admin tolak pembayaran, customer unggah ulang | Status rejected lalu review |
| 9 | Admin setujui bukti | Status paid, QR & PDF bisa dibuka dan QR mengarah ke cek tiket |
| 10 | Batalkan booking belum lunas | Status cancelled dan kursi kembali tersedia |
| 11 | Uji URL booking/bukti milik customer lain | Tidak dapat diakses |
| 12 | CRUD data admin dan cari pelanggan | Data berubah, data berelasi terlindungi |
| 13 | Filter laporan dan unduh CSV | Total hanya transaksi paid dalam periode bayar |
| 14 | Ubah profil dan password | Data tersimpan; password baru dapat digunakan |

Status pengujian: paket source belum dieksekusi dengan PHP/MySQL di lingkungan pembuatannya. Jalankan semua checkpoint setelah instalasi.

Pemeriksaan statis yang telah dilakukan saat pembuatan meliputi kesesuaian route dengan fungsi controller, keberadaan file View, field CSRF pada form POST, tabel dan kunci kursi pada skema SQL, sintaks installer Bash, serta integritas arsip ZIP. Hasil pengujian fungsional belum dapat dinyatakan berhasil sampai dijalankan dengan PHP dan MySQL.

## 9. Evaluasi dan batasan

- Reservasi belum punya kedaluwarsa otomatis; admin/customer membatalkan untuk melepas kursi. Tidak ada proses pengembalian dana, integrasi payment gateway, verifikasi rekening otomatis, check-in satu kali, atau data identitas per kursi.
- PDF memakai Dompdf dan QR memakai Endroid. Akses QR dari HP bergantung pada alamat server. Validasi cek tiket menampilkan status, rute, kursi dan jadwal saja.
- Ini proyek pembelajaran. Sebelum produksi: gunakan akun DB terbatas, HTTPS, mode production, rate limiting login/check-ticket, penghapusan terjadwal bukti transfer, logging, backup, mekanisme pemberitahuan dan pengujian integrasi serta concurrency.
- Nomor identitas dan bukti pembayaran adalah data sensitif; gunakan data simulasi dalam demonstrasi dan jangan unggah data nyata ke GitHub.

## 10. Publikasi ke GitHub

Periksa bahwa .env, vendor dan writable/payment_proofs tidak ikut di-commit. Appstarter memiliki .gitignore; tambahkan `/writable/payment_proofs/` jika belum dikecualikan. 

```bash
git init
git add .
git status
git commit -m "Implement bus ticket booking app"
git branch -M main
git remote add origin https://github.com/USERNAME/REPOSITORY.git
git push -u origin main
```

Jangan commit .env, kredensial, atau bukti pembayaran. Ganti URL dengan repository sendiri.

## 11. Kesimpulan

Proyek BusTiket mengimplementasikan rancangan aplikasi pemesanan tiket bus berbasis CodeIgniter 4 yang mencakup interaksi pelanggan, pengelolaan reservasi kursi, verifikasi pembayaran, penerbitan e-tiket, serta panel administrasi. Penggunaan database relasional, transaksi, validasi input, dan pemeriksaan hak akses membantu menjaga konsistensi data serta membatasi akses terhadap informasi booking. Sistem masih merupakan prototipe pembelajaran dengan verifikasi bank secara manual; pengujian di lingkungan lokal diperlukan sebelum menyatakan seluruh fitur berjalan sesuai harapan.
