<?php
namespace App\Database\Seeds;
use CodeIgniter\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run()
    {
        if ($this->db->table('admin_account')->countAllResults() || $this->db->table('jurusan')->countAllResults()) {
            throw new \RuntimeException('Seeder hanya untuk database kosong.');
        }
        $this->db->transStart();
        $this->db->table('jurusan')->insertBatch([
            ['kode_jurusan'=>'IF','nama_jurusan'=>'Informatika'],
            ['kode_jurusan'=>'SI','nama_jurusan'=>'Sistem Informasi']
        ]);
        $this->db->table('prodi')->insertBatch([
            ['kode_prodi'=>'S1IF','nama_prodi'=>'S1 Informatika','nama_jurusan'=>'Informatika'],
            ['kode_prodi'=>'S1SI','nama_prodi'=>'S1 Sistem Informasi','nama_jurusan'=>'Sistem Informasi']
        ]);
        $this->db->table('mahasiswa')->insertBatch([
            ['nim'=>'20260001','nama_lengkap'=>'Raka Pratama','email'=>'raka@example.test','nama_prodi'=>'S1 Informatika'],
            ['nim'=>'20260002','nama_lengkap'=>'Nisa Aulia','email'=>'nisa@example.test','nama_prodi'=>'S1 Informatika'],
            ['nim'=>'20260003','nama_lengkap'=>'Dina Putri','email'=>'dina@example.test','nama_prodi'=>'S1 Sistem Informasi']
        ]);
        $this->db->table('dosen')->insertBatch([
            ['nidn'=>'D001','nama_dosen'=>'Dr. Arif Nugraha','email'=>'arif@example.test','nama_prodi'=>'S1 Informatika'],
            ['nidn'=>'D002','nama_dosen'=>'Dr. Maya Santoso','email'=>'maya@example.test','nama_prodi'=>'S1 Sistem Informasi']
        ]);
        $this->db->table('matakuliah')->insertBatch([
            ['kode_matakuliah'=>'IF101','nama_matakuliah'=>'Algoritma dan Pemrograman','sks'=>3,'semester'=>1,'nama_prodi'=>'S1 Informatika'],
            ['kode_matakuliah'=>'IF102','nama_matakuliah'=>'Basis Data','sks'=>3,'semester'=>1,'nama_prodi'=>'S1 Informatika'],
            ['kode_matakuliah'=>'IF103','nama_matakuliah'=>'Struktur Data','sks'=>3,'semester'=>2,'nama_prodi'=>'S1 Informatika'],
            ['kode_matakuliah'=>'SI101','nama_matakuliah'=>'Pengantar Sistem Informasi','sks'=>3,'semester'=>1,'nama_prodi'=>'S1 Sistem Informasi']
        ]);
        $this->db->table('tahun_akademik')->insert(['tahun_akademik'=>'2026/2027','semester'=>'Ganjil','status'=>'Aktif']);
        $period=$this->db->insertID();
        $this->db->table('tahun_akademik')->insert(['tahun_akademik'=>'2025/2026','semester'=>'Genap','status'=>'Tidak Aktif']);
        $past=$this->db->insertID();
        $d1=$this->db->table('dosen')->where('nidn','D001')->get()->getRowArray()['id_dosen'];
        $d2=$this->db->table('dosen')->where('nidn','D002')->get()->getRowArray()['id_dosen'];
        $this->db->table('penugasan')->insertBatch([
            ['id_dosen'=>$d1,'kode_matakuliah'=>'IF101','id_thn_akad'=>$period],
            ['id_dosen'=>$d1,'kode_matakuliah'=>'IF102','id_thn_akad'=>$period],
            ['id_dosen'=>$d2,'kode_matakuliah'=>'SI101','id_thn_akad'=>$period],
            ['id_dosen'=>$d1,'kode_matakuliah'=>'IF103','id_thn_akad'=>$past]
        ]);
        $this->db->table('krs')->insertBatch([
            ['nim'=>'20260001','kode_matakuliah'=>'IF101','id_thn_akad'=>$period,'status'=>'Disetujui','nilai'=>88],
            ['nim'=>'20260002','kode_matakuliah'=>'IF101','id_thn_akad'=>$period,'status'=>'Diajukan','nilai'=>null],
            ['nim'=>'20260003','kode_matakuliah'=>'SI101','id_thn_akad'=>$period,'status'=>'Disetujui','nilai'=>null],
            ['nim'=>'20260001','kode_matakuliah'=>'IF103','id_thn_akad'=>$past,'status'=>'Disetujui','nilai'=>75]
        ]);
        $this->db->table('pengumuman')->insertBatch([
            ['judul'=>'Panduan pengajuan KRS','isi'=>'Contoh informasi portal: administrator mencatat KRS mahasiswa dan menyetujui pengajuan melalui menu KRS.','kategori'=>'Akademik','tanggal'=>'2026-12-16','status'=>'Terbit'],
            ['judul'=>'Panduan melihat KHS','isi'=>'Contoh informasi portal: setelah nilai diinput, pilih tahun akademik dan semester pada menu Kartu Hasil Studi.','kategori'=>'Akademik','tanggal'=>'2026-12-16','status'=>'Terbit']
        ]);
        $this->db->table('admin_account')->insert([
            'id'=>1,'username'=>'admin','email'=>'admin@example.test',
            'password'=>password_hash('DemoSiakad!2026',PASSWORD_DEFAULT)
        ]);
        $this->db->transComplete();
        if (!$this->db->transStatus()) throw new \RuntimeException('Seeder gagal.');
    }
}
