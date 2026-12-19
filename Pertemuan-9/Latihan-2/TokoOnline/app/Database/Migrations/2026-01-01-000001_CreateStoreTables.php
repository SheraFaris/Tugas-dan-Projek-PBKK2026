<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;
class CreateStoreTables extends Migration {
 public function up() {
  $this->forge->addField(['id'=>['type'=>'INT','unsigned'=>true,'auto_increment'=>true],
   'name'=>['type'=>'VARCHAR','constraint'=>120],'email'=>['type'=>'VARCHAR','constraint'=>160],
   'password'=>['type'=>'VARCHAR','constraint'=>255],'role'=>['type'=>'VARCHAR','constraint'=>20,'default'=>'user'],
   'address'=>['type'=>'TEXT','null'=>true],'phone'=>['type'=>'VARCHAR','constraint'=>30,'null'=>true],
   'created_at'=>['type'=>'DATETIME','null'=>true],'updated_at'=>['type'=>'DATETIME','null'=>true]]);
  $this->forge->addKey('id',true); $this->forge->addUniqueKey('email'); $this->forge->createTable('users');
  $this->forge->addField(['id'=>['type'=>'INT','unsigned'=>true,'auto_increment'=>true],
   'name'=>['type'=>'VARCHAR','constraint'=>120],'slug'=>['type'=>'VARCHAR','constraint'=>140],
   'description'=>['type'=>'TEXT','null'=>true],'created_at'=>['type'=>'DATETIME','null'=>true],
   'updated_at'=>['type'=>'DATETIME','null'=>true]]);
  $this->forge->addKey('id',true); $this->forge->createTable('categories');
  $this->forge->addField(['id'=>['type'=>'INT','unsigned'=>true,'auto_increment'=>true],
   'category_id'=>['type'=>'INT','unsigned'=>true],'name'=>['type'=>'VARCHAR','constraint'=>180],
   'slug'=>['type'=>'VARCHAR','constraint'=>200],'description'=>['type'=>'TEXT','null'=>true],
   'price'=>['type'=>'DECIMAL','constraint'=>'14,2','default'=>0],'stock'=>['type'=>'INT','default'=>0],
   'image'=>['type'=>'VARCHAR','constraint'=>255,'null'=>true],'is_active'=>['type'=>'TINYINT','default'=>1],
   'created_at'=>['type'=>'DATETIME','null'=>true],'updated_at'=>['type'=>'DATETIME','null'=>true]]);
  $this->forge->addKey('id',true); $this->forge->addKey('category_id'); $this->forge->createTable('products');
  $this->forge->addField(['id'=>['type'=>'INT','unsigned'=>true,'auto_increment'=>true],
   'invoice_no'=>['type'=>'VARCHAR','constraint'=>40],'user_id'=>['type'=>'INT','unsigned'=>true],
   'customer_name'=>['type'=>'VARCHAR','constraint'=>120],'email'=>['type'=>'VARCHAR','constraint'=>160],
   'phone'=>['type'=>'VARCHAR','constraint'=>30],'address'=>['type'=>'TEXT'],
   'total'=>['type'=>'DECIMAL','constraint'=>'14,2'],'status'=>['type'=>'VARCHAR','constraint'=>30,'default'=>'Menunggu pembayaran'],
   'payment_method'=>['type'=>'VARCHAR','constraint'=>40],'notes'=>['type'=>'TEXT','null'=>true],
   'created_at'=>['type'=>'DATETIME','null'=>true],'updated_at'=>['type'=>'DATETIME','null'=>true]]);
  $this->forge->addKey('id',true); $this->forge->addKey('user_id'); $this->forge->createTable('orders');
  $this->forge->addField(['id'=>['type'=>'INT','unsigned'=>true,'auto_increment'=>true],
   'order_id'=>['type'=>'INT','unsigned'=>true],'product_id'=>['type'=>'INT','unsigned'=>true],
   'product_name'=>['type'=>'VARCHAR','constraint'=>180],'price'=>['type'=>'DECIMAL','constraint'=>'14,2'],
   'qty'=>['type'=>'INT'],'subtotal'=>['type'=>'DECIMAL','constraint'=>'14,2']]);
  $this->forge->addKey('id',true); $this->forge->addKey('order_id'); $this->forge->createTable('order_items');
 }
 public function down() { foreach(['order_items','orders','products','categories','users'] as $t) $this->forge->dropTable($t,true); }
}
