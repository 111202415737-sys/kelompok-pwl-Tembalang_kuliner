<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddStructuredAddressToCulinaryPlaces extends Migration
{
    public function up()
    {
        $this->forge->addColumn('culinary_places', [
            'kecamatan' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'address',
            ],
            'kota' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'kecamatan',
            ],
            'provinsi' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'after'      => 'kota',
            ],
            'kode_pos' => [
                'type'       => 'VARCHAR',
                'constraint' => 10,
                'null'       => true,
                'after'      => 'provinsi',
            ],
            'negara' => [
                'type'       => 'VARCHAR',
                'constraint' => 100,
                'null'       => true,
                'default'    => 'Indonesia',
                'after'      => 'kode_pos',
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('culinary_places', ['kecamatan', 'kota', 'provinsi', 'kode_pos', 'negara']);
    }
}
