<?php
namespace App\Controllers;
class Admin extends BaseController {
    private function config(): array {
        return [
            'buses'=>['Bus',['name'=>['Nama bus','text','required|max_length[100]'],'plate'=>['Nomor polisi','text','required|max_length[30]'],'capacity'=>['Kapasitas','number','required|is_natural_no_zero|less_than_equal_to[100]'],'description'=>['Fasilitas','textarea','required']]],
            'routes'=>['Rute',['origin'=>['Asal','text','required|max_length[100]'],'destination'=>['Tujuan','text','required|max_length[100]'],'description'=>['Deskripsi','textarea','required']]],
            'schedules'=>['Jadwal',['bus_id'=>['Bus','buses','required|is_natural_no_zero'],'route_id'=>['Rute','routes','required|is_natural_no_zero'],'departure'=>['Keberangkatan','datetime-local','required'],'arrival'=>['Kedatangan','datetime-local','required'],'price'=>['Harga (Rp)','number','required|is_natural_no_zero|less_than_equal_to[999999999999]'],'active'=>['Aktif','toggle','required|in_list[0,1]']]],
            'banks'=>['Rekening bank',['bank_name'=>['Nama bank','text','required|max_length[100]'],'account_name'=>['Nama pemilik','text','required|max_length[100]'],'account_number'=>['Nomor rekening','text','required|max_length[50]'],'active'=>['Aktif','toggle','required|in_list[0,1]']]],
            'users'=>['Pengguna',['name'=>['Nama','text','required|max_length[100]'],'email'=>['Email','email','required|valid_email|max_length[190]'],'phone'=>['Telepon','text','permit_empty|max_length[30]'],'role'=>['Peran','role','required|in_list[admin,customer]'],'active'=>['Aktif','toggle','required|in_list[0,1]']]],
        ];
    }
    public function index() {
        if ($r=$this->guard('admin')) return $r;
        $summary=[];
        foreach(['buses'=>'Total bus','schedules'=>'Total jadwal','bookings'=>'Total booking','users'=>'Pelanggan'] as $k=>$label) {
            $q=$this->db->table($k); if($k==='users') $q->where('role','customer');
            $summary[$label]=$q->countAllResults();
        }
        $summary['Menunggu verifikasi']=$this->db->table('bookings')->where('status','review')->countAllResults();
        $summary['Tiket lunas']=$this->db->table('bookings')->where('status','paid')->countAllResults();
        return $this->page('Dashboard admin','dashboard',['summary'=>$summary,'rows'=>$this->bookingsQuery()->orderBy('t.id','DESC')->limit(8)->get()->getResultArray()]);
    }
    public function manage($table,$id=null) {
        if ($r=$this->guard('admin')) return $r;
        $cfg=$this->config(); if(!isset($cfg[$table])) return $this->missing();
        [$label,$fields]=$cfg[$table]; $q=$this->db->table($table);
        $search=trim((string)$this->request->getGet('q'));
        if($search!=='') { $q->groupStart(); foreach(array_keys($fields) as $i=>$field) { if($i===0) $q->like($field,$search); else $q->orLike($field,$search); } $q->groupEnd(); }
        if($table==='users' && $this->request->getGet('role')==='customer') $q->where('role','customer');
        $rows=$q->orderBy('id','DESC')->get()->getResultArray();
        $edit=$id?$this->db->table($table)->where('id',$id)->get()->getRowArray():null;
        if($id&&!$edit) return $this->missing();
        $options=['buses'=>$this->db->table('buses')->get()->getResultArray(),'routes'=>$this->db->table('routes')->get()->getResultArray()];
        return $this->page('Manajemen '.$label,'manage',compact('table','label','fields','rows','edit','options','search'));
    }
    private function referenced($table,$id): bool {
        if($table==='schedules') return $this->db->table('bookings')->where('schedule_id',$id)->countAllResults()>0;
        if($table==='banks') return $this->db->table('bookings')->where('bank_id',$id)->countAllResults()>0;
        if($table==='buses'||$table==='routes') return $this->db->table('schedules')->where($table==='buses'?'bus_id':'route_id',$id)->countAllResults()>0;
        return false;
    }
    public function save($table,$id=null) {
        if ($r=$this->guard('admin')) return $r;
        $cfg=$this->config(); if(!isset($cfg[$table])) return $this->missing();
        $url='admin/manage/'.$table; if($id) $url.='/'.$id;
        $rules=[];$data=[];
        foreach($cfg[$table][1] as $field=>$meta) { $rules[$field]=$meta[2]; $data[$field]=$this->post($field); }
        if(!$this->validate($rules)) return $this->fail($url,'Data tidak valid: '.implode(' ', $this->validator->getErrors()));
        if($table==='users'&&!$id) {
            $pass=$this->request->getPost('password');
            if(!is_string($pass)||strlen($pass)<8||strlen($pass)>72) return $this->fail($url,'Password minimal 8 karakter, maksimal 72.');
            $data['password']=password_hash($pass,PASSWORD_DEFAULT);
        }
        if($table==='routes' && strcasecmp($data['origin'],$data['destination'])===0) return $this->fail($url,'Asal dan tujuan harus berbeda.');
        if($table==='schedules') {
            foreach(['departure','arrival'] as $f) {
                $d=\DateTime::createFromFormat('Y-m-d\TH:i',$data[$f]); if(!$d||$d->format('Y-m-d\TH:i')!==$data[$f]) return $this->fail($url,'Tanggal tidak valid.');
                $data[$f]=$d->format('Y-m-d H:i:s');
            }
            if($data['arrival']<=$data['departure']) return $this->fail($url,'Kedatangan harus setelah keberangkatan.');
        }
        $this->db->transBegin();
        try {
            if($id) {
                $old=$this->db->query('SELECT * FROM '.$table.' WHERE id=? FOR UPDATE',[$id])->getRowArray();
                if(!$old) throw new \RuntimeException('Missing');
                if($table==='users'&&(int)$id===(int)$this->user['id']) { $data['role']='admin'; $data['active']=1; }
                if($table==='users'&&$old['role']==='admin'&&($data['role']!=='admin'||!$data['active'])) throw new \RuntimeException('Admin');
                if($this->referenced($table,$id)) {
                    foreach($data as $key=>$value) if($key!=='active' && (string)$value!==(string)$old[$key]) throw new \RuntimeException('Referenced');
                }
                $this->db->table($table)->where('id',$id)->update($data);
            } else $this->db->table($table)->insert($data);
            if(!$this->db->transStatus()||!$this->db->transCommit()) throw new \RuntimeException('DB');
        } catch(\Throwable $e) {
            $this->db->transRollback(); return $this->fail($url,'Tidak bisa menyimpan. Periksa data duplikat, referensi, atau perubahan data yang telah digunakan. Admin aktif tidak dapat dinonaktifkan dari panel ini.');
        }
        return $this->ok('admin/manage/'.$table,'Data tersimpan.');
    }
    public function delete($table,$id) {
        if ($r=$this->guard('admin')) return $r;
        if(!isset($this->config()[$table])) return $this->missing();
        if($table==='users') {
            $u=$this->db->table('users')->where('id',$id)->get()->getRowArray();
            if(!$u||$u['role']==='admin') return $this->fail('admin/manage/users','Admin tidak dapat dihapus.');
        }
        try { if(!$this->db->table($table)->where('id',$id)->delete()) throw new \RuntimeException('DB'); }
        catch(\Throwable $e) { return $this->fail('admin/manage/'.$table,'Data masih digunakan. Nonaktifkan jika tersedia.'); }
        return $this->ok('admin/manage/'.$table,'Data dihapus.');
    }
    public function bookings() {
        if ($r=$this->guard('admin')) return $r;
        $q=$this->bookingsQuery();$search=trim((string)$this->request->getGet('q'));$status=(string)$this->request->getGet('status');
        if($search!=='') $q->groupStart()->like('t.code',$search)->orLike('u.name',$search)->orLike('t.passenger',$search)->groupEnd();
        if(in_array($status,['pending','review','paid','rejected','cancelled'],true)) $q->where('t.status',$status);
        return $this->page('Kelola pemesanan','bookings',['rows'=>$q->orderBy('t.id','DESC')->get()->getResultArray(),'search'=>$search,'status'=>$status]);
    }
    public function payments() {
        if ($r=$this->guard('admin')) return $r;
        $q=$this->db->table('payments p')->select('p.*,t.code,t.total')->join('bookings t','t.id=p.booking_id');
        $search=trim((string)$this->request->getGet('q')); if($search!=='') $q->groupStart()->like('p.sender',$search)->orLike('t.code',$search)->groupEnd();
        return $this->page('Daftar pembayaran','payments',['rows'=>$q->orderBy('p.id','DESC')->get()->getResultArray(),'search'=>$search]);
    }
    public function decision($id) {
        if ($r=$this->guard('admin')) return $r;
        $status=$this->post('decision'); if(!in_array($status,['paid','rejected'],true)) return $this->fail('admin/bookings','Keputusan tidak valid.');
        $this->db->transBegin();
        try {
            $b=$this->db->query('SELECT * FROM bookings WHERE id=? FOR UPDATE',[$id])->getRowArray();
            if(!$b||$b['status']!=='review') throw new \RuntimeException('Status');
            $p=$this->db->table('payments')->where('booking_id',$id)->where('status','review')->orderBy('id','DESC')->get()->getRowArray();
            if(!$p) throw new \RuntimeException('Payment');
            $this->db->table('payments')->where('id',$p['id'])->update(['status'=>$status]);
            $this->db->table('bookings')->where('id',$id)->update(['status'=>$status,'paid_at'=>$status==='paid'?date('Y-m-d H:i:s'):null]);
            if(!$this->db->transStatus()||!$this->db->transCommit()) throw new \RuntimeException('DB');
        } catch(\Throwable $e) { $this->db->transRollback(); return $this->fail('admin/bookings','Status pembayaran telah berubah atau bukti tidak tersedia.'); }
        return $this->ok('booking/'.$id,'Pembayaran diperbarui.');
    }
    private function reportData() {
        $from=(string)$this->request->getGet('from');$to=(string)$this->request->getGet('to'); $q=$this->bookingsQuery()->where('t.status','paid');
        if(preg_match('/^\d{4}-\d{2}-\d{2}$/',$from)) $q->where('t.paid_at >=',$from.' 00:00:00');
        if(preg_match('/^\d{4}-\d{2}-\d{2}$/',$to)) $q->where('t.paid_at <=',$to.' 23:59:59');
        return ['rows'=>$q->orderBy('t.paid_at','DESC')->get()->getResultArray(),'from'=>$from,'to'=>$to];
    }
    public function report() {
        if ($r=$this->guard('admin')) return $r;
        return $this->page('Laporan penjualan','report',$this->reportData());
    }
    public function csv() {
        if ($r=$this->guard('admin')) return $r;
        $f=fopen('php://temp','w+'); fputcsv($f,['Kode','Tanggal bayar','Rute','Kursi','Total'],',','"','');
        foreach($this->reportData()['rows'] as $r) {
            $route=$r['origin'].' - '.$r['destination']; if(preg_match('/^[=+\-@\s]/',$route)) $route="'".$route;
            fputcsv($f,[$r['code'],$r['paid_at'],$route,$r['seats'],$r['total']],',','"','');
        }
        rewind($f);$csv=stream_get_contents($f);fclose($f);
        return $this->response->download('laporan-penjualan.csv',$csv);
    }
}
