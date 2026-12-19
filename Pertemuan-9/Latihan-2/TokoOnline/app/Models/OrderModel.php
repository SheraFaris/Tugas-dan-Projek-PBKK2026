<?php
namespace App\Models;
use CodeIgniter\Model;
class OrderModel extends Model {
    protected $table = 'orders';
    protected $primaryKey = 'id';
    protected $allowedFields = ['invoice_no','user_id','customer_name','email','phone','address','total','status','payment_method','notes'];
    protected $useTimestamps = true;
}
