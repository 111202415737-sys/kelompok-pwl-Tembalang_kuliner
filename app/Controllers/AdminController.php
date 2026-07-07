<?php

namespace App\Controllers;

use App\Models\CulinaryPlaceModel;
use App\Models\FavoriteModel;
use App\Models\TransactionModel;
use App\Models\UserModel;
use App\Models\ReviewModel;
use App\Models\CategoryModel;

class AdminController extends BaseController
{
    protected $placeModel;
    protected $userModel;
    protected $reviewModel;

    public function __construct()
    {
        $this->placeModel  = new CulinaryPlaceModel();
        $this->userModel   = new UserModel();
        $this->reviewModel = new ReviewModel();
    }

    public function dashboard()
    {
        $transactionModel = new TransactionModel();

        $data = [
            'title'          => 'Admin Dashboard',
            'totalUsers'     => $this->userModel->where('is_active', true)->countAllResults(),
            'totalPlaces'    => $this->placeModel->countAllResults(),
            'pendingPlaces'  => $this->placeModel->where('status', 'pending')->countAllResults(),
            'pendingReviews' => $this->reviewModel->countAllResults(),
            'totalTransactions' => $transactionModel->where('status', 'success')->countAllResults(),
            'totalRevenue'   => $transactionModel->selectSum('amount')->where('status', 'success')->get()->getRow()->amount ?? 0,
            'recentPlaces'   => $this->placeModel->select('culinary_places.*, users.username')
                                    ->join('users', 'users.id = culinary_places.user_id')
                                    ->orderBy('created_at', 'DESC')
                                    ->limit(5)
                                    ->findAll(),
            'topPlaces'         => $this->placeModel->getTopRatedPlaces(5),
            'mostFavorited'     => $this->getMostFavoritedPlaces(5),
            'monthlyRegistrations' => $this->getMonthlyCounts('users', 6),
            'categories'     => (new CategoryModel())->findAll(),
            'placeModel'     => $this->placeModel,
        ];

        return view('admin/dashboard', $data);
    }

    private function getMostFavoritedPlaces(int $limit)
    {
        return (new FavoriteModel())->db->table('favorites')
            ->select('culinary_places.name, culinary_places.slug, photos.filename as primary_photo, COUNT(favorites.id) as total_favorites')
            ->join('culinary_places', 'culinary_places.id = favorites.culinary_place_id')
            ->join('photos', 'photos.culinary_place_id = culinary_places.id AND photos.is_primary = 1', 'left')
            ->groupBy('favorites.culinary_place_id')
            ->orderBy('total_favorites', 'DESC')
            ->limit($limit)
            ->get()
            ->getResultArray();
    }

    /**
     * Last $months of monthly row counts for a simple date-based table,
     * e.g. for the dashboard's "Grafik Bulanan" (new users per month).
     */
    private function getMonthlyCounts(string $table, int $months): array
    {
        $db     = \Config\Database::connect();
        $labels = [];
        $counts = [];

        for ($i = $months - 1; $i >= 0; $i--) {
            $start = date('Y-m-01 00:00:00', strtotime("-$i months"));
            $end   = date('Y-m-t 23:59:59', strtotime("-$i months"));

            $labels[] = date('M Y', strtotime($start));
            $counts[] = $db->table($table)->where('created_at >=', $start)->where('created_at <=', $end)->countAllResults();
        }

        return ['labels' => $labels, 'counts' => $counts];
    }

    // MODERASI TEMPAT (ANTRIAN PENDING)
    public function moderation()
    {
        $data = [
            'title'  => 'Antrian Moderasi',
            'places' => $this->placeModel->select('culinary_places.*, categories.name as category_name, users.username as contributor_name')
                        ->join('categories', 'categories.id = culinary_places.category_id')
                        ->join('users', 'users.id = culinary_places.user_id')
                        ->where('culinary_places.status', 'pending')
                        ->findAll(),
        ];

        return view('admin/moderation', $data);
    }

    public function approve(int $id)
    {
        $place = $this->placeModel->find($id);
        if ($this->placeModel->update($id, ['status' => 'approved'])) {
            // KIRIM NOTIFIKASI KE KONTRIBUTOR
            $notifModel = new \App\Models\NotificationModel();
            $notifModel->insert([
                'user_id' => $place['user_id'],
                'title'   => 'Tempat Kuliner Disetujui! 🎉',
                'message' => 'Selamat! Tempat "' . $place['name'] . '" telah disetujui oleh admin dan sekarang sudah tayang.',
                'type'    => 'success'
            ]);

            return redirect()->to('/admin/moderation')->with('success', 'Tempat berhasil disetujui.');
        }
        return redirect()->back()->with('error', 'Gagal memproses persetujuan.');
    }

    public function reject(int $id)
    {
        $place = $this->placeModel->find($id);
        if ($this->placeModel->update($id, ['status' => 'rejected'])) {
            // KIRIM NOTIFIKASI KE KONTRIBUTOR
            $notifModel = new \App\Models\NotificationModel();
            $notifModel->insert([
                'user_id' => $place['user_id'],
                'title'   => 'Tempat Kuliner Ditolak ⚠️',
                'message' => 'Maaf, submission untuk "' . $place['name'] . '" belum dapat disetujui. Silakan cek kembali data Anda.',
                'type'    => 'danger'
            ]);

            return redirect()->to('/admin/moderation')->with('success', 'Tempat telah ditolak.');
        }
        return redirect()->back()->with('error', 'Gagal memproses penolakan.');
    }

    // MODERASI REVIEW
    public function indexReview()
    {
        $data = [
            'title'   => 'Moderasi Review',
            'reviews' => $this->reviewModel->select('reviews.*, culinary_places.name as place_name, users.username as reviewer_name')
                            ->join('culinary_places', 'culinary_places.id = reviews.culinary_place_id')
                            ->join('users', 'users.id = reviews.user_id')
                            ->orderBy('reviews.created_at', 'DESC')
                            ->findAll(),
        ];

        return view('admin/moderation_review', $data);
    }

    public function deleteReview(int $id)
    {
        $review = $this->reviewModel->find($id);
        if ($review) {
            $placeId = $review['culinary_place_id'];
            $this->reviewModel->delete($id);
            $this->placeModel->updateRating($placeId);
            return redirect()->to('/admin/reviews')->with('success', 'Review berhasil dihapus.');
        }
        return redirect()->back()->with('error', 'Review tidak ditemukan.');
    }

    public function replyReview(int $id)
    {
        $review = $this->reviewModel->find($id);
        if (!$review) {
            return redirect()->back()->with('error', 'Review tidak ditemukan.');
        }

        $rules = ['reply' => 'required|min_length[3]|max_length[1000]'];
        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->reviewModel->replyToReview($id, $this->request->getPost('reply'));

        $notifModel = new \App\Models\NotificationModel();
        $notifModel->insert([
            'user_id' => $review['user_id'],
            'title'   => 'Admin membalas review Anda 💬',
            'message' => 'Admin telah membalas ulasan yang Anda tulis.',
            'type'    => 'info',
        ]);

        return redirect()->to('/admin/reviews')->with('success', 'Balasan berhasil dikirim.');
    }
}
