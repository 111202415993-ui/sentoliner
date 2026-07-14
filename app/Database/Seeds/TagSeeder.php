<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TagSeeder extends Seeder
{
    public function run()
    {
        $data = [

            ['tag_name' => 'Halal'],
            ['tag_name' => 'Murah'],
            ['tag_name' => 'WiFi'],
            ['tag_name' => 'AC'],
            ['tag_name' => 'Parkir'],
            ['tag_name' => '24 Jam']

        ];

        $this->db->table('tags')->insertBatch($data);
    }
}