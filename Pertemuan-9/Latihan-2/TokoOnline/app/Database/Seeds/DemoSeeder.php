<?php
namespace App\Database\Seeds;
use CodeIgniter\Database\Seeder;
class DemoSeeder extends Seeder {
 public function run() {
  $now = date('Y-m-d H:i:s');
  $this->db->table('users')->insertBatch([
   ['name'=>'Administrator','email'=>'admin@toko.test','password'=>password_hash('password',PASSWORD_DEFAULT),'role'=>'admin','created_at'=>$now,'updated_at'=>$now],
   ['name'=>'Pelanggan Demo','email'=>'user@toko.test','password'=>password_hash('password',PASSWORD_DEFAULT),'role'=>'user','created_at'=>$now,'updated_at'=>$now],
  ]);
  $this->db->table('categories')->insertBatch([
   ['name'=>'Elektronik','slug'=>'elektronik','description'=>'Produk elektronik','created_at'=>$now,'updated_at'=>$now],
   ['name'=>'Pakaian Pria','slug'=>'pakaian-pria','description'=>'Fashion pria','created_at'=>$now,'updated_at'=>$now],
   ['name'=>'Pakaian Wanita','slug'=>'pakaian-wanita','description'=>'Fashion wanita','created_at'=>$now,'updated_at'=>$now],
   ['name'=>'Pakaian Anak-anak','slug'=>'pakaian-anak-anak','description'=>'Fashion anak','created_at'=>$now,'updated_at'=>$now],
   ['name'=>'Peralatan Olahraga','slug'=>'peralatan-olahraga','description'=>'Perlengkapan olahraga','created_at'=>$now,'updated_at'=>$now],
  ]);
  $this->db->table('products')->insertBatch([
   ['category_id'=>1,'name'=>'Headphone Bluetooth','slug'=>'headphone-bluetooth','description'=>'Headphone nirkabel dengan suara jernih.','price'=>275000,'stock'=>20,'is_active'=>1,'created_at'=>$now,'updated_at'=>$now],
   ['category_id'=>1,'name'=>'Smartwatch','slug'=>'smartwatch','description'=>'Jam pintar untuk aktivitas harian.','price'=>425000,'stock'=>12,'is_active'=>1,'created_at'=>$now,'updated_at'=>$now],
   ['category_id'=>2,'name'=>'Kaos Basic Pria','slug'=>'kaos-basic-pria','description'=>'Kaos katun nyaman dipakai.','price'=>85000,'stock'=>35,'is_active'=>1,'created_at'=>$now,'updated_at'=>$now],
  ]);
 }
}
