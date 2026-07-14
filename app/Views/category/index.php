<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h2>Kategori</h2>

<a href="/category/create"
class="btn btn-warning mb-3">

Tambah Kategori

</a>

<?php if(session()->getFlashdata('success')) : ?>

<div class="alert alert-success">

<?= session()->getFlashdata('success') ?>

</div>

<?php endif ?>

<table class="table table-bordered">

<thead>

<tr>

<th>ID</th>
<th>Nama</th>
<th>Icon</th>
<th>Aksi</th>

</tr>

</thead>

<tbody>

<?php foreach($categories as $category): ?>

<tr>

<td><?= $category['id'] ?></td>

<td><?= $category['category_name'] ?></td>

<td><?= $category['icon'] ?></td>

<td>

<a href="/category/edit/<?= $category['id'] ?>"
class="btn btn-primary btn-sm">

Edit

</a>

<a href="/category/delete/<?= $category['id'] ?>"
class="btn btn-danger btn-sm">

Hapus

</a>

</td>

</tr>

<?php endforeach ?>

</tbody>

</table>

<?= $this->endSection() ?>