<?php

namespace App\Models;

use CodeIgniter\Model;

class ReviewModel extends Model
{
    protected $table = 'reviews';
    protected $primaryKey = 'id';
    protected $allowedFields = ['culinary_place_id', 'user_id', 'rating', 'review_text', 'is_approved', 'admin_reply', 'admin_reply_at', 'created_at', 'updated_at'];
    protected $useTimestamps = true;

    protected $validationRules = [
        'culinary_place_id' => 'required|is_natural_no_zero',
        'rating' => 'required|is_natural|less_than_equal_to[5]',
        'review_text' => 'required|min_length[10]',
    ];

    public function getApprovedReviews(int $placeId)
    {
        return $this->select('reviews.*, users.username as reviewer_name')
            ->join('users', 'users.id = reviews.user_id')
            ->where('culinary_place_id', $placeId)
            ->where('is_approved', true)
            ->orderBy('reviews.created_at', 'DESC')
            ->findAll();
    }

    public function countPendingReviews(): int
    {
        return $this->where('is_approved', false)->countAllResults();
    }

    public function getPendingReviews()
    {
        return $this->select('reviews.*, users.username as reviewer_name, culinary_places.name as place_name')
            ->join('users', 'users.id = reviews.user_id')
            ->join('culinary_places', 'culinary_places.id = reviews.culinary_place_id')
            ->where('reviews.is_approved', false)
            ->orderBy('reviews.created_at', 'DESC')
            ->findAll();
    }

    public function getUserReviewForPlace(int $userId, int $placeId)
    {
        return $this->where('user_id', $userId)
            ->where('culinary_place_id', $placeId)
            ->first();
    }

    public function canEditReview(int $userId, int $reviewId): bool
    {
        $review = $this->find($reviewId);
        if (!$review || (int) $review['user_id'] !== $userId) {
            return false;
        }

        $createdAt = new \CodeIgniter\I18n\Time($review['created_at']);
        $now       = new \CodeIgniter\I18n\Time('now');

        // Allow editing only within 24 hours of creation
        return $now->getTimestamp() - $createdAt->getTimestamp() < DAY;
    }

    public function replyToReview(int $reviewId, string $reply): bool
    {
        return $this->update($reviewId, [
            'admin_reply'    => $reply,
            'admin_reply_at' => date('Y-m-d H:i:s'),
        ]);
    }

    public function getReviewsByUser(int $userId)
    {
        return $this->select('reviews.*, culinary_places.name as place_name, culinary_places.slug as place_slug, categories.name as category_name')
            ->join('culinary_places', 'culinary_places.id = reviews.culinary_place_id')
            ->join('categories', 'categories.id = culinary_places.category_id')
            ->where('reviews.user_id', $userId)
            ->orderBy('reviews.created_at', 'DESC')
            ->findAll();
    }
}
