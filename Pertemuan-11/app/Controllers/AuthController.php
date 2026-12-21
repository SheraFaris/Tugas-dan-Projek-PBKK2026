<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

class AuthController extends BaseController
{
    public function login()
    {
        helper(['url', 'form']);
        return view('auth/login', ['title' => 'Masuk | ShopEase']);
    }

    public function register()
    {
        helper(['url', 'form']);
        return view('auth/register', ['title' => 'Daftar | ShopEase']);
    }

    private function field(string $key, bool $trim = true): string
    {
        $value = $this->request->getPost($key);
        if (!is_string($value)) {
            return '';
        }
        return $trim ? trim($value) : $value;
    }

    public function registerAction()
    {
        helper('url');
        $data = [
            'name' => $this->field('name'),
            'email' => strtolower($this->field('email')),
            'password' => $this->field('password', false),
            'password_confirm' => $this->field('password_confirm', false),
        ];
        $values = ['name' => $data['name'], 'email' => $data['email']];
        $rules = [
            'name' => 'required|min_length[2]|max_length[100]',
            'email' => 'required|valid_email|max_length[191]|is_unique[users.email]',
            'password' => 'required|min_length[8]|max_length[72]',
            'password_confirm' => 'required|matches[password]',
        ];
        $messages = [
            'name' => ['required' => 'Nama wajib diisi.', 'min_length' => 'Nama minimal 2 karakter.', 'max_length' => 'Nama maksimal 100 karakter.'],
            'email' => ['required' => 'Email wajib diisi.', 'valid_email' => 'Format email tidak valid.', 'max_length' => 'Email terlalu panjang.', 'is_unique' => 'Email sudah terdaftar.'],
            'password' => ['required' => 'Password wajib diisi.', 'min_length' => 'Password minimal 8 karakter.', 'max_length' => 'Password terlalu panjang.'],
            'password_confirm' => ['required' => 'Konfirmasi password wajib diisi.', 'matches' => 'Konfirmasi password tidak sama.'],
        ];
        $validation = service('validation');
        $validation->setRules($rules, $messages);
        if (!$validation->run($data)) {
            return redirect()->to(site_url('register'))
                ->with('errors', $validation->getErrors())->with('values', $values);
        }
        // Bcrypt memiliki batas 72 byte dan tidak menerima byte NUL.
        if (strlen($data['password']) > 72 || strpos($data['password'], "\0") !== false) {
            return redirect()->to(site_url('register'))
                ->with('error', 'Password harus maksimal 72 byte dan tidak boleh mengandung karakter NUL.')
                ->with('values', $values);
        }

        $users = new UserModel();
        try {
            $created = $users->insert([
                'name' => $data['name'],
                'email' => $data['email'],
                'password_hash' => password_hash($data['password'], PASSWORD_DEFAULT),
                // Role selalu menggunakan DEFAULT customer dari database.
            ]);
        } catch (DatabaseException $e) {
            // Constraint UNIQUE juga melindungi dari registrasi serentak.
            log_message('error', 'Gagal menyimpan akun ShopEase.');
            $created = false;
        }

        if ($created === false) {
            return redirect()->to(site_url('register'))
                ->with('error', 'Pendaftaran gagal. Email mungkin sudah terdaftar. Silakan coba lagi.')
                ->with('values', $values);
        }

        return redirect()->to(site_url('login'))
            ->with('success', 'Registrasi berhasil! Silakan masuk.');
    }

    public function loginAction()
    {
        helper('url');
        $email = strtolower($this->field('email'));
        $password = $this->field('password', false);
        // Pembatasan sederhana per IP menggunakan cache CI4.
        if (!service('throttler')->check('shopease-login-' . hash('sha256', $this->request->getIPAddress()), 10, 60)) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Terlalu banyak percobaan. Tunggu sebentar sebelum mencoba kembali.');
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 191
            || $password === '' || strlen($password) > 72 || strpos($password, "\0") !== false) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Email atau password salah.')->with('values', ['email' => $email]);
        }

        $user = (new UserModel())->where('email', $email)->first();
        // Hash dummy menjaga proses verifikasi tetap dilakukan untuk email tidak dikenal.
        $hash = $user['password_hash'] ?? '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.';
        $valid = password_verify($password, $hash);
        if (!$user || !$valid || !in_array($user['role'], ['admin', 'customer'], true)) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Email atau password salah.')->with('values', ['email' => $email]);
        }

        $session = session();
        $session->regenerate(true);
        $session->set([
            'user_id' => (int) $user['id'],
            'user_name' => $user['name'],
            'user_email' => $user['email'],
            'role' => $user['role'],
            'logged_in' => true,
        ]);

        return redirect()->to(site_url($user['role'] === 'admin' ? 'admin/dashboard' : 'account'))
            ->with('success', 'Berhasil masuk ke ShopEase.');
    }

    public function logout()
    {
        helper('url');
        session()->destroy();
        return redirect()->to(site_url('login'));
    }
}
