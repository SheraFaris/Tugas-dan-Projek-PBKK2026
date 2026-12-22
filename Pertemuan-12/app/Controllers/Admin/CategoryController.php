<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class CategoryController extends BaseController
{
    public function index()
    {
        helper(['url', 'form']);
        return view('admin/categories/index', [
            'title' => 'Kelola Kategori | ShopEase',
            'categories' => (new CategoryModel())->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        return $this->form(null);
    }

    public function edit(int $id)
    {
        return $this->form($this->findCategory($id));
    }

    public function store()
    {
        return $this->saveCategory(null);
    }

    public function update(int $id)
    {
        return $this->saveCategory($this->findCategory($id));
    }

    public function delete(int $id)
    {
        $this->findCategory($id);
        if ((new ProductModel())->where('category_id', $id)->countAllResults() > 0) {
            return redirect()->to(site_url('admin/categories'))->with('error', 'Kategori masih digunakan oleh produk.');
        }
        try {
            if (!(new CategoryModel())->delete($id)) {
                throw new \RuntimeException('Delete failed');
            }
        } catch (\Throwable $e) {
            log_message('error', 'Category deletion failed: {message}', ['message' => $e->getMessage()]);
            return redirect()->to(site_url('admin/categories'))->with('error', 'Kategori tidak dapat dihapus.');
        }
        return redirect()->to(site_url('admin/categories'))->with('success', 'Kategori berhasil dihapus.');
    }

    private function findCategory(int $id): array
    {
        $category = (new CategoryModel())->find($id);
        if (!$category) {
            throw PageNotFoundException::forPageNotFound();
        }
        return $category;
    }

    private function form(?array $category)
    {
        helper(['url', 'form']);
        return view('admin/categories/form', [
            'title' => $category ? 'Edit Kategori' : 'Tambah Kategori',
            'category' => $category,
        ]);
    }

    private function saveCategory(?array $category)
    {
        helper(['url', 'form']);
        $rawName = $this->request->getPost('name');
        $name = is_string($rawName) ? trim($rawName) : '';
        if (!$this->validateData(['name' => $name], ['name' => 'required|max_length[100]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new CategoryModel();
        $duplicate = $model->where('name', $name);
        if ($category) {
            $duplicate->where('id !=', $category['id']);
        }
        if ($duplicate->first()) {
            return redirect()->back()->withInput()->with('error', 'Nama kategori sudah ada.');
        }

        // Slug lama dipertahankan saat edit agar tautan kategori tidak berubah.
        $data = ['name' => $name];
        if (!$category) {
            $base = substr(url_title($name, '-', true), 0, 100) ?: 'kategori';
            $slug = $base;
            for ($n = 2; $model->where('slug', $slug)->first(); $n++) {
                $slug = $base . '-' . $n;
            }
            $data['slug'] = $slug;
        }
        try {
            $ok = $category ? $model->update($category['id'], $data) : $model->insert($data);
            if (!$ok) { throw new \RuntimeException('Save failed'); }
        } catch (\Throwable $e) {
            log_message('error', 'Category save failed: {message}', ['message' => $e->getMessage()]);
            return redirect()->back()->withInput()->with('error', 'Kategori gagal disimpan.');
        }
        return redirect()->to(site_url('admin/categories'))->with('success', 'Kategori berhasil disimpan.');
    }
}
