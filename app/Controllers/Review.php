<?php

namespace App\Controllers;

use App\Models\ReviewModel;

class Review extends BaseController
{
    protected $review;

    public function __construct()
    {
        $this->review = new ReviewModel();
    }

    public function store()
    {
        $this->review->save([

            'culinary_id' =>
                $this->request->getPost('culinary_id'),

            'user_id' =>
                session()->get('user_id'),

            'rating' =>
                $this->request->getPost('rating'),

            'review' =>
                $this->request->getPost('review')

        ]);

        return redirect()->back()
            ->with(
                'success',
                'Review berhasil ditambahkan'
            );
    }
}