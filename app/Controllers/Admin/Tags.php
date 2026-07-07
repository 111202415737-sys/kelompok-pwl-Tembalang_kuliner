<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\TagModel;

class Tags extends BaseController
{
    protected $tagModel;

    public function __construct()
    {
        $this->tagModel = new TagModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Kelola Tag',
            'tags' => $this->tagModel->orderBy('name', 'ASC')->findAll(),
        ];

        return view('admin/tags/index', $data);
    }

    public function store()
    {
        $rules = [
            'name' => 'required|min_length[2]|max_length[50]|is_unique[tags.name]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $name = $this->request->getPost('name');
        $this->tagModel->insert([
            'name' => $name,
            'slug' => url_title($name, '-', true),
        ]);

        return redirect()->to('/admin/tags')->with('success', 'Tag berhasil ditambahkan');
    }

    public function delete(int $id)
    {
        $this->tagModel->delete($id);
        return redirect()->to('/admin/tags')->with('success', 'Tag berhasil dihapus');
    }
}
