<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;

class HomeController extends BaseController
{
    public function index(): string
    {
        helper('url');
        return view('frontend/home', [
            'title' => 'ShopEase | Belanja Online',
            'categories' => (new CategoryModel())->homepageCategories(),
            'latestProducts' => (new ProductModel())->latest(),
            'bestSellers' => (new ProductModel())->bestsellers(),
        ]);
    }
}
