<?php
namespace App\Controllers;
use App\Models\ProductModel; use App\Models\CategoryModel;
class Shop extends BaseController {
 public function index(){
  $p=(new ProductModel())->withCategory()->where('is_active',1);
  $q=trim((string)$this->request->getGet('q')); if($q!=='') $p->groupStart()->like('products.name',$q)->orLike('products.description',$q)->groupEnd();
  return $this->render('shop/index',['title'=>'Toko Online','products'=>$p->orderBy('products.id','DESC')->findAll(),'categories'=>(new CategoryModel())->findAll()]);
 }
 public function detail($id){
  $product=(new ProductModel())->withCategory()->find($id); if(!$product) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
  return $this->render('shop/detail',['title'=>$product['name'],'product'=>$product]);
 }
 public function category($id){
  $cat=(new CategoryModel())->find($id); if(!$cat) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
  $products=(new ProductModel())->withCategory()->where('category_id',$id)->where('is_active',1)->findAll();
  return $this->render('shop/index',['title'=>$cat['name'],'products'=>$products,'categories'=>(new CategoryModel())->findAll()]);
 }
}
