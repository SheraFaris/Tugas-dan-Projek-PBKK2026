<?php
namespace App\Controllers;
use App\Models\UserModel;
class Auth extends BaseController {
 public function login(){ if(session('user')) return redirect()->to((session('user')['role'] ?? null)==='admin'?'/admin':'/'); return view('auth/login'); }
 public function attempt(){
  $email=strtolower(trim((string)$this->request->getPost('email'))); $pass=(string)$this->request->getPost('password');
  $u=(new UserModel())->where('email',$email)->first();
  if(!$u || !password_verify($pass,$u['password'])) return redirect()->back()->withInput()->with('error','Email atau password salah.');
  unset($u['password']); session()->regenerate(); session()->set('user',$u);
  return redirect()->to($u['role']==='admin'?'/admin':'/')->with('success','Login berhasil.');
 }
 public function register(){ return view('auth/register'); }
 public function saveRegister(){
  $rules=['name'=>'required|min_length[3]','email'=>'required|valid_email|is_unique[users.email]','password'=>'required|min_length[6]','confirm_password'=>'matches[password]'];
  if(!$this->validate($rules)) return redirect()->back()->withInput()->with('errors',$this->validator->getErrors());
  (new UserModel())->insert(['name'=>$this->request->getPost('name'),'email'=>$this->request->getPost('email'),
   'password'=>password_hash($this->request->getPost('password'),PASSWORD_DEFAULT),'role'=>'user']);
  return redirect()->to('/login')->with('success','Registrasi berhasil. Silakan login.');
 }
 public function logout(){ session()->destroy(); return redirect()->to('/')->with('success','Anda telah logout.'); }
}
