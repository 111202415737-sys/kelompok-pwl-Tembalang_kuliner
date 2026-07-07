<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'username', 'email', 'phone', 'password', 'role', 'is_active',
        'email_verified_at', 'email_verify_token', 'created_at', 'updated_at',
    ];
    protected $useTimestamps = true;
    protected $beforeInsert = ['hashPassword'];
    protected $beforeUpdate = ['hashPassword'];

    protected function hashPassword(array $data)
    {
        if (!isset($data['data']['password']) || $data['data']['password'] === '') {
            return $data;
        }

        // Avoid re-hashing an already-hashed password (bcrypt/argon2 prefixes)
        $password = $data['data']['password'];
        $info     = password_get_info($password);
        if (!empty($info['algo'])) {
            return $data;
        }

        $data['data']['password'] = password_hash($password, PASSWORD_DEFAULT);
        return $data;
    }

    public function verifyPassword(string $password, string $hash): bool
    {
        return password_verify($password, $hash);
    }

    public function getUserByEmail(string $email)
    {
        return $this->where('email', $email)->first();
    }

    public function getUserByUsername(string $username)
    {
        return $this->where('username', $username)->first();
    }

    public function isAdmin(int $userId): bool
    {
        $user = $this->find($userId);
        return $user && $user['role'] === 'admin';
    }

    public function isContributor(int $userId): bool
    {
        $user = $this->find($userId);
        return $user && $user['role'] === 'contributor';
    }

    public function getContributors()
    {
        return $this->where('role', 'contributor')->where('is_active', true)->findAll();
    }

    public function getAdmins()
    {
        return $this->where('role', 'admin')->where('is_active', true)->findAll();
    }

    public function countActiveUsers()
    {
        return $this->where('is_active', true)->countAllResults();
    }

    public function verifyEmailByToken(string $token): bool
    {
        $user = $this->where('email_verify_token', $token)->first();

        if (!$user) {
            return false;
        }

        return (bool) $this->update($user['id'], [
            'email_verified_at'  => date('Y-m-d H:i:s'),
            'email_verify_token' => null,
        ]);
    }
}
