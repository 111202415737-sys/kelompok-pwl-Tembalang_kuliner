<?php

namespace App\Models;

use CodeIgniter\Model;

class CulinaryPlaceModel extends Model
{
    protected $table = 'culinary_places';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'user_id', 'category_id', 'name', 'slug', 'address', 'description',
        'kecamatan', 'kota', 'provinsi', 'kode_pos', 'negara',
        'latitude', 'longitude', 'maps_link', 'phone', 'opening_hours', 'price_range', 'price_min',
        'status', 'is_permanently_closed', 'average_rating', 'total_reviews',
        'created_at', 'updated_at',
    ];

    /**
     * Parses the leading number out of a free-text price range
     * (e.g. "Rp 15.000 - Rp 40.000" -> 15000) so it can be filtered/sorted
     * numerically. Returns null when nothing numeric is found.
     */
    public static function parsePriceMin(?string $priceRange): ?int
    {
        if (empty($priceRange)) {
            return null;
        }

        if (preg_match('/(\d[\d.,]*)/', $priceRange, $m)) {
            return (int) preg_replace('/[^\d]/', '', $m[1]);
        }

        return null;
    }

    public function getDistinctKecamatan(): array
    {
        return $this->distinct()
            ->select('kecamatan')
            ->where('status', 'approved')
            ->where('kecamatan IS NOT NULL')
            ->orderBy('kecamatan', 'ASC')
            ->findColumn('kecamatan') ?? [];
    }
    protected $useTimestamps = true;

    protected $validationRules = [
        'name'        => 'required|min_length[3]|max_length[255]',
        'address'     => 'required',
        'category_id' => 'required|is_natural_no_zero',
    ];

    public function getPlaceBySlug(string $slug)
    {
        return $this->select('culinary_places.*, categories.name as category_name, categories.slug as category_slug, users.username as contributor_name')
            ->join('categories', 'categories.id = culinary_places.category_id', 'left')
            ->join('users', 'users.id = culinary_places.user_id', 'left')
            ->where('culinary_places.slug', $slug)
            ->first();
    }

    public function getApprovedPlacesWithPhotos(float $centerLat = -7.0520, float $centerLng = 110.4371)
    {
        return $this->select('culinary_places.*, categories.name as category_name, users.username as contributor_name, photos.filename as primary_photo')
            ->select("(6371 * acos(cos(radians($centerLat)) * cos(radians(latitude)) * cos(radians(longitude) - radians($centerLng)) + sin(radians($centerLat)) * sin(radians(latitude)))) AS distance")
            ->join('categories', 'categories.id = culinary_places.category_id', 'left')
            ->join('users', 'users.id = culinary_places.user_id', 'left')
            ->join('photos', 'photos.culinary_place_id = culinary_places.id AND photos.is_primary = 1', 'left')
            ->where('culinary_places.status', 'approved')
            ->where('culinary_places.is_permanently_closed', false);
    }

    public function getPlaceWithDetails(int $id)
    {
        return $this->select('culinary_places.*, categories.name as category_name, users.username as contributor_name, users.email as contributor_email')
            ->join('categories', 'categories.id = culinary_places.category_id', 'left')
            ->join('users', 'users.id = culinary_places.user_id', 'left')
            ->find($id);
    }

    public function createSlug(string $name): string
    {
        $slug = url_title($name, '-', true);
        $baseSlug = $slug;
        $i = 1;
        while ($this->where('slug', $slug)->countAllResults() > 0) {
            $i++;
            $slug = $baseSlug . '-' . $i;
        }
        return $slug;
    }

    public function updateRating(int $placeId)
    {
        $reviewModel = new ReviewModel();
        $stats = $reviewModel->select('AVG(rating) as avg_rating, COUNT(*) as total')
            ->where('culinary_place_id', $placeId)
            ->where('is_approved', true)
            ->first();

        $avg   = $stats['avg_rating'] ?? 0;
        $total = $stats['total'] ?? 0;

        return $this->update($placeId, [
            'average_rating' => round((float) $avg, 2),
            'total_reviews'  => (int) $total,
        ]);
    }

    public function searchPlaces(string $keyword)
    {
        return $this->select('culinary_places.*, categories.name as category_name, users.username as contributor_name')
            ->join('categories', 'categories.id = culinary_places.category_id')
            ->join('users', 'users.id = culinary_places.user_id')
            ->where('culinary_places.status', 'approved')
            ->where('culinary_places.is_permanently_closed', false)
            ->groupStart()
                ->like('culinary_places.name', $keyword)
                ->orLike('culinary_places.address', $keyword)
                ->orLike('culinary_places.description', $keyword)
            ->groupEnd()
            ->orderBy('culinary_places.average_rating', 'DESC');
    }

    public function filterByCategory(int $categoryId)
    {
        return $this->where('category_id', $categoryId)
            ->where('status', 'approved')
            ->where('is_permanently_closed', false)
            ->orderBy('average_rating', 'DESC');
    }

    public function getPendingPlaces()
    {
        return $this->select('culinary_places.*, categories.name as category_name, users.username as contributor_name')
            ->join('categories', 'categories.id = culinary_places.category_id')
            ->join('users', 'users.id = culinary_places.user_id')
            ->where('culinary_places.status', 'pending')
            ->orderBy('culinary_places.created_at', 'DESC');
    }

    public function getTopRatedPlaces(int $limit = 10)
    {
        return $this->select('culinary_places.*, categories.name as category_name, users.username as contributor_name, photos.filename as primary_photo')
            ->join('categories', 'categories.id = culinary_places.category_id')
            ->join('users', 'users.id = culinary_places.user_id')
            ->join('photos', 'photos.culinary_place_id = culinary_places.id AND photos.is_primary = 1', 'left')
            ->where('culinary_places.status', 'approved')
            ->where('culinary_places.is_permanently_closed', false)
            ->orderBy('culinary_places.average_rating', 'DESC')
            ->limit($limit)
            ->findAll();
    }

    public function getNearbyPlaces(float $lat, float $lng, int $excludeId, int $limit = 5)
    {
        return $this->select('culinary_places.*, categories.name as category_name')
            ->select("(6371 * acos(cos(radians($lat)) * cos(radians(latitude)) * cos(radians(longitude) - radians($lng)) + sin(radians($lat)) * sin(radians(latitude)))) AS distance")
            ->join('categories', 'categories.id = culinary_places.category_id', 'left')
            ->where('culinary_places.status', 'approved')
            ->where('culinary_places.is_permanently_closed', false)
            ->where('culinary_places.id !=', $excludeId)
            ->having('distance IS NOT NULL')
            ->orderBy('distance', 'ASC')
            ->limit($limit)
            ->findAll();
    }

    public function getPlacesByContributor(int $userId)
    {
        return $this->select('culinary_places.*, categories.name as category_name')
            ->join('categories', 'categories.id = culinary_places.category_id')
            ->where('culinary_places.user_id', $userId)
            ->orderBy('culinary_places.created_at', 'DESC')
            ->findAll();
    }

    public function getTagsForPlace(int $placeId)
    {
        $db = \Config\Database::connect();
        return $db->table('culinary_place_tags')
            ->select('tags.*')
            ->join('tags', 'tags.id = culinary_place_tags.tag_id')
            ->where('culinary_place_tags.culinary_place_id', $placeId)
            ->get()
            ->getResultArray();
    }

    public function setTagsForPlace(int $placeId, array $tagIds)
    {
        $db = \Config\Database::connect();
        $db->table('culinary_place_tags')->where('culinary_place_id', $placeId)->delete();

        foreach ($tagIds as $tagId) {
            $db->table('culinary_place_tags')->insert([
                'culinary_place_id' => $placeId,
                'tag_id'            => (int) $tagId,
            ]);
        }
    }

    public function getPhotosForPlace(int $placeId)
    {
        $db = \Config\Database::connect();
        return $db->table('photos')
            ->select('photos.*, users.username as uploader_name')
            ->join('users', 'users.id = photos.user_id')
            ->where('culinary_place_id', $placeId)
            ->orderBy('is_primary', 'DESC')
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();
    }
}
