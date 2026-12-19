<?php
namespace App\Controllers;
use App\Models\ProductModel;
class Cart extends BaseController {
 private function cart(){ return session()->get('cart') ?? []; }
 public function index(){ return $this->render('cart/index',['title'=>'Keranjang Belanja','cart'=>$this->cart()]); }
 public function add($id){
  $p=(new ProductModel())->find($id); if(!$p || !$p['is_active']) return redirect()->back()->with('error','Produk tidak ditemukan.');
  $cart=$this->cart(); $qty=($cart[$id]['qty']??0)+1;
  if($qty>(int)$p['stock']) return redirect()->back()->with('error','Stok tidak mencukupi.');
  $cart[$id]=['id'=>$id,'name'=>$p['name'],'price'=>(float)$p['price'],'image'=>$p['image'],'qty'=>$qty]; session()->set('cart',$cart);
  return redirect()->to('/keranjang')->with('success','Produk ditambahkan ke keranjang.');
 }
 public function update($id){
  $cart=$this->cart(); if(isset($cart[$id])) { $qty=max(1,(int)$this->request->getPost('qty')); $p=(new ProductModel())->find($id);
   if(!$p || $qty>(int)$p['stock']) return redirect()->back()->with('error','Jumlah melebihi stok tersedia.');
   $cart[$id]['qty']=$qty; session()->set('cart',$cart); }
  return redirect()->to('/keranjang')->with('success','Keranjang diperbarui.');
 }
 public function remove($id){ $cart=$this->cart(); unset($cart[$id]); session()->set('cart',$cart); return redirect()->to('/keranjang')->with('success','Produk dihapus dari keranjang.'); }
}
