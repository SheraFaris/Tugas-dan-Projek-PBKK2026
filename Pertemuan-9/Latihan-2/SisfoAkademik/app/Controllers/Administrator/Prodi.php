<?php

namespace App\Controllers\Administrator;

use App\Controllers\BaseController;
use App\Models\Prodi_model;
use App\Models\Jurusan_model;

class Prodi extends BaseController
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
        $prodi_model = new Prodi_model();

        // Mengambil data Program Studi
        $data['prodi'] = $prodi_model
            ->tampil_data()
            ->getResult();

        // Menampilkan View
        echo view('template_administrator/header');
        echo view('template_administrator/sidebar');
        echo view('administrator/prodi', $data);
        echo view('template_administrator/footer');
    }

    
    public function tambah_prodi()
    {
        // Periksa status login
        if (!session()->get('logged_in') ||
            session()->get('level') !== 'admin') {

            session()->setFlashdata('pesan', 'Anda Belum Login!');

            return redirect()->to(
                site_url('administrator/auth')
            );
        }

        // Mengambil data Jurusan
        $jurusan_model = new Jurusan_model();

        $data['jurusan'] = $jurusan_model
            ->tampil_data()
            ->getResult();

        // Menampilkan form Prodi
        echo view('template_administrator/header');
        echo view('template_administrator/sidebar');
        echo view('administrator/prodi_form', $data);
        echo view('template_administrator/footer');
    }


    public function tambah_prodi_aksi()
    {
        // Periksa status login
        if (!session()->get('logged_in') ||
            session()->get('level') !== 'admin') {

            session()->setFlashdata('pesan', 'Anda Belum Login!');

            return redirect()->to(
                site_url('administrator/auth')
            );
        }

        // Validasi form
        if (!$this->validate($this->_rules())) {

            return redirect()->to(
                site_url('administrator/prodi/tambah_prodi')
            )->withInput();
        }

        // Mengambil data dari form
        $kode_prodi = $this->request->getPost('kode_prodi');
        $nama_prodi = $this->request->getPost('nama_prodi');
        $nama_jurusan = $this->request->getPost('nama_jurusan');

        $data = [
            'kode_prodi'   => $kode_prodi,
            'nama_prodi'   => $nama_prodi,
            'nama_jurusan' => $nama_jurusan
        ];

        // Memanggil Model
        $prodi_model = new Prodi_model();

        // Menyimpan data
        if ($prodi_model->insert_data($data) === false) {

            session()->setFlashdata(
                'pesan_error',
                'Data Prodi Gagal Ditambahkan!'
            );

            return redirect()->to(
                site_url('administrator/prodi/tambah_prodi')
            )->withInput();
        }

        // Flashdata jika berhasil
        session()->setFlashdata(
            'pesan',
            'Data Prodi Berhasil Ditambahkan!'
        );

        // Kembali ke halaman Prodi
        return redirect()->to(
            site_url('administrator/prodi')
        );
    }

    private function _rules()
    {
        return [
            'kode_prodi' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Kode Prodi wajib diisi!'
                ]
            ],

            'nama_prodi' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama Prodi wajib diisi!'
                ]
            ],

            'nama_jurusan' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama Jurusan wajib diisi!'
                ]
            ]
        ];
    }


    public function update($id)
    {
        // Periksa status login
        if (!session()->get('logged_in') ||
            session()->get('level') !== 'admin') {

            session()->setFlashdata('pesan', 'Anda Belum Login!');

            return redirect()->to(
                site_url('administrator/auth')
            );
        }

        $db = \Config\Database::connect();

        // Mengambil data Prodi berdasarkan ID
        $data['prodi'] = $db->table('prodi')
                            ->where('id_prodi', $id)
                            ->get()
                            ->getResult();

        // Memastikan data Prodi tersedia
        if (empty($data['prodi'])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Mengambil daftar Jurusan
        $jurusan_model = new Jurusan_model();

        $data['jurusan'] = $jurusan_model
            ->tampil_data()
            ->getResult();

        // Menampilkan View
        echo view('template_administrator/header');
        echo view('template_administrator/sidebar');
        echo view('administrator/prodi_update', $data);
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

        // Mengambil data dari form
        $id = $this->request->getPost('id_prodi');
        $kode_prodi = $this->request->getPost('kode_prodi');
        $nama_prodi = $this->request->getPost('nama_prodi');
        $nama_jurusan = $this->request->getPost('nama_jurusan');

        // Validasi ID
        if (!ctype_digit((string) $id) || (int) $id <= 0) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        // Validasi input
        if (!$this->validate($this->_rules())) {
            return redirect()->to(
                site_url('administrator/prodi/update/' . $id)
            )->withInput();
        }

        $data = [
            'kode_prodi'   => $kode_prodi,
            'nama_prodi'   => $nama_prodi,
            'nama_jurusan' => $nama_jurusan
        ];

        $where = [
            'id_prodi' => $id
        ];

        // Memanggil Model
        $prodi_model = new Prodi_model();

        // Memperbarui data
        if ($prodi_model->update_data($where, $data) === false) {

            session()->setFlashdata(
                'pesan_error',
                'Data Prodi Gagal Diupdate!'
            );

            return redirect()->to(
                site_url('administrator/prodi/update/' . $id)
            )->withInput();
        }

        // Flashdata jika berhasil
        session()->setFlashdata(
            'pesan',
            'Data Prodi Berhasil Diupdate!'
        );

        return redirect()->to(
            site_url('administrator/prodi')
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
            'id_prodi' => $id
        ];

        // Memanggil Model
        $prodi_model = new Prodi_model();

        // Menghapus data
        if ($prodi_model->hapus_data($where) === false) {

            session()->setFlashdata(
                'pesan_error',
                'Data Prodi Gagal Dihapus!'
            );

            return redirect()->to(
                site_url('administrator/prodi')
            );
        }

        // Flashdata jika berhasil
        session()->setFlashdata(
            'pesan',
            'Data Prodi Berhasil Dihapus!'
        );

        return redirect()->to(
            site_url('administrator/prodi')
        );
    }


}
