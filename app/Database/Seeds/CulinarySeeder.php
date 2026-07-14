<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CulinarySeeder extends Seeder
{
    public function run()
    {
        $data = [

            [
                'category_id' => 2,
                'user_id' => 1,
                'name' => 'Lumpia Gang Lombok',
                'address' => 'Jl. Gang Lombok Semarang',
                'description' => 'Lumpia legendaris Semarang',
                'latitude' => -6.966667,
                'longitude' => 110.416664,
                'avg_rating' => 4.8,
                'status' => 'approved'
            ],

            [
                'category_id' => 5,
                'user_id' => 1,
                'name' => 'Bakso Pak No',
                'address' => 'Semarang Tengah',
                'description' => 'Bakso urat jumbo',
                'latitude' => -6.9700,
                'longitude' => 110.4200,
                'avg_rating' => 4.6,
                'status' => 'approved'
            ],

            [
                'category_id' => 6,
                'user_id' => 1,
                'name' => 'Mie Ayam Pak Gareng',
                'address' => 'Simpang Lima',
                'description' => 'Mie ayam favorit mahasiswa',
                'latitude' => -6.9932,
                'longitude' => 110.4203,
                'avg_rating' => 4.7,
                'status' => 'approved'
            ],

            [
                'category_id' => 4,
                'user_id' => 1,
                'name' => 'Es Puter Cong Lik',
                'address' => 'Semarang Selatan',
                'description' => 'Es puter tradisional',
                'latitude' => -6.9850,
                'longitude' => 110.4250,
                'avg_rating' => 4.5,
                'status' => 'approved'
            ],

            [
                'category_id' => 1,
                'user_id' => 1,
                'name' => 'Cafe Sentosa',
                'address' => 'Tembalang',
                'description' => 'Cafe nyaman untuk nongkrong',
                'latitude' => -7.0500,
                'longitude' => 110.4400,
                'avg_rating' => 4.3,
                'status' => 'approved'
            ],

            [
                'category_id' => 3,
                'user_id' => 1,
                'name' => 'Warteg Bahari',
                'address' => 'Pedurungan',
                'description' => 'Makanan murah meriah',
                'latitude' => -6.9900,
                'longitude' => 110.4600,
                'avg_rating' => 4.1,
                'status' => 'approved'
            ]

        ];

        $this->db->table('culinaries')->insertBatch($data);
    }
}