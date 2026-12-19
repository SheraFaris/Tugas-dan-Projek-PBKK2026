# Sistem Informasi Akademik (SIAKAD) — CodeIgniter 4

**Versi:** Administrator Only  
**Penyusun:** Ananda Faris Ghazi Ramadhan  
**Departemen:** Teknik Informatika  
**Institusi:** Institut Teknologi Sepuluh Nopember (ITS)  

> Proyek pembelajaran pengembangan aplikasi web akademik dengan CodeIgniter 4. Aplikasi ini merupakan simulasi, bukan sistem informasi resmi ITS.

## Daftar Isi

- [1. Pendahuluan](#1-pendahuluan)
- [2. Tujuan dan ruang lingkup](#2-tujuan-dan-ruang-lingkup)
- [3. Teknologi yang digunakan](#3-teknologi-yang-digunakan)
- [4. Perancangan sistem](#4-perancangan-sistem)
- [5. Implementasi fitur](#5-implementasi-fitur)
- [6. Perancangan database](#6-perancangan-database)
- [7. Pengolahan hasil studi](#7-pengolahan-hasil-studi)
- [8. Struktur proyek](#8-struktur-proyek)
- [9. Instalasi dan konfigurasi](#9-instalasi-dan-konfigurasi)
- [10. Pengujian sistem](#10-pengujian-sistem)
- [11. Publikasi ke GitHub](#11-publikasi-ke-github)
- [12. Kesimpulan dan keterbatasan](#12-kesimpulan-dan-keterbatasan)
- [13. Referensi](#13-referensi)

## 1. Pendahuluan

### Latar belakang

Pengelolaan data akademik yang tersebar dalam berbagai dokumen dapat menyulitkan pencatatan mahasiswa, mata kuliah, rencana studi, nilai, serta riwayat hasil studi. Sistem Informasi Akademik (SIAKAD) dikembangkan sebagai aplikasi berbasis web untuk mengintegrasikan data tersebut dalam satu sistem yang dapat dikelola secara terpusat oleh administrator.

Proyek ini dikembangkan dari tutorial SIAKAD yang menggunakan CodeIgniter 3, kemudian disesuaikan dengan CodeIgniter 4 (CI4). Pengembangan meliputi penerapan routing eksplisit, arsitektur Model–View–Controller (MVC), pengolahan database relasional, autentikasi berbasis session, validasi form, serta integrasi antarmodul akademik.

Pada versi akhir proyek, sistem multi-user disederhanakan menjadi **Administrator Only**. Mahasiswa dan dosen tetap menjadi entitas data akademik, tetapi tidak memiliki akun login tersendiri. Seluruh proses pencatatan, persetujuan KRS, input nilai, dan penyajian laporan dilakukan melalui dashboard administrator.

### Rumusan masalah

1. Bagaimana membangun aplikasi pengelolaan data akademik berbasis CodeIgniter 4?
2. Bagaimana mengintegrasikan data jurusan, program studi, mahasiswa, dosen, mata kuliah, dan tahun akademik?
3. Bagaimana mengolah KRS dan nilai menjadi KHS serta transkrip nilai?
4. Bagaimana membatasi akses pengelolaan sistem kepada satu akun administrator?

## 2. Tujuan dan Ruang Lingkup

### Tujuan

- Menerapkan pola MVC pada aplikasi berbasis framework CodeIgniter 4.
- Menyediakan pengelolaan data akademik melalui operasi Create, Read, Update, dan Delete (CRUD).
- Mengintegrasikan penugasan dosen, KRS, nilai akhir, KHS, dan transkrip.
- Mengimplementasikan autentikasi administrator dan proteksi akses terhadap data akademik.
- Menyediakan informasi profil, pengumuman, dan kontak kampus ITS.
- Mendokumentasikan proses instalasi, pengembangan, serta pengujian proyek.

### Ruang lingkup

Sistem beroperasi sebagai aplikasi internal administrator, bukan portal mahasiswa maupun dosen. Pengelolaan data dilakukan dari satu akun admin. Proyek tidak mencakup pembayaran UKT, presensi, penjadwalan ruang, unggah foto mahasiswa, ataupun yudisium resmi.

## 3. Teknologi yang Digunakan

| Teknologi | Kegunaan |
|---|---|
| PHP | Bahasa pemrograman sisi server dan logika bisnis. |
| CodeIgniter 4 | Framework MVC, routing, session, helper, dan akses database. |
| MySQL/MariaDB | Penyimpanan data akademik secara relasional. |
| HTML dan CSS | Struktur, layout, serta tampilan antarmuka. |
| JavaScript | Pencarian tabel, konfirmasi tindakan, dan fungsi cetak. |
| Composer | Pengelolaan dependensi PHP dan instalasi framework. |
| XAMPP dan phpMyAdmin | Lingkungan database lokal dan administrasi SQL. |
| Git dan GitHub | Version control dan publikasi kode sumber. |

Tutorial awal menggunakan SB Admin 2 sebagai referensi antarmuka. Versi Admin Only yang didokumentasikan di sini menggunakan layout khusus pada `app/Views/siakad/layout.php` dan stylesheet `public/assets/siakad/style.css`. Template lama tidak diperlukan oleh controller baru selama tidak dipanggil oleh kode lain.

## 4. Perancangan Sistem

### 4.1 Arsitektur MVC

Aplikasi memisahkan logika pengolahan, akses data, dan tampilan melalui arsitektur Model–View–Controller.

```mermaid
flowchart LR
    A[Administrator] --> B[Browser]
    B --> R[Routes.php]
    R --> C[Controller Siakad]
    C --> S[Session dan validasi]
    C --> M[AkademikModel]
    M <--> D[(MySQL atau MariaDB)]
    C --> H[Library HasilStudi]
    C --> V[View layout dan halaman]
    V --> B
```

| Komponen | Implementasi |
|---|---|
| **Model** | `AkademikModel.php` mengelola query data, relasi KRS, penugasan, dan operasi CRUD. |
| **View** | `siakad/layout.php` berisi struktur tampilan utama; halaman khusus terletak di `siakad/pages/`. |
| **Controller** | `Siakad.php` menangani request, otorisasi admin, validasi, pengolahan data, serta pemanggilan model dan view. |
| **Routing** | `Routes.php` memetakan URL dan metode HTTP ke fungsi controller. Auto routing dinonaktifkan. |
| **Library** | `HasilStudi.php` menangani konversi nilai, perhitungan mutu, IPS, dan IPK. |

### 4.2 Aktor dan hak akses

Sistem memiliki satu aktor yang dapat masuk ke aplikasi, yaitu **administrator**.

| Aktivitas | Administrator |
|---|:---:|
| Login dan logout | Ya |
| Mengelola data master akademik | Ya |
| Mengelola penugasan dosen | Ya |
| Mengajukan, menyetujui, dan menolak KRS | Ya |
| Memasukkan nilai mahasiswa | Ya |
| Menampilkan dan mencetak KHS/transkrip | Ya |
| Mengelola pengumuman | Ya |
| Mengubah profil dan kata sandi sendiri | Ya |
| Membuat akun mahasiswa/dosen atau admin tambahan | Tidak |

### 4.3 Autentikasi dan keamanan

- Route utama menuju dashboard administrator. Pengunjung tanpa session yang valid dialihkan ke halaman login.
- Kredensial diperiksa terhadap akun ID 1 pada tabel `admin_account` menggunakan `password_verify()`.
- Kata sandi baru disimpan sebagai hash menggunakan `password_hash()`, bukan teks biasa.
- Session diregenerasi ketika login berhasil dan dihancurkan saat logout.
- Percobaan login dibatasi menggunakan layanan throttler.
- Akses halaman dan tindakan akademik dilindungi pemeriksaan `guard()` di controller.
- Aksi yang mengubah data menggunakan HTTP POST dan token CSRF.
- Form diperiksa di sisi server; output dinamis pada view menggunakan escaping untuk mengurangi risiko XSS.
- Perubahan data dikembalikan melalui redirect dengan flash message keberhasilan atau kegagalan.
- Redirect setelah POST dan batasan unik database membantu mencegah data KRS ganda.

Proteksi tersebut merupakan langkah keamanan dasar pada prototipe. Penggunaan produksi tetap memerlukan audit keamanan, HTTPS, konfigurasi server yang aman, dan kredensial yang kuat.

## 5. Implementasi Fitur

| No. | Modul | Deskripsi implementasi |
|---:|---|---|
| 1 | Dashboard | Menampilkan ringkasan jumlah mahasiswa, dosen, mata kuliah, dan KRS menunggu, serta akses cepat ke nilai dan laporan akademik. |
| 2 | Jurusan | Menambah, menampilkan, memperbarui, dan menghapus jurusan yang tidak memiliki relasi penghambat. |
| 3 | Program studi | CRUD program studi dengan jurusan sebagai rujukan. |
| 4 | Mahasiswa | CRUD identitas mahasiswa, NIM, program studi, alamat, email, telepon, data kelahiran, dan jenis kelamin. |
| 5 | Dosen | CRUD NIDN, nama, email, program studi, detail profil, dan riwayat penugasan mengajar. |
| 6 | Mata kuliah | CRUD kode, nama mata kuliah, jumlah SKS, semester, dan program studi. |
| 7 | Tahun akademik | Mengelola tahun akademik, semester ganjil/genap, dan status aktif/nonaktif. |
| 8 | Penugasan | Menghubungkan dosen dengan suatu mata kuliah pada periode akademik tertentu. |
| 9 | Kartu Rencana Studi (KRS) | Mencatat mata kuliah yang diambil mahasiswa, mengelola status diajukan/disetujui/ditolak, dan menghapus KRS yang belum disetujui. |
| 10 | Input nilai | Memfilter KRS berdasarkan mahasiswa, periode, dan mata kuliah, lalu menyimpan atau memperbarui nilai akhir angka 0–100 pada KRS disetujui dan periode aktif. |
| 11 | Kartu Hasil Studi (KHS) | Menampilkan hasil studi mahasiswa pada satu periode, termasuk SKS, nilai angka, huruf, bobot, IPS, dan fasilitas cetak. |
| 12 | Transkrip nilai | Menampilkan nilai terakhir per kode mata kuliah dari seluruh periode, dengan ringkasan IPK dan fasilitas cetak. |
| 13 | Identitas kampus | Menampilkan profil dan sejarah Institut Teknologi Sepuluh Nopember. |
| 14 | Informasi kampus | CRUD pengumuman akademik, kemahasiswaan, dan umum. Status draf/terbit digunakan untuk pengelolaan lokal. |
| 15 | Kontak kampus | Menampilkan informasi alamat serta tautan kontak resmi ITS. |
| 16 | Akun admin | Mengubah username, email, dan kata sandi satu akun administrator tanpa sistem multi-user. |

### Route utama

| Metode | Route | Fungsi |
|---|---|---|
| GET | `/` | Mengarahkan ke dashboard. |
| GET / POST | `/login` | Halaman dan proses login. |
| POST | `/logout` | Logout administrator. |
| GET | `/dashboard` | Dashboard administrator. |
| GET | `/master/{modul}` | Daftar dan form master data. |
| GET | `/master/{modul}/edit/{id}` | Form edit master data. |
| POST | `/master/{modul}/save` | Simpan data master. |
| POST | `/master/{modul}/delete` | Hapus data master. |
| GET | `/dosen/{id}` | Detail dosen. |
| GET / POST | `/penugasan`, `/penugasan/save` | Daftar dan simpan penugasan. |
| GET / POST | `/krs`, `/krs/add`, `/krs/status`, `/krs/delete` | Pengelolaan KRS. |
| GET / POST | `/nilai`, `/nilai/save` | Pengolahan nilai. |
| GET | `/khs`, `/transkrip` | Laporan hasil studi. |
| GET | `/identitas-kampus`, `/kontak-kampus` | Informasi kampus. |
| GET / POST | `/informasi-kampus`, `/informasi-kampus/save`, `/informasi-kampus/delete` | Pengelolaan pengumuman. |
| GET / POST | `/profil`, `/profil/save`, `/profil/password` | Pengaturan satu akun admin. |

Daftar route lengkap dapat diperiksa melalui `php spark routes`. Alias `/administrator/auth`, `/administrator/dashboard`, dan `/akun` tetap tersedia, tetapi route CRUD multi-user tidak lagi digunakan.

## 6. Perancangan Database

Skema database pemasangan baru menggunakan nama `siakad_admin` dan terdiri atas 10 tabel utama.

| Tabel | Primary key | Fungsi |
|---|---|---|
| `admin_account` | `id` (tetap 1) | Menyimpan satu akun administrator. |
| `jurusan` | `id_jurusan` | Data jurusan. |
| `prodi` | `id_prodi` | Data program studi dan rujukan jurusan. |
| `mahasiswa` | `id` | Identitas mahasiswa dengan NIM unik. |
| `dosen` | `id_dosen` | Identitas dosen dengan NIDN unik. |
| `matakuliah` | `kode_matakuliah` | Data mata kuliah dan SKS. |
| `tahun_akademik` | `id_thn_akad` | Periode, semester, dan status. |
| `penugasan` | `id_penugasan` | Dosen pengampu, mata kuliah, dan periode. |
| `krs` | `id_krs` | Mata kuliah yang diambil mahasiswa, status KRS, dan nilai akhir. |
| `pengumuman` | `id_pengumuman` | Informasi dan pengumuman lokal kampus. |

### 6.1 Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    JURUSAN ||--o{ PRODI : memiliki
    PRODI ||--o{ MAHASISWA : menaungi
    PRODI ||--o{ DOSEN : menaungi
    PRODI ||--o{ MATAKULIAH : menyediakan
    DOSEN ||--o{ PENUGASAN : mengampu
    MATAKULIAH ||--o{ PENUGASAN : ditawarkan
    TAHUN_AKADEMIK ||--o{ PENUGASAN : berlaku
    MAHASISWA ||--o{ KRS : mengambil
    MATAKULIAH ||--o{ KRS : tercatat
    TAHUN_AKADEMIK ||--o{ KRS : berlangsung
    ADMIN_ACCOUNT {
        tinyint id PK
        varchar username UK
        varchar password
        varchar email
    }
    PENGUMUMAN {
        int id_pengumuman PK
        varchar judul
        text isi
        date tanggal
        enum status
    }
```

Diagram menggambarkan relasi database pada skema baru. Tabel admin dan pengumuman berdiri sendiri. Relasi prodi dan jurusan menggunakan nama yang unik sesuai skema saat ini. Kaitan KRS dengan dosen pengampu ditelusuri melalui pasangan kode mata kuliah dan periode pada penugasan, bukan melalui foreign key langsung KRS ke dosen.

### 6.2 Aturan integritas data

- NIM, NIDN, dan kode mata kuliah dibuat unik.
- Kombinasi tahun akademik dan semester dibuat unik.
- Satu dosen pengampu ditetapkan untuk setiap kombinasi mata kuliah dan periode.
- Kombinasi NIM, kode mata kuliah, dan periode pada KRS tidak boleh duplikat.
- KRS baru harus sesuai program studi mahasiswa dan memiliki penugasan pada periode aktif.
- KRS yang sudah disetujui tidak dapat dihapus melalui antarmuka.
- Data yang masih direferensikan oleh tabel lain tidak dapat dihapus sembarangan.
- Nilai tersimpan pada kolom `krs.nilai`; KHS dan transkrip dihitung dari data tersebut, bukan dari tabel nilai duplikat.

## 7. Pengolahan Hasil Studi

### 7.1 Alur akademik

```mermaid
flowchart TD
    A[Admin menyiapkan data master] --> B[Menetapkan dosen dan mata kuliah per periode]
    B --> C[Mencatat KRS mahasiswa]
    C --> D{Persetujuan KRS}
    D -->|Ditolak| E[KRS ditolak]
    D -->|Disetujui| F[Input nilai akhir]
    F --> G[Konversi nilai dan bobot]
    G --> H[KHS per semester dan IPS]
    G --> I[Transkrip dan IPK]
```

### 7.2 Konversi nilai

Skala konversi yang diimplementasikan pada library `HasilStudi.php` mengacu pada skala yang digunakan dalam versi proyek sebelumnya.

| Nilai angka bulat | Nilai huruf | Bobot |
|---|:---:|---:|
| 86–100 | A | 4,00 |
| 76–85 | AB | 3,50 |
| 66–75 | B | 3,00 |
| 61–65 | BC | 2,50 |
| 56–60 | C | 2,00 |
| 41–55 | D | 1,00 |
| 0–40 | E | 0,00 |

Nilai angka disimpan dengan dua desimal, kemudian dibulatkan ke bilangan bulat terdekat saat dikonversi. Nilai kosong tidak disamakan dengan angka nol.

### 7.3 Perhitungan IPS dan IPK

Library menghitung mutu mata kuliah melalui:

```text
Mutu = SKS × Bobot nilai
IPS = Jumlah mutu mata kuliah lulus pada satu periode / Jumlah SKS lulus pada periode itu
IPK = Jumlah mutu mata kuliah lulus pada transkrip / Jumlah SKS lulus pada transkrip
```

Contoh ilustrasi:

| Mata kuliah | SKS | Huruf | Bobot | Mutu |
|---|---:|:---:|---:|---:|
| Pemrograman | 3 | A | 4,00 | 12,00 |
| Basis Data | 3 | AB | 3,50 | 10,50 |
| Matematika | 2 | B | 3,00 | 6,00 |
| **Total** | **8** | | | **28,50** |

IPS = 28,50 / 8 = **3,56** (dibulatkan dua desimal).

Pada prototipe ini, batas kelulusan diasumsikan minimal C dan perhitungan IP memakai mata kuliah lulus. KHS tetap mencantumkan mata kuliah yang belum dinilai atau belum lulus. Jika belum ada SKS lulus, IPS/IPK ditampilkan sebagai tanda kosong. Transkrip memakai nilai terakhir yang sudah diisi untuk setiap kode mata kuliah; pengambilan ulang tanpa nilai tidak menimpa nilai sebelumnya. Aturan simulasi ini tidak dimaksudkan sebagai penetapan kelulusan atau transkrip resmi ITS.

## 8. Struktur Proyek

Struktur berikut merupakan bagian yang dikembangkan pada paket Admin Only, di luar berkas bawaan CodeIgniter 4.

```text
siakad_admin/
├── app/
│   ├── Config/
│   │   └── Routes.php
│   ├── Controllers/
│   │   ├── BaseController.php
│   │   └── Siakad.php
│   ├── Database/
│   │   └── Seeds/
│   │       ├── AdminSeeder.php
│   │       └── DemoSeeder.php
│   ├── Libraries/
│   │   └── HasilStudi.php
│   ├── Models/
│   │   └── AkademikModel.php
│   └── Views/
│       └── siakad/
│           ├── layout.php
│           ├── login.php
│           └── pages/
│               ├── admin_profile.php
│               ├── campus_contact.php
│               ├── campus_identity.php
│               ├── campus_information.php
│               ├── grades.php
│               ├── lecturer_detail.php
│               └── study_report.php
├── database/
│   ├── schema.sql
│   └── updates/
│       ├── 01_pengumuman.sql
│       └── 02_admin_only.sql
├── public/
│   └── assets/
│       └── siakad/
│           ├── app.js
│           └── style.css
├── tests/
│   └── hasil_studi_test.php
├── .env                  # Konfigurasi lokal, tidak diunggah
├── composer.json         # Bawaan instalasi CI4
├── composer.lock         # Bawaan instalasi, jika tersedia
├── spark                 # Bawaan instalasi CI4
├── vendor/               # Dependensi Composer
├── writable/             # Data runtime CI4
└── README.md
```

Folder `database/` menampung SQL instalasi dan pembaruan, bukan migration otomatis. Folder `vendor/`, `spark`, dan berkas konfigurasi framework berasal dari instalasi CodeIgniter 4.

## 9. Instalasi dan Konfigurasi

### 9.1 Instalasi baru

1. Aktifkan MySQL/MariaDB pada XAMPP dan pastikan PHP CLI serta Composer tersedia.
2. Buat proyek CodeIgniter 4 jika belum ada instalasi framework:

   ```powershell
   composer create-project codeigniter4/appstarter siakad_admin
   cd siakad_admin
   ```

3. Gabungkan folder `app/`, `public/`, `database/`, dan `tests/` dari paket proyek ke folder CI4. Timpa berkas kode yang bernama sama. Jangan menghapus berkas bawaan framework lainnya.
4. Impor `database/schema.sql` pada phpMyAdmin. Skrip membuat database baru `siakad_admin`.
5. Salin file `env` ke `.env`, lalu sesuaikan konfigurasi lokal:

   ```ini
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost:8080/'
   database.default.hostname = localhost
   database.default.database = siakad_admin
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```

   Username, password, dan port di atas hanya contoh untuk konfigurasi XAMPP lokal. Jangan publikasikan konfigurasi database asli.

6. Jalankan **salah satu** seeder berikut:

   ```powershell
   php spark db:seed AdminSeeder
   ```

   Atau, untuk satu akun admin sekaligus data akademik contoh pada database kosong:

   ```powershell
   php spark db:seed DemoSeeder
   ```

7. Verifikasi route dan jalankan server:

   ```powershell
   php spark routes
   php spark serve
   ```

8. Buka [http://localhost:8080](http://localhost:8080). Gunakan username awal `admin` dan kata sandi demo yang ditetapkan pada seeder. Segera ganti kata sandi dari menu Akun admin.

### 9.2 Pembaruan dari versi multi-user

Gunakan langkah ini hanya jika proyek sebelumnya menggunakan skema `siakad_v2` dari paket SIAKAD CI4 Tiga Peran/Lengkap.

1. Backup folder aplikasi dan ekspor database lama.
2. Gabungkan kode Admin Only ke folder `app/` serta `public/` yang sudah ada. Jangan mengganti konfigurasi `.env` apabila tetap memakai database lama.
3. Pilih database `siakad_v2` di phpMyAdmin, kemudian jalankan `database/updates/01_pengumuman.sql` dan `database/updates/02_admin_only.sql`, secara berurutan.
4. Skrip kedua membuat tabel `admin_account` dan menyalin satu akun admin lama (ID terkecil) ke ID 1, termasuk hash password yang sudah ada.
5. Pastikan akun admin tersebut tersedia. Jika belum ada, jalankan `AdminSeeder` sekali untuk membuat akun awal.
6. Login kembali menggunakan akun admin yang telah disalin.

**Jangan** menjalankan `schema.sql` atau `DemoSeeder` di database yang sudah berisi data. Tabel `user` lama tetap ada sebagai arsip dan tidak digunakan oleh aplikasi baru. Foreign key lama mungkin masih membatasi penghapusan data akademik yang terkait dengan akun versi sebelumnya. Skrip ini bukan migrasi otomatis untuk skema asli tutorial CI3.

## 10. Pengujian Sistem

### 10.1 Metode pengujian

Pengujian dirancang menggunakan skenario black-box untuk memastikan masukan, aksi pengguna, dan keluaran sistem sesuai dengan fungsi yang diharapkan. Selain itu, tersedia skrip pengujian library konversi dan perhitungan hasil studi.

```powershell
php tests/hasil_studi_test.php
```

Pemeriksaan sintaks PHP:

```powershell
Get-ChildItem app,tests -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
```

### 10.2 Skenario pengujian

> Kolom status menggunakan "Belum dikonfirmasi" untuk pengujian runtime yang belum dibuktikan pada instalasi versi akhir. Isi status aktual setelah melakukan uji di localhost.

| ID | Skenario | Hasil yang diharapkan | Status runtime |
|---|---|---|---|
| U01 | Login admin valid | Dashboard tampil. | Belum dikonfirmasi |
| U02 | Login dengan password salah | Login ditolak. | Belum dikonfirmasi |
| U03 | Akses dashboard tanpa session | Dialihkan ke login. | Belum dikonfirmasi |
| U04 | Coba masuk sebagai mahasiswa/dosen lama | Kredensial ditolak. | Belum dikonfirmasi |
| U05 | CRUD master data yang tidak berelasi | Data tersimpan/berubah/terhapus. | Belum dikonfirmasi |
| U06 | Buat penugasan dosen valid | Penugasan tersimpan. | Belum dikonfirmasi |
| U07 | Catat KRS dengan prodi dan periode sesuai | KRS tercatat. | Belum dikonfirmasi |
| U08 | Tambahkan KRS yang sama atau refresh setelah simpan | Tidak terjadi duplikasi. | Belum dikonfirmasi |
| U09 | Setujui/tolak KRS | Status berubah sesuai aksi. | Belum dikonfirmasi |
| U10 | Input nilai valid pada KRS disetujui | Nilai tersimpan. | Belum dikonfirmasi |
| U11 | Input nilai di luar 0–100 | Nilai ditolak. | Belum dikonfirmasi |
| U12 | Input nilai pada periode nonaktif | Perubahan ditolak. | Belum dikonfirmasi |
| U13 | Pilih mahasiswa dan periode pada KHS | Nilai dan IPS semester ditampilkan. | Belum dikonfirmasi |
| U14 | Buka transkrip dan cetak | Nilai terakhir dan IPK ditampilkan; cetak tersedia. | Belum dikonfirmasi |
| U15 | CRUD pengumuman | Data pengumuman dikelola admin. | Belum dikonfirmasi |
| U16 | Edit profil/ganti password | Kredensial baru dapat digunakan. | Belum dikonfirmasi |
| U17 | Logout | Session berakhir; akses akademik ditolak. | Belum dikonfirmasi |
| U18 | POST tanpa token CSRF | Request ditolak. | Belum dikonfirmasi |

### 10.3 Status validasi pengembangan

Pada paket Admin Only telah dilakukan pemeriksaan **statis** terhadap 34 route, keberadaan fungsi controller dan view, 14 form POST dengan token CSRF, skema akun tunggal, dan struktur template. Pemeriksaan sintaks JavaScript dan integritas arsip ZIP juga dilakukan. Pemeriksaan ini bukan pengganti pengujian runtime PHP, SQL, dan antarmuka browser.

Lingkungan pembuatan paket tidak memiliki PHP/Composer/MySQL untuk menjalankan uji integrasi CI4. Hasil uji runtime pada komputer pengguna belum dikonfirmasi dalam laporan ini.

## 11. Publikasi ke GitHub

Sebelum melakukan commit, pastikan `.gitignore` mengabaikan konfigurasi rahasia, dependensi hasil instalasi, dan data runtime:

```gitignore
.env
/vendor/
/writable/logs/*
/writable/cache/*
/writable/session/*
/writable/uploads/*
```

Jangan unggah ekspor database yang memuat data pribadi nyata, password asli, token, maupun log yang sensitif. Sertakan struktur SQL, source code, assets, dan dokumentasi yang diperlukan.

Jika repository telah terhubung ke GitHub:

```powershell
git status
git remote -v
git branch --show-current
git add -A
git status
git commit -m "Complete SIAKAD CI4 administrator-only system"
git push origin main
```

Sesuaikan `main` dengan nama branch yang digunakan. Jika belum memiliki upstream, gunakan `git push -u origin main`. Jika file rahasia sudah pernah terlacak oleh Git, menambahkannya ke `.gitignore` saja tidak menghapus riwayat; keluarkan file tersebut dari tracking dan ganti kredensial yang telah terpapar.

## 12. Kesimpulan dan Keterbatasan

Pengembangan SIAKAD berbasis CodeIgniter 4 menghasilkan rancangan aplikasi pengelolaan akademik yang terpusat dan menggunakan satu akun administrator. Integrasi antarentitas database memungkinkan pengelolaan data master, penugasan, KRS, input nilai, KHS, transkrip, serta informasi kampus dari satu antarmuka. Pemisahan MVC membantu menyusun logika sistem secara terstruktur, sedangkan session, hashing password, routing eksplisit, CSRF, validasi, dan constraint database menyediakan proteksi dasar terhadap kesalahan dan akses yang tidak sah.

Versi Admin Only dipilih untuk memfokuskan proyek pada pengelolaan akademik dan mengurangi kompleksitas sistem multi-user. Meskipun modul telah diimplementasikan, keberhasilan operasional menyeluruh masih harus dibuktikan dengan pengujian runtime di lingkungan lokal pengguna.

Pengembangan berikutnya dapat mencakup audit keamanan, pengujian otomatis integrasi, pengelolaan historis kurikulum, pemisahan controller per modul apabila aplikasi semakin besar, pencadangan database, serta aturan akademik yang divalidasi secara resmi sebelum aplikasi digunakan pada sistem produksi.

## 13. Referensi

- [Playlist tutorial Sistem Informasi Akademik CodeIgniter 3](https://www.youtube.com/watch?v=VaA_dmqs5so&list=PLce3Eyp7oY9_hXzGACf988F1ojvQlYmB0) — referensi awal pengembangan.
- [Dokumentasi CodeIgniter 4](https://codeigniter4.github.io/userguide/) — referensi framework.
- [Dokumentasi PHP](https://www.php.net/manual/en/) — referensi bahasa dan fungsi PHP.
- [Peraturan Rektor ITS Nomor 33 Tahun 2025](https://www.its.ac.id/pwk/wp-content/uploads/sites/35/2026/06/SALINAN_Peraturan-Rektor-Nomor-33-Tahun-2025-Peraturan-Akademik-ITS_organized.pdf#page=43) — rujukan skala nilai yang digunakan pada versi proyek.
- [Profil resmi ITS](https://www.its.ac.id/tentang-its/profil-singkat/), [sejarah ITS](https://www.its.ac.id/dewanprofesor/tentang-kami/profil-singkat/), dan [kontak ITS](https://www.its.ac.id/contact/) — sumber informasi kampus dari versi aplikasi sebelumnya.

---

**Ananda Faris Ghazi Ramadhan — Teknik Informatika, Institut Teknologi Sepuluh Nopember**
