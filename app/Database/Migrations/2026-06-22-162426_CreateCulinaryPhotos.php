<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCulinaryPhotos extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
                'auto_increment' => true
            ],

            'culinary_id' => [
                'type' => 'BIGINT',
                'unsigned' => true
            ],

            'photo' => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ]

        ]);

        $this->forge->addKey('id', true);

        $this->forge->addForeignKey(
            'culinary_id',
            'culinaries',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('culinary_photos');
    }

    public function down()
    {
        $this->forge->dropTable('culinary_photos');
    }
}