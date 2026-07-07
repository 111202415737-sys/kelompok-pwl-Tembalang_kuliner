<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class TagSeeder extends Seeder
{
    public function run()
    {
        $tags = [
            ['name' => 'Halal', 'slug' => 'halal'],
            ['name' => 'Murah', 'slug' => 'murah'],
            ['name' => 'AC', 'slug' => 'ac'],
            ['name' => 'WiFi', 'slug' => 'wifi'],
            ['name' => 'Parkir', 'slug' => 'parkir'],
            ['name' => 'Buka 24 Jam', 'slug' => 'buka-24-jam'],
            ['name' => 'Delivery', 'slug' => 'delivery'],
            ['name' => 'Takeaway', 'slug' => 'takeaway'],
            ['name' => 'Vegetarian', 'slug' => 'vegetarian'],
            ['name' => 'Non-Halal', 'slug' => 'non-halal'],
            ['name' => 'Romantis', 'slug' => 'romantis'],
            ['name' => 'Keluarga', 'slug' => 'keluarga'],
            ['name' => 'Mahasiswa', 'slug' => 'mahasiswa'],
            ['name' => 'Kerja', 'slug' => 'kerja'],
            ['name' => 'Kolang', 'slug' => 'kolang'],
        ];

        foreach ($tags as $tag) {
            $this->db->table('tags')->insert([
                'name' => $tag['name'],
                'slug' => $tag['slug'],
                'created_at' => new Time('now'),
                'updated_at' => new Time('now'),
            ]);
        }
    }
}
