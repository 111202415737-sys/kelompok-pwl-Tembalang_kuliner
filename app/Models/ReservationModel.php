<?php

namespace App\Models;

use CodeIgniter\Model;

class ReservationModel extends Model
{
    protected $table = 'reservations';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'reservation_code', 'user_id', 'culinary_place_id', 'reservation_date',
        'reservation_time', 'party_size', 'status', 'notes', 'created_at', 'updated_at',
    ];
    protected $useTimestamps = true;

    protected $validationRules = [
        'culinary_place_id' => 'required|is_natural_no_zero',
        'reservation_date'  => 'required|valid_date',
        'reservation_time'  => 'required',
        'party_size'        => 'required|is_natural_no_zero',
    ];

    public function generateCode(): string
    {
        return 'RSV-' . strtoupper(bin2hex(random_bytes(4)));
    }

    public function getUserReservations(int $userId)
    {
        return $this->select('reservations.*, culinary_places.name as place_name, culinary_places.slug as place_slug')
            ->join('culinary_places', 'culinary_places.id = reservations.culinary_place_id')
            ->where('reservations.user_id', $userId)
            ->orderBy('reservations.created_at', 'DESC')
            ->findAll();
    }
}
