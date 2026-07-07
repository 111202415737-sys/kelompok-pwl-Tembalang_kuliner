<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table = 'categories';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'slug', 'icon', 'description', 'created_at', 'updated_at'];
    protected $useTimestamps = true;

    public function getCategoryBySlug(string $slug)
    {
        return $this->where('slug', $slug)->first();
    }

    public function getActiveCategories()
    {
        return $this->orderBy('name', 'ASC')->findAll();
    }

    public function createSlug(string $name): string
    {
        $slug = url_title($name, '-', true);
        $baseSlug = $slug;
        $i = 1;
        while ($this->where('slug', $slug)->countAllResults() > 0) {
            $i++;
            $slug = $baseSlug . '-' . $i;
        }
        return $slug;
    }
}
