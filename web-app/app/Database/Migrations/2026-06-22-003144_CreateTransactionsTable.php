<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTransactionsTable extends Migration
{
    public function up()
{
    $this->forge->addField([

        'transaction_uuid' => [
            'type'       => 'CHAR',
            'constraint' => 36,
        ],

        'student_id' => [
            'type'       => 'VARCHAR',
            'constraint' => 20,
        ],

        'bottle_count' => [
            'type'       => 'INT',
            'constraint' => 11,
            'default'    => 0,
        ],

        'points_earned' => [
            'type'       => 'INT',
            'constraint' => 11,
            'default'    => 0,
        ],

        'sync_status' => [
            'type'       => 'ENUM',
            'constraint' => ['pending', 'uploading', 'synced', 'failed'],
            'default'    => 'pending',
        ],

        'session_started_at' => [
            'type' => 'DATETIME',
        ],

        'session_finished_at' => [
            'type' => 'DATETIME',
        ],

        'created_at' => [
            'type' => 'DATETIME',
            'null' => true,
        ],

    ]);

    $this->forge->addKey('transaction_uuid', true);

    $this->forge->addKey('student_id');

    $this->forge->addForeignKey(
        'student_id',
        'students',
        'student_id',
        'CASCADE',
        'CASCADE'
    );

    $this->forge->createTable('transactions');
}

public function down()
{
    $this->forge->dropTable('transactions', true);
}
}
