<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddInvalidItemsToTransactions extends Migration
{
    public function up()
    {
        // Add columns to transactions table
        $transactionFields = [
            'has_invalid_items' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
                'after'      => 'points_earned',
            ],
            'invalid_item_count' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
                'after'      => 'has_invalid_items',
            ],
        ];
        $this->forge->addColumn('transactions', $transactionFields);

        // Add columns to transaction_sessions table
        $sessionFields = [
            'has_invalid_items' => [
                'type'       => 'TINYINT',
                'constraint' => 1,
                'default'    => 0,
                'after'      => 'points',
            ],
            'invalid_item_count' => [
                'type'       => 'INT',
                'constraint' => 11,
                'default'    => 0,
                'after'      => 'has_invalid_items',
            ],
        ];
        $this->forge->addColumn('transaction_sessions', $sessionFields);
    }

    public function down()
    {
        $this->forge->dropColumn('transactions', ['has_invalid_items', 'invalid_item_count']);
        $this->forge->dropColumn('transaction_sessions', ['has_invalid_items', 'invalid_item_count']);
    }
}
