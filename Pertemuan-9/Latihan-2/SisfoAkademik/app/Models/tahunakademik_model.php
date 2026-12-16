<?php

namespace App\Models;

use CodeIgniter\Model;

class Tahunakademik_model extends Model
{
    protected $table = 'tahun_akademik';
    protected $primaryKey = 'id_thn_akad';

    public function tampil_data()
    {
        return $this->db->table($this->table)->get();
    }

    public function insert_data($data)
    {
        return $this->db->table($this->table)->insert($data);
    }

    public function edit_data($where)
    {
        return $this->db->table($this->table)
                        ->where($where)
                        ->get();
    }
    
    public function update_data($where, $data)
    {
        return $this->db->table($this->table)->where($where)->update($data);
    }

    public function hapus_data($where)
    {
        return $this->db->table($this->table)
                        ->where($where)
                        ->delete();
    }    

    public function get_by_id($id)
    {
        return $this->db->table($this->table)
                        ->where('id_thn_akad', $id)
                        ->get()
                        ->getRow();
    }
}