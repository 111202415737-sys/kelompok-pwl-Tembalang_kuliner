<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CulinaryPlaceTagSeeder extends Seeder
{
    public function run()
    {
        // Tags: 1=Halal, 2=Murah, 3=AC, 4=WiFi, 5=Parkir, 6=Buka 24 Jam,
        //       7=Delivery, 8=Takeaway, 12=Keluarga, 13=Mahasiswa, 14=Kerja
        $placeTags = [
            [1, 1], [1, 2], [1, 13],
            [2, 3], [2, 4], [2, 13], [2, 14],
            [3, 1], [3, 2], [3, 6],
            [4, 1], [4, 2], [4, 13],
            [5, 1], [5, 2], [5, 12],
            [6, 1], [6, 2], [6, 6], [6, 13],
            [7, 1], [7, 2], [7, 13], [7, 14],
        ];

        foreach ($placeTags as $pt) {
            $this->db->table('culinary_place_tags')->insert([
                'culinary_place_id' => $pt[0],
                'tag_id'            => $pt[1],
            ]);
        }
    }
}
