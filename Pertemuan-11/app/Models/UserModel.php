<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    // Role tidak dapat diisi melalui registrasi publik.
    protected $allowedFields = ['name', 'email', 'password_hash'];
    protected $useTimestamps = true;
}
