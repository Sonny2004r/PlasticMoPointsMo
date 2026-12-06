<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateRedemptionsTable extends Migration
{
   public function up()
{
    $this->forge->addField([

        'redemption_id' => [
            'type'           => 'INT',
            'constraint'     => 11,
            'unsigned'       => true,
            'auto_increment' => true,
        ],

        'student_id' => [
            'type'       => 'VARCHAR',
            'constraint' => 20,
        ],

        'fine_id' => [
            'type'       => 'INT',
            'constraint' => 11,
            'unsigned'   => true,
        ],

        'points_used' => [
            'type'       => 'INT',
            'constraint' => 11,
            'default'    => 0,
        ],

        'approved_by' => [
            'type'       => 'INT',
            'constraint' => 11,
            'unsigned'   => true,
            'null'       => true,
        ],

        'status' => [
            'type'       => 'ENUM',
            'constraint' => ['pending', 'approved', 'rejected'],
            'default'    => 'pending',
        ],

        'remarks' => [
            'type' => 'TEXT',
            'null' => true,
        ],

        'approved_at' => [
            'type' => 'DATETIME',
            'null' => true,
        ],

        'created_at' => [
            'type' => 'DATETIME',
            'null' => true,
        ],
    ]);

    $this->forge->addKey('redemption_id', true);

    $this->forge->addKey('student_id');
    $this->forge->addKey('fine_id');
    $this->forge->addKey('approved_by');

    $this->forge->addForeignKey(
        'student_id',
        'students',
        'student_id',
        'CASCADE',
        'CASCADE'
    );

    $this->forge->addForeignKey(
        'fine_id',
        'fines',
        'fine_id',
        'CASCADE',
        'CASCADE'
    );

    $this->forge->addForeignKey(
        'approved_by',
        'admins',
        'id',
        'SET NULL',
        'CASCADE'
    );

    $this->forge->createTable('redemptions');
}

public function down()
{
    $this->forge->dropTable('redemptions', true);
}
}
