<?php
namespace App\Controllers;
use App\Models\OrderModel; use App\Models\OrderItemModel;
class Orders extends BaseController {
 public function mine(){ if(!session('user')) return redirect()->to('/login'); $orders=(new OrderModel())->where('user_id',(session('user')['id'] ?? null))->orderBy('id','DESC')->findAll(); return $this->render('orders/mine',['title'=>'Invoice Penjualan','orders'=>$orders]); }
 public function detail($id){
  if(!session('user')) return redirect()->to('/login'); $o=(new OrderModel())->find($id);
  if(!$o || ((session('user')['role'] ?? null)!=='admin' && $o['user_id']!=(session('user')['id'] ?? null))) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
  return $this->render('orders/detail',['title'=>'Detail Invoice','order'=>$o,'items'=>(new OrderItemModel())->where('order_id',$id)->findAll()]);
 }
}
