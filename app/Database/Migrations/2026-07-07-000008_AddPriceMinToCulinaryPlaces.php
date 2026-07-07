<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPriceMinToCulinaryPlaces extends Migration
{
    public function up()
    {
        $this->forge->addColumn('culinary_places', [
            'price_min' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true,
                'after'      => 'price_range',
            ],
        ]);

        // Backfill existing rows by parsing the leading number out of the
        // free-text price_range (e.g. "Rp 15.000 - Rp 40.000" -> 15000).
        $rows = $this->db->table('culinary_places')->select('id, price_range')->get()->getResultArray();

        foreach ($rows as $row) {
            if (empty($row['price_range'])) {
                continue;
            }

            if (preg_match('/(\d[\d.,]*)/', $row['price_range'], $m)) {
                $priceMin = (int) preg_replace('/[^\d]/', '', $m[1]);
                $this->db->table('culinary_places')->where('id', $row['id'])->update(['price_min' => $priceMin]);
            }
        }
    }

    public function down()
    {
        $this->forge->dropColumn('culinary_places', 'price_min');
    }
}
