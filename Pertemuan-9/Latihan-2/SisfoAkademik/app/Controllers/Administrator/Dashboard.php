<?php

namespace App\Controllers\Administrator;

use App\Controllers\BaseController;
use App\Models\User_model;

class Dashboard extends BaseController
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
        $user_model = new User_model();

        // Mengambil username dari session
        $username = session()->get('username');

        // Mengambil data user dari database
        $user = $user_model->ambil_data($username);

        // Periksa keberadaan user
        if ($user === null || $user->level !== 'admin') {
            session()->destroy();

            return redirect()->to(
                site_url('administrator/auth')
            );
        }

        // Menyiapkan data untuk View
        $data = [
            'username' => $user->username,
            'level' => $user->level
        ];

        echo view('template_administrator/header');
        echo view('template_administrator/sidebar');
        echo view('administrator/dashboard', $data);
        echo view('template_administrator/footer');
    }
}
