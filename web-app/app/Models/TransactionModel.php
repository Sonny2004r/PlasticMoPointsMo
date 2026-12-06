<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionModel extends Model
{
    protected $table      = 'transactions';
    protected $primaryKey = 'transaction_uuid';
    protected $returnType = 'array';

    protected $allowedFields = [
        'transaction_uuid',
        'session_id',
        'student_id',
        'bottle_count',
        'points_earned',
        'has_invalid_items',
        'invalid_item_count',
        'sync_status',
        'session_started_at',
        'session_finished_at',
        'created_at',
        'updated_at'  // Added for future use
    ];

    // ✅ Enable automatic timestamps
     // ALTER TABLE `transactions` ADD `updated_at` DATETIME NULL DEFAULT NULL AFTER `created_at`;
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
}