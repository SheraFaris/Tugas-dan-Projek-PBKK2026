<?php

namespace App\Controllers;

class AccountController extends BaseController
{
    public function index(): string
    {
        helper(['url', 'form']);
        return view('account/index', ['title' => 'Akun saya | ShopEase']);
    }
}
