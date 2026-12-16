<?php

namespace App\Controllers\Administrator;

use App\Controllers\BaseController;
use App\Models\Matakuliah_model;
use App\Models\Prodi_model;

class Matakuliah extends BaseController
{
    public function index()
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
        $matakuliah_model = new Matakuliah_model();

        // Mengambil data Mata Kuliah
        $data['matakuliah'] = $matakuliah_model
            ->tampil_data()
            ->getResult();

        // Menampilkan View
        echo view('template_administrator/header');
        echo view('template_administrator/sidebar');
        echo view('administrator/matakuliah', $data);
        echo view('template_administrator/footer');
    }

    
    public function tambah_matakuliah()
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

        // Mengambil daftar Program Studi
        $prodi_model = new Prodi_model();

        $data['prodi'] = $prodi_model
            ->tampil_data()
            ->getResult();

        // Menampilkan form Mata Kuliah
        echo view('template_administrator/header');
        echo view('template_administrator/sidebar');
        echo view('administrator/matakuliah_form', $data);
        echo view('template_administrator/footer');
    }


    public function tambah_matakuliah_aksi()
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

        // Validasi form
        if (!$this->validate($this->_rules())) {

            return redirect()->to(
                site_url('administrator/matakuliah/tambah_matakuliah')
            )->withInput();
        }

        // Mengambil data dari form
        $kode_matakuliah = $this->request->getPost('kode_matakuliah');
        $nama_matakuliah = $this->request->getPost('nama_matakuliah');
        $sks = $this->request->getPost('sks');
        $semester = $this->request->getPost('semester');
        $nama_prodi = $this->request->getPost('nama_prodi');

        $data = [
            'kode_matakuliah' => $kode_matakuliah,
            'nama_matakuliah' => $nama_matakuliah,
            'sks'            => $sks,
            'semester'       => $semester,
            'nama_prodi'     => $nama_prodi
        ];

        // Memanggil Model
        $matakuliah_model = new Matakuliah_model();

        // Menyimpan data
        if ($matakuliah_model->insert_data($data) === false) {

            session()->setFlashdata(
                'pesan_error',
                'Data Mata Kuliah Gagal Ditambahkan!'
            );

            return redirect()->to(
                site_url('administrator/matakuliah/tambah_matakuliah')
            )->withInput();
        }

        // Flashdata jika berhasil
        session()->setFlashdata(
            'pesan',
            'Data Mata Kuliah Berhasil Ditambahkan!'
        );

        return redirect()->to(
            site_url('administrator/matakuliah')
        );
    }



    private function _rules()
    {
        return [
            'kode_matakuliah' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Kode Mata Kuliah wajib diisi!'
                ]
            ],

            'nama_matakuliah' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama Mata Kuliah wajib diisi!'
                ]
            ],

            'sks' => [
                'rules' => 'required|in_list[1,2,3,4,5,6]',
                'errors' => [
                    'required' => 'SKS wajib diisi!',
                    'in_list' => 'SKS tidak valid!'
                ]
            ],

            'semester' => [
                'rules' => 'required|in_list[1,2,3,4,5,6,7,8]',
                'errors' => [
                    'required' => 'Semester wajib diisi!',
                    'in_list' => 'Semester tidak valid!'
                ]
            ],

            'nama_prodi' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Program Studi wajib dipilih!'
                ]
            ]
        ];
    }

    
    public function detail($kode)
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
        $matakuliah_model = new Matakuliah_model();

        // Mengambil detail Mata Kuliah
        $data['detail'] = $matakuliah_model
            ->ambil_kode_matakuliah($kode);

        // Memastikan data tersedia
        if ($data['detail'] === false) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Menampilkan View
        echo view('template_administrator/header');
        echo view('template_administrator/sidebar');
        echo view('administrator/matakuliah_detail', $data);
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
        $matakuliah_model = new Matakuliah_model();
        $prodi_model = new Prodi_model();

        // Mengambil data Mata Kuliah yang akan diedit
        $data['matakuliah'] = $matakuliah_model
            ->ambil_kode_matakuliah($id);

        // Memastikan data tersedia
        if ($data['matakuliah'] === false) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Mengambil daftar Program Studi
        $data['prodi'] = $prodi_model
            ->tampil_data()
            ->getResult();

        // Menampilkan View
        echo view('template_administrator/header');
        echo view('template_administrator/sidebar');
        echo view('administrator/matakuliah_update', $data);
        echo view('template_administrator/footer');
    }
     
    public function update_aksi()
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

        // Mengambil data dari form
        
        $kode_matakuliah = $this->request->getPost('kode_matakuliah');
        $nama_matakuliah = $this->request->getPost('nama_matakuliah');
        $sks = $this->request->getPost('sks');
        $semester = $this->request->getPost('semester');
        $nama_prodi = $this->request->getPost('nama_prodi');

        // Validasi form
        if (!$this->validate($this->_rules())) {
            return redirect()->back()->withInput();
        }

        // Data yang akan diperbarui
        $data = [
            'nama_matakuliah' => $nama_matakuliah,
            'sks'            => $sks,
            'semester'       => $semester,
            'nama_prodi'     => $nama_prodi
        ];

        // Menentukan Mata Kuliah yang akan diperbarui
        $where = [
            'kode_matakuliah' => $kode_matakuliah
        ];

        // Memanggil Model
        $matakuliah_model = new Matakuliah_model();

        // Memastikan data tersedia
        if ($matakuliah_model->ambil_kode_matakuliah($kode_matakuliah) === false) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Memperbarui data
        if ($matakuliah_model->update_data($where, $data) === false) {

            session()->setFlashdata(
                'pesan_error',
                'Data Mata Kuliah Gagal Diupdate!'
            );

            return redirect()->back()->withInput();
        }

        // Flashdata keberhasilan
        session()->setFlashdata(
            'pesan',
            'Data Mata Kuliah Berhasil Diupdate!'
        );

        return redirect()->to(
            site_url('administrator/matakuliah')
        );
    }

    public function delete($id)
    {
        // Periksa status login
        if (!session()->get('logged_in') ||
            session()->get('level') !== 'admin') {

            session()->setFlashdata('pesan', 'Anda Belum Login!');

            return redirect()->to(
                site_url('administrator/auth')
            );
        }

        $where = [
            'kode_matakuliah' => $id
        ];

        // Memanggil Model
        $matakuliah_model = new Matakuliah_model();

        // Menghapus data
        if ($matakuliah_model->hapus_data($where) === false) {

            session()->setFlashdata(
                'pesan_error',
                'Data Mata Kuliah Gagal Dihapus!'
            );

            return redirect()->to(
                site_url('administrator/matakuliah')
            );
        }

        // Flashdata jika berhasil
        session()->setFlashdata(
            'pesan',
            'Data Mata Kuliah Berhasil Dihapus!'
        );

        return redirect()->to(
            site_url('administrator/matakuliah')
        );
    }
}
