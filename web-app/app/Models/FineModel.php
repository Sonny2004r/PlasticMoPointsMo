<?php

namespace App\Models;

use CodeIgniter\Model;

class FineModel extends Model
{
    protected $table = 'fines';

    protected $primaryKey = 'fine_id';

    protected $returnType = 'array';

    protected $allowedFields = [
        'fine_name',
        'event_date',
        'event_type',
        'required_points',
        'status',
        'created_at',
        'updated_at'
    ];
}   