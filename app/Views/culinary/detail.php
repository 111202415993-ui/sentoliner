<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="card shadow border-0 mb-4">

```
<div class="card-body">

    <h1 class="fw-bold">

        🍜 <?= $culinary['name'] ?>

    </h1>

    <p class="text-muted">

        <i class="bi bi-geo-alt-fill"></i>
        <?= $culinary['address'] ?>

    </p>

    <form
        action="/favorite/store"
        method="post">

        <input
            type="hidden"
            name="culinary_id"
            value="<?= $culinary['id'] ?>">

        <button
            type="submit"
            class="btn btn-danger">

            ❤️ Tambah Favorit

        </button>

    </form>

</div>
```

</div>

<div class="card shadow border-0 mb-4">

```
<div class="card-body">

    <h3 class="mb-3">

        📸 Galeri Kuliner

    </h3>

    <div class="row">

        <?php foreach($photos as $photo): ?>

        <div class="col-md-4 mb-3">

            <img
                src="/uploads/kuliner/<?= $photo['photo'] ?>"
                class="img-fluid rounded shadow-sm"
                style="
                    height:250px;
                    width:100%;
                    object-fit:cover;
                ">

        </div>

        <?php endforeach ?>

    </div>

</div>
```

</div>

<div class="card shadow border-0 mb-4">

```
<div class="card-body">

    <h3 class="mb-3">

        📍 Lokasi Kuliner

    </h3>

    <div
        id="map"
        style="
            height:450px;
            border-radius:15px;
        ">
    </div>

</div>
```

</div>

<div class="card shadow border-0 mb-4">

```
<div class="card-body">

    <h3 class="mb-4">

        ⭐ Tambah Review

    </h3>

    <?php if(session()->get('isLoggedIn')): ?>

    <form
        action="/review/store"
        method="post">

        <input
            type="hidden"
            name="culinary_id"
            value="<?= $culinary['id'] ?>">

        <div class="mb-3">

            <label class="form-label">

                Rating

            </label>

            <select
                name="rating"
                class="form-control"
                required>

                <option value="">
                    Pilih Rating
                </option>

                <option value="1">⭐ 1</option>
                <option value="2">⭐⭐ 2</option>
                <option value="3">⭐⭐⭐ 3</option>
                <option value="4">⭐⭐⭐⭐ 4</option>
                <option value="5">⭐⭐⭐⭐⭐ 5</option>

            </select>

        </div>

        <div class="mb-3">

            <label class="form-label">

                Review

            </label>

            <textarea
                name="review"
                class="form-control"
                rows="4"
                required></textarea>

        </div>

        <button
            type="submit"
            class="btn btn-warning">

            Kirim Review

        </button>

    </form>

    <?php else: ?>

    <div class="alert alert-info">

        Login terlebih dahulu untuk memberikan review.

    </div>

    <?php endif; ?>

</div>
```

</div>

<div class="card shadow border-0">

```
<div class="card-body">

    <h3 class="mb-4">

        💬 Review Pengunjung

    </h3>

    <?php if(empty($reviews)): ?>

    <div class="alert alert-secondary">

        Belum ada review.

    </div>

    <?php endif; ?>

    <?php foreach($reviews as $review): ?>

    <div class="card mb-3">

        <div class="card-body">

            <h5>

                <i class="bi bi-person-circle"></i>

                <?= esc($review['fullname']) ?>

            </h5>

            <p class="text-warning">

                <?= str_repeat('⭐', $review['rating']) ?>

            </p>

            <p>

                <?= esc($review['review']) ?>

            </p>

        </div>

    </div>

    <?php endforeach; ?>

</div>
```

</div>

<link
rel="stylesheet"
href="https://unpkg.com/leaflet/dist/leaflet.css"/>

<script
src="https://unpkg.com/leaflet/dist/leaflet.js">
</script>

<script>

var map = L.map('map').setView(
[
<?= $culinary['latitude'] ?>,
<?= $culinary['longitude'] ?>
],
15
);

L.tileLayer(
'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
{
    attribution:
    '&copy; OpenStreetMap'
}
).addTo(map);

L.marker(
[
<?= $culinary['latitude'] ?>,
<?= $culinary['longitude'] ?>
]
)
.addTo(map)
.bindPopup(
'<?= addslashes($culinary['name']) ?>'
)
.openPopup();

</script>

<?= $this->endSection() ?>
