<?php

namespace App\Controllers;

use App\Models\CategoryModel;

class Category extends BaseController
{
    protected $category;

    public function __construct()
    {
        $this->category = new CategoryModel();
    }

    public function index()
    {
        return view('category/index',[
            'title'=>'Kategori',
            'categories'=>$this->category->findAll()
        ]);
    }

    public function create()
    {
        return view('category/create',[
            'title'=>'Tambah Kategori'
        ]);
    }

    public function store()
    {
        $this->validate([
            'category_name'=>'required'
        ]);

        $this->category->save([
            'category_name'=>$this->request->getPost('category_name'),
            'icon'=>$this->request->getPost('icon')
        ]);

        return redirect()
            ->to('/category')
            ->with('success','Kategori berhasil ditambahkan');
    }

    public function edit($id)
    {
        return view('category/edit',[
            'title'=>'Edit Kategori',
            'category'=>$this->category->find($id)
        ]);
    }

    public function update($id)
    {
        $this->category->update($id,[
            'category_name'=>$this->request->getPost('category_name'),
            'icon'=>$this->request->getPost('icon')
        ]);

        return redirect()
            ->to('/category')
            ->with('success','Kategori berhasil diubah');
    }

    public function delete($id)
    {
        $this->category->delete($id);

        return redirect()
            ->to('/category')
            ->with('success','Kategori berhasil dihapus');
    }
}