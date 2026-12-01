<?php

namespace App\Filters;

use App\Models\AuthModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    // Dijalankan sebelum Controller
    public function before(
        RequestInterface $request,
        $arguments = null
    ) {
        // Periksa ID user pada session
        $userId = session()->get(AuthModel::SESSION_KEY);

        if (empty($userId)) {
            return redirect()->to(site_url('login'))
                ->with('error', 'Silakan login terlebih dahulu.');
        }

        // Pastikan akun masih ada di database
        $authModel = new AuthModel();

        if ($authModel->currentUser() === null) {
            session()->remove(AuthModel::SESSION_KEY);

            return redirect()->to(site_url('login'))
                ->with('error', 'Session tidak valid. Silakan login kembali.');
        }

        // Session valid: lanjutkan ke Controller
    }

    // Dijalankan setelah Controller
    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
        // Tidak ada proses tambahan
    }
}
