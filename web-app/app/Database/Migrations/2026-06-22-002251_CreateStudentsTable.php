<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateStudentsTable extends Migration
{
    public function up()
{
    $this->forge->addField([
        'student_id' => [
            'type'       => 'VARCHAR',
            'constraint' => 20,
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

        'course' => [
            'type'       => 'VARCHAR',
            'constraint' => 50,
        ],

        'year_level' => [
            'type'       => 'TINYINT',
            'constraint' => 1,
        ],

        'section' => [
            'type'       => 'VARCHAR',
            'constraint' => 20,
        ],

        'email' => [
            'type'       => 'VARCHAR',
            'constraint' => 100,
            'null'       => true,
        ],

        'student_photo' => [
            'type'       => 'VARCHAR',
            'constraint' => 255,
            'null'       => true,
        ],

        'points_balance' => [
            'type'       => 'INT',
            'constraint' => 11,
            'default'    => 0,
        ],

        'status' => [
            'type'       => 'ENUM',
            'constraint' => ['active', 'inactive', 'graduated'],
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

    $this->forge->addKey('student_id', true);

    $this->forge->createTable('students');
}

public function down()
{
    $this->forge->dropTable('students');
}
}
