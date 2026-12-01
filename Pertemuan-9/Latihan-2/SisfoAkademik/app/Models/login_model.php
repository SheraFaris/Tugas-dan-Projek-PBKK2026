<?php 

namespace App\Models;

use CodeIgniter\Model;

class Login_model extends Model
{
    protected $table = 'user';

    public function cek_login($username, $password)
    {
        return $this->db->table('user')
            ->where('username', $username)
            ->where('password', $password)
            ->get();
    }
    /*
    public function getLoginData($user, $pass)
    {
        $u = $user;
        $p = MD5($pass);


        $query_cekLogin = $this->db->get_where('user', array('username' => $u, 'password' => $p));
        if(count($query_cekLogin->result()) > 0){
            foreach($query_cekLogin->result() as $qck){
                foreach($query_cekLogin->result() as $ck){
                    $sess_data ['logged_in'] = TRUE;
                    $sess_data ['username'] = $ck->username;
                    $sess_data ['password'] = $ck->password;
                    $sess_data ['level'] = $ck->level;
                }
                redirect('administrator/dashboard');
            }
        }else{
            $this->session->set_flashdata('pesan', 'Username dan Password Anda Salah');
            redirect('administrator/auth');
        }
    }
    */
         
}    