<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController; use App\Models\OrderModel; use App\Models\OrderItemModel;
class Orders extends BaseController {
 public function index(){ return $this->render('admin/orders/index',['title'=>'Pesanan','orders'=>(new OrderModel())->orderBy('id','DESC')->findAll()]); }
 public function detail($id){ $o=(new OrderModel())->find($id); if(!$o) throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(); return $this->render('orders/detail',['title'=>'Detail Invoice','order'=>$o,'items'=>(new OrderItemModel())->where('order_id',$id)->findAll(),'adminView'=>true]); }
 public function status($id){ $status=$this->request->getPost('status'); if(!in_array($status,['Menunggu pembayaran','Diproses','Dikirim','Selesai','Dibatalkan'],true)) return redirect()->back(); (new OrderModel())->update($id,['status'=>$status]); return redirect()->back()->with('success','Status pesanan diperbarui.'); }
}
