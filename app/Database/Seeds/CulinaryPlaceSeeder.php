<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use CodeIgniter\I18n\Time;

class CulinaryPlaceSeeder extends Seeder
{
    public function run()
    {
        // Bersihkan data lama
        $this->db->query('SET FOREIGN_KEY_CHECKS=0;');
        $this->db->table('culinary_places')->truncate();
        $this->db->table('photos')->truncate();
        $this->db->query('SET FOREIGN_KEY_CHECKS=1;');

        $places = [
            [
                'name' => 'Nasi Kapau Padangju Mulawarman', 'cat' => 1, 'addr' => 'Jl. Mulawarman Raya No.25, Tembalang',
                'lat' => -7.0528, 'lng' => 110.4398, 'price' => 'Rp 15.000 - Rp 40.000',
                'photos' => ['nasi-kapau-1.png', 'nasi-kapau-2.jpg'],
            ],
            [
                'name' => 'Butter Hub Tembalang', 'cat' => 5, 'addr' => 'Jl. Sirojudin No.18, Tembalang',
                'lat' => -7.0521, 'lng' => 110.4367, 'price' => 'Rp 25.000 - Rp 60.000',
                'photos' => ['butter-hub-1.png'],
            ],
            [
                'name' => 'Antara Kata Coffee', 'cat' => 5, 'addr' => 'Jl. Durian Raya No.65, Tembalang',
                'lat' => -7.0450, 'lng' => 110.4350, 'price' => 'Rp 20.000 - Rp 55.000',
                'photos' => ['antara-kata-coffee-1.png'],
            ],
            [
                'name' => 'Penyetan Kuah Mas Mono', 'cat' => 6, 'addr' => 'Jl. Sirojudin No.12, Tembalang',
                'lat' => -7.0520, 'lng' => 110.4370, 'price' => 'Rp 12.000 - Rp 25.000',
                'photos' => ['penyet-kuah-1.png'],
            ],
            [
                'name' => 'Burjo Level Up Banjarsari', 'cat' => 4, 'addr' => 'Jl. Banjarsari No.21, Tembalang',
                'lat' => -7.0501, 'lng' => 110.4389, 'price' => 'Rp 8.000 - Rp 20.000',
                'photos' => ['burjo-level-up-1.png'],
            ],
            [
                'name' => 'Mie Gacoan Tembalang', 'cat' => 1, 'addr' => 'Jl. Prof. Soedarto No.121, Tembalang',
                'lat' => -7.0490, 'lng' => 110.4410, 'price' => 'Rp 10.000 - Rp 25.000',
                'photos' => ['mie-gacoan-1.png'],
            ],
            [
                'name' => 'Tower Coffee', 'cat' => 5, 'addr' => 'Jl. Banjarsari Selatan No.8, Tembalang',
                'lat' => -7.0535, 'lng' => 110.4365, 'price' => 'Rp 15.000 - Rp 45.000',
                'photos' => ['tower-coffee-1.png'],
            ],
            [
                'name' => 'Special Sambal (SS) Tembalang', 'cat' => 1, 'addr' => 'Jl. Prof. Soedarto, Tembalang',
                'lat' => -7.0480, 'lng' => 110.4420, 'price' => 'Rp 15.000 - Rp 50.000',
                'photos' => ['ss-tembalang-1.png'],
            ],
            [
                'name' => 'Ayam Goreng Ninit', 'cat' => 1, 'addr' => 'Jl. Prof. Soedarto No.10, Tembalang',
                'lat' => -7.0470, 'lng' => 110.4380, 'price' => 'Rp 20.000 - Rp 40.000',
                'photos' => ['ayam-goreng-1.png'],
            ],
            [
                'name' => 'Warmindo Baskoro', 'cat' => 6, 'addr' => 'Jl. Baskoro, Tembalang',
                'lat' => -7.0545, 'lng' => 110.4400, 'price' => 'Rp 8.000 - Rp 15.000',
                'photos' => ['warmindo-baskoro-1.png'],
            ],
        ];

        // Varied so the "buka sekarang" and kecamatan filters have something to show.
        $openingHoursOptions = ['06:00 - 22:00', '08:00 - 21:00', '10:00 - 20:00', '00:00 - 23:59', '17:00 - 23:00'];
        $kecamatanOptions    = ['Tembalang', 'Tembalang', 'Tembalang', 'Banyumanik'];

        foreach ($places as $i => $p) {
            $priceMin = null;
            if (preg_match('/(\d[\d.,]*)/', $p['price'], $m)) {
                $priceMin = (int) preg_replace('/[^\d]/', '', $m[1]);
            }

            $this->db->table('culinary_places')->insert([
                'user_id'       => 2, // contributor_demo — biar dashboard kontributor punya data nyata
                'category_id'   => $p['cat'],
                'name'          => $p['name'],
                'slug'          => url_title($p['name'], '-', true),
                'address'       => $p['addr'],
                'kecamatan'     => $kecamatanOptions[$i % count($kecamatanOptions)],
                'kota'          => 'Kota Semarang',
                'provinsi'      => 'Jawa Tengah',
                'kode_pos'      => '50275',
                'negara'        => 'Indonesia',
                'latitude'      => $p['lat'],
                'longitude'     => $p['lng'],
                'price_range'   => $p['price'],
                'price_min'     => $priceMin,
                'opening_hours' => $openingHoursOptions[$i % count($openingHoursOptions)],
                'description'   => $p['name'] . ' adalah spot kuliner favorit di area Undip Tembalang.',
                'status'        => 'approved',
                'average_rating'=> rand(4, 5) . '.' . rand(0, 9),
                'total_reviews' => rand(10, 100),
                'created_at'    => new Time('now'),
                'updated_at'    => new Time('now'),
            ]);

            $placeId = $this->db->insertID();

            $this->seedPhotosForPlace($placeId, $p['photos'] ?? []);
        }
    }

    /**
     * Copies the demo photo(s) shipped in Seeds/assets/photos/ into the
     * public uploads dir (which is gitignored, being user-content) and
     * registers them in the `photos` table for the given place.
     */
    private function seedPhotosForPlace(int $placeId, array $photoFiles): void
    {
        $sourceDir = __DIR__ . '/assets/photos/';
        $targetDir = FCPATH . 'uploads/places/';

        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0755, true);
        }

        foreach ($photoFiles as $index => $sourceFilename) {
            $sourcePath = $sourceDir . $sourceFilename;

            if (!is_file($sourcePath)) {
                continue;
            }

            $ext          = pathinfo($sourceFilename, PATHINFO_EXTENSION);
            $targetName   = 'seed_' . $placeId . '_' . $index . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
            copy($sourcePath, $targetDir . $targetName);

            $this->db->table('photos')->insert([
                'culinary_place_id' => $placeId,
                'user_id'           => 2,
                'filename'          => $targetName,
                'is_primary'        => $index === 0 ? 1 : 0,
                'created_at'        => new Time('now'),
                'updated_at'        => new Time('now'),
            ]);
        }
    }
}
