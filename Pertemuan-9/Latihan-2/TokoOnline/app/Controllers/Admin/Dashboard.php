<?php
namespace App\Controllers\Admin;
use App\Controllers\BaseController; use App\Models\ProductModel; use App\Models\OrderModel; use App\Models\UserModel;
class Dashboard extends BaseController {
 public function index(){
  $orders=(new OrderModel()); return $this->render('admin/dashboard',['title'=>'Dashboard Admin',
   'productCount'=>(new ProductModel())->countAll(),'orderCount'=>$orders->countAll(),
   'revenue'=>(new OrderModel())->selectSum('total')->where('status','Selesai')->first()['total']??0,
   'userCount'=>(new UserModel())->where('role','user')->countAllResults(),
   'latest'=>(new OrderModel())->orderBy('id','DESC')->findAll(6)]);
 }
}
