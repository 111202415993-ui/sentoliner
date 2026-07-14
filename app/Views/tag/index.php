<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h2>Tag</h2>

<a href="/tag/create" class="btn btn-warning mb-3">
    Tambah Tag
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
            <th>Nama Tag</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>

    <?php foreach($tags as $tag) : ?>

        <tr>
            <td><?= $tag['id'] ?></td>
            <td><?= $tag['tag_name'] ?></td>

            <td>

                <a href="/tag/edit/<?= $tag['id'] ?>"
                   class="btn btn-primary btn-sm">
                    Edit
                </a>

                <a href="/tag/delete/<?= $tag['id'] ?>"
                   class="btn btn-danger btn-sm">
                    Hapus
                </a>

            </td>
        </tr>

    <?php endforeach ?>

    </tbody>

</table>

<?= $this->endSection() ?>