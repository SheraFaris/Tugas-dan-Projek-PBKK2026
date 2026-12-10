<?php

namespace App\Models;

use CodeIgniter\Model;

class Jurusan_model extends Model
{
    protected $table = 'jurusan';
    protected $primaryKey = 'id_jurusan';

    protected $allowedFields = [
        'kode_jurusan',
        'nama_jurusan'
    ];

    public function tampil_data()
    {
        return $this->db->table('jurusan')->get();
    }

    public function input_data($data)
    {
        return $this->insert($data);
    }

    public function edit_data($where)
    {
        return $this->db->table($this->table)->where($where)->get();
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
