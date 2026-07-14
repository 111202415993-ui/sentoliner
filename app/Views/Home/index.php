<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container">

<!-- Hero Section -->
<div class="p-5 mb-5 text-center bg-light rounded-4 shadow">

    <h1 class="display-4 fw-bold text-warning">
        🍜 SENTOLINER
    </h1>

    <p class="lead">
        Platform pencarian kuliner dan jajanan terbaik
        di Kota Semarang.
    </p>

    <p class="text-muted">
        Temukan makanan favorit, lihat lokasi,
        baca review pengguna, dan simpan kuliner favoritmu.
    </p>

    <a href="<?= base_url('culinary') ?>"
       class="btn btn-sentoliner btn-lg mt-2">
        Jelajahi Kuliner
    </a>

</div>

<!-- Fitur -->
<div class="row g-4 mb-5">

    <div class="col-md-4">

        <div class="card border-0 shadow h-100">

            <div class="card-body text-center">

                <h1>🍔</h1>

                <h4>Kategori Kuliner</h4>

                <p class="text-muted">
                    Cari makanan berdasarkan kategori
                    seperti makanan berat, minuman,
                    dessert, dan jajanan.
                </p>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card border-0 shadow h-100">

            <div class="card-body text-center">

                <h1>⭐</h1>

                <h4>Review Pengguna</h4>

                <p class="text-muted">
                    Baca pengalaman pengguna lain
                    sebelum mengunjungi tempat kuliner.
                </p>

            </div>

        </div>

    </div>

    <div class="col-md-4">

        <div class="card border-0 shadow h-100">

            <div class="card-body text-center">

                <h1>📍</h1>

                <h4>Peta Lokasi</h4>

                <p class="text-muted">
                    Temukan lokasi kuliner secara realtime
                    menggunakan peta interaktif.
                </p>

            </div>

        </div>

    </div>

</div>

<!-- Statistik -->
<div class="row text-center mb-5">

    <div class="col-md-3">
        <div class="card shadow border-0">
            <div class="card-body">
                <h2 class="text-primary">100+</h2>
                <p>Kuliner</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow border-0">
            <div class="card-body">
                <h2 class="text-success">50+</h2>
                <p>Kategori</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow border-0">
            <div class="card-body">
                <h2 class="text-warning">500+</h2>
                <p>Review</p>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card shadow border-0">
            <div class="card-body">
                <h2 class="text-danger">1000+</h2>
                <p>Pengguna</p>
            </div>
        </div>
    </div>

</div>

</div>

<?= $this->endSection() ?>
