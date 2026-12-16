<?php

namespace App\Models;

use CodeIgniter\Model;

class Prodi_model extends Model
{
    protected $table = 'prodi';

    public function tampil_data()
    {
        return $this->db->table($this->table)->get();
    }

    public function insert_data($data)
    {
        return $this->db->table($this->table)->insert($data);
    }

    public function update_data($where, $data)
    {
        return $this->db->table($this->table)->where($where)->update($data);
    }

    public function hapus_data($where)
    {
        return $this->db->table($this->table)->where($where)->delete();
    }
}
