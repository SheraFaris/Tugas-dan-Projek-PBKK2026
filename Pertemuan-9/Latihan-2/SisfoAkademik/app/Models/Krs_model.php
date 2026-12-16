<?php

namespace App\Models;

use CodeIgniter\Model;

class Krs_model extends Model
{
    protected $table = 'krs';
    protected $primaryKey = 'id_krs';
    protected $useAutoIncrement = true;

    protected $allowedFields = [
        'id_thn_akad',
        'nim',
        'kode_matakuliah'
    ];

    public function get_by_id($id)
    {
        return $this->db->table($this->table)
                        ->where($this->primaryKey, $id)
                        ->get()
                        ->getRow();
    }

    public function hapus_data($where)
    {
        return $this->db->table($this->table)
                        ->where($where)
                        ->delete();
    }
}