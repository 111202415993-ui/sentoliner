<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCulinaryTags extends Migration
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

            'tag_id' => [
                'type' => 'BIGINT',
                'unsigned' => true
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

        $this->forge->addForeignKey(
            'tag_id',
            'tags',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('culinary_tags');
    }

    public function down()
    {
        $this->forge->dropTable('culinary_tags');
    }
}