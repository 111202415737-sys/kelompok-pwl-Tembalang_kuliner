<?php

namespace App\Controllers\Api;

use App\Models\CulinaryPlaceModel;
use App\Models\PhotoModel;

class KulinerController extends BaseApiController
{
    protected CulinaryPlaceModel $placeModel;

    public function __construct()
    {
        $this->placeModel = new CulinaryPlaceModel();
    }

    /**
     * GET /api/kuliner
     * Query params: category, kecamatan, q, lat, lng, radius (km), page, per_page
     */
    public function index()
    {
        $lat     = $this->request->getGet('lat');
        $lng     = $this->request->getGet('lng');
        $radius  = $this->request->getGet('radius') ?? 5;
        $perPage = (int) ($this->request->getGet('per_page') ?? 12);
        $perPage = $perPage > 0 && $perPage <= 50 ? $perPage : 12;

        $builder = $this->placeModel
            ->select('culinary_places.*, categories.name as category_name, categories.slug as category_slug')
            ->join('categories', 'categories.id = culinary_places.category_id', 'left')
            ->where('culinary_places.status', 'approved')
            ->where('culinary_places.is_permanently_closed', false);

        if ($category = $this->request->getGet('category')) {
            $builder->where('culinary_places.category_id', $category);
        }

        if ($kecamatan = $this->request->getGet('kecamatan')) {
            $builder->where('culinary_places.kecamatan', $kecamatan);
        }

        if ($keyword = $this->request->getGet('q')) {
            $builder->groupStart()
                ->like('culinary_places.name', $keyword)
                ->orLike('culinary_places.address', $keyword)
                ->groupEnd();
        }

        if ($lat && $lng) {
            // paginate() runs its own COUNT(*) query that can't see a HAVING
            // clause on a computed alias, so a distance search returns a
            // plain (radius-bounded, so naturally small) list instead.
            $builder->select("(6371 * acos(cos(radians($lat)) * cos(radians(latitude)) * cos(radians(longitude) - radians($lng)) + sin(radians($lat)) * sin(radians(latitude)))) AS distance");
            $builder->having('distance <=', $radius);
            $builder->orderBy('distance', 'ASC');

            $places = $builder->limit($perPage)->findAll();
            $meta   = ['total' => count($places), 'per_page' => $perPage, 'current_page' => 1, 'last_page' => 1];
        } else {
            $builder->orderBy('culinary_places.average_rating', 'DESC');

            $places = $builder->paginate($perPage);
            $meta   = [
                'total'        => $this->placeModel->pager->getDetails()['total'] ?? count($places),
                'per_page'     => $perPage,
                'current_page' => $this->placeModel->pager->getCurrentPage(),
                'last_page'    => $this->placeModel->pager->getPageCount(),
            ];
        }

        $photoModel = new PhotoModel();
        foreach ($places as &$place) {
            $photo               = $photoModel->getPrimaryPhoto((int) $place['id']);
            $place['photo_url']  = $photo ? base_url('uploads/places/' . $photo['filename']) : base_url('assets/img/default-place.jpg');
        }

        return $this->ok(['items' => $places, 'meta' => $meta], 'Daftar kuliner berhasil diambil');
    }

    /**
     * GET /api/kuliner/{id-or-slug}
     */
    public function show($id = null)
    {
        $place = is_numeric($id)
            ? $this->placeModel->getPlaceWithDetails((int) $id)
            : $this->placeModel->getPlaceBySlug((string) $id);

        if (!$place) {
            return $this->failJson('Tempat kuliner tidak ditemukan', 404);
        }

        $place['tags']   = $this->placeModel->getTagsForPlace((int) $place['id']);
        $place['photos'] = array_map(
            fn ($p) => base_url('uploads/places/' . $p['filename']),
            $this->placeModel->getPhotosForPlace((int) $place['id'])
        );

        return $this->ok($place, 'Detail kuliner berhasil diambil');
    }

    /**
     * POST /api/kuliner (requires X-API-KEY)
     */
    public function create()
    {
        $input = $this->request->getJSON(true) ?? $this->request->getPost();

        $rules = [
            'name'        => 'required|min_length[3]|max_length[255]',
            'category_id' => 'required|is_natural_no_zero',
            'address'     => 'required',
            'user_id'     => 'required|is_natural_no_zero',
        ];

        if (!$this->validateData($input, $rules)) {
            return $this->failJson('Validasi gagal', 422, $this->validator->getErrors());
        }

        $input['slug']   = $this->placeModel->createSlug($input['name']);
        $input['status'] = $input['status'] ?? 'pending';

        $id = $this->placeModel->insert($input, true);

        if (!$id) {
            return $this->failJson('Gagal menyimpan data', 400, $this->placeModel->errors());
        }

        return $this->ok($this->placeModel->find($id), 'Kuliner berhasil ditambahkan', 201);
    }

    /**
     * PUT /api/kuliner/{id} (requires X-API-KEY)
     */
    public function update($id = null)
    {
        $place = $this->placeModel->find($id);
        if (!$place) {
            return $this->failJson('Tempat kuliner tidak ditemukan', 404);
        }

        $input = $this->request->getJSON(true) ?? $this->request->getRawInput();

        if (isset($input['name']) && $input['name'] !== $place['name']) {
            $input['slug'] = $this->placeModel->createSlug($input['name']);
        }

        if (!$this->placeModel->update($id, $input)) {
            return $this->failJson('Gagal memperbarui data', 400, $this->placeModel->errors());
        }

        return $this->ok($this->placeModel->find($id), 'Kuliner berhasil diperbarui');
    }

    /**
     * DELETE /api/kuliner/{id} (requires X-API-KEY)
     */
    public function delete($id = null)
    {
        if (!$this->placeModel->find($id)) {
            return $this->failJson('Tempat kuliner tidak ditemukan', 404);
        }

        $this->placeModel->delete($id);

        return $this->ok(null, 'Kuliner berhasil dihapus');
    }
}
