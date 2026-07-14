<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h2>Tambah Kategori</h2>

<form
action="/culinary/store"
method="post"
enctype="multipart/form-data">

<div class="mb-3">

<label>Nama Kategori</label>

<input
type="text"
name="category_name"
class="form-control">

</div>

<div class="mb-3">

<label>Icon Bootstrap</label>

<input
type="text"
name="icon"
class="form-control">

</div>

<button class="btn btn-success">

Simpan

</button>

</form>

<div class="mb-3">

    <label>Foto Kuliner (Maksimal 3 Foto)</label>

    <input
        type="file"
        name="photos[]"
        class="form-control"
        multiple
        accept="image/*">

</div>

<?= $this->endSection() ?>