<?php

namespace App\Models;

use CodeIgniter\Model;

class TagModel extends Model
{
    protected $table = 'tags';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'slug', 'created_at', 'updated_at'];
    protected $useTimestamps = true;

    public function getTagBySlug(string $slug)
    {
        return $this->where('slug', $slug)->first();
    }

    public function getAllTags()
    {
        return $this->orderBy('name', 'ASC')->findAll();
    }

    public function createSlug(string $name): string
    {
        $slug = url_title($name, '-', true);
        $count = $this->where('slug', $slug)->countAllResults();
        if ($count > 0) {
            $slug .= '-' . ($count + 1);
        }
        return $slug;
    }

    public function getTagsByIds(array $tagIds)
    {
        return $this->whereIn('id', $tagIds)->findAll();
    }
}
