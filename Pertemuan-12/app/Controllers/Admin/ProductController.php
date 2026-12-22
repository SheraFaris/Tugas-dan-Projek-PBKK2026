<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\CategoryModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class ProductController extends BaseController
{
    public function index()
    {
        helper(['url', 'form']);
        $model = new ProductModel();
        $products = $model->select('products.*, categories.name AS category_name')
            ->join('categories', 'categories.id = products.category_id')
            ->orderBy('products.id', 'DESC')->paginate(15);
        return view('admin/products/index', [
            'title' => 'Kelola Produk | ShopEase', 'products' => $products, 'pager' => $model->pager,
        ]);
    }

    public function create() { return $this->form(null); }
    public function edit(int $id) { return $this->form($this->findProduct($id)); }
    public function store() { return $this->saveProduct(null); }
    public function update(int $id) { return $this->saveProduct($this->findProduct($id)); }

    public function delete(int $id)
    {
        $product = $this->findProduct($id);
        try {
            // FK yang ditambahkan oleh modul transaksi mendatang juga dapat menolak delete.
            if (!(new ProductModel())->delete($id)) { throw new \RuntimeException('Delete failed'); }
        } catch (\Throwable $e) {
            log_message('error', 'Product deletion failed: {message}', ['message' => $e->getMessage()]);
            return redirect()->to(site_url('admin/products'))->with('error', 'Produk tidak dapat dihapus. Gunakan status nonaktif jika masih digunakan.');
        }
        $this->removeUpload($product['image']);
        return redirect()->to(site_url('admin/products'))->with('success', 'Produk berhasil dihapus.');
    }

    private function findProduct(int $id): array
    {
        $product = (new ProductModel())->find($id);
        if (!$product) { throw PageNotFoundException::forPageNotFound(); }
        return $product;
    }

    private function form(?array $product)
    {
        helper(['url', 'form']);
        return view('admin/products/form', [
            'title' => $product ? 'Edit Produk' : 'Tambah Produk', 'product' => $product,
            'categories' => (new CategoryModel())->orderBy('name', 'ASC')->findAll(),
        ]);
    }

    private function saveProduct(?array $product)
    {
        helper(['url', 'form']);
        $data = [];
        foreach (['name', 'category_id', 'description', 'price', 'stock', 'status'] as $key) {
            $value = $this->request->getPost($key);
            $data[$key] = is_string($value) ? trim($value) : '';
        }
        $rules = [
            'name' => 'required|max_length[150]',
            'category_id' => 'required|is_natural_no_zero|is_not_unique[categories.id]',
            'description' => 'required|max_length[10000]',
            'price' => 'required|regex_match[/^[0-9]{1,10}(\.[0-9]{1,2})?$/]',
            'stock' => 'required|is_natural|less_than_equal_to[4294967295]',
            'status' => 'required|in_list[active,inactive]',
        ];
        if (!$this->validateData($data, $rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $model = new ProductModel();
        if (!$product) {
            $base = substr(url_title($data['name'], '-', true), 0, 150) ?: 'produk';
            $slug = $base;
            for ($n = 2; $model->where('slug', $slug)->first(); $n++) {
                $slug = $base . '-' . $n;
            }
            $data['slug'] = $slug;
        }

        $newImage = null;
        $file = $this->request->getFile('image');
        if ($file && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules = ['image' => 'uploaded[image]|is_image[image]|mime_in[image,image/jpeg,image/png,image/webp]|ext_in[image,jpg,jpeg,png,webp]|max_size[image,2048]'];
            if (!$this->validate($rules)) {
                return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
            }
            // Gunakan ekstensi dari MIME yang terverifikasi, bukan nama file client.
            $extensions = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
            $mime = $file->getMimeType();
            if (!$file->isValid() || !isset($extensions[$mime])) {
                return redirect()->back()->withInput()->with('error', 'Foto tidak valid.');
            }
            $newImage = bin2hex(random_bytes(16)) . '.' . $extensions[$mime];
            try {
                $dir = FCPATH . 'uploads/products';
                if (!is_dir($dir) && !mkdir($dir, 0755, true) && !is_dir($dir)) {
                    throw new \RuntimeException('Upload directory unavailable');
                }
                $file->move($dir, $newImage);
            } catch (\Throwable $e) {
                $this->removeUpload($newImage);
                log_message('error', 'Image upload failed: {message}', ['message' => $e->getMessage()]);
                return redirect()->back()->withInput()->with('error', 'Foto gagal diunggah.');
            }
            $data['image'] = $newImage;
        }

        try {
            $ok = $product ? $model->update($product['id'], $data) : $model->insert($data);
            if (!$ok) { throw new \RuntimeException('Save failed'); }
        } catch (\Throwable $e) {
            if ($newImage) { $this->removeUpload($newImage); }
            log_message('error', 'Product save failed: {message}', ['message' => $e->getMessage()]);
            return redirect()->back()->withInput()->with('error', 'Produk gagal disimpan.');
        }
        if ($product && $newImage) { $this->removeUpload($product['image']); }
        return redirect()->to(site_url('admin/products'))->with('success', 'Produk berhasil disimpan.');
    }

    private function removeUpload(string $filename): void
    {
        // Hapus hanya file yang dibuat modul ini; tidak menghapus aset contoh.
        if (!preg_match('/^[a-f0-9]{32}\.(jpg|png|webp)$/D', $filename)) { return; }
        if ((new ProductModel())->where('image', $filename)->countAllResults() > 0) { return; }
        $path = FCPATH . 'uploads/products/' . $filename;
        if (is_file($path) && !@unlink($path)) {
            log_message('warning', 'Could not remove obsolete product image: {file}', ['file' => $filename]);
        }
    }
}
