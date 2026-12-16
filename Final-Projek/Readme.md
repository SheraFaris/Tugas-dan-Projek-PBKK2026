# LAPORAN IMPLEMENTASI SISTEM INFORMASI AKADEMIK (SIAKAD) BERBASIS CODEIGNITER 4

**Disusun oleh:** Ananda Faris Ghazi Ramadhan  
**NRP:** [Isi NRP]  
**Mata Kuliah:** Pemrograman Berbasis Kerangka Kerja (PBKK)  
**Program Studi:** Teknik Informatika  
**Institut:** Institut Teknologi Sepuluh Nopember  
**Tahun:** 2026

---

## Abstrak

Sistem Informasi Akademik (SIAKAD) merupakan aplikasi berbasis web yang dirancang untuk mendukung pengelolaan informasi dan kegiatan akademik perguruan tinggi secara terpusat. Proyek ini mengembangkan sistem akademik awal menggunakan framework CodeIgniter 4, bahasa pemrograman PHP, dan basis data MySQL/MariaDB. Sistem menerapkan arsitektur Model–View–Controller (MVC) dan pembagian hak akses berdasarkan tiga peran pengguna, yaitu administrator, dosen, dan mahasiswa. Administrator bertugas mengelola data master, akun pengguna, penugasan dosen, serta pengajuan Kartu Rencana Studi (KRS). Dosen dapat mengelola nilai peserta perkuliahan yang diampunya, sedangkan mahasiswa dapat mengajukan KRS dan melihat hasil studinya. Implementasi juga mencakup autentikasi berbasis session, penyimpanan hash password, verifikasi peran, pembatasan kepemilikan data, dan token CSRF. Hasil pengembangan berupa source code aplikasi, skema database, dan seeder data demonstrasi. Pemeriksaan statis telah dilakukan pada paket pengembangan, sedangkan verifikasi fungsional secara menyeluruh masih memerlukan pengujian pada lingkungan PHP dan MySQL.

**Kata kunci:** SIAKAD, CodeIgniter 4, MVC, CRUD, autentikasi, KRS, MySQL.

---

# BAB I — PENDAHULUAN

## 1.1 Latar Belakang

Pengelolaan data akademik merupakan bagian penting dari operasional perguruan tinggi. Data mahasiswa, dosen, jurusan, program studi, mata kuliah, periode akademik, rencana studi, dan nilai saling berkaitan. Pengelolaan pada beberapa sistem yang terpisah dapat mempersulit pencarian data, pembaruan informasi, serta pemeriksaan konsistensi data. Oleh karena itu, diperlukan sebuah sistem informasi yang memungkinkan pengelola akademik dan pengguna lain mengakses data melalui layanan yang terintegrasi.

Pada proyek ini, SIAKAD dikembangkan menggunakan CodeIgniter 4. Pengembangan berangkat dari modul administrator yang sudah tersedia pada proyek sebelumnya, kemudian diperluas dengan akses dosen dan mahasiswa. Pembagian akses dilakukan agar pengguna hanya dapat melihat atau mengubah informasi yang sesuai dengan tanggung jawabnya.

## 1.2 Rumusan Masalah

1. Bagaimana mengembangkan sistem informasi akademik menggunakan framework CodeIgniter 4?
2. Bagaimana menerapkan arsitektur MVC dalam pengelolaan data akademik?
3. Bagaimana membatasi fitur berdasarkan peran administrator, dosen, dan mahasiswa?
4. Bagaimana mengintegrasikan proses pengajuan KRS, persetujuan KRS, pengisian nilai, dan penyajian hasil studi?

## 1.3 Tujuan

1. Mengembangkan aplikasi SIAKAD berbasis web dengan tiga peran pengguna.
2. Menerapkan operasi CRUD (Create, Read, Update, Delete) pada data master akademik.
3. Mengintegrasikan pengelolaan rencana studi dan nilai mahasiswa.
4. Menerapkan autentikasi, otorisasi, serta validasi data pada aplikasi.
5. Menyediakan dokumentasi instalasi, pengujian, dan pengelolaan source code melalui GitHub.

## 1.4 Batasan Masalah

- Sistem menyediakan tiga peran: administrator, dosen, dan mahasiswa.
- Satu mata kuliah dalam satu periode mempunyai satu dosen pengampu.
- Persetujuan KRS dilakukan oleh administrator.
- Penilaian menggunakan angka 0–100; belum mencakup nilai huruf, IP, atau IPK.
- Sistem belum mencakup jadwal ruang, presensi, pembayaran, unggah foto, batas total SKS, kelas paralel, maupun pemeriksaan prasyarat.
- Data demonstrasi bersifat fiktif; migrasi database lama tidak dilaksanakan otomatis karena dump database lama tidak tersedia.

# BAB II — LANDASAN TEORI

## 2.1 Sistem Informasi Akademik

Sistem Informasi Akademik adalah aplikasi yang mengintegrasikan data dan kegiatan akademik untuk mendukung pengelolaan administrasi serta penyampaian informasi kepada pengguna. Dalam proyek ini, SIAKAD berfokus pada data master, penugasan pengajar, rencana studi, persetujuan pengajuan, dan hasil penilaian.

## 2.2 CodeIgniter 4 dan Arsitektur MVC

CodeIgniter 4 merupakan framework PHP yang menyediakan struktur untuk pengembangan aplikasi web. Proyek menggunakan pola MVC yang memisahkan tanggung jawab aplikasi menjadi:

- **Model:** mengakses dan memanipulasi data dalam database.
- **View:** menampilkan antarmuka, tabel, formulir, dan notifikasi.
- **Controller:** menangani request pengguna, validasi, aturan bisnis, dan pemilihan view.

Pemisahan tanggung jawab membantu pengembangan dan pemeliharaan kode. Routes menghubungkan URL dan metode HTTP dengan fungsi controller yang sesuai.

## 2.3 CRUD dan Basis Data Relasional

CRUD merupakan empat operasi dasar pengelolaan data: membuat (Create), membaca (Read), memperbarui (Update), dan menghapus (Delete). Basis data relasional menyimpan informasi dalam tabel, menggunakan primary key untuk mengidentifikasi baris serta foreign key untuk mempertahankan hubungan antartabel.

## 2.4 Autentikasi dan Otorisasi

Autentikasi memeriksa identitas pengguna melalui username dan password. Otorisasi memeriksa apakah pengguna berhak melakukan tindakan tertentu. Sistem menggunakan session untuk menyimpan ID pengguna yang telah login, hash password sebagai representasi password tersimpan, serta verifikasi peran dan kepemilikan data sebelum operasi sensitif dijalankan.

# BAB III — ANALISIS DAN PERANCANGAN SISTEM

## 3.1 Kebutuhan Fungsional

| Modul | Administrator | Dosen | Mahasiswa |
|---|---|---|---|
| Login/logout | Ya | Ya | Ya |
| Dashboard | Ya | Ya | Ya |
| CRUD jurusan, prodi, mahasiswa, dosen, mata kuliah, tahun akademik | Ya | Tidak | Tidak |
| Lihat dan buat akun | Ya | Tidak | Tidak |
| Penugasan dosen | Kelola | Lihat milik sendiri | Tidak |
| KRS | Kelola semua | Lihat peserta disetujui melalui Nilai/Dashboard | Lihat dan ajukan milik sendiri |
| Persetujuan KRS | Ya | Tidak | Tidak |
| Nilai | Lihat | Isi/edit kelas yang diampu | Lihat milik sendiri |
| Profil dan password | Milik sendiri | Milik sendiri | Milik sendiri |

## 3.2 Kebutuhan Nonfungsional

- Penggunaan browser dan antarmuka responsif.
- Penyimpanan data akademik pada database relasional.
- Pembatasan akses pada controller, bukan hanya menu antarmuka.
- Validasi formulir untuk menjaga konsistensi data.
- Pesan keberhasilan dan kegagalan ketika melakukan operasi.
- Kemudahan pemeliharaan source code melalui pemisahan MVC serta Git.

## 3.3 Arsitektur Sistem

```mermaid
flowchart LR
    U[Pengguna] --> B[Browser]
    B --> R[Routes]
    R --> C[Siakad Controller]
    C --> A{Autentikasi dan otorisasi}
    A -->|Diizinkan| M[AkademikModel]
    A -->|Tidak diizinkan| E[Login atau HTTP 403]
    M <--> D[(MySQL)]
    C --> V[View]
    V --> B
```

Request pengguna diteruskan melalui routes kepada controller. Pemeriksaan autentikasi dan hak akses dilakukan sebelum pengolahan data. Controller mengakses database melalui model, kemudian menghasilkan tampilan atau redirect kepada pengguna.

## 3.4 Perancangan Basis Data

Database `siakad_v2` memiliki sembilan tabel utama:

| Tabel | Primary key | Fungsi |
|---|---|---|
| jurusan | id_jurusan | Menyimpan jurusan |
| prodi | id_prodi | Menyimpan prodi dan jurusan |
| mahasiswa | id | Menyimpan identitas mahasiswa, termasuk NIM unik |
| dosen | id_dosen | Menyimpan identitas dosen |
| matakuliah | kode_matakuliah | Menyimpan katalog mata kuliah |
| tahun_akademik | id_thn_akad | Menyimpan tahun, semester, dan status periode |
| user | id | Menyimpan akun, hash password, peran, dan relasi identitas |
| penugasan | id_penugasan | Menghubungkan dosen, mata kuliah, dan periode |
| krs | id_krs | Menyimpan rencana studi, status, dan nilai |

### Diagram relasi

```mermaid
erDiagram
    JURUSAN ||--o{ PRODI : memiliki
    PRODI ||--o{ MAHASISWA : menaungi
    PRODI ||--o{ DOSEN : menaungi
    PRODI ||--o{ MATAKULIAH : menawarkan
    MAHASISWA o|--o| USER : profil_akun
    DOSEN o|--o| USER : profil_akun
    DOSEN ||--o{ PENUGASAN : mengampu
    MATAKULIAH ||--o{ PENUGASAN : ditawarkan
    TAHUN_AKADEMIK ||--o{ PENUGASAN : periode
    MAHASISWA ||--o{ KRS : mengajukan
    MATAKULIAH ||--o{ KRS : dipilih
    TAHUN_AKADEMIK ||--o{ KRS : periode
```

Diagram menyederhanakan struktur relasi pada `database/schema.sql`. Hubungan prodi–jurusan dan mahasiswa/dosen/matakuliah–prodi menggunakan kolom nama yang unik, sedangkan relasi akun ke mahasiswa menggunakan NIM. KRS dan penugasan terhubung secara logis melalui pasangan kode mata kuliah dan tahun akademik, bukan melalui foreign key langsung dari KRS ke ID penugasan.

Kombinasi mata kuliah dan periode pada tabel penugasan bersifat unik. Tabel KRS juga memiliki batasan unik untuk kombinasi periode, NIM, dan kode mata kuliah sehingga pengajuan ganda dapat ditolak oleh database.

## 3.5 Alur Proses Akademik

```mermaid
flowchart TD
    A[Admin menyiapkan data master dan periode] --> B[Admin membuat akun dan penugasan dosen]
    B --> C[Mahasiswa mengajukan mata kuliah]
    C --> D{Admin memeriksa KRS}
    D -->|Ditolak| E[Status Ditolak]
    D -->|Disetujui| F[Status Disetujui]
    F --> G[Dosen memasukkan nilai]
    G --> H[Mahasiswa melihat hasil studi]
```

Pengajuan hanya diperbolehkan untuk mata kuliah yang memiliki dosen pengampu, sesuai program studi mahasiswa, dan berada pada periode aktif. Nilai hanya dapat diinput oleh dosen pengampu untuk KRS yang disetujui pada periode aktif.

# BAB IV — IMPLEMENTASI SISTEM

## 4.1 Teknologi dan Lingkungan Pengembangan

| Komponen | Teknologi |
|---|---|
| Backend | PHP, CodeIgniter 4 |
| Frontend | HTML, CSS, JavaScript |
| Database | MySQL/MariaDB |
| Package manager | Composer |
| Lingkungan lokal | XAMPP dan server pengembangan CI4 |
| Version control | Git dan GitHub |

## 4.2 Implementasi Fitur

### 4.2.1 Login dan Logout

Halaman login menerima username dan password. Fungsi `authenticate()` memeriksa akun pada tabel user menggunakan `password_verify()`. Ketika login berhasil, session diregenerasi dan ID akun disimpan. Fungsi `guard()` mengambil data pengguna untuk memeriksa perannya setiap kali akses halaman yang dilindungi. Logout menghancurkan session.

### 4.2.2 Dashboard

Dashboard memberikan ringkasan informasi berdasarkan peran. Administrator melihat jumlah data akademik dan pengajuan KRS yang menunggu. Dosen melihat penugasan, peserta KRS disetujui, dan jumlah nilai terisi. Mahasiswa melihat SKS pada KRS disetujui di periode aktif, pengajuan yang menunggu, dan nilai tersedia.

### 4.2.3 Manajemen Jurusan dan Program Studi

Administrator dapat menambah, membaca, memperbarui, dan menghapus jurusan serta program studi. Program studi memiliki hubungan dengan jurusan. Database melindungi integritas hubungan ketika data masih digunakan.

### 4.2.4 Manajemen Mahasiswa dan Dosen

Administrator mengelola identitas mahasiswa menggunakan NIM dan identitas dosen menggunakan NIDN, disertai data program studi serta informasi kontak yang relevan. Identitas ini digunakan ketika akun masing-masing peran dibuat.

### 4.2.5 Manajemen Mata Kuliah dan Tahun Akademik

Administrator mengelola kode, nama, SKS, semester, serta program studi mata kuliah. Administrator juga mengelola tahun akademik, semester ganjil atau genap, dan status aktif. Informasi tersebut menentukan ketersediaan mata kuliah pada pengajuan KRS.

### 4.2.6 Manajemen Akun dan Penugasan Dosen

Administrator dapat membuat akun admin, dosen, atau mahasiswa. Akun dosen dan mahasiswa dihubungkan dengan profil yang sesuai. Password di-hash sebelum disimpan. Pada modul penugasan, administrator menetapkan dosen pengampu untuk suatu mata kuliah pada periode tertentu.

### 4.2.7 Pengelolaan KRS

Mahasiswa memilih mata kuliah dari penugasan yang sesuai, kemudian sistem menyimpan KRS dengan status Diajukan. Administrator dapat menyetujui atau menolak pengajuan tersebut. Pengajuan yang belum disetujui dan belum dinilai dapat dihapus sesuai hak akses; KRS yang disetujui tidak dapat dihapus melalui portal.

### 4.2.8 Penilaian dan Hasil Studi

Dosen memasukkan nilai numerik 0–100 melalui menu Nilai. Controller memastikan data KRS disetujui, berada pada kelas yang diampu, dan berasal dari periode aktif. Mahasiswa hanya dapat melihat hasil studi miliknya sendiri, sedangkan administrator dapat melihat nilai tanpa mengeditnya.

### 4.2.9 Profil dan Ubah Password

Pengguna melihat informasi akun dan profil sesuai perannya. Untuk mengubah password, pengguna harus memasukkan password lama, password baru, dan konfirmasi. Password baru disimpan menggunakan `password_hash()`.

## 4.3 Struktur Implementasi

```text
siakad_v2/
├── app/
│   ├── Config/Routes.php
│   ├── Controllers/
│   │   ├── BaseController.php
│   │   └── Siakad.php
│   ├── Models/AkademikModel.php
│   ├── Views/siakad/
│   │   ├── login.php
│   │   └── layout.php
│   └── Database/Seeds/DemoSeeder.php
├── database/schema.sql
├── public/assets/siakad/
│   ├── style.css
│   └── app.js
├── composer.json
├── spark
└── Readme.md
```

Struktur menampilkan file utama yang dikembangkan. File framework CodeIgniter 4 lainnya tetap diperlukan.

## 4.4 Dokumentasi Fungsi Program


### 4.4.1 Controller: `app/Controllers/Siakad.php`

| Fungsi | Route | Metode | Keterangan |
|---|---|---|---|
| `index()` | / | GET | Mengarahkan ke login atau dashboard berdasarkan session |
| `login()` | /login | GET | Menampilkan formulir login |
| `authenticate()` | /login | POST | Memeriksa akun/password, membatasi percobaan login, meregenerasi session dan menyimpan ID pengguna |
| `logout()` | /logout | POST | Menghapus session dan kembali ke login |
| `dashboard()` | /dashboard | GET | Mengambil statistik, KRS dan penugasan sesuai peran |
| `master($key, $id)` | /master/{key}, /master/{key}/edit/{id} | GET | Menampilkan daftar master dan form tambah/edit untuk administrator |
| `saveMaster($key)` | /master/{key}/save | POST | Memvalidasi kolom, kemudian insert/update berdasarkan ID |
| `deleteMaster($key)` | /master/{key}/delete | POST | Menghapus data master berdasarkan primary key |
| `accounts()` | /akun | GET | Menampilkan akun tanpa password dan pilihan profil |
| `saveAccount()` | /akun/save | POST | Memvalidasi peran dan profil, membuat akun dengan hash password |
| `assignments()` | /penugasan | GET | Menampilkan penugasan semua dosen untuk admin atau milik sendiri bagi dosen |
| `saveAssignment()` | /penugasan/save | POST | Membuat penugasan dosen untuk mata kuliah dan periode |
| `deleteAssignment()` | /penugasan/delete | POST | Menghapus penugasan jika belum memiliki KRS |
| `krs()` | /krs | GET | Menampilkan daftar KRS sesuai peran dan penawaran mata kuliah aktif |
| `addKrs()` | /krs/add | POST | Membuat pengajuan KRS setelah memeriksa prodi, penugasan dan periode |
| `statusKrs()` | /krs/status | POST | Memproses persetujuan atau penolakan KRS oleh admin |
| `deleteKrs()` | /krs/delete | POST | Menghapus KRS belum disetujui/belum dinilai sesuai izin dan kepemilikan |
| `grades()` | /nilai | GET | Menampilkan KRS disetujui beserta nilai sesuai peran |
| `saveGrade()` | /nilai/save | POST | Memvalidasi nilai, kepemilikan kelas, persetujuan KRS dan periode aktif |
| `profile()` | /profil | GET | Menampilkan profil pengguna yang login |
| `password()` | /profil/password | POST | Memverifikasi password lama dan menyimpan hash password baru |

Route lama `/administrator/auth` dan `/administrator/dashboard` merupakan alias login dan dashboard. Parameter `{key}` yang didukung: jurusan, prodi, mahasiswa, dosen, matakuliah, tahun_akademik.

#### Fungsi bantuan internal (private)

| Fungsi | Keterangan |
|---|---|
| `db()` | Menginisialisasi dan menggunakan kembali objek AkademikModel |
| `guard($roles)` | Membaca akun dari session/database dan memeriksa izin berdasarkan peran |
| `page($name, $title, $data)` | Mengirim data halaman ke layout utama |
| `post($key)` | Mengambil nilai POST berbentuk string dan menghapus spasi di tepi |
| `go($path, $msg, $ok)` | Redirect dengan pesan sukses atau gagal |
| `write($action, $path, $success)` | Menjalankan operasi penyimpanan dan menangani exception database |
| `configs()` | Mendefinisikan tabel master yang diizinkan, primary key serta field formulir |
| `config($key)` | Memilih konfigurasi master atau menghasilkan 404 jika tidak dikenal |
| `options($key)` | Menyiapkan opsi dropdown, seperti daftar jurusan, prodi, semester dan status |

### 4.4.2 Model: `app/Models/AkademikModel.php`

| Fungsi | Keterangan |
|---|---|
| `rows($table, $where)` | Membaca daftar baris dari tabel, dengan kondisi opsional |
| `one($table, $where)` | Mengambil satu baris berdasarkan kondisi |
| `saveRow($table, $data, $where)` | Insert jika kondisi kosong, update jika kondisi diberikan |
| `removeRow($table, $where)` | Delete dengan kondisi; menolak penghapusan tanpa kondisi |
| `krsRows($where, $dosen)` | Menggabungkan tabel KRS, mahasiswa, mata kuliah, periode dan penugasan; memfilter dosen jika ditentukan |
| `offerings()` | Mengambil daftar penawaran mata kuliah dari penugasan, dosen dan periode |

### 4.4.3 Controller Dasar, Seeder, dan Frontend

- `BaseController::initController()`: memuat helper form, URL dan security, serta menginisialisasi controller dasar CI4.
- `DemoSeeder::run()`: mengisi data akademik contoh, penugasan, KRS dan tiga akun demo pada database kosong.
- `login.php`: form autentikasi.
- `layout.php`: sidebar berdasarkan peran, dashboard, tabel, form, pesan notifikasi dan profil.
- `style.css`: tampilan dan layout responsif.
- `app.js`: konfirmasi penghapusan, pencarian tabel di sisi klien, dan pilihan profil berdasarkan peran ketika membuat akun.
- `Routes.php`: mendefinisikan route eksplisit, mematikan auto-route, dan menambahkan filter CSRF.

## 4.5 Implementasi Validasi dan Keamanan

1. Verifikasi password menggunakan `password_verify()` dan penyimpanan hash menggunakan `password_hash()`.
2. Regenerasi session setelah login berhasil, serta penghancuran session ketika logout.
3. Pemeriksaan peran melalui `guard()` pada controller.
4. Pemeriksaan kepemilikan KRS dan penugasan dosen sebelum perubahan data.
5. Penggunaan metode POST untuk aksi perubahan data dan filter CSRF pada routes.
6. Pembatasan percobaan login melalui throttler.
7. Penggunaan Query Builder dan foreign key/unique constraint untuk mendukung konsistensi data.

Mekanisme tersebut merupakan bagian dari rancangan implementasi, bukan jaminan sistem sudah aman untuk penggunaan produksi. Audit keamanan dan pengujian runtime tetap diperlukan.

# BAB V — PENGUJIAN DAN PEMBAHASAN

## 5.1 Metode Pengujian

Pengujian yang direncanakan menggunakan pendekatan black-box, yaitu memeriksa hasil aplikasi terhadap masukan dan tindakan pengguna tanpa bergantung pada detail internal kode. Selain itu, pemeriksaan statis terhadap konsistensi routes, keberadaan file, dan sintaks JavaScript telah dilakukan pada saat paket versi pengembangan dibuat.

## 5.2 Skenario Pengujian Fungsional

| No. | Skenario | Hasil yang diharapkan | Status aktual |
|---:|---|---|---|
| 1 | Login sebagai administrator | Dashboard dan menu pengelolaan admin muncul | Belum diverifikasi |
| 2 | Login sebagai dosen | Dashboard dan menu penugasan/nilai muncul | Belum diverifikasi |
| 3 | Login sebagai mahasiswa | Dashboard, KRS, dan hasil studi muncul | Belum diverifikasi |
| 4 | Login dengan password salah | Login ditolak | Belum diverifikasi |
| 5 | Tambah/edit/hapus data master tanpa relasi | Perubahan tersimpan pada database | Belum diverifikasi |
| 6 | Membuat akun baru sesuai profil | Akun dapat digunakan untuk login | Belum diverifikasi |
| 7 | Membuat penugasan dosen | Mata kuliah tersedia pada penugasan | Belum diverifikasi |
| 8 | Mahasiswa mengajukan IF102 pada periode aktif | KRS berstatus Diajukan | Belum diverifikasi |
| 9 | Mahasiswa mengajukan IF102 dua kali | Pengajuan ganda ditolak | Belum diverifikasi |
| 10 | Administrator menyetujui KRS | Status Disetujui | Belum diverifikasi |
| 11 | Dosen pengampu memasukkan nilai 91 | Nilai 91 tersimpan | Belum diverifikasi |
| 12 | Mahasiswa membuka KHS | Nilai 91 muncul pada akun yang sesuai | Belum diverifikasi |
| 13 | Mahasiswa membuka /akun | HTTP 403 | Belum diverifikasi |
| 14 | Dosen mencoba mengubah nilai kelas lain | HTTP 403 | Belum diverifikasi |
| 15 | Mahasiswa mencoba menghapus KRS orang lain | Perubahan ditolak | Belum diverifikasi |
| 16 | Mengirim POST tanpa token CSRF yang valid | Permintaan ditolak | Belum diverifikasi |
| 17 | Logout lalu mengakses dashboard | Dialihkan ke halaman login | Belum diverifikasi |

**Catatan:** kolom Status aktual sengaja tidak diisi sebagai Berhasil karena belum tersedia hasil pengujian langsung dari komputer pengguna. Lingkungan pembuatan paket tidak memiliki PHP, Composer, atau MySQL untuk memverifikasi keseluruhan aplikasi secara runtime. Ubah kolom tersebut setelah setiap skenario diuji.

## 5.3 Pembahasan

Dari struktur source code yang dibuat, sistem menerapkan pembagian peran melalui pemeriksaan di controller dan menyimpan data akademik dalam tabel yang saling berhubungan. Rangkaian proses akademik dirancang agar dimulai dari persiapan data master, dilanjutkan pengajuan KRS, persetujuan, dan penilaian. Hal ini memungkinkan setiap peran memiliki tanggung jawab yang berbeda tanpa harus menggunakan aplikasi terpisah.

Namun, data yang saling terhubung juga menimbulkan kebutuhan validasi tambahan. Penugasan dosen harus dibuat sebelum suatu mata kuliah ditawarkan melalui KRS, sedangkan proses penilaian harus memeriksa status persetujuan KRS. Aplikasi belum menerapkan seluruh kebijakan akademik institusi, seperti batas SKS, kelas paralel, atau skala konversi IPK. Oleh karena itu, kesesuaian aplikasi untuk penggunaan nyata masih perlu diuji dan disesuaikan dengan kebutuhan institusi.

## 5.4 Dokumentasi Tangkapan Layar

Tambahkan tangkapan layar yang benar-benar dihasilkan dari project lokal setelah pengujian. Daftar bukti yang dapat dilampirkan:

| Gambar | Tampilan yang harus direkam |
|---|---|
| 1 | Halaman login |
| 2 | Dashboard administrator |
| 3 | CRUD salah satu data master |
| 4 | Form penugasan dosen |
| 5 | Dashboard mahasiswa dan form pengajuan KRS |
| 6 | KRS setelah disetujui administrator |
| 7 | Halaman input nilai dosen |
| 8 | Halaman KHS mahasiswa |
| 9 | Bukti penolakan akses halaman admin dari akun mahasiswa |

Simpan hasil tangkapan layar pada folder `docs/screenshots/` dan gunakan Markdown, misalnya:

```markdown
![Dashboard Administrator](docs/screenshots/dashboard-admin.png)
```

Nama gambar di atas adalah contoh path, bukan file yang sudah tersedia. Hindari menampilkan data pribadi nyata ketika menyertakan gambar pada repository.

# BAB VI — KESIMPULAN DAN SARAN

## 6.1 Kesimpulan

Project SIAKAD berbasis CodeIgniter 4 dirancang dengan arsitektur MVC untuk mengintegrasikan proses akademik dengan tiga hak akses, yaitu administrator, dosen, dan mahasiswa. Modul yang dikembangkan mencakup autentikasi, CRUD data master, manajemen akun, penugasan pengajar, pengajuan dan persetujuan KRS, pengisian nilai, hasil studi, serta perubahan password. Pembatasan peran dan kepemilikan data diterapkan pada sisi server untuk mendukung kontrol akses aplikasi.

Source code, skema database, dan data demonstrasi telah disiapkan sebagai dasar pengembangan. Walaupun pemeriksaan statis telah dilakukan, keberhasilan implementasi secara keseluruhan belum dapat disimpulkan tanpa menjalankan pengujian fungsional pada lingkungan PHP dan MySQL.

## 6.2 Saran Pengembangan

1. Menambahkan konversi nilai huruf, perhitungan IP/IPK, dan pencetakan KHS.
2. Menambahkan jadwal perkuliahan, kelas paralel, presensi, serta prasyarat dan batas SKS.
3. Mengembangkan persetujuan KRS oleh dosen wali sesuai kebijakan institusi.
4. Menambahkan manajemen akun lanjutan, audit log, dan pemulihan password yang aman.
5. Melakukan pengujian fungsional, integrasi, keamanan, serta evaluasi antarmuka sebelum deployment.

---

# LAMPIRAN A — PANDUAN INSTALASI DAN PENGGUNAAN

## A.1 Instalasi

Paket SIAKAD merupakan overlay source code untuk starter CodeIgniter 4. Untuk memasang pada project baru, pastikan PHP, Composer, MySQL, dan Git tersedia.

```powershell
composer create-project codeigniter4/appstarter siakad_v2
cd siakad_v2
```

Salin isi folder `app` dan `public` dari paket ke project baru. Salin juga folder `database`. Jangan menimpa project sebelumnya.

Jalankan MySQL menggunakan XAMPP, lalu impor `database/schema.sql` melalui phpMyAdmin untuk membuat database baru `siakad_v2`.

Buat file `.env` apabila belum tersedia:

```powershell
Copy-Item env .env
```

Konfigurasi contoh untuk lingkungan lokal:

```ini
CI_ENVIRONMENT = development
app.baseURL = 'http://localhost:8080/'
database.default.hostname = localhost
database.default.database = siakad_v2
database.default.username = root
database.default.password =
database.default.DBDriver = MySQLi
database.default.port = 3306
```

Sesuaikan konfigurasi dengan database lokal. Jangan menggunakan kredensial contoh XAMPP untuk produksi. Kemudian jalankan:

```powershell
php spark db:seed DemoSeeder
php spark routes
php spark serve
```

Seeder hanya dijalankan sekali pada database baru yang kosong. Akses aplikasi melalui http://localhost:8080.

## A.2 Akun Demo Lokal

| Peran | Username | Password |
|---|---|---|
| Administrator | admin | DemoSiakad!2026 |
| Dosen | dosen | DemoSiakad!2026 |
| Mahasiswa | mahasiswa | DemoSiakad!2026 |

Akun demo menggunakan data fiktif dan tidak boleh digunakan pada deployment produksi. Ganti password sebelum penggunaan di luar lingkungan uji.

# LAMPIRAN B — PENGELOLAAN SOURCE CODE DENGAN GIT DAN GITHUB

## B.1 Menyiapkan Repository

Buka terminal PowerShell pada root project (tempat file `spark` berada). Pastikan file `Readme.md` ini diletakkan di root project. Untuk repository baru:

```powershell
git init
git branch -M main
```

Apabila project merupakan subfolder repository tugas yang sudah memiliki Git, jangan melakukan `git init` ulang; gunakan root repository yang sudah ada.

## B.2 Melindungi File Lokal

Gabungkan aturan berikut ke `.gitignore` yang telah disediakan CodeIgniter 4:

```gitignore
.env
.env.*
!.env.example
/vendor/
/auth.json
/writable/cache/*
/writable/logs/*
/writable/session/*
/writable/debugbar/*
/writable/uploads/*
!/writable/*/index.html
!/writable/*/.gitkeep
!/writable/*/.htaccess
/public/assets/uploads/
/referensi/
```

Pertahankan file scaffold dan pelindung yang diperlukan oleh CI4. Jangan mengirim file konfigurasi rahasia, data pribadi, foto, session, log, token atau dump database nyata. File skema database dan seeder fiktif dapat disertakan agar project dapat direproduksi.

## B.3 Commit dan Push

Periksa file yang akan disimpan pada Git:

```powershell
git check-ignore -v .env vendor/
git add .
git status
git diff --cached --stat
git ls-files -- .env vendor/
```

Hasil perintah terakhir seharusnya kosong. Jika file rahasia sudah ter-track, keluarkan dari index secara terkontrol sebelum commit; bila kredensial pernah dipublikasikan, rotasi kredensial karena menghapus file saja tidak menghapus riwayat Git.

```powershell
git commit -m "Implementasi Sistem Informasi Akademik CI4 tiga role"
```

Buat repository kosong baru pada GitHub, misalnya `siakad-ci4`. Gunakan repository Private jika kode atau materi akademik belum dimaksudkan untuk publik. Salin alamat repository, kemudian:

```powershell
git remote add origin https://github.com/USERNAME/siakad-ci4.git
git push -u origin main
```

Ganti USERNAME dengan username GitHub yang benar. Jika repository sudah memiliki remote, periksa dengan `git remote -v` dan jangan menggantinya sembarangan.

## B.4 Pengiriman Perubahan Berikutnya

```powershell
git status
git add .
git diff --cached --stat
git commit -m "Deskripsi perubahan"
git push
```

GitHub menyimpan source code, bukan menjalankan aplikasi PHP atau database MySQL secara otomatis.

## B.5 Menjalankan Hasil Clone

Untuk project CI4 lengkap yang sudah diunggah, pengguna lain dapat menjalankan:

```powershell
git clone https://github.com/USERNAME/siakad-ci4.git
cd siakad-ci4
composer install
Copy-Item env .env
```

Konfigurasikan database lokal, impor skema pada database kosong, jalankan seeder sekali, dan jalankan `php spark serve`. Pastikan folder `writable` yang diperlukan framework tersedia dan dapat ditulis.

---

**Sumber teknis laporan:** Source code SIAKAD yang dikembangkan, khususnya `Siakad.php`, `AkademikModel.php`, `Routes.php`, `DemoSeeder.php`, `layout.php`, dan `database/schema.sql`. Laporan mendeskripsikan versi implementasi tiga peran tersebut, bukan menyatakan bahwa seluruh skenario uji telah lulus.
