<?php
namespace App\Controllers;

use App\Models\AkademikModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Siakad extends BaseController
{
    protected $helpers = ['url','form'];
    private ?array $current = null;
    private ?AkademikModel $repo = null;

    private function db(): AkademikModel { return $this->repo ??= new AkademikModel(); }
    private function guard(array $roles = ['admin','dosen','mahasiswa'])
    {
        $id = session()->get('siakad_user');
        $this->current = $id ? $this->db()->one('user',['id'=>$id]) : null;
        if (!$this->current) return redirect()->to(site_url('login'));
        if (!in_array($this->current['level'],$roles,true)) {
            return $this->response->setStatusCode(403)->setBody('403 — Anda tidak memiliki izin mengakses halaman ini.');
        }
        return null;
    }
    private function page(string $name, string $title, array $data = [])
    {
        return view('siakad/layout',array_merge($data,['page'=>$name,'title'=>$title,'me'=>$this->current]));
    }
    private function post(string $key): string
    {
        $v=$this->request->getPost($key);
        return is_string($v) ? trim($v) : '';
    }
    private function go(string $path, string $msg, bool $ok=true)
    { return redirect()->to(site_url($path))->with($ok?'success':'error',$msg); }
    private function write(callable $action,string $path,string $success)
    {
        try {
            if ($action() === false) return $this->go($path,'Perubahan gagal disimpan.',false);
            return $this->go($path,$success);
        } catch (\Throwable $e) {
            log_message('error','SIAKAD write: {message}',['message'=>$e->getMessage()]);
            return $this->go($path,'Perubahan gagal. Periksa data ganda atau relasi dengan data lain.',false);
        }
    }
    public function index() { return redirect()->to(site_url(session()->get('siakad_user')?'dashboard':'login')); }
    public function login() { if (session()->get('siakad_user')) return redirect()->to(site_url('dashboard')); return view('siakad/login'); }
    public function authenticate()
    {
        $username=$this->post('username'); $password=$this->request->getPost('password');
        if (!is_string($password) || !$username || !$password) return $this->go('login','Isi username dan kata sandi.',false);
        $throttler=service('throttler');
        if (!$throttler->check('siakad-login-'.hash('sha256',$this->request->getIPAddress()),10,60)) return $this->go('login','Terlalu banyak percobaan. Coba lagi dalam satu menit.',false);
        $u=$this->db()->one('user',['username'=>$username]);
        if (!$u || !password_verify($password,$u['password'])) return $this->go('login','Username atau kata sandi salah.',false);
        if (!in_array($u['level'],['admin','dosen','mahasiswa'],true) ||
            ($u['level']==='mahasiswa' && !$u['nim']) || ($u['level']==='dosen' && !$u['id_dosen'])) return $this->go('login','Akun belum dihubungkan ke profil.',false);
        session()->regenerate(true);
        session()->set(['siakad_user'=>$u['id']]);
        return redirect()->to(site_url('dashboard'));
    }
    public function logout() { session()->destroy(); return redirect()->to(site_url('login')); }

    private function configs(): array
    {
        return [
            'jurusan'=>['Jurusan','id_jurusan',['kode_jurusan'=>'Kode jurusan','nama_jurusan'=>'Nama jurusan']],
            'prodi'=>['Program studi','id_prodi',['kode_prodi'=>'Kode prodi','nama_prodi'=>'Nama prodi','nama_jurusan'=>'Jurusan']],
            'mahasiswa'=>['Mahasiswa','id',['nim'=>'NIM','nama_lengkap'=>'Nama lengkap','nama_prodi'=>'Program studi','email'=>'Email','telpon'=>'Telepon','alamat'=>'Alamat','tempat_lahir'=>'Tempat lahir','tanggal_lahir'=>'Tanggal lahir','jenis_kelamin'=>'Jenis kelamin']],
            'dosen'=>['Dosen','id_dosen',['nidn'=>'NIDN','nama_dosen'=>'Nama dosen','nama_prodi'=>'Program studi','email'=>'Email']],
            'matakuliah'=>['Mata kuliah','kode_matakuliah',['kode_matakuliah'=>'Kode mata kuliah','nama_matakuliah'=>'Nama mata kuliah','sks'=>'SKS','semester'=>'Semester','nama_prodi'=>'Program studi']],
            'tahun_akademik'=>['Tahun akademik','id_thn_akad',['tahun_akademik'=>'Tahun akademik','semester'=>'Semester','status'=>'Status']]
        ];
    }
    private function config(string $key): array
    { return $this->configs()[$key] ?? throw PageNotFoundException::forPageNotFound(); }
    private function options(string $key): array
    {
        $o=[];
        if ($key==='prodi') $o['nama_jurusan']=array_column($this->db()->rows('jurusan'),'nama_jurusan','nama_jurusan');
        if (in_array($key,['mahasiswa','dosen','matakuliah'],true)) $o['nama_prodi']=array_column($this->db()->rows('prodi'),'nama_prodi','nama_prodi');
        if ($key==='mahasiswa') $o['jenis_kelamin']=['Laki-laki'=>'Laki-laki','Perempuan'=>'Perempuan'];
        if ($key==='tahun_akademik') { $o['semester']=['Ganjil'=>'Ganjil','Genap'=>'Genap']; $o['status']=['Aktif'=>'Aktif','Tidak Aktif'=>'Tidak Aktif']; }
        return $o;
    }
    public function dashboard()
    {
        if($r=$this->guard()) return $r;
        $m=$this->current; $role=$m['level']; $offers=$this->db()->offerings();
        if($role==='admin') {
            $stats=['Mahasiswa'=>count($this->db()->rows('mahasiswa')),'Dosen'=>count($this->db()->rows('dosen')),'Mata kuliah'=>count($this->db()->rows('matakuliah')),'KRS menunggu'=>count($this->db()->rows('krs',['status'=>'Diajukan']))];
            $rows=$this->db()->krsRows();
        } elseif($role==='dosen') {
            $offers=array_values(array_filter($offers,fn($o)=>(int)$o['id_dosen']===(int)$m['id_dosen']));
            $rows=$this->db()->krsRows(['k.status'=>'Disetujui'],(int)$m['id_dosen']);
            $stats=['Mata kuliah diampu'=>count($offers),'Peserta KRS'=>count($rows),'Nilai terisi'=>count(array_filter($rows,fn($k)=>$k['nilai']!==null))];
        } else {
            $rows=$this->db()->krsRows(['k.nim'=>$m['nim']]);
            $approved=array_filter($rows,fn($k)=>$k['status']==='Disetujui' && $k['periode_status']==='Aktif');
            $stats=['SKS aktif'=>array_sum(array_column($approved,'sks')),'KRS menunggu'=>count(array_filter($rows,fn($k)=>$k['status']==='Diajukan')),'Nilai tersedia'=>count(array_filter($rows,fn($k)=>$k['nilai']!==null))];
            $profile=$this->db()->one('mahasiswa',['nim'=>$m['nim']]);
            $offers=array_values(array_filter($offers,fn($o)=>$o['nama_prodi']===($profile['nama_prodi']??'') && $o['status']==='Aktif'));
        }
        return $this->page('dashboard','Dashboard',compact('stats','rows','offers'));
    }
    public function master(string $key, ?string $id=null)
    {
        if($r=$this->guard(['admin'])) return $r;
        [$label,$pk,$fields]=$this->config($key);
        $edit=$id!==null?$this->db()->one($key,[$pk=>$id]):null;
        if($id!==null&&!$edit) throw PageNotFoundException::forPageNotFound();
        return $this->page('master',$label,['key'=>$key,'pk'=>$pk,'fields'=>$fields,'edit'=>$edit,'rows'=>$this->db()->rows($key),'options'=>$this->options($key)]);
    }
    public function saveMaster(string $key)
    {
        if($r=$this->guard(['admin'])) return $r;
        [$label,$pk,$fields]=$this->config($key); $id=$this->post('_id'); $path='master/'.$key;
        if($id!==''&&!$this->db()->one($key,[$pk=>$id])) return $this->go($path,'Data tidak ditemukan.',false);
        $data=[]; $options=$this->options($key);
        $optional=['email','telpon','alamat','tempat_lahir','tanggal_lahir','jenis_kelamin'];
        foreach($fields as $f=>$l) {
            $v=$this->post($f);
            if(($v===''&&!in_array($f,$optional,true)) || strlen($v)>($f==='alamat'?2000:150)) return $this->go($path,'Periksa kolom '.$l.'.',false);
            if(isset($options[$f])&&$v!==''&&!array_key_exists($v,$options[$f])) return $this->go($path,'Pilihan '.$l.' tidak valid.',false);
            $data[$f]=$f==='tanggal_lahir'&&$v===''?null:$v;
        }
        if(($data['email']??'')!==''&&!filter_var($data['email'],FILTER_VALIDATE_EMAIL)) return $this->go($path,'Email tidak valid.',false);
        if($key==='matakuliah'&&(!ctype_digit($data['sks'])|| (int)$data['sks']<1||(int)$data['sks']>24||!ctype_digit($data['semester'])||(int)$data['semester']<1||(int)$data['semester']>14)) return $this->go($path,'SKS 1–24 dan semester 1–14.',false);
        if($key==='tahun_akademik'&&!preg_match('~^\d{4}/\d{4}$~',$data['tahun_akademik'])) return $this->go($path,'Gunakan format tahun 2026/2027.',false);
        return $this->write(fn()=> $this->db()->saveRow($key,$data,$id!==''?[$pk=>$id]:[]),$path,'Data berhasil disimpan.');
    }
    public function deleteMaster(string $key)
    {
        if($r=$this->guard(['admin'])) return $r;
        [, $pk]=$this->config($key); $id=$this->post('id');
        if($id==='') return $this->go('master/'.$key,'ID kosong.',false);
        return $this->write(fn()=> $this->db()->removeRow($key,[$pk=>$id]),'master/'.$key,'Data dihapus.');
    }
    public function accounts()
    {
        if($r=$this->guard(['admin'])) return $r;
        $rows=array_map(fn($u)=>array_diff_key($u,['password'=>true]),$this->db()->rows('user'));
        return $this->page('accounts','Akun pengguna',['rows'=>$rows,'students'=>$this->db()->rows('mahasiswa'),'lecturers'=>$this->db()->rows('dosen')]);
    }
    public function saveAccount()
    {
        if($r=$this->guard(['admin'])) return $r;
        $role=$this->post('level'); $u=$this->post('username'); $password=$this->request->getPost('password'); $email=$this->post('email');
        if(!in_array($role,['admin','dosen','mahasiswa'],true)||!preg_match('/^[a-zA-Z0-9_.-]{3,80}$/',$u)||!is_string($password)||strlen($password)<10||strlen($password)>72||($email&&!filter_var($email,FILTER_VALIDATE_EMAIL))) return $this->go('akun','Periksa data akun. Password minimal 10 karakter.',false);
        $nim=$role==='mahasiswa'?$this->post('nim'):null; $d=$role==='dosen'?$this->post('id_dosen'):null;
        if(($role==='mahasiswa'&&!$this->db()->one('mahasiswa',['nim'=>$nim]))||($role==='dosen'&&!$this->db()->one('dosen',['id_dosen'=>$d]))) return $this->go('akun','Pilih profil sesuai peran.',false);
        return $this->write(fn()=> $this->db()->saveRow('user',['username'=>$u,'email'=>$email,'password'=>password_hash($password,PASSWORD_DEFAULT),'level'=>$role,'nim'=>$nim,'id_dosen'=>$d]),'akun','Akun dibuat.');
    }
    public function assignments()
    {
        if($r=$this->guard(['admin','dosen'])) return $r;
        $rows=$this->db()->offerings();
        if($this->current['level']==='dosen') $rows=array_values(array_filter($rows,fn($o)=>(int)$o['id_dosen']===(int)$this->current['id_dosen']));
        return $this->page('assignments','Penugasan mengajar',['rows'=>$rows,'lecturers'=>$this->db()->rows('dosen'),'courses'=>$this->db()->rows('matakuliah'),'periods'=>$this->db()->rows('tahun_akademik')]);
    }
    public function saveAssignment()
    {
        if($r=$this->guard(['admin'])) return $r;
        $d=$this->post('id_dosen');$c=$this->post('kode_matakuliah');$p=$this->post('id_thn_akad');
        if(!$this->db()->one('dosen',['id_dosen'=>$d])||!$this->db()->one('matakuliah',['kode_matakuliah'=>$c])||!$this->db()->one('tahun_akademik',['id_thn_akad'=>$p])) return $this->go('penugasan','Pilihan tidak valid.',false);
        return $this->write(fn()=> $this->db()->saveRow('penugasan',['id_dosen'=>$d,'kode_matakuliah'=>$c,'id_thn_akad'=>$p]),'penugasan','Penugasan dibuat.');
    }
    public function deleteAssignment()
    {
        if($r=$this->guard(['admin'])) return $r;
        $id=$this->post('id'); $a=$this->db()->one('penugasan',['id_penugasan'=>$id]);
        if(!$a||$this->db()->one('krs',['kode_matakuliah'=>$a['kode_matakuliah'],'id_thn_akad'=>$a['id_thn_akad']])) return $this->go('penugasan','Penugasan tidak dapat dihapus jika sudah memiliki KRS.',false);
        return $this->write(fn()=> $this->db()->removeRow('penugasan',['id_penugasan'=>$id]),'penugasan','Penugasan dihapus.');
    }
    public function krs()
    {
        if($r=$this->guard(['admin','mahasiswa'])) return $r;
        $admin=$this->current['level']==='admin';
        $rows=$this->db()->krsRows($admin?[]:['k.nim'=>$this->current['nim']]);
        $offers=array_filter($this->db()->offerings(),fn($o)=>$o['status']==='Aktif');
        $students=$admin?$this->db()->rows('mahasiswa'):[$this->db()->one('mahasiswa',['nim'=>$this->current['nim']])];
        if(!$admin) $offers=array_filter($offers,fn($o)=>$o['nama_prodi']===($students[0]['nama_prodi']??''));
        return $this->page('krs','Kartu rencana studi',compact('rows','offers','students','admin'));
    }
    public function addKrs()
    {
        if($r=$this->guard(['admin','mahasiswa'])) return $r;
        $admin=$this->current['level']==='admin';
        $nim=$admin?$this->post('nim'):$this->current['nim'];
        $s=$this->db()->one('mahasiswa',['nim'=>$nim]); $a=$this->db()->one('penugasan',['id_penugasan'=>$this->post('offering')]);
        if(!$s||!$a) return $this->go('krs','Mahasiswa atau mata kuliah tidak valid.',false);
        $c=$this->db()->one('matakuliah',['kode_matakuliah'=>$a['kode_matakuliah']]);
        $p=$this->db()->one('tahun_akademik',['id_thn_akad'=>$a['id_thn_akad']]);
        if(!$c||!$p||$p['status']!=='Aktif'||$s['nama_prodi']!==$c['nama_prodi']) return $this->go('krs','Mata kuliah harus sesuai prodi dan periode aktif.',false);
        return $this->write(fn()=> $this->db()->saveRow('krs',['nim'=>$nim,'kode_matakuliah'=>$c['kode_matakuliah'],'id_thn_akad'=>$p['id_thn_akad'],'status'=>'Diajukan']),'krs','KRS diajukan.');
    }
    public function statusKrs()
    {
        if($r=$this->guard(['admin'])) return $r;
        $id=$this->post('id');$status=$this->post('status');$k=$this->db()->one('krs',['id_krs'=>$id]);
        if(!$k||$k['status']!=='Diajukan'||!in_array($status,['Disetujui','Ditolak'],true)) return $this->go('krs','Hanya pengajuan menunggu yang dapat diproses.',false);
        return $this->write(fn()=> $this->db()->saveRow('krs',['status'=>$status],['id_krs'=>$id,'status'=>'Diajukan']),'krs','Status KRS diperbarui.');
    }
    public function deleteKrs()
    {
        if($r=$this->guard(['admin','mahasiswa'])) return $r;
        $id=$this->post('id'); $k=$this->db()->one('krs',['id_krs'=>$id]);$admin=$this->current['level']==='admin';
        if(!$k||(!$admin&&$k['nim']!==$this->current['nim'])||$k['status']==='Disetujui'||$k['nilai']!==null) return $this->go('krs','KRS tidak dapat dihapus.',false);
        return $this->write(fn()=> $this->db()->removeRow('krs',['id_krs'=>$id,'status'=>$k['status']]),'krs','Pengajuan dihapus.');
    }
    public function grades()
    {
        if($r=$this->guard()) return $r;
        $role=$this->current['level'];$where=['k.status'=>'Disetujui'];
        if($role==='mahasiswa') $where['k.nim']=$this->current['nim'];
        $rows=$this->db()->krsRows($where,$role==='dosen'?(int)$this->current['id_dosen']:null);
        return $this->page('grades',$role==='mahasiswa'?'Kartu hasil studi':'Nilai mahasiswa',compact('rows','role'));
    }
    public function saveGrade()
    {
        if($r=$this->guard(['dosen'])) return $r;
        $id=$this->post('id');$n=$this->post('nilai');
        if(!is_numeric($n)||!is_finite((float)$n)||(float)$n<0||(float)$n>100) return $this->go('nilai','Nilai harus 0–100.',false);
        $allowed=$this->db()->krsRows(['k.id_krs'=>$id,'k.status'=>'Disetujui'],(int)$this->current['id_dosen']);
        if(!$allowed) return $this->response->setStatusCode(403)->setBody('403 — KRS di luar kelas Anda.');
        if($allowed[0]['periode_status']!=='Aktif') return $this->go('nilai','Periode tidak aktif.',false);
        return $this->write(fn()=> $this->db()->saveRow('krs',['nilai'=>round((float)$n,2)],['id_krs'=>$id,'status'=>'Disetujui']),'nilai','Nilai disimpan.');
    }
    public function profile()
    {
        if($r=$this->guard()) return $r;
        $m=$this->current;
        $profile=$m['level']==='mahasiswa'?$this->db()->one('mahasiswa',['nim'=>$m['nim']]):($m['level']==='dosen'?$this->db()->one('dosen',['id_dosen'=>$m['id_dosen']]):[]);
        return $this->page('profile','Profil saya',compact('profile'));
    }
    public function password()
    {
        if($r=$this->guard()) return $r;
        $old=$this->request->getPost('old'); $new=$this->request->getPost('new');
        if(!is_string($old)||!is_string($new)||!password_verify($old,$this->current['password'])||strlen($new)<10||strlen($new)>72||$new!==$this->request->getPost('confirm')) return $this->go('profil','Password lama salah atau konfirmasi tidak cocok (minimal 10 karakter).',false);
        return $this->write(fn()=> $this->db()->saveRow('user',['password'=>password_hash($new,PASSWORD_DEFAULT)],['id'=>$this->current['id']]),'profil','Password diperbarui.');
    }
}
