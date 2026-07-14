<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\CategoryModel;

class CategoryApi extends BaseController
{
    protected $category;

    public function __construct()
    {
        $this->category = new CategoryModel();
    }

    // Menampilkan semua kategori
    public function index()
    {
        return $this->response->setJSON(
            $this->category->findAll()
        );
    }

    // Menampilkan detail kategori
    public function detail($id)
    {
        return $this->response->setJSON(
            $this->category->find($id)
        );
    }
}