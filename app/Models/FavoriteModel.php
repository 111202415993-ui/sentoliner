<?php

namespace App\Models;

use CodeIgniter\Model;

class FavoriteModel extends Model
{
    protected $table = 'favorites';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'user_id',
        'culinary_id'
    ];

    protected $useTimestamps = false;
}