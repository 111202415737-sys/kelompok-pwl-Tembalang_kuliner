<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMapsLinkToCulinaryPlaces extends Migration
{
    public function up()
    {
        $this->forge->addColumn('culinary_places', [
            'maps_link' => [
                'type'       => 'VARCHAR',
                'constraint' => 500,
                'null'       => true,
                'after'      => 'longitude'
            ],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('culinary_places', 'maps_link');
    }
}
