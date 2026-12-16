<?php

namespace App\Controllers\Administrator;

use App\Controllers\BaseController;
use App\Models\Tahunakademik_model;
use App\Models\Mahasiswa_model;
use App\Models\Krs_model;

class Krs extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in') || session()->get('level') !== 'admin') {
            session()->setFlashdata('pesan', 'Anda Belum Login!');
            return redirect()->to(site_url('administrator/auth'));
        }

        $tahunakademik_model = new Tahunakademik_model();

        $data = [
            'nim' => old('nim', ''),
            'id_thn_akad' => old('id_thn_akad', ''),
            'tahun_akademik' => $tahunakademik_model
                                ->tampil_data()
                                ->getResult()
        ];

        echo view('template_administrator/header');
        echo view('template_administrator/sidebar');
        echo view('administrator/masuk_krs', $data);
        echo view('template_administrator/footer');
    }

public function krs_aksi()
{
    if (!session()->get('logged_in') ||
        session()->get('level') !== 'admin') {

        session()->setFlashdata('pesan', 'Anda Belum Login!');

        return redirect()->to(site_url('administrator/auth'));
    }

    if (!$this->validate($this->_rulesKrs())) {
        return redirect()->to(site_url('administrator/krs'))
                         ->withInput();
    }

    $nim = $this->request->getPost('nim');
    $thn_akad = $this->request->getPost('id_thn_akad');

    return redirect()->to(
        site_url('administrator/krs/daftar/'.$nim.'/'.$thn_akad)
    );
}

    //Fungsi Baca KRS
    public function baca_krs($nim, $thn_akad)
    {
        $db = \Config\Database::connect();

        $krs = $db->table('krs as k')
                ->select('k.id_krs, k.kode_matakuliah, m.nama_matakuliah, m.sks')
                ->where('k.nim', $nim)
                ->where('k.id_thn_akad', $thn_akad)
                ->join(
                    'matakuliah as m',
                    'm.kode_matakuliah = k.kode_matakuliah'
                )
                ->get()
                ->getResult();

        return $krs;
    }    

    public function tambah_krs($nim, $thn_akad)
    {
        if (!session()->get('logged_in') || session()->get('level') !== 'admin') {
            session()->setFlashdata('pesan', 'Anda Belum Login!');
            return redirect()->to(site_url('administrator/auth'));
        }

        $tahunakademik_model = new Tahunakademik_model();

        $tahun_akademik = $tahunakademik_model->get_by_id($thn_akad);

        if ($tahun_akademik === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Tahun Akademik tidak ditemukan!'
            );
        }

        // Mengambil daftar Mata Kuliah
        $db = \Config\Database::connect();

        $dropdowns = $db->table('matakuliah')
                        ->select('kode_matakuliah, nama_matakuliah')
                        ->get()
                        ->getResult();

        $dropDownList = [
            '' => '-- Pilih Mata Kuliah --'
        ];

        foreach ($dropdowns as $dropdown) {
            $dropDownList[$dropdown->kode_matakuliah] =
                $dropdown->nama_matakuliah;
        }

        $data = [
            'id_krs'          => set_value('id_krs'),
            'id_thn_akad'     => $thn_akad,
            'thn_akad_smt'    => $tahun_akademik->tahun_akademik,
            'semester'       => $tahun_akademik->semester,
            'nim'            => $nim,
            'kode_matakuliah' => set_value('kode_matakuliah'),
            'dropDownList'   => $dropDownList
        ];

        echo view('template_administrator/header');
        echo view('template_administrator/sidebar');
        echo view('administrator/krs_form', $data);
        echo view('template_administrator/footer');
    }

    public function tambah_krs_aksi()
    {
        if (!session()->get('logged_in') || session()->get('level') !== 'admin') {
            session()->setFlashdata('pesan', 'Anda Belum Login!');
            return redirect()->to(site_url('administrator/auth'));
        }

        $nim = $this->request->getPost('nim');
        $id_thn_akad = $this->request->getPost('id_thn_akad');
        $kode_matakuliah = $this->request->getPost('kode_matakuliah');

        // Validasi input
        if (!$this->validate($this->_rules())) {
            return redirect()->back()->withInput();
        }

        $krs_model = new Krs_model();

        $data = [
            'id_thn_akad'     => $id_thn_akad,
            'nim'             => $nim,
            'kode_matakuliah' => $kode_matakuliah
        ];

        // Menyimpan data KRS
        if ($krs_model->insert($data) === false) {
            session()->setFlashdata(
                'pesan_error',
                'Data KRS Gagal Ditambahkan!'
            );

            return redirect()->back()->withInput();
        }

        session()->setFlashdata(
            'pesan',
            'Data KRS Berhasil Ditambahkan!'
        );

        return redirect()->to(
            site_url(
                'administrator/krs/daftar/'.$nim.'/'.$id_thn_akad
            )
        );
    }

public function daftar($nim, $thn_akad)
{
    if (!session()->get('logged_in') ||
        session()->get('level') !== 'admin') {

        session()->setFlashdata('pesan', 'Anda Belum Login!');

        return redirect()->to(site_url('administrator/auth'));
    }

    $mahasiswa_model = new Mahasiswa_model();
    $tahunakademik_model = new Tahunakademik_model();

    $mahasiswa = $mahasiswa_model->get_by_id($nim);

    if ($mahasiswa === null) {
        session()->setFlashdata(
            'pesan',
            'Data Mahasiswa yang Anda Input Belum Terdaftar!'
        );

        return redirect()->to(site_url('administrator/krs'));
    }

    $tahun_akademik = $tahunakademik_model->get_by_id($thn_akad);

    if ($tahun_akademik === null) {
        session()->setFlashdata(
            'pesan',
            'Data Tahun Akademik Tidak Ditemukan!'
        );

        return redirect()->to(site_url('administrator/krs'));
    }

    $dataKrs = [
        'krs_data'       => $this->baca_krs($nim, $thn_akad),
        'nim'            => $nim,
        'id_thn_akad'    => $thn_akad,
        'tahun_akademik' => $tahun_akademik->tahun_akademik,
        'semester'       => $tahun_akademik->semester,
        'nama_lengkap'   => $mahasiswa->nama_lengkap,
        'prodi'          => $mahasiswa->nama_prodi
    ];

    echo view('template_administrator/header');
    echo view('template_administrator/sidebar');
    echo view('administrator/krs_list', $dataKrs);
    echo view('template_administrator/footer');
}    

    public function update($id)
    {
        // Periksa status login
        if (!session()->get('logged_in') ||
            session()->get('level') !== 'admin') {

            session()->setFlashdata(
                'pesan',
                'Anda Belum Login!'
            );

            return redirect()->to(
                site_url('administrator/auth')
            );
        }

        // Memanggil Model
        $krs_model = new Krs_model();
        $tahunakademik_model = new Tahunakademik_model();

        // Mengambil data KRS berdasarkan ID
        $row = $krs_model->get_by_id($id);

        // Memeriksa keberadaan data KRS
        if ($row === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException
                ::forPageNotFound('Data KRS Tidak Ada!');
        }

        $th = $row->id_thn_akad;

        // Mengambil data Tahun Akademik
        $tahun_akademik = $tahunakademik_model->get_by_id($th);

        if ($tahun_akademik === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException
                ::forPageNotFound('Tahun Akademik Tidak Ditemukan!');
        }

        // Mengambil daftar Mata Kuliah
        $db = \Config\Database::connect();

        $dropdowns = $db->table('matakuliah')
                        ->select('kode_matakuliah, nama_matakuliah')
                        ->get()
                        ->getResult();

        $dropDownList = [
            '' => '-- Pilih Mata Kuliah --'
        ];

        foreach ($dropdowns as $dropdown) {
            $dropDownList[$dropdown->kode_matakuliah] =
                $dropdown->nama_matakuliah;
        }

        // Menyiapkan data untuk View
        $data = [
            'id_krs'          => $row->id_krs,
            'id_thn_akad'     => $row->id_thn_akad,
            'nim'            => $row->nim,
            'kode_matakuliah' => old(
                'kode_matakuliah',
                $row->kode_matakuliah
            ),
            'thn_akad_smt'    => $tahun_akademik->tahun_akademik,
            'semester'       => $tahun_akademik->semester,
            'dropDownList'   => $dropDownList
        ];

        // Menampilkan View
        echo view('template_administrator/header');
        echo view('template_administrator/sidebar');
        echo view('administrator/krs_update', $data);
        echo view('template_administrator/footer');
    }

    public function update_aksi()
    {
        // Periksa status login
        if (!session()->get('logged_in') ||
            session()->get('level') !== 'admin') {

            session()->setFlashdata('pesan', 'Anda Belum Login!');

            return redirect()->to(
                site_url('administrator/auth')
            );
        }

        // Validasi input
        $rules = $this->_rules();

        $rules['id_krs'] = 'required|is_natural_no_zero';

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput();
        }

        // Mengambil data dari form
        $id_krs = $this->request->getPost('id_krs');
        $nim = $this->request->getPost('nim');
        $id_thn_akad = $this->request->getPost('id_thn_akad');
        $kode_matakuliah = $this->request->getPost('kode_matakuliah');

        // Memanggil Model
        $krs_model = new Krs_model();

        // Memeriksa keberadaan data
        if ($krs_model->get_by_id($id_krs) === null) {
            throw \CodeIgniter\Exceptions\PageNotFoundException
                ::forPageNotFound('Data KRS Tidak Ditemukan!');
        }

        $data = [
            'id_thn_akad'     => $id_thn_akad,
            'nim'             => $nim,
            'kode_matakuliah' => $kode_matakuliah
        ];

        // Melakukan update
        if ($krs_model->update($id_krs, $data) === false) {

            session()->setFlashdata(
                'pesan_error',
                'Data KRS Gagal Diupdate!'
            );

            return redirect()->back()->withInput();
        }

        // Flashdata jika berhasil
        session()->setFlashdata(
            'pesan',
            'Data KRS Berhasil Diupdate!'
        );

        return redirect()->to(
            site_url(
                'administrator/krs/daftar/'.$nim.'/'.$id_thn_akad
            )
        );
    }

public function delete($id)
{
    // Periksa status login
    if (!session()->get('logged_in') ||
        session()->get('level') !== 'admin') {

        session()->setFlashdata('pesan', 'Anda Belum Login!');

        return redirect()->to(site_url('administrator/auth'));
    }

    // Memanggil model yang benar
    $krs_model = new Krs_model();

    // Mengambil data sebelum dihapus
    $row = $krs_model->get_by_id($id);

    if ($row === null) {
        throw \CodeIgniter\Exceptions\PageNotFoundException
            ::forPageNotFound('Data KRS Tidak Ditemukan!');
    }

    $nim = $row->nim;
    $id_thn_akad = $row->id_thn_akad;

    $where = [
        'id_krs' => $id
    ];

    // Menghapus data
    if ($krs_model->hapus_data($where) === false) {

        session()->setFlashdata(
            'pesan_error',
            'Data KRS Gagal Dihapus!'
        );

    } else {

        session()->setFlashdata(
            'pesan',
            'Data KRS Berhasil Dihapus!'
        );
    }

    return redirect()->to(
        site_url(
            'administrator/krs/daftar/'.$nim.'/'.$id_thn_akad
        )
    );
}

    private function _rules()
    {
        return [
            'id_thn_akad' => [
                'rules' => 'required|is_natural_no_zero',
                'errors' => [
                    'required' => 'Tahun Akademik wajib diisi!',
                    'is_natural_no_zero' => 'Tahun Akademik tidak valid!'
                ]
            ],

            'nim' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'NIM Mahasiswa wajib diisi!'
                ]
            ],

            'kode_matakuliah' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Mata Kuliah wajib dipilih!'
                ]
            ]
        ];
    }
    
    private function _rulesKrs()
    {
        return [
            'nim' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'NIM Mahasiswa wajib diisi!'
                ]
            ],

            'id_thn_akad' => [
                'rules' => 'required|is_natural_no_zero',
                'errors' => [
                    'required' => 'Tahun Akademik wajib dipilih!',
                    'is_natural_no_zero' => 'Tahun Akademik tidak valid!'
                ]
            ]
        ];
    }



}