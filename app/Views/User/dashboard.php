<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h2>Dashboard User</h2>

<div class="alert alert-success">

Selamat datang
<?= session()->get('fullname') ?>

</div>

<?= $this->endSection() ?>