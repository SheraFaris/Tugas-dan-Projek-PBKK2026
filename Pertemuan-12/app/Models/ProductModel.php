<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $allowedFields = [
        'category_id', 'name', 'slug', 'description', 'price', 'stock',
        'image', 'status', 'created_at', 'sold_count',
    ];

    private function activeProducts(): self
    {
        return $this->select('products.*, categories.name AS category_name, categories.slug AS category_slug')
            ->join('categories', 'categories.id = products.category_id')
            ->where('products.status', 'active');
    }

    public function latest(int $limit = 4): array
    {
        return $this->activeProducts()->orderBy('products.created_at', 'DESC')
            ->orderBy('products.id', 'DESC')->findAll($limit);
    }

    public function bestsellers(int $limit = 4): array
    {
        return $this->activeProducts()->where('products.sold_count >', 0)
            ->orderBy('products.sold_count', 'DESC')->orderBy('products.id', 'ASC')->findAll($limit);
    }

    public function catalog(string $keyword, string $category, string $sort): array
    {
        $this->activeProducts();
        if ($keyword !== '') {
            $this->groupStart()->like('products.name', $keyword)
                ->orLike('products.description', $keyword)->groupEnd();
        }
        if ($category !== '') {
            $this->where('categories.slug', $category);
        }
        switch ($sort) {
            case 'price-low': $this->orderBy('products.price', 'ASC'); break;
            case 'price-high': $this->orderBy('products.price', 'DESC'); break;
            case 'popular': $this->orderBy('products.sold_count', 'DESC'); break;
            default: $this->orderBy('products.created_at', 'DESC');
        }
        return $this->orderBy('products.id', 'DESC')->paginate(8);
    }

    public function bySlug(string $slug): ?array
    {
        return $this->activeProducts()->where('products.slug', $slug)->first();
    }
}
