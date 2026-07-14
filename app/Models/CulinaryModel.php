<?php

namespace App\Models;

use CodeIgniter\Model;

class CulinaryModel extends Model
{
    protected $table = 'culinaries';

    protected $primaryKey = 'id';

    protected $allowedFields = [

        'category_id',
        'user_id',

        'name',
        'address',
        'description',

        'latitude',
        'longitude',

        'avg_rating',

        'status'
    ];
}