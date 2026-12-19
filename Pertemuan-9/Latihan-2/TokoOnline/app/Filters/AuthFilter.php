<?php
namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $user = session()->get('user');
        if (!$user) return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
        if (($arguments[0] ?? '') === 'admin' && $user['role'] !== 'admin') {
            return redirect()->to('/')->with('error', 'Anda tidak memiliki akses admin.');
        }
    }
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
