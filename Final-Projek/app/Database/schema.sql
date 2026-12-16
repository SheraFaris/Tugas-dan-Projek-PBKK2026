-- Untuk database baru. Jangan impor langsung ke database lama.
CREATE DATABASE IF NOT EXISTS siakad_v2 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE siakad_v2;
CREATE TABLE jurusan (
 id_jurusan INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, kode_jurusan VARCHAR(30) NOT NULL UNIQUE,
 nama_jurusan VARCHAR(150) NOT NULL UNIQUE
) ENGINE=InnoDB;
CREATE TABLE prodi (
 id_prodi INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, kode_prodi VARCHAR(30) NOT NULL UNIQUE,
 nama_prodi VARCHAR(150) NOT NULL UNIQUE, nama_jurusan VARCHAR(150) NOT NULL,
 FOREIGN KEY (nama_jurusan) REFERENCES jurusan(nama_jurusan) ON UPDATE CASCADE
) ENGINE=InnoDB;
CREATE TABLE mahasiswa (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, nim VARCHAR(30) NOT NULL UNIQUE,
 nama_lengkap VARCHAR(150) NOT NULL, alamat TEXT, email VARCHAR(150), telpon VARCHAR(30),
 tempat_lahir VARCHAR(100), tanggal_lahir DATE NULL, jenis_kelamin VARCHAR(20),
 nama_prodi VARCHAR(150) NOT NULL, photo VARCHAR(255) NOT NULL DEFAULT '',
 FOREIGN KEY (nama_prodi) REFERENCES prodi(nama_prodi) ON UPDATE CASCADE
) ENGINE=InnoDB;
CREATE TABLE dosen (
 id_dosen INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, nidn VARCHAR(30) NOT NULL UNIQUE,
 nama_dosen VARCHAR(150) NOT NULL, email VARCHAR(150), nama_prodi VARCHAR(150) NOT NULL,
 FOREIGN KEY (nama_prodi) REFERENCES prodi(nama_prodi) ON UPDATE CASCADE
) ENGINE=InnoDB;
CREATE TABLE matakuliah (
 kode_matakuliah VARCHAR(30) PRIMARY KEY, nama_matakuliah VARCHAR(150) NOT NULL,
 sks INT UNSIGNED NOT NULL, semester INT UNSIGNED NOT NULL, nama_prodi VARCHAR(150) NOT NULL,
 FOREIGN KEY (nama_prodi) REFERENCES prodi(nama_prodi) ON UPDATE CASCADE
) ENGINE=InnoDB;
CREATE TABLE tahun_akademik (
 id_thn_akad INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, tahun_akademik VARCHAR(20) NOT NULL,
 semester ENUM('Ganjil','Genap') NOT NULL, status ENUM('Aktif','Tidak Aktif') NOT NULL,
 UNIQUE (tahun_akademik,semester)
) ENGINE=InnoDB;
CREATE TABLE user (
 id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, username VARCHAR(80) NOT NULL UNIQUE,
 email VARCHAR(150), password VARCHAR(255) NOT NULL, level ENUM('admin','dosen','mahasiswa') NOT NULL,
 nim VARCHAR(30) NULL UNIQUE, id_dosen INT UNSIGNED NULL UNIQUE,
 FOREIGN KEY (nim) REFERENCES mahasiswa(nim) ON UPDATE CASCADE,
 FOREIGN KEY (id_dosen) REFERENCES dosen(id_dosen)
) ENGINE=InnoDB;
CREATE TABLE penugasan (
 id_penugasan INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, id_dosen INT UNSIGNED NOT NULL,
 kode_matakuliah VARCHAR(30) NOT NULL, id_thn_akad INT UNSIGNED NOT NULL,
 UNIQUE (kode_matakuliah,id_thn_akad),
 FOREIGN KEY (id_dosen) REFERENCES dosen(id_dosen),
 FOREIGN KEY (kode_matakuliah) REFERENCES matakuliah(kode_matakuliah) ON UPDATE CASCADE,
 FOREIGN KEY (id_thn_akad) REFERENCES tahun_akademik(id_thn_akad)
) ENGINE=InnoDB;
CREATE TABLE krs (
 id_krs INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, id_thn_akad INT UNSIGNED NOT NULL,
 nim VARCHAR(30) NOT NULL, kode_matakuliah VARCHAR(30) NOT NULL,
 status ENUM('Diajukan','Disetujui','Ditolak') NOT NULL DEFAULT 'Diajukan',
 nilai DECIMAL(5,2) NULL,
 UNIQUE (id_thn_akad,nim,kode_matakuliah),
 FOREIGN KEY (id_thn_akad) REFERENCES tahun_akademik(id_thn_akad),
 FOREIGN KEY (nim) REFERENCES mahasiswa(nim) ON UPDATE CASCADE,
 FOREIGN KEY (kode_matakuliah) REFERENCES matakuliah(kode_matakuliah) ON UPDATE CASCADE
) ENGINE=InnoDB;
