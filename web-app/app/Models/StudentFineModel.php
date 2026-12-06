<?php

namespace App\Models;

use CodeIgniter\Model;

class StudentFineModel extends Model
{
    protected $table = 'student_fines';
    protected $primaryKey = 'student_fine_id';
    protected $returnType = 'array';

    protected $allowedFields = [
        'student_id',
        'fine_id',
        'assigned_date',
        'required_points',
        'status',
        'remarks',
        'created_at',
        'updated_at'
    ];

    protected $useTimestamps = true;
}