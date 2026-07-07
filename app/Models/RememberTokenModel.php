<?php

namespace App\Models;

use CodeIgniter\Model;

class RememberTokenModel extends Model
{
    protected $table = 'remember_tokens';
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'selector', 'hashed_validator', 'expires_at', 'created_at'];
    protected $useTimestamps = false;
    protected $createdField = 'created_at';

    public function issueToken(int $userId, int $ttlSeconds = 30 * DAY): array
    {
        $selector  = bin2hex(random_bytes(12));
        $validator = bin2hex(random_bytes(32));

        $this->insert([
            'user_id'          => $userId,
            'selector'         => $selector,
            'hashed_validator' => hash('sha256', $validator),
            'expires_at'       => date('Y-m-d H:i:s', time() + $ttlSeconds),
            'created_at'       => date('Y-m-d H:i:s'),
        ]);

        return [$selector, $validator];
    }

    public function findValidBySelector(string $selector)
    {
        return $this->where('selector', $selector)
            ->where('expires_at >=', date('Y-m-d H:i:s'))
            ->first();
    }

    public function deleteBySelector(string $selector): bool
    {
        return $this->where('selector', $selector)->delete();
    }

    public function deleteExpired(): void
    {
        $this->where('expires_at <', date('Y-m-d H:i:s'))->delete();
    }
}
