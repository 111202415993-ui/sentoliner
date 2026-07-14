<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h2>Dashboard Admin</h2>

<div class="alert alert-warning">

Selamat datang Admin
<?= session()->get('fullname') ?>

</div>

<div class="row">

<div class="col-md-3">

<div class="card">

<div class="card-body">

Total Kuliner

<h3><?= $totalKuliner ?></h3>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

Total User

<h3><?= $totalUser ?></h3>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

Review

<h3><?= $totalReview ?></h3>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

Favorit

<h3><?= $totalFavorite ?></h3>

</div>

</div>

</div>

<div class="col-md-3">

<div class="card">

<div class="card-body">

Pending

<h3><?= $totalPending ?></h3>

</div>

</div>

</div>

</div>

<?= $this->endSection() ?>