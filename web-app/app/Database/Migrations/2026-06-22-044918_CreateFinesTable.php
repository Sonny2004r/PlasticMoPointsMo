<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateFinesTable extends Migration
{
 public function up()
{
    $this->forge->addField([

        'fine_id' => [
            'type'           => 'INT',
            'constraint'     => 11,
            'unsigned'       => true,
            'auto_increment' => true,
        ],

        'fine_name' => [
            'type'       => 'VARCHAR',
            'constraint' => 100,
        ],

        'description' => [
            'type' => 'TEXT',
            'null' => true,
        ],

        'required_points' => [
            'type'       => 'INT',
            'constraint' => 11,
            'default'    => 0,
        ],

        'status' => [
            'type'       => 'ENUM',
            'constraint' => ['active', 'inactive'],
            'default'    => 'active',
        ],

        'created_at' => [
            'type' => 'DATETIME',
            'null' => true,
        ],

        'updated_at' => [
            'type' => 'DATETIME',
            'null' => true,
        ],
    ]);

    $this->forge->addKey('fine_id', true);

    $this->forge->createTable('fines');
}

public function down()
{
    $this->forge->dropTable('fines', true);
}
}
