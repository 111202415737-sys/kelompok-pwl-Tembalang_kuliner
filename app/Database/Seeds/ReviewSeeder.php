<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class ReviewSeeder extends Seeder
{
    public function run()
    {
        $reviews = [
            [
                'culinary_place_id' => 1,
                'user_id' => 2,
                'rating' => 5,
                'review_text' => 'Warteg favorit mahasiswa! Harga murah, porsi pas, dan rasanya enak. Nasi kucingnya juara banget.',
            ],
            [
                'culinary_place_id' => 1,
                'user_id' => 3,
                'rating' => 4,
                'review_text' => 'Bagus untuk makan sehari-hari. Pelayanannya cepat dan tempatnya bersih.',
            ],
            [
                'culinary_place_id' => 2,
                'user_id' => 2,
                'rating' => 5,
                'review_text' => 'Kopi Janji Jiwa emang terbaik! Varian menu lengkap, suasana cozy, WiFi kenceng. Cocok buat ngerjain tugas bareng.',
            ],
            [
                'culinary_place_id' => 2,
                'user_id' => 3,
                'rating' => 4,
                'review_text' => 'Tempatnya asik, tapi kadang ramai banget. Sebaiknya datang pagi atau malam.',
            ],
            [
                'culinary_place_id' => 3,
                'user_id' => 2,
                'rating' => 5,
                'review_text' => 'Martabak Orkid mantap! Martabak telornya tebal dan rasa manisnya pas. Harga bersahabat.',
            ],
            [
                'culinary_place_id' => 4,
                'user_id' => 3,
                'rating' => 4,
                'review_text' => 'Jus buahnya fresh dan sehat. Aku suka banget sama jus alpukatnya.',
            ],
            [
                'culinary_place_id' => 5,
                'user_id' => 2,
                'rating' => 5,
                'review_text' => 'Baksonya jumbo dan kenyal! Kuahnya bikin nagih. Worth it banget!',
            ],
            [
                'culinary_place_id' => 6,
                'user_id' => 3,
                'rating' => 5,
                'review_text' => 'Nasi goreng terenak! Bumbunya kerasa banget. Pasti balik lagi!',
            ],
            [
                'culinary_place_id' => 7,
                'user_id' => 3,
                'rating' => 5,
                'review_text' => 'Kopi Toko rasa otentik Jawa! Murah dan berkualitas. Pasti balik lagi.',
            ],
        ];

        foreach ($reviews as $review) {
            $this->db->table('reviews')->insert(array_merge($review, [
                'is_approved' => true,
                'created_at' => new Time('now'),
                'updated_at' => new Time('now'),
            ]));
        }
    }
}
