<?php

namespace App\Controllers;

use App\Models\FavoriteModel;

class Favorite extends BaseController
{
    protected $favorite;

    public function __construct()
    {
        $this->favorite = new FavoriteModel();
    }

    public function store()
    {
        $userId = session()->get('user_id');

        $culinaryId =
            $this->request->getPost('culinary_id');

        $exist = $this->favorite
            ->where('user_id', $userId)
            ->where('culinary_id', $culinaryId)
            ->first();

        if(!$exist)
        {
            $this->favorite->save([
                'user_id' => $userId,
                'culinary_id' => $culinaryId
            ]);
        }

        return redirect()->back();
    }

    public function delete($id)
    {
        $this->favorite->delete($id);

        return redirect()->back();
    }

    public function index()
{
    $favorites = $this->favorite
        ->select('favorites.*, culinaries.name')
        ->join(
            'culinaries',
            'culinaries.id = favorites.culinary_id'
        )
        ->where(
            'favorites.user_id',
            session()->get('user_id')
        )
        ->findAll();

    return view(
        'favorite/index',
        [
            'favorites' => $favorites
        ]
    );
}
}