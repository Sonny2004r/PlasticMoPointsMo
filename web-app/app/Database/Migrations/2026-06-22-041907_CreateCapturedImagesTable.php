<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateCapturedImagesTable extends Migration
{
    public function up()
{
    $this->forge->addField([

        'image_id' => [
            'type'           => 'INT',
            'constraint'     => 11,
            'unsigned'       => true,
            'auto_increment' => true,
        ],

        'transaction_uuid' => [
            'type'       => 'CHAR',
            'constraint' => 36,
        ],

        'image_path' => [
            'type'       => 'VARCHAR',
            'constraint' => 255,
        ],

        'review_status' => [
            'type'       => 'ENUM',
            'constraint' => ['pending', 'reviewed', 'flagged'],
            'default'    => 'pending',
        ],

        'captured_at' => [
            'type' => 'DATETIME',
        ],

        'created_at' => [
            'type' => 'DATETIME',
            'null' => true,
        ],
    ]);

    $this->forge->addKey('image_id', true);

    $this->forge->addKey('transaction_uuid');

    $this->forge->addForeignKey(
        'transaction_uuid',
        'transactions',
        'transaction_uuid',
        'CASCADE',
        'CASCADE'
    );

    $this->forge->createTable('captured_images');
}

public function down()
{
    $this->forge->dropTable('captured_images', true);
}
}
