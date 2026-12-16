<?php

namespace App\Models;

use CodeIgniter\Model;

class Mahasiswa_model extends Model
{
    protected $table = 'mahasiswa';
    protected $primaryKey = 'id';

    public function tampil_data()
    {
        return $this->db->table($this->table)->get();
    }

    public function ambil_id_mahasiswa($id)
    {
        $hasil = $this->db->table($this->table)
                          ->where('id', $id)
                          ->get();

        if ($hasil->getNumRows() > 0) {
            return $hasil->getResult();
        } else {
            return false;
        }
    }    

    public function insert_data($data)
    {
        return $this->db->table($this->table)
                        ->insert($data);
    }

    public function update_data($where, $data)
    {
        return $this->db->table($this->table)->where($where)->update($data);
    }

    public function hapus_data($where)
    {
        return $this->db->table($this->table)->where($where)->delete();
    }

    public function get_by_id($id)
    {
        return $this->db->table($this->table)
                        ->where('nim', $id)
                        ->get()
                        ->getRow();
    }
}
