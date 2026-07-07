<?php

namespace App\Controllers\Api;

use App\Models\CategoryModel;

class KategoriController extends BaseApiController
{
    protected CategoryModel $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        return $this->ok($this->categoryModel->orderBy('name', 'ASC')->findAll(), 'Daftar kategori berhasil diambil');
    }

    public function show($id = null)
    {
        $category = is_numeric($id) ? $this->categoryModel->find($id) : $this->categoryModel->getCategoryBySlug((string) $id);

        if (!$category) {
            return $this->failJson('Kategori tidak ditemukan', 404);
        }

        return $this->ok($category, 'Detail kategori berhasil diambil');
    }

    public function create()
    {
        $input = $this->request->getJSON(true) ?? $this->request->getPost();

        $rules = ['name' => 'required|min_length[2]|max_length[100]|is_unique[categories.name]'];

        if (!$this->validateData($input, $rules)) {
            return $this->failJson('Validasi gagal', 422, $this->validator->getErrors());
        }

        $input['slug'] = $this->categoryModel->createSlug($input['name']);
        $id = $this->categoryModel->insert($input, true);

        if (!$id) {
            return $this->failJson('Gagal menyimpan kategori', 400, $this->categoryModel->errors());
        }

        return $this->ok($this->categoryModel->find($id), 'Kategori berhasil ditambahkan', 201);
    }

    public function update($id = null)
    {
        $category = $this->categoryModel->find($id);
        if (!$category) {
            return $this->failJson('Kategori tidak ditemukan', 404);
        }

        $input = $this->request->getJSON(true) ?? $this->request->getRawInput();

        if (isset($input['name']) && $input['name'] !== $category['name']) {
            $input['slug'] = $this->categoryModel->createSlug($input['name']);
        }

        if (!$this->categoryModel->update($id, $input)) {
            return $this->failJson('Gagal memperbarui kategori', 400, $this->categoryModel->errors());
        }

        return $this->ok($this->categoryModel->find($id), 'Kategori berhasil diperbarui');
    }

    public function delete($id = null)
    {
        if (!$this->categoryModel->find($id)) {
            return $this->failJson('Kategori tidak ditemukan', 404);
        }

        $this->categoryModel->delete($id);

        return $this->ok(null, 'Kategori berhasil dihapus');
    }
}
