<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">


<h2 class="fw-bold">

    🍜 Data Kuliner

</h2>

<a href="/culinary/create"
   class="btn btn-warning">

    <i class="bi bi-plus-circle"></i>
    Tambah Kuliner

</a>


</div>

<form method="get"
      action="/culinary"
      class="card shadow-sm border-0 p-3 mb-4">


<div class="row g-2">

    <div class="col-md-5">

        <input
            type="text"
            name="keyword"
            class="form-control"
            placeholder="Cari kuliner..."
            value="<?= $_GET['keyword'] ?? '' ?>">

    </div>

    <div class="col-md-4">

        <select
            name="category"
            class="form-control">

            <option value="">
                Semua Kategori
            </option>

            <?php foreach($categories as $category): ?>

            <option
                value="<?= $category['id'] ?>"
                <?= (($_GET['category'] ?? '') == $category['id']) ? 'selected' : '' ?>>

                <?= $category['category_name'] ?>

            </option>

            <?php endforeach ?>

        </select>

    </div>

    <div class="col-md-3">

        <button
            type="submit"
            class="btn btn-warning w-100">

            <i class="bi bi-search"></i>
            Cari

        </button>

    </div>

</div>


</form>

<div class="row">

<?php foreach($culinaries as $row): ?>

<div class="col-md-4 mb-4">


<div class="card shadow h-100">

    <div class="card-body">

        <h4 class="card-title">

            <?= $row['name'] ?>

        </h4>

        <p class="text-muted mb-2">

            <i class="bi bi-tag"></i>

            <?= $row['category_name'] ?>

        </p>

        <div class="mb-3">

            <?php if($row['status']=='approved'): ?>

            <span class="badge bg-success">

                Approved

            </span>

            <?php elseif($row['status']=='pending'): ?>

            <span class="badge bg-warning text-dark">

                Pending

            </span>

            <?php elseif($row['status']=='rejected'): ?>

            <span class="badge bg-danger">

                Rejected

            </span>

            <?php endif ?>

        </div>

        <a
            href="/culinary/detail/<?= $row['id'] ?>"
            class="btn btn-primary btn-sm">

            <i class="bi bi-eye"></i>
            Detail

        </a>

        <?php if(session()->get('role_id') == 1): ?>

        <a
            href="/culinary/approve/<?= $row['id'] ?>"
            class="btn btn-success btn-sm">

            <i class="bi bi-check-circle"></i>
            Approve

        </a>

        <a
            href="/culinary/reject/<?= $row['id'] ?>"
            class="btn btn-danger btn-sm">

            <i class="bi bi-x-circle"></i>
            Reject

        </a>

        <?php endif ?>

    </div>

</div>


</div>

<?php endforeach ?>

</div>

<?php if(empty($culinaries)): ?>

<div class="alert alert-info">


Tidak ada data kuliner ditemukan.


</div>

<?php endif ?>

<?= $this->endSection() ?>
