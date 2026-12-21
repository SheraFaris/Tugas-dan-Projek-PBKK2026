<?php

namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProductController extends BaseController
{
    private function input(string $name): string
    {
        $value = $this->request->getGet($name);
        return is_string($value) ? trim($value) : '';
    }

    public function index(): string
    {
        helper('url');
        $q = $this->input('q');
        $category = $this->input('category');
        $sort = $this->input('sort');
        $model = new ProductModel();
        $products = $model->catalog($q, $category, $sort);

        return view('frontend/catalog', [
            'title' => 'Katalog Produk | ShopEase',
            'products' => $products,
            'categories' => (new CategoryModel())->homepageCategories(),
            'q' => $q, 'category' => $category, 'sort' => $sort,
            'pager' => $model->pager,
        ]);
    }

    public function detail(string $slug): string
    {
        helper('url');
        $product = (new ProductModel())->bySlug($slug);
        if ($product === null) {
            throw PageNotFoundException::forPageNotFound();
        }
        return view('frontend/detail', [
            'title' => $product['name'] . ' | ShopEase',
            'product' => $product,
        ]);
    }
}
