<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateClosureReports extends Migration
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

            'user_id' => [
                'type' => 'BIGINT',
                'unsigned' => true
            ],

            'reason' => [
                'type' => 'TEXT'
            ],

            'status' => [
                'type' => 'ENUM',
                'constraint' => [
                    'pending',
                    'approved',
                    'rejected'
                ],
                'default' => 'pending'
            ],

            'created_at DATETIME DEFAULT CURRENT_TIMESTAMP'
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
            'user_id',
            'users',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('closure_reports');
    }

    public function down()
    {
        $this->forge->dropTable('closure_reports');
    }
}