<?php

namespace App\Controllers\Admin;


use App\Controllers\BaseController;

use App\Models\UserModel;
use App\Models\CulinaryModel;
use App\Models\ReviewModel;
use App\Models\FavoriteModel;

class Dashboard extends BaseController
{
    public function index()
{
    $userModel = new UserModel();
    $culinaryModel = new CulinaryModel();
    $reviewModel = new ReviewModel();
    $favoriteModel = new FavoriteModel();

    return view('admin/dashboard',[

        'title'=>'Dashboard Admin',

        'totalUser' =>
            $userModel->countAll(),

        'totalKuliner' =>
            $culinaryModel->countAll(),

        'totalReview' =>
            $reviewModel->countAll(),

        'totalFavorite' =>
            $favoriteModel->countAll(),

        'totalPending' =>
            $culinaryModel
                ->where('status','pending')
                ->countAllResults()

    ]);
}
}