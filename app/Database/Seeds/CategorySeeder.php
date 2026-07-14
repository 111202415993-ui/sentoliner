<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $data = [

            ['category_name' => 'Kafe'],
            ['category_name' => 'Street Food'],
            ['category_name' => 'Warteg'],
            ['category_name' => 'Minuman'],
            ['category_name' => 'Bakso'],
            ['category_name' => 'Mie Ayam'],
            ['category_name' => 'Seafood']

        ];

        $this->db->table('categories')->insertBatch($data);
    }
}