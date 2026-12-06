<?php

namespace App\Models;

use CodeIgniter\Model;

class CapturedImageModel extends Model
{
    protected $table = 'captured_images';
    protected $primaryKey = 'image_id';

    protected $returnType = 'array';

    protected $allowedFields = [
        'transaction_uuid',
        'image_path',
        'review_status',
        'captured_at',
        'created_at'
    ];
}