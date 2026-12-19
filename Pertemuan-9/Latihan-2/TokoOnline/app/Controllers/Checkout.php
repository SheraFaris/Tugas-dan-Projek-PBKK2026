<?php
namespace App\Controllers;
use App\Models\ProductModel; use App\Models\OrderModel; use App\Models\OrderItemModel;
class Checkout extends BaseController {
 public function index(){
  if(!session('user')) return redirect()->to('/login');
  $cart=session('cart')??[]; if(!$cart) return redirect()->to('/keranjang')->with('error','Keranjang masih kosong.');
  return $this->render('checkout/index',['title'=>'Checkout','cart'=>$cart]);
 }
 public function process(){
  if(!session('user')) return redirect()->to('/login');
  $cart=session('cart')??[]; if(!$cart) return redirect()->to('/keranjang');
  $rules=['customer_name'=>'required','email'=>'required|valid_email','phone'=>'required','address'=>'required','payment_method'=>'required'];
  if(!$this->validate($rules)) return redirect()->back()->withInput()->with('errors',$this->validator->getErrors());
  $db=db_connect(); $db->transBegin();
  try {
   $total=0; $products=new ProductModel();
   foreach($cart as $item){ $p=$products->find($item['id']); if(!$p || $p['stock']<$item['qty']) throw new \RuntimeException('Stok '.$item['name'].' tidak mencukupi.'); $total += $p['price']*$item['qty']; }
   $uid=(session('user')['id'] ?? null);
   $orderId=(new OrderModel())->insert(['invoice_no'=>'INV'.date('YmdHis').random_int(10,99),'user_id'=>$uid,
    'customer_name'=>$this->request->getPost('customer_name'),'email'=>$this->request->getPost('email'),
    'phone'=>$this->request->getPost('phone'),'address'=>$this->request->getPost('address'),'total'=>$total,
    'status'=>'Menunggu pembayaran','payment_method'=>$this->request->getPost('payment_method'),'notes'=>$this->request->getPost('notes')]);
   $items=new OrderItemModel();
   foreach($cart as $item){ $p=$products->find($item['id']); $products->update($p['id'],['stock'=>$p['stock']-$item['qty']]);
    $items->insert(['order_id'=>$orderId,'product_id'=>$p['id'],'product_name'=>$p['name'],'price'=>$p['price'],'qty'=>$item['qty'],'subtotal'=>$p['price']*$item['qty']]); }
   $db->transCommit(); session()->remove('cart'); return redirect()->to('/invoice/'.$orderId)->with('success','Pesanan berhasil dibuat.');
  } catch(\Throwable $e){ $db->transRollback(); return redirect()->back()->with('error',$e->getMessage()); }
 }
}
