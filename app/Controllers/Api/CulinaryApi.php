<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\CulinaryModel;

class CulinaryApi extends BaseController
{
    protected $culinary;

    public function __construct()
    {
        $this->culinary = new CulinaryModel();
    }

    // Menampilkan seluruh data kuliner
    public function index()
    {
        $data = $this->culinary->findAll();

        return $this->response->setJSON($data);
    }

    // Menampilkan detail satu kuliner
    public function detail($id)
    {
        $data = $this->culinary->find($id);

        return $this->response->setJSON($data);
    }
}