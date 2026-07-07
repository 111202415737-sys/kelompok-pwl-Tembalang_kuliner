<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call('UserSeeder');
        $this->call('CategorySeeder');
        $this->call('TagSeeder');
        $this->call('CulinaryPlaceSeeder');
        $this->call('CulinaryPlaceTagSeeder');
        $this->call('ReviewSeeder');
    }
}
