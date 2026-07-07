<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table = 'transactions';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'order_id', 'reservation_id', 'amount', 'status', 'payment_type',
        'snap_token', 'paid_at', 'raw_payload', 'created_at', 'updated_at',
    ];
    protected $useTimestamps = true;

    public function generateOrderId(): string
    {
        return 'TRX-' . date('YmdHis') . '-' . strtoupper(bin2hex(random_bytes(3)));
    }

    public function getByOrderId(string $orderId)
    {
        return $this->where('order_id', $orderId)->first();
    }

    public function getUserTransactions(int $userId)
    {
        return $this->select('transactions.*, reservations.reservation_code, reservations.reservation_date, culinary_places.name as place_name')
            ->join('reservations', 'reservations.id = transactions.reservation_id')
            ->join('culinary_places', 'culinary_places.id = reservations.culinary_place_id')
            ->where('reservations.user_id', $userId)
            ->orderBy('transactions.created_at', 'DESC')
            ->findAll();
    }
}
