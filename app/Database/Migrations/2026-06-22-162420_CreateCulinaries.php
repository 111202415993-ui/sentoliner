<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCulinaries extends Migration
{
    public function up()
    {
        $this->forge->addField([

            'id'=>[
                'type'=>'BIGINT',
                'unsigned'=>true,
                'auto_increment'=>true
            ],

            'category_id'=>[
                'type'=>'BIGINT',
                'unsigned'=>true
            ],

            'user_id'=>[
                'type'=>'BIGINT',
                'unsigned'=>true
            ],

            'name'=>[
                'type'=>'VARCHAR',
                'constraint'=>255
            ],

            'address'=>[
                'type'=>'TEXT'
            ],

            'description'=>[
                'type'=>'TEXT',
                'null'=>true
            ],

            'latitude'=>[
                'type'=>'DECIMAL',
                'constraint'=>'10,8',
                'null'=>true
            ],

            'longitude'=>[
                'type'=>'DECIMAL',
                'constraint'=>'11,8',
                'null'=>true
            ],

            'avg_rating'=>[
                'type'=>'DECIMAL',
                'constraint'=>'3,2',
                'default'=>0
            ],

            'status'=>[
                'type'=>'ENUM',
                'constraint'=>[
                    'pending',
                    'approved',
                    'rejected',
                    'closed'
                ],
                'default'=>'pending'
            ],

            'created_at DATETIME DEFAULT CURRENT_TIMESTAMP',

            'updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP'
        ]);

        $this->forge->addKey('id', true);

        $this->forge->addForeignKey(
            'category_id',
            'categories',
            'id',
            'CASCADE',
            'RESTRICT'
        );

        $this->forge->addForeignKey(
            'user_id',
            'users',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->forge->createTable('culinaries');
    }

    public function down()
    {
        $this->forge->dropTable('culinaries');
    }
}