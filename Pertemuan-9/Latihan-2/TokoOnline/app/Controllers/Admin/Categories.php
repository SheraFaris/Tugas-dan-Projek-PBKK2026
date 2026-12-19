<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController; use App\Models\CategoryModel;
class Categories extends BaseController {
 public function index(){ return $this->render('admin/categories/index',['title'=>'Kategori Produk','categories'=>(new CategoryModel())->findAll()]); }
 public function save(){
  $name=trim((string)$this->request->getPost('name')); if($name==='') return redirect()->back()->with('error','Nama kategori wajib diisi.');
  $id=$this->request->getPost('id'); $data=['name'=>$name,'slug'=>url_title($name,'-',true),'description'=>$this->request->getPost('description')];
  $m=new CategoryModel(); $id?$m->update($id,$data):$m->insert($data); return redirect()->to('/admin/kategori')->with('success','Kategori disimpan.');
 }
 public function delete($id){ (new CategoryModel())->delete($id); return redirect()->back()->with('success','Kategori dihapus.'); }
}
