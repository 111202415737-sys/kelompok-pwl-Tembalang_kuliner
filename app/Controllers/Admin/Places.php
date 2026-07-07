<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CulinaryPlaceModel;

class Places extends BaseController
{
    protected $placeModel;

    public function __construct()
    {
        $this->placeModel = new CulinaryPlaceModel();
    }

    public function index()
    {
        $status = $this->request->getGet('status') ?? 'all';

        $builder = $this->placeModel
            ->select('culinary_places.*, categories.name as category_name, users.username as contributor_name')
            ->join('categories', 'categories.id = culinary_places.category_id')
            ->join('users', 'users.id = culinary_places.user_id');

        if ($status !== 'all') {
            $builder->where('culinary_places.status', $status);
        }

        $places = $builder->orderBy('culinary_places.created_at', 'DESC')->paginate(20);

        $data = [
            'title'  => 'Kelola Tempat',
            'places' => $places,
            'pager'  => $this->placeModel->pager,
            'status' => $status,
        ];

        return view('admin/places/index', $data);
    }

    public function create()
    {
        $categoryModel = new \App\Models\CategoryModel();
        $tagModel = new \App\Models\TagModel();

        $data = [
            'title'      => 'Tambah Tempat Kuliner (Admin)',
            'categories' => $categoryModel->getActiveCategories(),
            'tags'       => $tagModel->getAllTags(),
        ];

        return view('admin/places/create', $data);
    }

    public function store()
    {
        $rules = [
            'name'          => 'required|min_length[3]|max_length[255]',
            'category_id'   => 'required|is_natural_no_zero',
            'address'       => 'required',
            'phone'         => 'permit_empty|max_length[20]',
            'opening_hours' => 'permit_empty|max_length[100]',
            'price_range'   => 'permit_empty|max_length[50]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = $this->request->getPost('name');
        $slug = $this->placeModel->createSlug($name);

        $data = [
            'user_id'       => session()->get('user_id'),
            'category_id'   => (int) $this->request->getPost('category_id'),
            'name'          => $name,
            'slug'          => $slug,
            'address'       => $this->request->getPost('address'),
            'kecamatan'     => $this->request->getPost('kecamatan'),
            'kota'          => $this->request->getPost('kota'),
            'provinsi'      => $this->request->getPost('provinsi'),
            'kode_pos'      => $this->request->getPost('kode_pos'),
            'negara'        => $this->request->getPost('negara') ?: 'Indonesia',
            'description'   => $this->request->getPost('description'),
            'latitude'      => $this->request->getPost('latitude') ?: null,
            'longitude'     => $this->request->getPost('longitude') ?: null,
            'phone'         => $this->request->getPost('phone'),
            'opening_hours' => $this->request->getPost('opening_hours'),
            'price_range'   => $this->request->getPost('price_range'),
            'price_min'     => CulinaryPlaceModel::parsePriceMin($this->request->getPost('price_range')),
            'status'        => 'approved',
        ];

        $placeId = $this->placeModel->insert($data, true);

        if ($placeId) {
            $tagIds = $this->request->getPost('tags') ?? [];
            if (is_array($tagIds)) {
                $this->placeModel->setTagsForPlace((int) $placeId, $tagIds);
            }
            return redirect()->to('/admin/places')->with('success', 'Tempat berhasil ditambahkan.');
        }

        return redirect()->back()->withInput()->with('error', 'Gagal menambahkan tempat.');
    }

    public function edit(int $id)
    {
        $place = $this->placeModel->find($id);
        if (!$place) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $categoryModel = new \App\Models\CategoryModel();
        $tagModel = new \App\Models\TagModel();
        $selectedTags = array_column($this->placeModel->getTagsForPlace($id), 'id');

        $data = [
            'title'        => 'Edit Tempat Kuliner (Admin)',
            'place'        => $place,
            'categories'   => $categoryModel->getActiveCategories(),
            'tags'         => $tagModel->getAllTags(),
            'selectedTags' => $selectedTags,
        ];

        return view('admin/places/edit', $data);
    }

    public function update(int $id)
    {
        $place = $this->placeModel->find($id);
        if (!$place) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $rules = [
            'name'          => 'required|min_length[3]|max_length[255]',
            'category_id'   => 'required|is_natural_no_zero',
            'address'       => 'required',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name'          => $this->request->getPost('name'),
            'category_id'   => (int) $this->request->getPost('category_id'),
            'address'       => $this->request->getPost('address'),
            'kecamatan'     => $this->request->getPost('kecamatan'),
            'kota'          => $this->request->getPost('kota'),
            'provinsi'      => $this->request->getPost('provinsi'),
            'kode_pos'      => $this->request->getPost('kode_pos'),
            'negara'        => $this->request->getPost('negara') ?: 'Indonesia',
            'description'   => $this->request->getPost('description'),
            'latitude'      => $this->request->getPost('latitude') ?: null,
            'longitude'     => $this->request->getPost('longitude') ?: null,
            'phone'         => $this->request->getPost('phone'),
            'opening_hours' => $this->request->getPost('opening_hours'),
            'price_range'   => $this->request->getPost('price_range'),
            'price_min'     => CulinaryPlaceModel::parsePriceMin($this->request->getPost('price_range')),
            'status'        => $this->request->getPost('status') ?? $place['status'],
        ];

        if ($data['name'] !== $place['name']) {
            $data['slug'] = $this->placeModel->createSlug($data['name']);
        }

        $this->placeModel->update($id, $data);

        $tagIds = $this->request->getPost('tags') ?? [];
        if (is_array($tagIds)) {
            $this->placeModel->setTagsForPlace($id, $tagIds);
        }

        return redirect()->to('/admin/places')->with('success', 'Tempat berhasil diupdate.');
    }

    public function delete(int $id)
    {
        $place = $this->placeModel->find($id);
        if (!$place) {
            return redirect()->back()->with('error', 'Tempat tidak ditemukan.');
        }

        $this->placeModel->delete($id);

        return redirect()->back()->with('success', 'Tempat berhasil dihapus.');
    }
}
