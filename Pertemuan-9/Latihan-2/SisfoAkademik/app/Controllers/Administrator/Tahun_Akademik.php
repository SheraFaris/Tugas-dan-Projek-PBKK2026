<?php

namespace App\Controllers\Administrator;

use App\Controllers\BaseController;
use App\Models\Tahunakademik_model;

class Tahun_akademik extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in') || session()->get('level') !== 'admin') {
            session()->setFlashdata('pesan', 'Anda Belum Login!');
            return redirect()->to(site_url('administrator/auth'));
        }

        $tahunakademik_model = new Tahunakademik_model();

        $data['tahun_akademik'] = $tahunakademik_model
                                    ->tampil_data()
                                    ->getResult();

        echo view('template_administrator/header');
        echo view('template_administrator/sidebar');
        echo view('administrator/tahun_akademik', $data);
        echo view('template_administrator/footer');
    }

    public function tambah_tahun_akademik()
    {
        if (!session()->get('logged_in') || session()->get('level') !== 'admin') {
            session()->setFlashdata('pesan', 'Anda Belum Login!');
            return redirect()->to(site_url('administrator/auth'));
        }

        echo view('template_administrator/header');
        echo view('template_administrator/sidebar');
        echo view('administrator/tahun_akademik_form');
        echo view('template_administrator/footer');
    }

    public function tambah_tahun_akademik_aksi()
    {
        if (!session()->get('logged_in') || session()->get('level') !== 'admin') {
            session()->setFlashdata('pesan', 'Anda Belum Login!');
            return redirect()->to(site_url('administrator/auth'));
        }

        if (!$this->validate($this->_rules())) {
            return redirect()->back()->withInput();
        }

        $tahun_akademik = $this->request->getPost('tahun_akademik');
        $semester       = $this->request->getPost('semester');
        $status         = $this->request->getPost('status');

        $data = [
            'tahun_akademik' => $tahun_akademik,
            'semester'      => $semester,
            'status'        => $status
        ];

        $tahunakademik_model = new Tahunakademik_model();

        if ($tahunakademik_model->insert_data($data) === false) {
            session()->setFlashdata(
                'pesan_error',
                'Data Tahun Akademik Gagal Ditambahkan!'
            );

            return redirect()->back()->withInput();
        }

        session()->setFlashdata(
            'pesan',
            'Data Tahun Akademik Berhasil Ditambahkan!'
        );

        return redirect()->to(site_url('administrator/tahun_akademik'));
    }

    public function delete($id)
    {
        if (!session()->get('logged_in') || session()->get('level') !== 'admin') {
            session()->setFlashdata('pesan', 'Anda Belum Login!');
            return redirect()->to(site_url('administrator/auth'));
        }

        $tahunakademik_model = new Tahunakademik_model();

        $where = ['id_thn_akad' => $id];

        if ($tahunakademik_model->edit_data($where)->getNumRows() === 0) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data Tahun Akademik tidak ditemukan!'
            );
        }

        if ($tahunakademik_model->hapus_data($where) === false) {
            session()->setFlashdata(
                'pesan_error',
                'Data Tahun Akademik Gagal Dihapus!'
            );

            return redirect()->to(site_url('administrator/tahun_akademik'));
        }

        session()->setFlashdata(
            'pesan',
            'Data Tahun Akademik Berhasil Dihapus!'
        );

        return redirect()->to(site_url('administrator/tahun_akademik'));
    }


    public function update($id)
    {
        if (!session()->get('logged_in') || session()->get('level') !== 'admin') {
            session()->setFlashdata('pesan', 'Anda Belum Login!');
            return redirect()->to(site_url('administrator/auth'));
        }

        $tahunakademik_model = new Tahunakademik_model();

        $where = ['id_thn_akad' => $id];

        $data['tahun_akademik'] = $tahunakademik_model
                                    ->edit_data($where)
                                    ->getResult();

        if (empty($data['tahun_akademik'])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data Tahun Akademik tidak ditemukan!'
            );
        }

        echo view('template_administrator/header');
        echo view('template_administrator/sidebar');
        echo view('administrator/tahun_akademik_update', $data);
        echo view('template_administrator/footer');
    }

    public function update_aksi()
    {
        if (!session()->get('logged_in') || session()->get('level') !== 'admin') {
            session()->setFlashdata('pesan', 'Anda Belum Login!');
            return redirect()->to(site_url('administrator/auth'));
        }

        if (!$this->validate($this->_rules() + [
            'id_thn_akad' => 'required|is_natural_no_zero'
        ])) {
            return redirect()->back()->withInput();
        }

        $id             = $this->request->getPost('id_thn_akad');
        $tahun_akademik = $this->request->getPost('tahun_akademik');
        $semester       = $this->request->getPost('semester');
        $status         = $this->request->getPost('status');

        $data = [
            'tahun_akademik' => $tahun_akademik,
            'semester'      => $semester,
            'status'        => $status
        ];

        $where = [
            'id_thn_akad' => $id
        ];

        $tahunakademik_model = new Tahunakademik_model();

        if ($tahunakademik_model->edit_data($where)->getNumRows() === 0) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(
                'Data Tahun Akademik tidak ditemukan!'
            );
        }

        if ($tahunakademik_model->update_data($where, $data) === false) {
            session()->setFlashdata(
                'pesan_error',
                'Data Tahun Akademik Gagal Diupdate!'
            );

            return redirect()->back()->withInput();
        }

        session()->setFlashdata(
            'pesan',
            'Data Tahun Akademik Berhasil Diupdate!'
        );

        return redirect()->to(site_url('administrator/tahun_akademik'));
    }

    private function _rules()
    {
        return [
            'tahun_akademik' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Tahun Akademik wajib diisi!'
                ]
            ],

            'semester' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Semester wajib diisi!'
                ]
            ],

            'status' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Status wajib diisi!'
                ]
            ]
        ];
    }



}