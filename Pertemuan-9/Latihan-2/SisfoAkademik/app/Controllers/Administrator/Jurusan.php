<?php

namespace App\Controllers\Administrator;

use App\Controllers\BaseController;
use App\Models\Jurusan_model;

class Jurusan extends BaseController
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
        $jurusan_model = new Jurusan_model();

        // Mengambil data jurusan
        $data['jurusan'] =
            $jurusan_model->tampil_data()->getResult();

        // Menampilkan View
        echo view('template_administrator/header');
        echo view('template_administrator/sidebar');
        echo view('administrator/jurusan', $data);
        echo view('template_administrator/footer');
    }

    public function input()
    {
        // Periksa status login
        if (!session()->get('logged_in') ||
            session()->get('level') !== 'admin') {

            session()->setFlashdata('pesan', 'Anda Belum Login!');

            return redirect()->to(
                site_url('administrator/auth')
            );
        }

        $data = [
            'id_jurusan'   => set_value('id_jurusan'),
            'kode_jurusan' => set_value('kode_jurusan'),
            'nama_jurusan' => set_value('nama_jurusan')
        ];

        echo view('template_administrator/header');
        echo view('template_administrator/sidebar');
        echo view('administrator/jurusan_form', $data);
        echo view('template_administrator/footer');
    }


    public function input_aksi()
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
                site_url('administrator/jurusan/input')
            )->withInput();
        }

        // Mengambil data dari form
        $data = [
            'kode_jurusan' => $this->request->getPost('kode_jurusan'),
            'nama_jurusan' => $this->request->getPost('nama_jurusan')
        ];

        // Memanggil Model
        $jurusan_model = new Jurusan_model();

        // Menyimpan data
        if ($jurusan_model->input_data($data) === false) {

            session()->setFlashdata(
                'pesan_error',
                'Data Jurusan Gagal Ditambahkan!'
            );

            return redirect()->to(
                site_url('administrator/jurusan/input')
            )->withInput();
        }

        // Flashdata jika berhasil (Versi CI4)
        session()->setFlashdata(
            'pesan',
            'Data Jurusan Berhasil Ditambahkan!'
        );

        // Kembali ke halaman Jurusan
        return redirect()->to(
            site_url('administrator/jurusan')
        );
    }


    private function _rules()
    {
        return [
            'kode_jurusan' => [
                'rules' => 'required|max_length[3]',
                'errors' => [
                    'required' => 'Kode Jurusan wajib diisi!',
                    'max_length' => 'Kode Jurusan maksimal 3 karakter!'
                ]
            ],

            'nama_jurusan' => [
                'rules' => 'required|max_length[25]',
                'errors' => [
                    'required' => 'Nama Jurusan wajib diisi!',
                    'max_length' => 'Nama Jurusan maksimal 25 karakter!'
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

        $where = [
            'id_jurusan' => $id
        ];

        $jurusan_model = new Jurusan_model();

        $data['jurusan'] = $jurusan_model
            ->edit_data($where)
            ->getResult();

        echo view('template_administrator/header');
        echo view('template_administrator/sidebar');
        echo view('administrator/jurusan_update', $data);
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
        $id = $this->request->getPost('id_jurusan');
        $kode_jurusan = $this->request->getPost('kode_jurusan');
        $nama_jurusan = $this->request->getPost('nama_jurusan');

        $data = [
            'kode_jurusan' => $kode_jurusan,
            'nama_jurusan' => $nama_jurusan
        ];

        $where = [
            'id_jurusan' => $id
        ];

        // Memanggil Model
        $jurusan_model = new Jurusan_model();

        // Memperbarui data
        if ($jurusan_model->update_data($where, $data) === false) {

            session()->setFlashdata(
                'pesan_error',
                'Data Jurusan Gagal Diupdate!'
            );

            return redirect()->to(
                site_url('administrator/jurusan/update/' . $id)
            )->withInput();
        }

        // Flashdata jika berhasil
        session()->setFlashdata(
            'pesan',
            'Data Jurusan Berhasil Update!'
        );

        return redirect()->to(
            site_url('administrator/jurusan')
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
            'id_jurusan' => $id
        ];

        // Memanggil Model
        $jurusan_model = new Jurusan_model();

        // Menghapus data
        if ($jurusan_model->hapus_data($where) === false) {

            session()->setFlashdata(
                'pesan_error',
                'Data Jurusan Gagal Dihapus!'
            );

            return redirect()->to(
                site_url('administrator/jurusan')
            );
        }

        // Flashdata jika berhasil
        session()->setFlashdata(
            'pesan',
            'Data Jurusan Berhasil Dihapus!'
        );

        return redirect()->to(
            site_url('administrator/jurusan')
        );
    }



}
/* 

*/