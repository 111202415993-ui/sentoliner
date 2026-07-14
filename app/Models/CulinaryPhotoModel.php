<?php

namespace App\Models;

use CodeIgniter\Model;

class CulinaryPhotoModel extends Model
{
    protected $table = 'culinary_photos';

    protected $primaryKey = 'id';

    protected $allowedFields = [
        'culinary_id',
        'photo'
    ];
}