<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h2>❤️ Favorit Saya</h2>

<table class="table">

    <thead>

        <tr>
            <th>Nama Kuliner</th>
            <th>Aksi</th>
        </tr>

    </thead>

    <tbody>

    <?php foreach($favorites as $favorite): ?>

        <tr>

            <td>

                <?= $favorite['name'] ?>

            </td>

            <td>

                <a
                    href="/culinary/detail/<?= $favorite['culinary_id'] ?>"
                    class="btn btn-primary btn-sm">

                    Detail

                </a>

                <a
                    href="/favorite/delete/<?= $favorite['id'] ?>"
                    class="btn btn-danger btn-sm">

                    Hapus

                </a>

            </td>

        </tr>

    <?php endforeach ?>

    </tbody>

</table>

<?= $this->endSection() ?>