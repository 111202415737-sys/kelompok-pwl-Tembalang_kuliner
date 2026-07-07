<?php

namespace App\Controllers;

use App\Libraries\WahaService;
use App\Models\CulinaryPlaceModel;
use App\Models\NotificationModel;
use App\Models\ReviewModel;
use App\Models\UserModel;

class Reviews extends BaseController
{
    protected $reviewModel;
    protected $placeModel;
    protected WahaService $waha;

    public function __construct()
    {
        $this->reviewModel = new ReviewModel();
        $this->placeModel  = new CulinaryPlaceModel();
        $this->waha        = new WahaService();
    }

    public function store(int $placeId)
    {
        // Cek login via filter, tapi validasi role di sini
        $place = $this->placeModel->find($placeId);

        if (session()->get('role') === 'contributor') {
            if ((int)$place['user_id'] === (int)session()->get('user_id')) {
                return redirect()->back()->with('error', 'Anda tidak bisa mereview toko sendiri.');
            }
        }

        $rules = [
            'rating'      => 'required|is_natural_no_zero|less_than_equal_to[5]',
            'review_text' => 'required|min_length[5]|max_length[2000]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->reviewModel->insert([
            'culinary_place_id' => $placeId,
            'user_id'           => session()->get('user_id'),
            'rating'            => $this->request->getPost('rating'),
            'review_text'       => $this->request->getPost('review_text'),
            'is_approved'       => true
        ]);

        // Recalculate average rating
        $this->placeModel->updateRating($placeId);

        // Beri tahu kontributor pemilik tempat: notification center + WhatsApp
        if ($place) {
            $owner = (new UserModel())->find($place['user_id']);

            (new NotificationModel())->insert([
                'user_id' => $place['user_id'],
                'title'   => 'Ulasan baru masuk ⭐',
                'message' => esc(session()->get('username')) . ' memberi rating ' . $this->request->getPost('rating') . ' untuk "' . esc($place['name']) . '".',
                'type'    => 'info',
            ]);

            if ($owner) {
                $this->waha->sendMessage(
                    $owner['phone'] ?? null,
                    "⭐ Ulasan baru untuk \"{$place['name']}\"\nRating: {$this->request->getPost('rating')}/5\n\"{$this->request->getPost('review_text')}\""
                );
            }
        }

        return redirect()->back()->with('success', 'Ulasan Anda berhasil dikirim!');
    }

    public function edit(int $id)
    {
        $review = $this->reviewModel->find($id);

        if (!$review) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Review tidak ditemukan');
        }

        $isOwner = (int) $review['user_id'] === (int) session()->get('user_id');

        if (!$isOwner || !$this->reviewModel->canEditReview((int) session()->get('user_id'), $id)) {
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki akses untuk mengedit review ini, atau batas waktu edit (24 jam) sudah lewat.');
        }

        $place = $this->placeModel->find($review['culinary_place_id']);

        $data = [
            'title'  => 'Edit Review',
            'review' => $review,
            'place'  => $place,
        ];

        return view('reviews/edit', $data);
    }

    public function update(int $id)
    {
        $review = $this->reviewModel->find($id);

        if (!$review) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Review tidak ditemukan');
        }

        $userId  = (int) session()->get('user_id');
        $isOwner = (int) $review['user_id'] === $userId;

        if (!$isOwner || !$this->reviewModel->canEditReview($userId, $id)) {
            return redirect()->to('/dashboard')->with('error', 'Anda tidak memiliki akses untuk mengedit review ini, atau batas waktu edit (24 jam) sudah lewat.');
        }

        $rules = [
            'rating'      => 'required|is_natural_no_zero|less_than_equal_to[5]',
            'review_text' => 'required|min_length[10]|max_length[2000]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->reviewModel->update($id, [
            'rating'      => $this->request->getPost('rating'),
            'review_text' => $this->request->getPost('review_text'),
        ]);

        $this->placeModel->updateRating((int) $review['culinary_place_id']);

        return redirect()->to('/contributor/reviews')->with('success', 'Review berhasil diperbarui.');
    }

    public function delete(int $id)
    {
        $review = $this->reviewModel->find($id);

        if (!$review) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Review tidak ditemukan');
        }

        $userId  = (int) session()->get('user_id');
        $isOwner = (int) $review['user_id'] === $userId;
        $isAdmin = session()->get('role') === 'admin';

        if (!$isAdmin && (!$isOwner || !$this->reviewModel->canEditReview($userId, $id))) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk menghapus review ini, atau batas waktu (24 jam) sudah lewat.');
        }

        $placeId = (int) $review['culinary_place_id'];
        $this->reviewModel->delete($id);
        $this->placeModel->updateRating($placeId);

        return redirect()->to('/contributor/reviews')->with('success', 'Review berhasil dihapus.');
    }
}
