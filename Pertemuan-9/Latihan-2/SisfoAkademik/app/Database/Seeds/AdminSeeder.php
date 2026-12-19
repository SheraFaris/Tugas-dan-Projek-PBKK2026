<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run()
    {
        // Alternatif untuk instalasi kosong tanpa data contoh, bukan reset password.
        if ($this->db->table('admin_account')->countAllResults() !== 0) {
            throw new \RuntimeException('Akun admin sudah tersedia. Tidak ada data yang diubah.');
        }
        if (!$this->db->table('admin_account')->insert([
            'id'=>1, 'username'=>'admin', 'email'=>'admin@example.test',
            'password'=>password_hash('DemoSiakad!2026',PASSWORD_DEFAULT)
        ])) {
            throw new \RuntimeException('Akun admin gagal dibuat.');
        }
    }
}
