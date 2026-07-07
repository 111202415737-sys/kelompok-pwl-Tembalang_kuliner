<?php

namespace App\Controllers;

use App\Libraries\WahaService;
use App\Models\CulinaryPlaceModel;
use App\Models\NotificationModel;
use App\Models\ReviewModel;
use App\Models\CategoryModel;
use App\Models\TagModel;
use App\Models\PhotoModel;
use App\Models\UserModel;

class ContributorController extends BaseController
{
    protected $placeModel;
    protected $reviewModel;
    protected WahaService $waha;

    public function __construct()
    {
        $this->placeModel  = new CulinaryPlaceModel();
        $this->reviewModel = new ReviewModel();
        $this->waha        = new WahaService();
    }

    public function dashboard()
    {
        $userId = session()->get('user_id');
        
        // 1. Ambil ID tempat yang dimiliki kontributor ini
        $myPlaces = $this->placeModel->where('user_id', $userId)->findAll();
        $myPlaceIds = array_column($myPlaces, 'id');

        // 2. Ambil ulasan dari pengunjung lain untuk toko milik kontributor ini
        $customerReviews = [];
        if (!empty($myPlaceIds)) {
            $customerReviews = $this->reviewModel->select('reviews.*, culinary_places.name as place_name, users.username as visitor_name')
                ->join('culinary_places', 'culinary_places.id = reviews.culinary_place_id')
                ->join('users', 'users.id = reviews.user_id')
                ->whereIn('reviews.culinary_place_id', $myPlaceIds)
                ->where('reviews.user_id !=', $userId)
                ->orderBy('reviews.created_at', 'DESC')
                ->findAll();
        }

        $data = [
            'title'           => 'Dashboard Kontributor',
            'myPlaces'        => $myPlaces,
            'customerReviews' => $customerReviews,
            'stats'           => [
                'total_contributions' => count($myPlaces),
                'approved_places'     => $this->placeModel->where('user_id', $userId)->where('status', 'approved')->countAllResults(),
                'pending_places'      => $this->placeModel->where('user_id', $userId)->where('status', 'pending')->countAllResults(),
                'total_customer_reviews' => count($customerReviews)
            ]
        ];
        return view('contributor/dashboard', $data);
    }

    // FUNGSI TUNGGAL (TIDAK BOLEH DUPLIKAT)
    public function myOwnReviews()
    {
        $userId = session()->get('user_id');
        $reviews = $this->reviewModel->select('reviews.*, culinary_places.name as place_name')
            ->join('culinary_places', 'culinary_places.id = reviews.culinary_place_id')
            ->where('reviews.user_id', $userId)
            ->orderBy('reviews.created_at', 'DESC')
            ->findAll();

        $data = ['title' => 'Review Saya', 'reviews' => $reviews];
        return view('contributor/my_own_reviews', $data);
    }

    public function customerReviews()
    {
        $userId = session()->get('user_id');
        $myPlaceIds = array_column($this->placeModel->where('user_id', $userId)->findAll(), 'id');

        if (empty($myPlaceIds)) {
            $reviews = [];
        } else {
            $reviews = $this->reviewModel->select('reviews.*, culinary_places.name as place_name, users.username as visitor_name')
                ->join('culinary_places', 'culinary_places.id = reviews.culinary_place_id')
                ->join('users', 'users.id = reviews.user_id')
                ->whereIn('reviews.culinary_place_id', $myPlaceIds)
                ->where('reviews.user_id !=', $userId)
                ->orderBy('reviews.created_at', 'DESC')
                ->findAll();
        }

        $data = ['title' => 'Ulasan Pelanggan', 'reviews' => $reviews];
        return view('contributor/customer_reviews', $data);
    }

    // ==========================================
    // MANAJEMEN TEMPAT KULINER (CRUD)
    // ==========================================

    public function addPlace()
    {
        $categoryModel = new CategoryModel();
        $tagModel      = new TagModel();

        $data = [
            'title'      => 'Daftarkan Tempat Kuliner',
            'categories' => $categoryModel->getActiveCategories(),
            'tags'       => $tagModel->getAllTags(),
        ];
        return view('contributor/add_place', $data);
    }

    public function storePlace()
    {
        $rules = [
            'name'          => 'required|min_length[3]',
            'category_id'   => 'required',
            'address'       => 'required',
            'latitude'      => 'required|decimal',
            'longitude'     => 'required|decimal',
            'photos'        => 'uploaded[photos.0]|max_size[photos,2048]|is_image[photos]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $files = $this->request->getFileMultiple('photos');
        $name = $this->request->getPost('name');

        $data = [
            'user_id'       => session()->get('user_id'),
            'category_id'   => $this->request->getPost('category_id'),
            'name'          => $name,
            'slug'          => $this->placeModel->createSlug($name),
            'address'       => $this->request->getPost('address'),
            'kecamatan'     => $this->request->getPost('kecamatan'),
            'kota'          => $this->request->getPost('kota'),
            'provinsi'      => $this->request->getPost('provinsi'),
            'kode_pos'      => $this->request->getPost('kode_pos'),
            'negara'        => $this->request->getPost('negara') ?: 'Indonesia',
            'description'   => $this->request->getPost('description'),
            'latitude'      => $this->request->getPost('latitude'),
            'longitude'     => $this->request->getPost('longitude'),
            'opening_hours' => $this->request->getPost('opening_hours'),
            'price_range'   => $this->request->getPost('price_range'),
            'price_min'     => CulinaryPlaceModel::parsePriceMin($this->request->getPost('price_range')),
            'status'        => 'pending'
        ];

        $placeId = $this->placeModel->insert($data, true);

        if ($placeId) {
            $this->placeModel->setTagsForPlace((int)$placeId, $this->request->getPost('tags') ?? []);
            $photoModel = new PhotoModel();
            foreach ($files as $i => $file) {
                if ($file->isValid() && !$file->hasMoved()) {
                    $newName = $file->getRandomName();
                    $file->move(FCPATH . 'uploads/places', $newName);
                    $photoModel->insert([
                        'culinary_place_id' => $placeId,
                        'user_id'           => session()->get('user_id'),
                        'filename'          => $newName,
                        'is_primary'        => ($i === 0) ? 1 : 0
                    ]);
                }
            }

            $this->notifyAdminsNewPlace($name);

            return redirect()->to('/contributor/dashboard')->with('success', 'Tempat berhasil diajukan!');
        }
        return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data.');
    }

    /**
     * Fires when a contributor submits a new place for moderation:
     * in-app notification + WhatsApp to every active admin.
     */
    private function notifyAdminsNewPlace(string $placeName): void
    {
        $notifModel = new NotificationModel();
        $admins     = (new UserModel())->getAdmins();

        foreach ($admins as $admin) {
            $notifModel->insert([
                'user_id' => $admin['id'],
                'title'   => 'Tempat kuliner baru menunggu moderasi 🍽️',
                'message' => '"' . esc($placeName) . '" diajukan oleh ' . esc(session()->get('username')) . ' dan menunggu persetujuan.',
                'type'    => 'info',
            ]);

            $this->waha->sendMessage(
                $admin['phone'] ?? null,
                "🍽️ Tempat kuliner baru menunggu moderasi\n\"{$placeName}\" diajukan oleh " . session()->get('username') . '.'
            );
        }
    }

    public function editPlace(int $id)
    {
        $place = $this->placeModel->find($id);
        if (!$place || (int)$place['user_id'] !== (int)session()->get('user_id')) {
            return redirect()->to('/contributor/dashboard')->with('error', 'Akses ditolak.');
        }

        $categoryModel = new CategoryModel();
        $tagModel      = new TagModel();

        $data = [
            'title'        => 'Edit ' . esc($place['name']),
            'place'        => $place,
            'categories'   => $categoryModel->getActiveCategories(),
            'tags'         => $tagModel->getAllTags(),
            'selectedTags' => array_column($this->placeModel->getTagsForPlace($id), 'id'),
            'photos'       => $this->placeModel->getPhotosForPlace($id),
        ];
        return view('contributor/edit_place', $data);
    }

    public function updatePlace(int $id)
    {
        $place = $this->placeModel->find($id);
        if (!$place || (int)$place['user_id'] !== (int)session()->get('user_id')) {
            return redirect()->to('/contributor/dashboard')->with('error', 'Akses ditolak.');
        }

        $rules = [
            'name'        => 'required|min_length[3]',
            'category_id' => 'required',
            'address'     => 'required',
            'latitude'    => 'required|decimal',
            'longitude'   => 'required|decimal',
            'photos'      => 'permit_empty|max_size[photos,2048]|is_image[photos]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'          => $this->request->getPost('name'),
            'category_id'   => $this->request->getPost('category_id'),
            'address'       => $this->request->getPost('address'),
            'kecamatan'     => $this->request->getPost('kecamatan'),
            'kota'          => $this->request->getPost('kota'),
            'provinsi'      => $this->request->getPost('provinsi'),
            'kode_pos'      => $this->request->getPost('kode_pos'),
            'negara'        => $this->request->getPost('negara') ?: 'Indonesia',
            'description'   => $this->request->getPost('description'),
            'latitude'      => $this->request->getPost('latitude'),
            'longitude'     => $this->request->getPost('longitude'),
            'opening_hours' => $this->request->getPost('opening_hours'),
            'price_range'   => $this->request->getPost('price_range'),
            'price_min'     => CulinaryPlaceModel::parsePriceMin($this->request->getPost('price_range')),
            'status'        => 'pending'
        ];

        if ($data['name'] !== $place['name']) {
            $data['slug'] = $this->placeModel->createSlug($data['name']);
        }

        $this->placeModel->update($id, $data);
        $this->placeModel->setTagsForPlace($id, $this->request->getPost('tags') ?? []);
        $this->addPhotosToPlace($id, $this->request->getFileMultiple('photos'));

        return redirect()->to('/contributor/dashboard')->with('success', 'Data tempat berhasil diperbarui!');
    }

    /**
     * Appends newly-uploaded photos to a place. The first photo only
     * becomes primary if the place had none before - existing photos and
     * their primary flag are left alone otherwise.
     */
    private function addPhotosToPlace(int $placeId, array $files): void
    {
        $files = array_filter($files, static fn ($file) => $file && $file->isValid() && !$file->hasMoved());

        if (empty($files)) {
            return;
        }

        $photoModel  = new PhotoModel();
        $hasExisting = $photoModel->countPhotosForPlace($placeId) > 0;

        foreach (array_values($files) as $i => $file) {
            $newName = $file->getRandomName();
            $file->move(FCPATH . 'uploads/places', $newName);
            $photoModel->insert([
                'culinary_place_id' => $placeId,
                'user_id'           => session()->get('user_id'),
                'filename'          => $newName,
                'is_primary'        => (!$hasExisting && $i === 0) ? 1 : 0,
            ]);
        }
    }

    /**
     * Deletes one photo of a place the logged-in contributor owns.
     */
    public function deletePhoto(int $photoId)
    {
        $photoModel = new PhotoModel();
        $photo      = $photoModel->find($photoId);

        if (!$photo) {
            return redirect()->back()->with('error', 'Foto tidak ditemukan.');
        }

        $place = $this->placeModel->find($photo['culinary_place_id']);

        if (!$place || (int) $place['user_id'] !== (int) session()->get('user_id')) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $wasPrimary = (bool) $photo['is_primary'];
        $photoModel->delete($photoId);

        $filePath = FCPATH . 'uploads/places/' . $photo['filename'];
        if (is_file($filePath)) {
            unlink($filePath);
        }

        // Promote another photo to primary so the listing/detail pages
        // still have a cover image.
        if ($wasPrimary) {
            $remaining = $photoModel->getPhotosForPlace((int) $place['id']);
            if (!empty($remaining)) {
                $photoModel->setPrimaryPhoto((int) $place['id'], (int) $remaining[0]['id']);
            }
        }

        return redirect()->to('/contributor/places/edit/' . $place['id'])->with('success', 'Foto berhasil dihapus.');
    }
}
