<?php

namespace App\Models;

use CodeIgniter\Model;

class ReviewModel extends Model
{
    protected $table = 'reviews';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'culinary_id',
        'user_id',
        'rating',
        'review'
    ];

    protected $useTimestamps = false;
}