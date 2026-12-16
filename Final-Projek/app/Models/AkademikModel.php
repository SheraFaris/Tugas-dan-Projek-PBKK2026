<?php
namespace App\Models;

use CodeIgniter\Model;

class AkademikModel extends Model
{
    protected $table = 'krs';
    protected $primaryKey = 'id_krs';
    protected $allowedFields = ['id_thn_akad','nim','kode_matakuliah','status','nilai'];

    public function rows(string $table, array $where = []): array
    {
        return $this->db->table($table)->where($where)->get()->getResultArray();
    }
    public function one(string $table, array $where): ?array
    {
        return $this->db->table($table)->where($where)->get()->getRowArray();
    }
    public function saveRow(string $table, array $data, array $where = []): bool
    {
        $b = $this->db->table($table);
        return $where ? $b->where($where)->update($data) : $b->insert($data);
    }
    public function removeRow(string $table, array $where): bool
    {
        if (!$where) return false;
        return $this->db->table($table)->where($where)->delete();
    }
    public function krsRows(array $where = [], ?int $dosen = null): array
    {
        $q = $this->db->table('krs k')
            ->select('k.*, m.nama_matakuliah,m.sks,s.nama_lengkap,t.tahun_akademik,t.semester AS periode,t.status AS periode_status,d.nama_dosen')
            ->join('matakuliah m','m.kode_matakuliah=k.kode_matakuliah')
            ->join('mahasiswa s','s.nim=k.nim')
            ->join('tahun_akademik t','t.id_thn_akad=k.id_thn_akad')
            ->join('penugasan p','p.kode_matakuliah=k.kode_matakuliah AND p.id_thn_akad=k.id_thn_akad','left')
            ->join('dosen d','d.id_dosen=p.id_dosen','left')->where($where);
        if ($dosen !== null) $q->where('p.id_dosen',$dosen);
        return $q->orderBy('k.id_krs','DESC')->get()->getResultArray();
    }
    public function offerings(): array
    {
        return $this->db->table('penugasan p')->select('p.*,m.nama_matakuliah,m.nama_prodi,m.sks,d.nama_dosen,t.tahun_akademik,t.semester,t.status')
            ->join('matakuliah m','m.kode_matakuliah=p.kode_matakuliah')
            ->join('dosen d','d.id_dosen=p.id_dosen')
            ->join('tahun_akademik t','t.id_thn_akad=p.id_thn_akad')
            ->get()->getResultArray();
    }
}
