<?php

namespace App\Models;

use CodeIgniter\Model;

class Matakuliah_model extends Model
{
    protected $table = 'matakuliah';

    public function tampil_data()
    {
        return $this->db->table($this->table)->get();
    }

    public function insert_data($data)
    {
        return $this->db->table($this->table)->insert($data);
    }
    
    public function ambil_kode_matakuliah($kode)
    {
        $result = $this->db->table($this->table)
                        ->where('kode_matakuliah', $kode)
                        ->get();

        if ($result->getNumRows() > 0) {
            return $result->getResult();
        } else {
            return false;
        }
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
