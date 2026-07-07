<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'username'   => 'Super Admin',
                'email'      => 'admin@kuliner.com',
                'phone'      => '081234567890',
                'password'   => password_hash('admin123', PASSWORD_DEFAULT),
                'role'       => 'admin',
                'is_active'  => true,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            // Opsional: Tambahkan kontributor demo
            [
                'username'   => 'contributor_demo',
                'email'      => 'demo@kuliner.com',
                'phone'      => '081234567891',
                'password'   => password_hash('demo123', PASSWORD_DEFAULT),
                'role'       => 'contributor',
                'is_active'  => true,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            // Demo pengunjung (dibutuhkan sebagai reviewer di ReviewSeeder)
            [
                'username'   => 'pengunjung_demo',
                'email'      => 'pengunjung@kuliner.com',
                'phone'      => '081234567892',
                'password'   => password_hash('demo123', PASSWORD_DEFAULT),
                'role'       => 'pengunjung',
                'is_active'  => true,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        // Using Query Builder
        $this->db->table('users')->insertBatch($data);
    }
}
