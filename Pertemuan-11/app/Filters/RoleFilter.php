<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        helper(['url', 'form']);
        $session = session();
        $userId = $session->get('user_id');
        if ($session->get('logged_in') !== true || !$userId) {
            return redirect()->to(site_url('login'))->with('error', 'Silakan masuk terlebih dahulu.');
        }

        // Periksa role terkini di database, bukan nilai dari formulir atau URL.
        $user = (new UserModel())->find($userId);
        if (!$user || !in_array($user['role'], ['admin', 'customer'], true)) {
            $session->destroy();
            return redirect()->to(site_url('login'));
        }

        $session->set([
            'user_name' => $user['name'],
            'user_email' => $user['email'],
            'role' => $user['role'],
        ]);

        if (!empty($arguments) && !in_array($user['role'], $arguments, true)) {
            return service('response')->setStatusCode(403)
                ->setHeader('Cache-Control', 'no-store, private')
                ->setBody(view('errors/forbidden', ['title' => 'Akses ditolak | ShopEase']));
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        $response->setHeader('Cache-Control', 'no-store, private');
    }
}
