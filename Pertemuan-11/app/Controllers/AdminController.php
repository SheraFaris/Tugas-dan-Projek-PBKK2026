<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\ProductModel;
use App\Models\CategoryModel;

class AdminController extends BaseController
{
    public function dashboard(): string
    {
        helper(['url', 'form']);
        return view('admin/dashboard', [
            'title' => 'Dashboard Admin | ShopEase',
            'productCount' => (new ProductModel())->countAllResults(),
            'categoryCount' => (new CategoryModel())->countAllResults(),
            'customerCount' => (new UserModel())->where('role', 'customer')->countAllResults(),
        ]);
    }
}
