<?php

namespace App\Models;

use CodeIgniter\Model;

class PasswordResetModel extends Model
{
    protected $table = 'password_resets';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'token', 'expires_at', 'used_at', 'created_at'];
    protected $useTimestamps = false;
    protected $createdField = 'created_at';

    public function createTokenForUser(int $userId, int $ttlSeconds = 3600): string
    {
        $this->where('user_id', $userId)->where('used_at', null)->delete();

        $token = bin2hex(random_bytes(32));

        $this->insert([
            'user_id'    => $userId,
            'token'      => hash('sha256', $token),
            'expires_at' => date('Y-m-d H:i:s', time() + $ttlSeconds),
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return $token;
    }

    public function findValidToken(string $token)
    {
        return $this->where('token', hash('sha256', $token))
            ->where('used_at', null)
            ->where('expires_at >=', date('Y-m-d H:i:s'))
            ->first();
    }

    public function markUsed(int $id): bool
    {
        return $this->update($id, ['used_at' => date('Y-m-d H:i:s')]);
    }
}
