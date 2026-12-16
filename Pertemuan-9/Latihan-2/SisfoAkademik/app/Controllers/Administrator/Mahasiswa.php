<?php

namespace App\Controllers\Administrator;

use App\Controllers\BaseController;
use App\Models\Mahasiswa_model;
use App\Models\Prodi_model;

class Mahasiswa extends BaseController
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
        $mahasiswa_model = new Mahasiswa_model();
        $prodi_model = new Prodi_model();

        // Mengambil data Mahasiswa
        $data['mahasiswa'] = $mahasiswa_model
            ->tampil_data()
            ->getResult();

        // Mengambil data Program Studi
        $data['prodi'] = $prodi_model
            ->tampil_data()
            ->getResult();

        // Menampilkan View
        echo view('template_administrator/header');
        echo view('template_administrator/sidebar');
        echo view('administrator/mahasiswa', $data);
        echo view('template_administrator/footer');
    }

    public function detail($id)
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
        $mahasiswa_model = new Mahasiswa_model();

        // Mengambil detail Mahasiswa berdasarkan ID
        $data['detail'] = $mahasiswa_model
            ->ambil_id_mahasiswa($id);

        // Menampilkan View
        echo view('template_administrator/header');
        echo view('template_administrator/sidebar');
        echo view('administrator/mahasiswa_detail', $data);
        echo view('template_administrator/footer');
    }

    public function tambah_mahasiswa()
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

        // Memanggil Model Prodi
        $prodi_model = new Prodi_model();

        // Mengambil daftar Program Studi
        $data['prodi'] = $prodi_model
            ->tampil_data()
            ->getResult();

        // Menampilkan View
        echo view('template_administrator/header');
        echo view('template_administrator/sidebar');
        echo view('administrator/mahasiswa_form', $data);
        echo view('template_administrator/footer');
    }

    
    public function tambah_mahasiswa_aksi()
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
            return redirect()->back()->withInput();
        }

        // Mengambil data dari form
        $nim = $this->request->getPost('nim');
        $nama_lengkap = $this->request->getPost('nama_lengkap');
        $alamat = $this->request->getPost('alamat');
        $email = $this->request->getPost('email');
        $telpon = $this->request->getPost('telpon');
        $tempat_lahir = $this->request->getPost('tempat_lahir');
        $tanggal_lahir = $this->request->getPost('tanggal_lahir');
        $jenis_kelamin = $this->request->getPost('jenis_kelamin');
        $nama_prodi = $this->request->getPost('nama_prodi');

        // Mengambil file foto
        $file = $this->request->getFile('photo');
        $photo = '';

        // Proses upload apabila foto dipilih
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {

            // Validasi file foto
            if (!$this->validate([
                'photo' => [
                    'rules' => 'uploaded[photo]'
                        . '|is_image[photo]'
                        . '|mime_in[photo,image/jpeg,image/png,image/gif,image/tiff]'
                        . '|ext_in[photo,jpg,jpeg,png,gif,tiff,tif]'
                        . '|max_size[photo,2048]'
                ]
            ])) {
                return redirect()->back()->withInput();
            }

            // Lokasi penyimpanan foto
            $uploadPath = FCPATH . 'assets/uploads';

            // Membuat nama file yang unik
            $photo = $file->getRandomName();

            // Memindahkan foto ke folder uploads
            try {
                $file->move($uploadPath, $photo);
            } catch (\Exception $e) {
                session()->setFlashdata(
                    'pesan_error',
                    'Foto Mahasiswa Gagal Diupload!'
                );

                return redirect()->back()->withInput();
            }
        }

        // Data yang akan dimasukkan ke database
        $data = [
            'nim'           => $nim,
            'nama_lengkap'  => $nama_lengkap,
            'alamat'        => $alamat,
            'email'         => $email,
            'telpon'        => $telpon,
            'tempat_lahir'  => $tempat_lahir,
            'tanggal_lahir' => $tanggal_lahir,
            'jenis_kelamin' => $jenis_kelamin,
            'nama_prodi'    => $nama_prodi,
            'photo'         => $photo
        ];

        // Memanggil Model
        $mahasiswa_model = new Mahasiswa_model();

        // Menyimpan data mahasiswa
        if ($mahasiswa_model->insert_data($data) === false) {

            // Hapus foto jika penyimpanan data gagal
            if ($photo !== '' && is_file($uploadPath . '/' . $photo)) {
                unlink($uploadPath . '/' . $photo);
            }

            session()->setFlashdata(
                'pesan_error',
                'Data Mahasiswa Gagal Ditambahkan!'
            );

            return redirect()->back()->withInput();
        }

        // Flashdata keberhasilan
        session()->setFlashdata(
            'pesan',
            'Data Mahasiswa Berhasil Ditambahkan!'
        );

        return redirect()->to(
            site_url('administrator/mahasiswa')
        );
    }

    private function _rules()
    {
        return [
            'nim' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'NIM wajib diisi!'
                ]
            ],

            'nama_lengkap' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama Lengkap wajib diisi!'
                ]
            ],

            'alamat' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Alamat wajib diisi!'
                ]
            ],

            'email' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Email wajib diisi!'
                ]
            ],

            'telpon' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nomor Telpon wajib diisi!'
                ]
            ],

            'tempat_lahir' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Tempat lahir wajib diisi!'
                ]
            ],

            'tanggal_lahir' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Tanggal lahir wajib diisi!'
                ]
            ],

            'jenis_kelamin' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Jenis kelamin wajib diisi!'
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
        $mahasiswa_model = new Mahasiswa_model();
        $prodi_model = new Prodi_model();

        // Koneksi database
        $db = \Config\Database::connect();

        // Mengambil data mahasiswa berdasarkan ID
        $data['mahasiswa'] = $db->table('mahasiswa mhs')
            ->select('mhs.*')
            ->join('prodi prd', 'mhs.nama_prodi = prd.nama_prodi', 'left')
            ->where('mhs.id', $id)
            ->get()
            ->getResult();

        // Mengambil daftar Program Studi
        $data['prodi'] = $prodi_model
            ->tampil_data()
            ->getResult();

        // Mengambil detail mahasiswa
        $data['detail'] = $mahasiswa_model
            ->ambil_id_mahasiswa($id);

        // Periksa keberadaan mahasiswa
        if (empty($data['mahasiswa'])) {
            throw \CodeIgniter\Exceptions\PageNotFoundException
                ::forPageNotFound('Mahasiswa tidak ditemukan');
        }

        // Menampilkan View
        echo view('template_administrator/header');
        echo view('template_administrator/sidebar');
        echo view('administrator/mahasiswa_update', $data);
        echo view('template_administrator/footer');
    }

    
    public function update_mahasiswa_aksi()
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

        // Mengambil ID mahasiswa
        $id = $this->request->getPost('id');

        // Validasi form
        if (!$this->validate($this->_rules())) {
            return redirect()->back()->withInput();
        }

        // Memanggil Model
        $mahasiswa_model = new Mahasiswa_model();

        // Memeriksa keberadaan mahasiswa
        $mahasiswa = $mahasiswa_model
            ->ambil_id_mahasiswa($id);

        if (!$mahasiswa) {
            throw \CodeIgniter\Exceptions\PageNotFoundException
                ::forPageNotFound('Mahasiswa tidak ditemukan');
        }

        // Mengambil data dari form
        $nim = $this->request->getPost('nim');
        $nama_lengkap = $this->request->getPost('nama_lengkap');
        $alamat = $this->request->getPost('alamat');
        $email = $this->request->getPost('email');
        $telpon = $this->request->getPost('telpon');
        $tempat_lahir = $this->request->getPost('tempat_lahir');
        $tanggal_lahir = $this->request->getPost('tanggal_lahir');
        $jenis_kelamin = $this->request->getPost('jenis_kelamin');
        $nama_prodi = $this->request->getPost('nama_prodi');

        // Data yang akan diperbarui
        $data = [
            'nim'           => $nim,
            'nama_lengkap'  => $nama_lengkap,
            'alamat'        => $alamat,
            'email'         => $email,
            'telpon'        => $telpon,
            'tempat_lahir'  => $tempat_lahir,
            'tanggal_lahir' => $tanggal_lahir,
            'jenis_kelamin' => $jenis_kelamin,
            'nama_prodi'    => $nama_prodi
        ];

        // Mengambil file foto
        $file = $this->request->getFile('photo');
        $photo = '';
        $uploadPath = FCPATH . 'assets/uploads';

        // Proses upload jika foto baru dipilih
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {

            // Validasi foto
            if (!$this->validate([
                'photo' => [
                    'rules' => 'uploaded[photo]'
                        . '|is_image[photo]'
                        . '|mime_in[photo,image/jpeg,image/png,image/gif,image/tiff]'
                        . '|ext_in[photo,jpg,jpeg,png,gif,tiff,tif]'
                        . '|max_size[photo,2048]'
                ]
            ])) {
                return redirect()->back()->withInput();
            }

            // Membuat nama foto baru
            $photo = $file->getRandomName();

            // Memindahkan foto
            try {
                $file->move($uploadPath, $photo);
            } catch (\Exception $e) {

                session()->setFlashdata(
                    'pesan_error',
                    'Foto Mahasiswa Gagal Diupload!'
                );

                return redirect()->back()->withInput();
            }

            // Memperbarui nama foto
            $data['photo'] = $photo;
        }

        // Menentukan mahasiswa yang akan diupdate
        $where = [
            'id' => $id
        ];

        // Memperbarui data mahasiswa
        if ($mahasiswa_model->update_data($where, $data) === false) {

            // Hapus foto baru jika update gagal
            if ($photo !== '' &&
                is_file($uploadPath . '/' . $photo)) {

                unlink($uploadPath . '/' . $photo);
            }

            session()->setFlashdata(
                'pesan_error',
                'Data Mahasiswa Gagal Diupdate!'
            );

            return redirect()->back()->withInput();
        }

        // Flashdata keberhasilan
        session()->setFlashdata(
            'pesan',
            'Data Mahasiswa Berhasil Diupdate!'
        );

        return redirect()->to(
            site_url('administrator/mahasiswa')
        );
    }

    public function delete($id)
    {
        if (!session()->get('logged_in') || session()->get('level') !== 'admin') {
            session()->setFlashdata('pesan', 'Anda Belum Login!');
            return redirect()->to(site_url('administrator/auth'));
        }

        $mahasiswa_model = new Mahasiswa_model();

        $where = ['id' => $id];

        if ($mahasiswa_model->hapus_data($where) === false) {
            session()->setFlashdata('pesan', 'Data Mahasiswa Gagal Dihapus!');
            return redirect()->to(site_url('administrator/mahasiswa'));
        }

        session()->setFlashdata('pesan', 'Data Mahasiswa Berhasil Dihapus!');

        return redirect()->to(site_url('administrator/mahasiswa'));
    }
}
