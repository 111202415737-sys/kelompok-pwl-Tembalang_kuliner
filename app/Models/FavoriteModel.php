<?php

namespace App\Models;

use CodeIgniter\Model;

class FavoriteModel extends Model
{
    protected $table = 'favorites';
    // Table uses a composite primary key (user_id, culinary_place_id).
    // CodeIgniter's Model expects a single primary key, so we set it to
    // user_id and perform safety checks in custom methods.
    protected $primaryKey = 'id';
    protected $allowedFields = ['user_id', 'culinary_place_id', 'created_at'];
    protected $useTimestamps = false;
    protected $returnType = 'array';

    public function addFavorite(int $userId, int $placeId): bool
    {
        $exists = $this->where('user_id', $userId)
            ->where('culinary_place_id', $placeId)
            ->first();

        if ($exists) {
            return true;
        }

        // Use raw builder insert to avoid Model's primary-key auto-logic
        return (bool) $this->db->table($this->table)->insert([
            'user_id'           => $userId,
            'culinary_place_id' => $placeId,
            'created_at'        => date('Y-m-d H:i:s'),
        ]);
    }

    public function removeFavorite(int $userId, int $placeId): bool
    {
        return (bool) $this->db->table($this->table)
            ->where('user_id', $userId)
            ->where('culinary_place_id', $placeId)
            ->delete();
    }

    public function isFavorited(int $userId, int $placeId): bool
    {
        $row = $this->db->table($this->table)
            ->where('user_id', $userId)
            ->where('culinary_place_id', $placeId)
            ->get()
            ->getRowArray();

        return $row !== null;
    }

    public function getUserFavorites(int $userId)
    {
        return $this->db->table($this->table)
            ->select('favorites.*, culinary_places.id as place_id, culinary_places.name, culinary_places.slug, culinary_places.address, culinary_places.average_rating, culinary_places.total_reviews, culinary_places.status, categories.name as category_name, users.username as contributor_name')
            ->join('culinary_places', 'culinary_places.id = favorites.culinary_place_id')
            ->join('categories', 'categories.id = culinary_places.category_id')
            ->join('users', 'users.id = culinary_places.user_id')
            ->where('favorites.user_id', $userId)
            ->orderBy('favorites.created_at', 'DESC')
            ->get()
            ->getResultArray();
    }

    public function countUserFavorites(int $userId): int
    {
        return $this->db->table($this->table)
            ->where('user_id', $userId)
            ->countAllResults();
    }
}
