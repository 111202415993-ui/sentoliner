<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $data = [

            [
                'role_id' => 1,
                'fullname' => 'Administrator',
                'username' => 'admin',
                'email' => 'admin@sentoliner.com',
                'password' => password_hash('123456', PASSWORD_DEFAULT),
                'phone' => '08123456789'
            ],

            [
                'role_id' => 2,
                'fullname' => 'Mars',
                'username' => 'mars',
                'email' => 'mars@gmail.com',
                'password' => password_hash('123456', PASSWORD_DEFAULT),
                'phone' => '08123456788'
            ]

        ];

        $this->db->table('users')->insertBatch($data);
    }
}