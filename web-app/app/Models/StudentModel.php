<?php

namespace App\Models;

use CodeIgniter\Model;

class StudentModel extends Model
{
    protected $table = 'students';

    protected $primaryKey = 'student_id';

    protected $useAutoIncrement = false;

    protected $returnType = 'array';

    protected $allowedFields = [
        'student_id',
        'first_name',
        'middle_name',
        'last_name',
        'course',
        'year_level',
        'section',
        'academic_year',      
        'enrollment_status',    
        'email',
        'student_photo',
        'points_balance',
        'status'
    ];

    protected $useTimestamps = false;
}