<?php

namespace App\Controllers;

use App\Models\AuthModel;

class Auth extends BaseController
{
    protected AuthModel $authModel;

    public function __construct()
    {
        $this->authModel = new AuthModel();
    }

    // Mengarahkan /auth ke halaman login
    public function index()
    {
        return redirect()->to('/login');
    }

    // LOGIN: Tampilkan form dan periksa akun
    public function login()
    {
        $session = session();

        // Pengguna yang sudah login tidak
        // perlu membuka form login lagi
        if ($this->authModel->currentUser() !== null) {
            return redirect()->to('/admin/products');
        }

        // Request GET: tampilkan form login
        if (!$this->request->is('post')) {
            return view('login_form');
        }

        // Validasi input
        $rules = [
            'login' => 'required|max_length[191]',
            'password' => 'required|max_length[255]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to('/login')
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        // Ambil username/email dan password
        $login = trim(
            (string) $this->request->getPost('login')
        );

        $password = (string) $this->request->getPost('password');

        // Verifikasi menggunakan AuthModel
        $user = $this->authModel->authenticate(
            $login,
            $password
        );

        // Jika username atau password salah
        if ($user === null) {
            return redirect()->to('/login')
                ->with('error',
                    'Login gagal. Username/email atau password salah.');
        }

        // Regenerasi ID session setelah login
        $session->regenerate(true);

        // Simpan informasi pengguna setelah login berhasil
        $session->set([
            AuthModel::SESSION_KEY => $user['id'],
            'user_name' => $user['name'],
            'username' => $user['username'],
        ]);

        // Perbarui waktu login terakhir
        try {
            $this->authModel->updateLastLogin($user['id']);
        } catch (\Throwable $e) {
            log_message(
                'warning',
                'Gagal memperbarui last_login: {message}',
                ['message' => $e->getMessage()]
            );
        }

        // Login berhasil
        return redirect()->to('/admin/products')
            ->with('success', 'Login berhasil!');
    }

    // LOGOUT: Mengakhiri session
    public function logout()
    {
        $session = session();

        // Hapus data session
        $session->destroy();

        // Arahkan kembali ke login
        return redirect()->to('/login');
    }
}
