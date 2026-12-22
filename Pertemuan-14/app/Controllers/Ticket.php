<?php
namespace App\Controllers;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\SvgWriter;
class Ticket extends BaseController {
    public function home() {
        $q=$this->schedules()->where('s.active',1)->where('s.departure >',date('Y-m-d H:i:s'));
        $origin=trim((string)$this->request->getGet('origin')); $destination=trim((string)$this->request->getGet('destination')); $date=trim((string)$this->request->getGet('date'));
        if ($origin!=='') $q->like('r.origin',$origin);
        if ($destination!=='') $q->like('r.destination',$destination);
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/',$date)) $q->like('s.departure',$date,'after');
        return $this->page('Cari perjalanan','home',['rows'=>$q->orderBy('s.departure')->get()->getResultArray(),'origin'=>$origin,'destination'=>$destination,'date'=>$date]);
    }
    public function schedule($id) {
        $row=$this->schedules()->where('s.id',$id)->where('s.active',1)->get()->getRowArray();
        if (!$row || strtotime($row['departure'])<=time()) return $this->missing();
        $reserved=array_column($this->db->table('reserved_seats')->where('schedule_id',$id)->get()->getResultArray(),'seat');
        return $this->page('Pilih kursi','schedule',['row'=>$row,'reserved'=>array_map('intval',$reserved),'banks'=>$this->db->table('banks')->where('active',1)->get()->getResultArray()]);
    }
    public function login() { return $this->page('Masuk','login'); }
    public function register() { return $this->page('Daftar akun','register'); }
    public function createAccount() {
        $name=$this->post('name'); $email=strtolower($this->post('email')); $password=$this->request->getPost('password');
        if (!$this->validate(['name'=>'required|max_length[100]','email'=>'required|valid_email|max_length[190]|is_unique[users.email]','password'=>'required|min_length[8]|max_length[72]','phone'=>'permit_empty|max_length[30]'])) return $this->fail('register','Data tidak valid atau email sudah digunakan. Password minimal 8 karakter.');
        try { $this->db->table('users')->insert(['name'=>$name,'email'=>$email,'phone'=>$this->post('phone'),'password'=>password_hash($password,PASSWORD_DEFAULT)]); } catch (\Throwable $e) { return $this->fail('register','Pendaftaran gagal.'); }
        return $this->ok('login','Akun dibuat. Silakan masuk.');
    }
    public function authenticate() {
        $u=$this->db->table('users')->where('email',strtolower($this->post('email')))->where('active',1)->get()->getRowArray();
        $pass=$this->request->getPost('password');
        if (!$u || !is_string($pass) || !password_verify($pass,$u['password'])) return $this->fail('login','Email atau password salah.');
        session()->regenerate(true); session()->set('uid',$u['id']);
        return redirect()->to(site_url($u['role']==='admin'?'admin':'account'));
    }
    public function logout() { session()->destroy(); return redirect()->to(site_url('login')); }
    public function account() {
        if ($r=$this->guard('customer')) return $r;
        return $this->page('Pesanan saya','bookings',['rows'=>$this->bookingsQuery()->where('t.user_id',$this->user['id'])->orderBy('t.id','DESC')->get()->getResultArray()]);
    }
    public function profile() {
        if ($r=$this->guard()) return $r;
        return $this->page('Profil','profile');
    }
    public function saveProfile() {
        if ($r=$this->guard()) return $r;
        if (!$this->validate(['name'=>'required|max_length[100]','phone'=>'permit_empty|max_length[30]'])) return $this->fail('profile','Data tidak valid.');
        $this->db->table('users')->where('id',$this->user['id'])->update(['name'=>$this->post('name'),'phone'=>$this->post('phone')]);
        return $this->ok('profile','Profil diperbarui.');
    }
    public function password() {
        if ($r=$this->guard()) return $r;
        $old=$this->request->getPost('old_password'); $new=$this->request->getPost('password');
        if (!is_string($old)||!password_verify($old,$this->user['password'])||!is_string($new)||strlen($new)<8||strlen($new)>72||$new!==$this->request->getPost('confirmation')) return $this->fail('profile','Password lama salah atau password baru tidak cocok (8–72 karakter).');
        $this->db->table('users')->where('id',$this->user['id'])->update(['password'=>password_hash($new,PASSWORD_DEFAULT)]);
        session()->regenerate(true); return $this->ok('profile','Password diperbarui.');
    }
    public function book($id) {
        if ($r=$this->guard('customer')) return $r;
        if (!$this->validate(['passenger'=>'required|max_length[100]','phone'=>'required|max_length[30]','identity_number'=>'required|max_length[50]','bank_id'=>'required|is_natural_no_zero'])) return $this->fail('schedule/'.$id,'Lengkapi identitas dan metode pembayaran.');
        $input=$this->request->getPost('seats'); $seats=[];
        if (!is_array($input)||count($input)<1||count($input)>12) return $this->fail('schedule/'.$id,'Pilih 1–12 kursi.');
        foreach($input as $v) { if (!is_string($v)||!ctype_digit($v)) return $this->fail('schedule/'.$id,'Kursi tidak valid.'); $seats[]=(int)$v; }
        $seats=array_values(array_unique($seats)); sort($seats);
        $this->db->transBegin();
        try {
            $s=$this->db->query('SELECT s.*, b.capacity FROM schedules s JOIN buses b ON b.id=s.bus_id WHERE s.id=? FOR UPDATE',[$id])->getRowArray();
            $bank=$this->db->table('banks')->where('id',$this->post('bank_id'))->where('active',1)->get()->getRowArray();
            if (!$s||!$bank||!$s['active']||strtotime($s['departure'])<=time()||min($seats)<1||max($seats)>(int)$s['capacity']) throw new \RuntimeException('Invalid');
            if ($this->db->table('reserved_seats')->where('schedule_id',$id)->whereIn('seat',$seats)->countAllResults()) throw new \RuntimeException('Reserved');
            $this->db->table('bookings')->insert(['code'=>'BT-'.strtoupper(bin2hex(random_bytes(10))),'user_id'=>$this->user['id'],'schedule_id'=>$id,'bank_id'=>$bank['id'],'passenger'=>$this->post('passenger'),'phone'=>$this->post('phone'),'identity_number'=>$this->post('identity_number'),'seats'=>implode(', ',$seats),'total'=>(int)$s['price']*count($seats)]);
            $bid=$this->db->insertID();
            foreach($seats as $seat) $this->db->table('reserved_seats')->insert(['schedule_id'=>$id,'seat'=>$seat,'booking_id'=>$bid]);
            if (!$this->db->transStatus()||!$this->db->transCommit()) throw new \RuntimeException('DB');
        } catch(\Throwable $e) { $this->db->transRollback(); return $this->fail('schedule/'.$id,'Pemesanan gagal. Kursi mungkin sudah diambil atau jadwal tidak tersedia.'); }
        return $this->ok('booking/'.$bid,'Booking berhasil. Silakan unggah bukti pembayaran.');
    }
    public function detail($id) {
        if ($r=$this->guard()) return $r;
        $row=$this->owned((int)$id); if (!$row) return $this->missing();
        return $this->page('Detail pemesanan','detail',['row'=>$row,'payments'=>$this->db->table('payments')->where('booking_id',$id)->orderBy('id','DESC')->get()->getResultArray()]);
    }
    public function payment($id) {
        if ($r=$this->guard('customer')) return $r;
        if (!$this->owned((int)$id)) return $this->missing();
        if (!$this->validate(['sender'=>'required|max_length[100]','bank_name'=>'required|max_length[100]','account_number'=>'required|max_length[50]','proof'=>'uploaded[proof]|max_size[proof,2048]|mime_in[proof,image/jpeg,image/png]|ext_in[proof,jpg,jpeg,png]|is_image[proof]'])) return $this->fail('booking/'.$id,'Lengkapi data pengirim dan unggah JPG/PNG maksimal 2 MB.');
        $f=$this->request->getFile('proof'); $dir=WRITEPATH.'payment_proofs'; $name=$f->getRandomName();
        $this->db->transBegin();
        try {
            $b=$this->db->query('SELECT * FROM bookings WHERE id=? AND user_id=? FOR UPDATE',[$id,$this->user['id']])->getRowArray();
            if (!$b||!in_array($b['status'],['pending','rejected'],true)) throw new \RuntimeException('Status');
            $f->move($dir,$name);
            $this->db->table('payments')->insert(['booking_id'=>$id,'sender'=>$this->post('sender'),'bank_name'=>$this->post('bank_name'),'account_number'=>$this->post('account_number'),'proof'=>$name]);
            $this->db->table('bookings')->where('id',$id)->update(['status'=>'review']);
            if (!$this->db->transStatus()||!$this->db->transCommit()) throw new \RuntimeException('DB');
        } catch(\Throwable $e) { $this->db->transRollback(); if(is_file($dir.'/'.$name)) unlink($dir.'/'.$name); return $this->fail('booking/'.$id,'Pembayaran gagal dikirim atau status sudah berubah.'); }
        return $this->ok('booking/'.$id,'Bukti pembayaran sedang diperiksa admin.');
    }
    public function cancel($id) {
        if ($r=$this->guard()) return $r;
        if (!$this->owned((int)$id)) return $this->missing();
        $this->db->transBegin();
        try {
            $b=$this->db->query('SELECT * FROM bookings WHERE id=? FOR UPDATE',[$id])->getRowArray();
            if (!$b||($this->user['role']!=='admin'&&(int)$b['user_id']!==(int)$this->user['id'])||!in_array($b['status'],['pending','review','rejected'],true)) throw new \RuntimeException('Status');
            $this->db->table('bookings')->where('id',$id)->update(['status'=>'cancelled']);
            $this->db->table('reserved_seats')->where('booking_id',$id)->delete();
            $this->db->table('payments')->where('booking_id',$id)->where('status','review')->update(['status'=>'cancelled']);
            if (!$this->db->transStatus()||!$this->db->transCommit()) throw new \RuntimeException('DB');
        } catch(\Throwable $e) { $this->db->transRollback(); return $this->fail('booking/'.$id,'Tiket tidak dapat dibatalkan.'); }
        return $this->ok($this->user['role']==='admin'?'admin/bookings':'account','Booking dibatalkan, kursi dilepas.');
    }
    public function ticket($id) {
        if ($r=$this->guard()) return $r;
        $row=$this->owned((int)$id); if (!$row||$row['status']!=='paid') return $this->missing();
        return $this->page('E-Tiket','ticket',['row'=>$row]);
    }
    public function pdf($id) {
        if ($r=$this->guard()) return $r;
        $row=$this->owned((int)$id); if (!$row||$row['status']!=='paid') return $this->missing();
        $qr=(new SvgWriter())->write(new QrCode(site_url('check').'?code='.rawurlencode($row['code'])))->getDataUri();
        $pdf=new \Dompdf\Dompdf();
        $pdf->loadHtml(view('pdf_ticket',['row'=>$row,'qr'=>$qr],['saveData'=>false]));
        $pdf->setPaper('A4','portrait'); $pdf->render();
        return $this->response->download('tiket-'.$row['code'].'.pdf',$pdf->output());
    }
    public function qr($id) {
        if ($r=$this->guard()) return $r;
        $row=$this->owned((int)$id); if (!$row||$row['status']!=='paid') return $this->missing();
        $result=(new SvgWriter())->write(new QrCode(site_url('check').'?code='.rawurlencode($row['code'])));
        return $this->response->setHeader('Cache-Control','private, no-store')->setContentType('image/svg+xml')->setBody($result->getString());
    }
    public function check() {
        $code=strtoupper(trim((string)$this->request->getGet('code'))); $row=null;
        if (preg_match('/^BT-[A-F0-9]{20}$/',$code)) $row=$this->bookingsQuery()->where('t.code',$code)->get()->getRowArray();
        return $this->page('Cek tiket','check',['code'=>$code,'row'=>$row]);
    }
    public function proof($id) {
        if ($r=$this->guard()) return $r;
        $p=$this->db->table('payments')->where('id',$id)->get()->getRowArray();
        if (!$p||!$this->owned((int)$p['booking_id'])) return $this->missing();
        $path=WRITEPATH.'payment_proofs/'.basename($p['proof']);
        if (!is_file($path)) return $this->missing();
        return $this->response->setHeader('Cache-Control','private, no-store')->setHeader('X-Content-Type-Options','nosniff')->setContentType(mime_content_type($path))->setBody(file_get_contents($path));
    }
}
