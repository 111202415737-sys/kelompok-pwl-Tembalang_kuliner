<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class CategorySeeder extends Seeder
{
    public function run()
    {
        // Matikan foreign key check sementara untuk membersihkan tabel
        $this->db->query('SET FOREIGN_KEY_CHECKS=0;');
        $this->db->table('categories')->truncate();
        $this->db->query('SET FOREIGN_KEY_CHECKS=1;');

        $categories = [
            ['name' => 'Makanan', 'slug' => 'makanan', 'icon' => 'bi-utensils', 'description' => 'Berbagai macam makanan berat dan nasi'],
            ['name' => 'Snack', 'slug' => 'snack', 'icon' => 'bi-egg-fried', 'description' => 'Camilan, jajanan pasar, dan makanan ringan'],
            ['name' => 'Minuman', 'slug' => 'minuman', 'icon' => 'bi-cup-straw', 'description' => 'Aneka minuman segar, kopi, dan jus'],
            ['name' => 'Warteg', 'slug' => 'warteg', 'icon' => 'bi-house-heart', 'description' => 'Warung tegal dengan menu rumahan'],
            ['name' => 'Kafe', 'slug' => 'kafe', 'icon' => 'bi-coffee', 'description' => 'Tempat santai untuk nongkrong dan nugas'],
            ['name' => 'Street Food', 'slug' => 'street-food', 'icon' => 'bi-shop', 'description' => 'Kuliner kaki lima legendaris'],
        ];

        foreach ($categories as $cat) {
            $this->db->table('categories')->insert([
                'name' => $cat['name'],
                'slug' => $cat['slug'],
                'icon' => $cat['icon'],
                'description' => $cat['description'],
                'created_at' => new Time('now'),
                'updated_at' => new Time('now'),
            ]);
        }
    }
}
