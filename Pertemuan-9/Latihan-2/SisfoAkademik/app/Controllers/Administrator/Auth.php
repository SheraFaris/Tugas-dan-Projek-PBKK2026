<?php

namespace App\Controllers\Administrator;

use App\Controllers\BaseController;
use App\Models\Login_model;

class Auth extends BaseController
{
    public function index()
    {
        return view('administrator/login');
    }

    public function proses_login()
    {
        $rules = [
            'username' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Username wajib diisi!'
                ]
            ],

            'password' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Password wajib diisi!'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->to(
                site_url('administrator/auth')
            )->withInput();
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $username;
        $pass = md5($password);

        $login_model = new Login_model();

        $cek = $login_model->cek_login($user, $pass);

        if ($cek->getNumRows() > 0) {

            $ck = $cek->getRow();

            if ($ck->level === 'admin') {

                $sess_data = [
                    'logged_in' => true,
                    'username' => $ck->username,
                    'email' => $ck->email,
                    'level' => $ck->level
                ];

                session()->regenerate(true);
                session()->set($sess_data);

                return redirect()->to(
                    site_url('administrator/dashboard')
                );
            }
        }

        session()->setFlashdata(
            'pesan',
            'Username atau Password Salah!'
        );

        return redirect()->to(
            site_url('administrator/auth')
        );
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to(
            site_url('administrator/auth')
        );
    }
}

