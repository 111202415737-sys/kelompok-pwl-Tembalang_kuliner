<?php

namespace App\Models;

use CodeIgniter\Model;

class PhotoModel extends Model
{
    protected $table = 'photos';
    protected $primaryKey = 'id';
    protected $allowedFields = ['culinary_place_id', 'user_id', 'filename', 'caption', 'is_primary'];
    protected $useTimestamps = true;

    public function getPhotosForPlace(int $placeId)
    {
        return $this->where('culinary_place_id', $placeId)
            ->orderBy('is_primary', 'DESC')
            ->orderBy('created_at', 'DESC')
            ->findAll();
    }

    public function getPrimaryPhoto(int $placeId)
    {
        return $this->where('culinary_place_id', $placeId)
            ->where('is_primary', true)
            ->first();
    }

    public function getPhotoByFilename(string $filename)
    {
        return $this->where('filename', $filename)->first();
    }

    public function setPrimaryPhoto(int $placeId, int $photoId)
    {
        $this->db->table('photos')
            ->where('culinary_place_id', $placeId)
            ->update(['is_primary' => false]);

        $this->update($photoId, ['is_primary' => true]);
    }

    public function countPhotosForPlace(int $placeId): int
    {
        return $this->where('culinary_place_id', $placeId)->countAllResults();
    }
}
