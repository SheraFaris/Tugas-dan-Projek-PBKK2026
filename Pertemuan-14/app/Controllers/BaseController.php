<?php
namespace App\Controllers;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;
abstract class BaseController extends Controller {
    protected $helpers = ['url','form'];
    protected $db;
    protected $user;
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger) {
        parent::initController($request,$response,$logger);
        $this->db = db_connect();
        $id = session()->get('uid');
        $this->user = $id ? $this->db->table('users')->where('id',$id)->where('active',1)->get()->getRowArray() : null;
    }
    protected function guard(?string $role = null) {
        if (!$this->user) return redirect()->to(site_url('login'))->with('error','Silakan login.');
        if ($role && $this->user['role'] !== $role) return redirect()->to(site_url('/'))->with('error','Akses ditolak.');
        return null;
    }
    protected function page(string $title,string $screen,array $data=[]) {
        return view('layout', ['payload'=>$data,'title'=>$title,'screen'=>$screen,'user'=>$this->user], ['saveData'=>false]);
    }
    protected function post(string $key): string {
        $v=$this->request->getPost($key); return is_string($v)?trim($v):'';
    }
    protected function fail(string $url,string $message) { return redirect()->to(site_url($url))->with('error',$message); }
    protected function ok(string $url,string $message) { return redirect()->to(site_url($url))->with('success',$message); }
    protected function schedules() {
        return $this->db->table('schedules s')->select('s.*,b.name bus,b.plate,b.capacity,b.description bus_description,r.origin,r.destination,r.description route_description')->join('buses b','b.id=s.bus_id')->join('routes r','r.id=s.route_id');
    }
    protected function bookingsQuery() {
        return $this->db->table('bookings t')->select('t.*,u.name customer,u.email,s.departure,s.arrival,b.name bus,b.plate,r.origin,r.destination,k.bank_name,k.account_name,k.account_number')->join('users u','u.id=t.user_id')->join('schedules s','s.id=t.schedule_id')->join('buses b','b.id=s.bus_id')->join('routes r','r.id=s.route_id')->join('banks k','k.id=t.bank_id');
    }
    protected function owned(int $id) {
        if (!$this->user) return null;
        $q=$this->bookingsQuery()->where('t.id',$id);
        if ($this->user['role']!=='admin') $q->where('t.user_id',$this->user['id']);
        return $q->get()->getRowArray();
    }
    protected function missing() { throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound(); }
}
