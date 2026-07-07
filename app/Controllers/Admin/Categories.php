<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoryModel;

class Categories extends BaseController
{
    protected $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $keyword = $this->request->getGet('q');

        $builder = $this->categoryModel->orderBy('name', 'ASC');

        if ($keyword) {
            $builder->groupStart()
                ->like('name', $keyword)
                ->orLike('description', $keyword)
                ->groupEnd();
        }

        $data = [
            'title'      => 'Kelola Kategori',
            'categories' => $builder->paginate(10, 'default'),
            'pager'      => $this->categoryModel->pager,
            'keyword'    => $keyword,
            'breadcrumb' => ['Kelola Kategori' => ''],
        ];

        return view('admin/categories/index', $data);
    }

    public function create()
    {
        $data = [
            'title'      => 'Tambah Kategori',
            'breadcrumb' => ['Kelola Kategori' => '/admin/categories', 'Tambah' => ''],
        ];

        return view('admin/categories/create', $data);
    }

    public function store()
    {
        $rules = [
            'name' => 'required|min_length[2]|max_length[100]|is_unique[categories.name]',
            'description' => 'max_length[500]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = $this->request->getPost('name');
        $slug = $this->categoryModel->createSlug($name);

        $this->categoryModel->insert([
            'name' => $name,
            'slug' => $slug,
            'icon' => $this->request->getPost('icon') ?? 'bi bi-tag',
            'description' => $this->request->getPost('description'),
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil ditambahkan');
    }

    public function edit(int $id)
    {
        $category = $this->categoryModel->find($id);

        if (!$category) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kategori tidak ditemukan');
        }

        $data = [
            'title'      => 'Edit Kategori',
            'category'   => $category,
            'breadcrumb' => ['Kelola Kategori' => '/admin/categories', 'Edit: ' . $category['name'] => ''],
        ];

        return view('admin/categories/edit', $data);
    }

    public function update(int $id)
    {
        $category = $this->categoryModel->find($id);

        if (!$category) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kategori tidak ditemukan');
        }

        $rules = [
            'name' => 'required|min_length[2]|max_length[100]',
            'description' => 'max_length[500]',
        ];

        if ($category['name'] !== $this->request->getPost('name')) {
            $rules['name'] .= '|is_unique[categories.name]';
        }

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'name' => $this->request->getPost('name'),
            'icon' => $this->request->getPost('icon') ?? 'bi bi-tag',
            'description' => $this->request->getPost('description'),
        ];

        if ($data['name'] !== $category['name']) {
            $data['slug'] = $this->categoryModel->createSlug($data['name']);
        }

        $this->categoryModel->update($id, $data);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil diupdate');
    }

    public function delete(int $id)
    {
        $category = $this->categoryModel->find($id);

        if (!$category) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Kategori tidak ditemukan');
        }

        $this->categoryModel->delete($id);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil dihapus');
    }
}
