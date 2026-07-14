<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\ReviewModel;

class ReviewApi extends BaseController
{
    protected $review;

    public function __construct()
    {
        $this->review = new ReviewModel();
    }

    // Semua Review
    public function index()
    {
        $data = $this->review
            ->select('reviews.*, users.fullname, culinaries.name AS culinary_name')
            ->join('users', 'users.id = reviews.user_id')
            ->join('culinaries', 'culinaries.id = reviews.culinary_id')
            ->findAll();

        return $this->response->setJSON($data);
    }

    // Detail Review
    public function detail($id)
    {
        $data = $this->review
            ->select('reviews.*, users.fullname, culinaries.name AS culinary_name')
            ->join('users', 'users.id = reviews.user_id')
            ->join('culinaries', 'culinaries.id = reviews.culinary_id')
            ->where('reviews.id', $id)
            ->first();

        return $this->response->setJSON($data);
    }
}