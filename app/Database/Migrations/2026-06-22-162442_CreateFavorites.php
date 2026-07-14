<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFavorites extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
                'auto_increment' => true
            ],

            'user_id' => [
                'type' => 'BIGINT',
                'unsigned' => true
            ],

            'culinary_id' => [
                'type' => 'BIGINT',
                'unsigned' => true
            ],

            'created_at DATETIME DEFAULT CURRENT_TIMESTAMP'
        ]);

        $this->forge->addKey('id', true);

        $this->forge->addForeignKey(
            'user_id',
            'users',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->addForeignKey(
            'culinary_id',
            'culinaries',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('favorites');
    }

    public function down()
    {
        $this->forge->dropTable('favorites');
    }
}