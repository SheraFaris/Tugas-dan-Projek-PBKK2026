<?php
namespace App\Models;
use CodeIgniter\Model;
class ProductModel extends Model {
    protected $table = 'products';
    protected $primaryKey = 'id';
    protected $allowedFields = ['category_id','name','slug','description','price','stock','image','is_active'];
    protected $useTimestamps = true;
    public function withCategory() {
        return $this->select('products.*, categories.name AS category_name')
            ->join('categories','categories.id = products.category_id','left');
    }
}
