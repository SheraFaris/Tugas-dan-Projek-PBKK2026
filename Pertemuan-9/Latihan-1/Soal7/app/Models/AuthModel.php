<?php

namespace App\Models;

use CodeIgniter\Model;

class AuthModel extends Model
{
    // Nama tabel dari Checkpoint 1
    protected $table = 'user';

    // Primary Key
    protected $primaryKey = 'id';
    protected $useAutoIncrement = false;

    // Data dikembalikan sebagai array
    protected $returnType = 'array';

    // Field yang boleh diperbarui
    protected $allowedFields = [
        'name',
        'email',
        'username',
        'password',
        'avatar',
        'last_login'
    ];

    // Session key untuk login
    public const SESSION_KEY = 'user_id';

    // 1. Mencari akun berdasarkan email/username
    public function getUserByLogin(string $login): ?array
    {
        return $this->groupStart()
                    ->where('email', $login)
                    ->orWhere('username', $login)
                    ->groupEnd()
                    ->first();
    }

    // 2. Memverifikasi username dan password
    public function authenticate(
        string $login,
        string $password
    ): ?array {
        $user = $this->getUserByLogin($login);

        // Akun tidak ditemukan
        if ($user === null) {
            return null;
        }

        // Password salah
        if (!password_verify(
            $password,
            $user['password']
        )) {
            return null;
        }

        // Jangan kirim hash password ke Controller
        unset($user['password']);

        return $user;
    }

    // 3. Mengambil user yang sedang login
    public function currentUser(): ?array
    {
        $userId = session()->get(self::SESSION_KEY);

        if (empty($userId)) {
            return null;
        }

        $user = $this->find($userId);

        if ($user === null) {
            return null;
        }

        unset($user['password']);

        return $user;
    }

    // 4. Memperbarui waktu login terakhir
    public function updateLastLogin(string $id): bool
    {
        return $this->update($id, [
            'last_login' => date('Y-m-d H:i:s')
        ]);
    }
}
