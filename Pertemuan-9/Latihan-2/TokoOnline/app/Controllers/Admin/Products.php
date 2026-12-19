<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController; use App\Models\ProductModel; use App\Models\CategoryModel;
class Products extends BaseController {
 public function index(){ return $this->render('admin/products/index',['title'=>'Data Produk','products'=>(new ProductModel())->withCategory()->orderBy('products.id','DESC')->findAll()]); }
 public function create(){ return $this->form(null); }
 public function edit($id){ $p=(new ProductModel())->find($id); if(!$p) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(); return $this->form($p); }
 private function form($p){
  if($this->request->getMethod()==='post'){
   $rules=['name'=>'required|min_length[2]','category_id'=>'required|is_natural_no_zero','price'=>'required|decimal','stock'=>'required|integer'];
   if(!$this->validate($rules)) return redirect()->back()->withInput()->with('errors',$this->validator->getErrors());
   $data=['name'=>$this->request->getPost('name'),'slug'=>url_title($this->request->getPost('name'),'-',true),
    'category_id'=>$this->request->getPost('category_id'),'description'=>$this->request->getPost('description'),
    'price'=>$this->request->getPost('price'),'stock'=>$this->request->getPost('stock'),'is_active'=>$this->request->getPost('is_active')?1:0];
   $file=$this->request->getFile('image');
   if($file && $file->isValid() && !$file->hasMoved()){ $name=$file->getRandomName(); $file->move(FCPATH.'uploads/products',$name); $data['image']=$name; }
   $m=new ProductModel(); $p ? $m->update($p['id'],$data) : $m->insert($data);
   return redirect()->to('/admin/produk')->with('success','Data produk berhasil disimpan.');
  }
  return $this->render('admin/products/form',['title'=>$p?'Edit Produk':'Tambah Produk','product'=>$p,'categories'=>(new CategoryModel())->findAll()]);
 }
 public function delete($id){ (new ProductModel())->delete($id); return redirect()->to('/admin/produk')->with('success','Produk dihapus.'); }
}
