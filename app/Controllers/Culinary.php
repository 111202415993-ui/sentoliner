<?php

namespace App\Controllers;

use App\Models\CulinaryModel;
use App\Models\CategoryModel;
use App\Models\CulinaryPhotoModel;
use App\Models\ReviewModel;
use App\Models\UserModel;
use App\Libraries\Waha;

class Culinary extends BaseController
{
    protected $culinary;
    protected $category;
    protected $photo;
    protected $review;

    public function __construct()
    {
        $this->culinary = new CulinaryModel();
        $this->category = new CategoryModel();
        $this->photo = new CulinaryPhotoModel();
        $this->review = new ReviewModel();
    }

    public function index()
{
    $builder = $this->culinary
        ->select('culinaries.*, categories.category_name')
        ->join(
            'categories',
            'categories.id = culinaries.category_id'
        );

    if(session()->get('role_id') != 1)
    {
        $builder->where(
            'culinaries.status',
            'approved'
        );
    }

    $keyword = $this->request->getGet('keyword');

    $category = $this->request->getGet('category');

    if($keyword)
    {
        $builder->like(
            'culinaries.name',
            $keyword
        );
    }

    if($category)
    {
        $builder->where(
            'culinaries.category_id',
            $category
        );
    }

    return view('culinary/index', [

        'title' => 'Data Kuliner',

        'culinaries' => $builder->findAll(),

        'categories' => $this->category->findAll()

    ]);
}

    public function create()
    {
        return view('culinary/create', [
            'title' => 'Tambah Kuliner',
            'categories' => $this->category->findAll()
        ]);
    }

    public function store()
{
    $validation = [
    'name' => 'required',
    'address' => 'required',
    'category_id' => 'required',
    'latitude' => 'required',
    'longitude' => 'required'
];

    if (!$this->validate($validation))
    {
        return redirect()
            ->back()
            ->withInput();
    }

    $this->culinary->insert([

        'category_id' =>
            $this->request->getPost('category_id'),

        'user_id' =>
            session()->get('user_id'),

        'name' =>
            $this->request->getPost('name'),

        'address' =>
            $this->request->getPost('address'),

        'description' =>
            $this->request->getPost('description'),

        'latitude' =>
            $this->request->getPost('latitude'),

        'longitude' =>
            $this->request->getPost('longitude'),

        'status' => 'pending'
    ]);

    $culinaryId = $this->culinary->getInsertID();

    $photos = $this->request->getFiles();

if(isset($photos['photos']))
{
    foreach($photos['photos'] as $photo)
    {
        if($photo->isValid())
        {
            $newName = $photo->getRandomName();

            $photo->move(
                ROOTPATH.'public/uploads/kuliner',
                $newName
            );

            service('image')
                ->withFile(
                    ROOTPATH.'public/uploads/kuliner/'.$newName
                )
                ->resize(
                    800,
                    800,
                    true,
                    'height'
                )
                ->save(
                    ROOTPATH.'public/uploads/kuliner/'.$newName
                );

            $this->photo->save([

                'culinary_id'=>$culinaryId,

                'photo'=>$newName

            ]);
        }
    }
}

    $culinaryId = $this->culinary->getInsertID();

    // upload foto nanti di sini

    return redirect()
        ->to('/culinary')
        ->with(
            'success',
            'Kuliner berhasil ditambahkan'
        );
    }

    public function detail($id)
{
    $culinary = $this->culinary->find($id);

    $photos = $this->photo
        ->where('culinary_id', $id)
        ->findAll();


    $reviews = $this->review
    ->select('reviews.*, users.fullname')
    ->join('users','users.id=reviews.user_id')
    ->where('culinary_id',$id)
    ->findAll();

    return view('culinary/detail',[
    'culinary' => $culinary,
    'photos' => $photos,
    'reviews' => $reviews
]);
}

public function geocode()
{
    $address = $this->request->getPost('address');

    try {

        $client = \Config\Services::curlrequest([
            'verify' => false
        ]);

        $response = $client->get(
            'https://nominatim.openstreetmap.org/search',
            [
                'query' => [
                    'q' => $address,
                    'format' => 'json',
                    'limit' => 5
                ],
                'headers' => [
                    'User-Agent' => 'Sentoliner/1.0'
                ]
            ]
        );

        return $this->response->setJSON(
            json_decode(
                $response->getBody(),
                true
            )
        );

    } catch (\Exception $e) {

        return $this->response->setJSON([
            'error' => $e->getMessage()
        ]);
    }
}
public function approve($id)
{
    $kuliner = $this->culinary->find($id);

    $userModel = new UserModel();

    $user = $userModel->find(
        $kuliner['user_id']
    );

    $this->culinary->update($id, [
        'status' => 'approved'
    ]);

    if (!empty($user['phone'])) {

        $waha = new Waha();

        $result = $waha->sendText(
            $user['phone'],
            'Halo ' . $user['fullname'] .
            ', kuliner "' .
            $kuliner['name'] .
            '" telah disetujui oleh admin Sentoliner.'
        );
    }

    return redirect()
        ->to('/culinary')
        ->with(
            'success',
            'Kuliner berhasil diapprove'
        );
}

public function reject($id)
{
    $kuliner = $this->culinary->find($id);

    $userModel = new \App\Models\UserModel();

    $user = $userModel->find(
        $kuliner['user_id']
    );

    $this->culinary->update($id, [
        'status' => 'rejected'
    ]);

    if (!empty($user['phone'])) {

        $waha = new \App\Libraries\Waha();

        $waha->sendText(
    $user['phone'],
    "Halo {$user['fullname']},\n\n" .
    "Kuliner '{$kuliner['name']}' belum dapat disetujui oleh admin Sentoliner.\n" .
    "Silakan periksa kembali data yang Anda masukkan dan lakukan perbaikan jika diperlukan.\n\n" .
    "Terima kasih."
);
    }

    return redirect()
        ->to('/culinary')
        ->with(
            'success',
            'Kuliner berhasil direject'
        );
}

}

