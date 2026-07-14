<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h2>Edit Tag</h2>

<form action="/tag/update/<?= $tag['id'] ?>" method="post">

    <div class="mb-3">

        <label>Nama Tag</label>

        <input
            type="text"
            name="tag_name"
            value="<?= $tag['tag_name'] ?>"
            class="form-control">

    </div>

    <button class="btn btn-primary">
        Update
    </button>

</form>

<?= $this->endSection() ?>