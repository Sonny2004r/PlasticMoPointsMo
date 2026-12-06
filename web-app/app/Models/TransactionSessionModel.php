<?php

namespace App\Models;

use CodeIgniter\Model;

class TransactionSessionModel extends Model
{
    protected $table = 'transaction_sessions';

    protected $primaryKey = 'session_id';

    protected $returnType = 'array';

    protected $useAutoIncrement = true;

    protected $allowedFields = [
        'student_id',
        'status',
        'bottle_count',
        'points',
        'has_invalid_items',
        'invalid_item_count'
    ];

    protected $useTimestamps = false;
}