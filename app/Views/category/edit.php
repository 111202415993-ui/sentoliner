<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h2>Edit Kategori</h2>

<form
action="/category/update/<?= $category['id'] ?>"
method="post">

<div class="mb-3">

<label>Nama Kategori</label>

<input
type="text"
name="category_name"
value="<?= $category['category_name'] ?>"
class="form-control">

</div>

<div class="mb-3">

<label>Icon</label>

<input
type="text"
name="icon"
value="<?= $category['icon'] ?>"
class="form-control">

</div>

<button class="btn btn-primary">

Update

</button>

</form>

<?= $this->endSection() ?>