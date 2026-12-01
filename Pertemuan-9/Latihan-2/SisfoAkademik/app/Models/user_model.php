<?php

namespace App\Models;

use CodeIgniter\Model;

class User_model extends Model
{
    protected $table = 'user';
    protected $primaryKey = 'id';

    public function ambil_data($username)
    {
        return $this->db->table('user')
            ->where('username', $username)
            ->get()
            ->getRow();
    }
}
