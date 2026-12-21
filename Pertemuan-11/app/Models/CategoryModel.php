<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = ['name', 'slug'];

    public function homepageCategories(): array
    {
        return $this->select('categories.*, COUNT(products.id) AS product_count')
            ->join('products', "products.category_id = categories.id AND products.status = 'active'", 'left')
            ->groupBy('categories.id, categories.name, categories.slug')
            ->orderBy('categories.id', 'ASC')->findAll();
    }
}
