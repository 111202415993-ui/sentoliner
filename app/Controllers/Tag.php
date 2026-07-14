<?php

namespace App\Controllers;

use App\Models\TagModel;

class Tag extends BaseController
{
    protected $tag;

    public function __construct()
    {
        $this->tag = new TagModel();
    }

    public function index()
    {
        return view('tag/index', [
            'title' => 'Tag',
            'tags'  => $this->tag->findAll()
        ]);
    }

    public function create()
    {
        return view('tag/create', [
            'title' => 'Tambah Tag'
        ]);
    }

    public function store()
    {
        $validation = [
            'tag_name' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Nama tag wajib diisi'
                ]
            ]
        ];

        if (!$this->validate($validation))
        {
            return redirect()->back()->withInput();
        }

        $this->tag->save([
            'tag_name' => $this->request->getPost('tag_name')
        ]);

        return redirect()
            ->to('/tag')
            ->with('success', 'Tag berhasil ditambahkan');
    }

    public function edit($id)
    {
        return view('tag/edit', [
            'title' => 'Edit Tag',
            'tag'   => $this->tag->find($id)
        ]);
    }

    public function update($id)
    {
        $this->tag->update($id, [
            'tag_name' => $this->request->getPost('tag_name')
        ]);

        return redirect()
            ->to('/tag')
            ->with('success', 'Tag berhasil diubah');
    }

    public function delete($id)
    {
        $this->tag->delete($id);

        return redirect()
            ->to('/tag')
            ->with('success', 'Tag berhasil dihapus');
    }
}