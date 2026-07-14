<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateUsers extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'BIGINT',
                'unsigned' => true,
                'auto_increment' => true
            ],

            'role_id' => [
                'type' => 'BIGINT',
                'unsigned' => true
            ],

            'fullname' => [
                'type' => 'VARCHAR',
                'constraint' => 100
            ],

            'username' => [
                'type' => 'VARCHAR',
                'constraint' => 50
            ],

            'email' => [
                'type' => 'VARCHAR',
                'constraint' => 100
            ],

            'password' => [
                'type' => 'VARCHAR',
                'constraint' => 255
            ],

            'phone' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'null' => true
            ],

            'photo' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'default' => 'default.png'
            ],

            'created_at DATETIME DEFAULT CURRENT_TIMESTAMP',

            'updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'
        ]);

        $this->forge->addKey('id', true);

        $this->forge->addForeignKey(
            'role_id',
            'roles',
            'id',
            'CASCADE',
            'RESTRICT'
        );

        $this->forge->createTable('users');
    }

    public function down()
    {
        $this->forge->dropTable('users');
    }
}