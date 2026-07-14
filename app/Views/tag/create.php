<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h2>Tambah Tag</h2>

<form action="/tag/store" method="post">

    <div class="mb-3">

        <label>Nama Tag</label>

        <input
            type="text"
            name="tag_name"
            class="form-control">

    </div>

    <button class="btn btn-success">
        Simpan
    </button>

</form>

<?= $this->endSection() ?>