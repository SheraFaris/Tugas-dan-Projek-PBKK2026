<?php
namespace App\Controllers;

use App\Models\AkademikModel;
use App\Libraries\HasilStudi;
use CodeIgniter\Exceptions\PageNotFoundException;

class Siakad extends BaseController
{
    protected $helpers = ['url','form'];
    private ?array $current = null;
    private ?AkademikModel $repo = null;

    private function db(): AkademikModel { return $this->repo ??= new AkademikModel(); }
    // Hanya satu akun administrator, selalu ID 1. Tidak ada role atau akun mahasiswa/dosen.
    private function guard()
    {
        if (session()->get('siakad_admin_id') !== 1) {
            return redirect()->to(site_url('login'));
        }
        $this->current = $this->db()->one('admin_account',['id'=>1]);
        if (!$this->current) {
            session()->remove('siakad_admin_id');
            return redirect()->to(site_url('login'));
        }
        return null;
    }
    private function page(string $name, string $title, array $data = [])
    {
        return view('siakad/layout',array_merge($data,['page'=>$name,'title'=>$title,'me'=>array_diff_key($this->current,['password'=>true])]));
    }
    private function post(string $key): string
    {
        $v=$this->request->getPost($key);
        return is_string($v) ? trim($v) : '';
    }
    private function go(string $path, string $msg, bool $ok=true)
    {
        $parts=explode('?',$path,2);
        $url=site_url($parts[0]).(isset($parts[1])?'?'.$parts[1]:'');
        return redirect()->to($url,303)->with($ok?'success':'error',$msg);
    }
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
    public function index() { return redirect()->to(site_url('dashboard')); }
    public function login()
    {
        if (session()->get('siakad_admin_id') === 1 && $this->db()->one('admin_account',['id'=>1])) {
            return redirect()->to(site_url('dashboard'));
        }
        session()->remove('siakad_admin_id');
        return view('siakad/login');
    }
    public function authenticate()
    {
        $username=$this->post('username'); $password=$this->request->getPost('password');
        if (!is_string($password) || $username === '' || $password === '') return $this->go('login','Isi username dan kata sandi.',false);
        $throttler=service('throttler');
        if (!$throttler->check('siakad-admin-login-'.hash('sha256',$this->request->getIPAddress()),10,60)) return $this->go('login','Terlalu banyak percobaan. Coba lagi dalam satu menit.',false);
        $u=$this->db()->one('admin_account',['id'=>1,'username'=>$username]);
        if (!$u || !password_verify($password,$u['password'])) return $this->go('login','Username atau kata sandi salah.',false);
        session()->regenerate(true);
        session()->remove('siakad_user'); // sesi versi lama tidak digunakan
        session()->set('siakad_admin_id',1);
        return redirect()->to(site_url('dashboard'),303);
    }
    public function logout() { session()->destroy(); return redirect()->to(site_url('login'),303); }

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
        $stats=[
            'Mahasiswa'=>count($this->db()->rows('mahasiswa')),
            'Dosen'=>count($this->db()->rows('dosen')),
            'Mata kuliah'=>count($this->db()->rows('matakuliah')),
            'KRS menunggu'=>count($this->db()->rows('krs',['status'=>'Diajukan']))
        ];
        $rows=$this->db()->krsRows();
        return $this->page('dashboard','Dashboard administrator',compact('stats','rows'));
    }
    public function master(string $key, ?string $id=null)
    {
        if($r=$this->guard()) return $r;
        [$label,$pk,$fields]=$this->config($key);
        $edit=$id!==null?$this->db()->one($key,[$pk=>$id]):null;
        if($id!==null&&!$edit) throw PageNotFoundException::forPageNotFound();
        return $this->page('master',$label,['key'=>$key,'pk'=>$pk,'fields'=>$fields,'edit'=>$edit,'rows'=>$this->db()->rows($key),'options'=>$this->options($key)]);
    }
    public function saveMaster(string $key)
    {
        if($r=$this->guard()) return $r;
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
        if($r=$this->guard()) return $r;
        [, $pk]=$this->config($key); $id=$this->post('id');
        if($id==='') return $this->go('master/'.$key,'ID kosong.',false);
        return $this->write(fn()=> $this->db()->removeRow($key,[$pk=>$id]),'master/'.$key,'Data dihapus.');
    }
    public function lecturerDetail(string $id)
    {
        if($r=$this->guard()) return $r;
        $lecturer=$this->db()->one('dosen',['id_dosen'=>$id]);
        if(!$lecturer) throw PageNotFoundException::forPageNotFound();
        $offers=array_values(array_filter($this->db()->offerings(),fn($o)=>(int)$o['id_dosen']===(int)$id));
        return $this->page('detail-dosen','Detail dosen',compact('lecturer','offers'));
    }
    public function assignments()
    {
        if($r=$this->guard()) return $r;
        $rows=$this->db()->offerings();
        return $this->page('assignments','Penugasan mengajar',['rows'=>$rows,'lecturers'=>$this->db()->rows('dosen'),'courses'=>$this->db()->rows('matakuliah'),'periods'=>$this->db()->rows('tahun_akademik')]);
    }
    public function saveAssignment()
    {
        if($r=$this->guard()) return $r;
        $d=$this->post('id_dosen');$c=$this->post('kode_matakuliah');$p=$this->post('id_thn_akad');
        if(!$this->db()->one('dosen',['id_dosen'=>$d])||!$this->db()->one('matakuliah',['kode_matakuliah'=>$c])||!$this->db()->one('tahun_akademik',['id_thn_akad'=>$p])) return $this->go('penugasan','Pilihan tidak valid.',false);
        return $this->write(fn()=> $this->db()->saveRow('penugasan',['id_dosen'=>$d,'kode_matakuliah'=>$c,'id_thn_akad'=>$p]),'penugasan','Penugasan dibuat.');
    }
    public function deleteAssignment()
    {
        if($r=$this->guard()) return $r;
        $id=$this->post('id'); $a=$this->db()->one('penugasan',['id_penugasan'=>$id]);
        if(!$a||$this->db()->one('krs',['kode_matakuliah'=>$a['kode_matakuliah'],'id_thn_akad'=>$a['id_thn_akad']])) return $this->go('penugasan','Penugasan tidak dapat dihapus jika sudah memiliki KRS.',false);
        return $this->write(fn()=> $this->db()->removeRow('penugasan',['id_penugasan'=>$id]),'penugasan','Penugasan dihapus.');
    }
    public function krs()
    {
        if($r=$this->guard()) return $r;
        $rows=$this->db()->krsRows();
        $offers=array_filter($this->db()->offerings(),fn($o)=>$o['status']==='Aktif');
        $students=$this->db()->rows('mahasiswa');
        return $this->page('krs','Kartu rencana studi',compact('rows','offers','students'));
    }
    public function addKrs()
    {
        if($r=$this->guard()) return $r;
        $nim=$this->post('nim');
        $s=$this->db()->one('mahasiswa',['nim'=>$nim]); $a=$this->db()->one('penugasan',['id_penugasan'=>$this->post('offering')]);
        if(!$s||!$a) return $this->go('krs','Mahasiswa atau mata kuliah tidak valid.',false);
        $c=$this->db()->one('matakuliah',['kode_matakuliah'=>$a['kode_matakuliah']]);
        $p=$this->db()->one('tahun_akademik',['id_thn_akad'=>$a['id_thn_akad']]);
        if(!$c||!$p||$p['status']!=='Aktif'||$s['nama_prodi']!==$c['nama_prodi']) return $this->go('krs','Mata kuliah harus sesuai prodi dan periode aktif.',false);
        return $this->write(fn()=> $this->db()->saveRow('krs',['nim'=>$nim,'kode_matakuliah'=>$c['kode_matakuliah'],'id_thn_akad'=>$p['id_thn_akad'],'status'=>'Diajukan']),'krs','KRS diajukan.');
    }
    public function statusKrs()
    {
        if($r=$this->guard()) return $r;
        $id=$this->post('id');$status=$this->post('status');$k=$this->db()->one('krs',['id_krs'=>$id]);
        if(!$k||$k['status']!=='Diajukan'||!in_array($status,['Disetujui','Ditolak'],true)) return $this->go('krs','Hanya pengajuan menunggu yang dapat diproses.',false);
        return $this->write(fn()=> $this->db()->saveRow('krs',['status'=>$status],['id_krs'=>$id,'status'=>'Diajukan']),'krs','Status KRS diperbarui.');
    }
    public function deleteKrs()
    {
        if($r=$this->guard()) return $r;
        $id=$this->post('id'); $k=$this->db()->one('krs',['id_krs'=>$id]);
        if(!$k||$k['status']==='Disetujui'||$k['nilai']!==null) return $this->go('krs','KRS tidak dapat dihapus.',false);
        return $this->write(fn()=> $this->db()->removeRow('krs',['id_krs'=>$id,'status'=>$k['status']]),'krs','Pengajuan dihapus.');
    }
    private function query(string $key): string
    {
        $v=$this->request->getGet($key);
        return is_string($v)?trim($v):'';
    }

    public function grades()
    {
        if($r=$this->guard()) return $r;
        $where=['k.status'=>'Disetujui'];
        $period=$this->query('periode'); $course=$this->query('mk'); $nim=$this->query('nim');
        if($period!==''&&!ctype_digit($period)) throw PageNotFoundException::forPageNotFound();
        if($period!=='') $where['k.id_thn_akad']=$period;
        if($course!=='') $where['k.kode_matakuliah']=$course;
        if($nim!=='') $where['k.nim']=$nim;
        $rows=HasilStudi::semester($this->db()->krsRows($where));
        $base=$this->db()->krsRows(['k.status'=>'Disetujui']);
        $periods=$this->db()->rows('tahun_akademik');
        $courses=array_column($base,'nama_matakuliah','kode_matakuliah'); asort($courses);
        $students=array_column($base,'nama_lengkap','nim'); asort($students);
        return $this->page('grades','Input nilai mahasiswa',compact('rows','periods','courses','students','period','course','nim'));
    }
    public function saveGrade()
    {
        if($r=$this->guard()) return $r;
        $id=$this->post('id');$n=$this->post('nilai');
        $filters=array_filter(['periode'=>$this->post('periode'),'mk'=>$this->post('mk'),'nim'=>$this->post('nim')],static fn($v)=>$v!=='');
        $path='nilai'.($filters?'?'.http_build_query($filters):'');
        if(!ctype_digit($id)||!is_numeric($n)||!is_finite((float)$n)||(float)$n<0||(float)$n>100) return $this->go($path,'Nilai harus 0–100.',false);
        $allowed=$this->db()->krsRows(['k.id_krs'=>$id,'k.status'=>'Disetujui']);
        if(!$allowed) return $this->go($path,'KRS tidak ditemukan atau belum disetujui.',false);
        if($allowed[0]['periode_status']!=='Aktif') return $this->go($path,'Periode tidak aktif.',false);
        return $this->write(fn()=> $this->db()->saveRow('krs',['nilai'=>round((float)$n,2)],['id_krs'=>$id,'status'=>'Disetujui']),$path,'Nilai disimpan.');
    }

    public function khs() { return $this->studyReport(false); }
    public function transcript() { return $this->studyReport(true); }
    private function studyReport(bool $cumulative)
    {
        if($r=$this->guard()) return $r;
        $students=$this->db()->rows('mahasiswa');
        $nim=$this->query('nim');
        $profile=$nim!==''?$this->db()->one('mahasiswa',['nim'=>$nim]):null;
        if($nim!==''&&!$profile) throw PageNotFoundException::forPageNotFound();
        $periods=$this->db()->rows('tahun_akademik');
        usort($periods,static fn($a,$b)=>[$b['tahun_akademik'],$b['semester']==='Genap'?2:1]<=>[$a['tahun_akademik'],$a['semester']==='Genap'?2:1]);
        $periodId=$this->query('periode');
        if(!$cumulative&&$periodId==='') {
            // Tampilkan periode aktif, atau periode paling baru jika tidak ada yang aktif.
            $active=array_values(array_filter($periods,fn($p)=>$p['status']==='Aktif'));
            $periodId=(string)($active[0]['id_thn_akad']??$periods[0]['id_thn_akad']??'');
        }
        $period=null;
        if(!$cumulative&&$periodId!=='') {
            if(!ctype_digit($periodId)) throw PageNotFoundException::forPageNotFound();
            $period=$this->db()->one('tahun_akademik',['id_thn_akad'=>$periodId]);
            if(!$period) throw PageNotFoundException::forPageNotFound();
        }
        $all=$profile?$this->db()->krsRows(['k.nim'=>$nim,'k.status'=>'Disetujui']):[];
        $rows=$cumulative?HasilStudi::transcript($all):HasilStudi::semester(array_values(array_filter($all,fn($k)=>(string)$k['id_thn_akad']===$periodId)));
        $summary=HasilStudi::summary($rows);
        return $this->page($cumulative?'transkrip':'khs',$cumulative?'Transkrip nilai':'Kartu Hasil Studi (KHS)',compact('profile','students','nim','periods','periodId','period','rows','summary','cumulative'));
    }

    public function campusIdentity()
    {
        if($r=$this->guard()) return $r;
        return $this->page('identitas-kampus','Identitas kampus');
    }
    public function campusContact()
    {
        if($r=$this->guard()) return $r;
        return $this->page('kontak-kampus','Kontak kampus');
    }
    public function campusInformation(?string $id=null)
    {
        if($r=$this->guard()) return $r;
        $rows=$this->db()->rows('pengumuman');
        usort($rows,static fn($a,$b)=>[$b['tanggal'],(int)$b['id_pengumuman']]<=>[$a['tanggal'],(int)$a['id_pengumuman']]);
        $edit=$id!==null?$this->db()->one('pengumuman',['id_pengumuman'=>$id]):null;
        if($id!==null&&!$edit) throw PageNotFoundException::forPageNotFound();
        return $this->page('informasi-kampus','Informasi kampus',compact('rows','edit'));
    }
    public function saveAnnouncement()
    {
        if($r=$this->guard()) return $r;
        $id=$this->post('_id');
        if($id!==''&&(!ctype_digit($id)||!$this->db()->one('pengumuman',['id_pengumuman'=>$id]))) return $this->go('informasi-kampus','Pengumuman tidak ditemukan.',false);
        $title=$this->post('judul'); $body=$this->post('isi'); $status=$this->post('status'); $cat=$this->post('kategori');
        if($title===''||strlen($title)>180||$body===''||strlen($body)>10000||!in_array($status,['Draf','Terbit'],true)||!in_array($cat,['Akademik','Kemahasiswaan','Umum'],true)) return $this->go('informasi-kampus','Periksa judul, isi, kategori, dan status.',false);
        $data=['judul'=>$title,'isi'=>$body,'status'=>$status,'kategori'=>$cat];
        if($id==='') $data['tanggal']=(new \DateTimeImmutable('now',new \DateTimeZone('Asia/Jakarta')))->format('Y-m-d');
        return $this->write(fn()=> $this->db()->saveRow('pengumuman',$data,$id!==''?['id_pengumuman'=>$id]:[]),'informasi-kampus','Pengumuman disimpan.');
    }
    public function deleteAnnouncement()
    {
        if($r=$this->guard()) return $r;
        $id=$this->post('id');
        if(!ctype_digit($id)||!$this->db()->one('pengumuman',['id_pengumuman'=>$id])) return $this->go('informasi-kampus','Pengumuman tidak ditemukan.',false);
        return $this->write(fn()=> $this->db()->removeRow('pengumuman',['id_pengumuman'=>$id]),'informasi-kampus','Pengumuman dihapus.');
    }
    public function profile()
    {
        if($r=$this->guard()) return $r;
        return $this->page('profile','Akun administrator');
    }
    public function saveProfile()
    {
        if($r=$this->guard()) return $r;
        $username=$this->post('username'); $email=$this->post('email');
        $old=$this->request->getPost('current_password');
        if (!is_string($old)||!password_verify($old,$this->current['password'])) {
            return $this->go('profil','Kata sandi saat ini tidak cocok.',false);
        }
        if(!preg_match('/^[a-zA-Z0-9_.-]{3,80}$/',$username)||strlen($email)>150||($email!==''&&!filter_var($email,FILTER_VALIDATE_EMAIL))) {
            return $this->go('profil','Username 3–80 karakter dan email harus valid.',false);
        }
        return $this->write(fn()=> $this->db()->saveRow('admin_account',['username'=>$username,'email'=>$email],['id'=>1]),'profil','Profil administrator diperbarui.');
    }
    public function password()
    {
        if($r=$this->guard()) return $r;
        $old=$this->request->getPost('old'); $new=$this->request->getPost('new');
        if(!is_string($old)||!is_string($new)||!password_verify($old,$this->current['password'])||strlen($new)<10||strlen($new)>72||$new!==$this->request->getPost('confirm')) return $this->go('profil','Password lama salah atau konfirmasi tidak cocok (10–72 karakter).',false);
        return $this->write(fn()=> $this->db()->saveRow('admin_account',['password'=>password_hash($new,PASSWORD_DEFAULT)],['id'=>1]),'profil','Password diperbarui.');
    }
}
