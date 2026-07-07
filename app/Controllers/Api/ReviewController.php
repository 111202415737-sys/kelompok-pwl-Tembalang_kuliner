<?php

namespace App\Controllers\Api;

use App\Models\CulinaryPlaceModel;
use App\Models\ReviewModel;

class ReviewController extends BaseApiController
{
    protected ReviewModel $reviewModel;
    protected CulinaryPlaceModel $placeModel;

    public function __construct()
    {
        $this->reviewModel = new ReviewModel();
        $this->placeModel  = new CulinaryPlaceModel();
    }

    /**
     * GET /api/review?kuliner_id=1
     */
    public function index()
    {
        $builder = $this->reviewModel
            ->select('reviews.*, users.username as reviewer_name, culinary_places.name as place_name')
            ->join('users', 'users.id = reviews.user_id')
            ->join('culinary_places', 'culinary_places.id = reviews.culinary_place_id')
            ->where('reviews.is_approved', true);

        if ($placeId = $this->request->getGet('kuliner_id')) {
            $builder->where('reviews.culinary_place_id', $placeId);
        }

        $reviews = $builder->orderBy('reviews.created_at', 'DESC')->paginate(20);

        return $this->ok($reviews, 'Daftar review berhasil diambil');
    }

    public function show($id = null)
    {
        $review = $this->reviewModel
            ->select('reviews.*, users.username as reviewer_name, culinary_places.name as place_name')
            ->join('users', 'users.id = reviews.user_id')
            ->join('culinary_places', 'culinary_places.id = reviews.culinary_place_id')
            ->find($id);

        if (!$review) {
            return $this->failJson('Review tidak ditemukan', 404);
        }

        return $this->ok($review, 'Detail review berhasil diambil');
    }

    /**
     * POST /api/review (requires X-API-KEY)
     */
    public function create()
    {
        $input = $this->request->getJSON(true) ?? $this->request->getPost();

        $rules = [
            'culinary_place_id' => 'required|is_natural_no_zero',
            'user_id'           => 'required|is_natural_no_zero',
            'rating'            => 'required|is_natural|less_than_equal_to[5]',
            'review_text'       => 'required|min_length[5]|max_length[2000]',
        ];

        if (!$this->validateData($input, $rules)) {
            return $this->failJson('Validasi gagal', 422, $this->validator->getErrors());
        }

        $input['is_approved'] = $input['is_approved'] ?? true;
        $id = $this->reviewModel->insert($input, true);

        if (!$id) {
            return $this->failJson('Gagal menyimpan review', 400, $this->reviewModel->errors());
        }

        $this->placeModel->updateRating((int) $input['culinary_place_id']);

        return $this->ok($this->reviewModel->find($id), 'Review berhasil ditambahkan', 201);
    }

    /**
     * PUT /api/review/{id} (requires X-API-KEY)
     */
    public function update($id = null)
    {
        $review = $this->reviewModel->find($id);
        if (!$review) {
            return $this->failJson('Review tidak ditemukan', 404);
        }

        $input = $this->request->getJSON(true) ?? $this->request->getRawInput();

        if (!$this->reviewModel->update($id, $input)) {
            return $this->failJson('Gagal memperbarui review', 400, $this->reviewModel->errors());
        }

        $this->placeModel->updateRating((int) $review['culinary_place_id']);

        return $this->ok($this->reviewModel->find($id), 'Review berhasil diperbarui');
    }

    /**
     * DELETE /api/review/{id} (requires X-API-KEY)
     */
    public function delete($id = null)
    {
        $review = $this->reviewModel->find($id);
        if (!$review) {
            return $this->failJson('Review tidak ditemukan', 404);
        }

        $this->reviewModel->delete($id);
        $this->placeModel->updateRating((int) $review['culinary_place_id']);

        return $this->ok(null, 'Review berhasil dihapus');
    }
}
