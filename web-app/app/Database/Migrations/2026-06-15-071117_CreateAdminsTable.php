<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateAdminsTable extends Migration
{
  public function up()
{
    $this->forge->addField([
        'id' => [
            'type'           => 'INT',
            'constraint'     => 11,
            'unsigned'       => true,
            'auto_increment' => true,
        ],

        'username' => [
            'type'       => 'VARCHAR',
            'constraint' => 50,
        ],

        'password' => [
            'type'       => 'VARCHAR',
            'constraint' => 255,
        ],

        'first_name' => [
            'type'       => 'VARCHAR',
            'constraint' => 50,
        ],

        'middle_name' => [
            'type'       => 'VARCHAR',
            'constraint' => 50,
            'null'       => true,
        ],

        'last_name' => [
            'type'       => 'VARCHAR',
            'constraint' => 50,
        ],

        'role' => [
            'type'       => 'ENUM',
            'constraint' => ['super_admin', 'officer'],
            'default'    => 'officer',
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

    $this->forge->addKey('id', true);
    $this->forge->addUniqueKey('username');

    $this->forge->createTable('admins');
}

public function down()
{
    $this->forge->dropTable('admins');
}
}
