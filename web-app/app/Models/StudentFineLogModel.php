<?php

namespace App\Models;

use CodeIgniter\Model;

class StudentFineLogModel extends Model
{
    protected $table      = 'student_fine_logs';
    protected $primaryKey = 'log_id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'student_fine_id',
        'student_id',
        'action',
        'old_values',
        'new_values',
        'admin_id',
        'admin_username',
        'ip_address',
        'created_at'
    ];

    protected $useTimestamps = false;
}