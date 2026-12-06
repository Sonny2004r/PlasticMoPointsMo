<?php

namespace App\Models;

use CodeIgniter\Model;

class RedemptionModel extends Model
{
    protected $table = 'redemptions';
    protected $primaryKey = 'redemption_id';

    protected $returnType = 'array';

    protected $allowedFields = [
        'student_id',
        'fine_id',
        'points_used',
        'approved_by',
        'status',
        'remarks',
        'student_notified',
        'approved_at',
        'created_at'
    ];
}