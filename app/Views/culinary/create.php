<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<link
rel="stylesheet"
href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>

<h2>Tambah Kuliner</h2>

<form
action="/culinary/store"
method="post"
enctype="multipart/form-data">

<div class="mb-3">

<label>Nama Kuliner</label>

<input
type="text"
name="name"
class="form-control">

</div>

<div class="mb-3">

<label>Kategori</label>

<select
name="category_id"
class="form-control">

<option value="">
Pilih Kategori
</option>

<?php foreach($categories as $cat): ?>

<option value="<?= $cat['id'] ?>">
<?= $cat['category_name'] ?>
</option>

<?php endforeach ?>

</select>

</div>

<div class="mb-3">

<label>Alamat</label>

<textarea
name="address"
class="form-control"></textarea>

</div>

<div class="mb-3">

<label>Deskripsi</label>

<textarea
name="description"
class="form-control"></textarea>

</div>

<div class="mb-3">

<label>Latitude</label>

<input
type="text"
id="latitude"
name="latitude"
class="form-control"
readonly>

</div>

<div class="mb-3">

<label>Longitude</label>

<input
type="text"
id="longitude"
name="longitude"
class="form-control"
readonly>

</div>

<button
type="button"
id="btnCariKoordinat"
class="btn btn-warning mb-4">

Cari Koordinat

</button>

<div class="mb-4">

<label class="form-label">
Preview Lokasi
</label>

<div id="map"></div>

</div>

<div class="mb-3">

<label>Foto Kuliner (Maksimal 3 Foto)</label>

<input
type="file"
name="photos[]"
class="form-control"
multiple
accept="image/*">

<small class="text-muted">
Bisa memilih hingga 3 foto sekaligus
</small>

</div>

<button class="btn btn-success">
Simpan
</button>

</form>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<script>

document.addEventListener('DOMContentLoaded', function(){

    let map = L.map('map').setView(
        [-6.990399,110.422910],
        13
    );

    L.tileLayer(
        'https://tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            maxZoom:19
        }
    ).addTo(map);

    let marker = L.marker(
        [-6.990399,110.422910]
    ).addTo(map);

    document
    .getElementById('btnCariKoordinat')
    .addEventListener('click', function(){

        let address =
        document.querySelector(
            '[name="address"]'
        ).value;

        if(address == '')
        {
            alert('Masukkan alamat terlebih dahulu');
            return;
        }

        fetch('<?= base_url('culinary/geocode') ?>', {

            method:'POST',

            headers:{
                'Content-Type':
                'application/x-www-form-urlencoded'
            },

            body:
            'address=' +
            encodeURIComponent(address)

        })

        .then(response => response.json())

        .then(data => {

            console.log(data);

            if(data.error)
            {
                alert(data.error);
                return;
            }

            if(data.length > 0)
            {
                document.getElementById(
                    'latitude'
                ).value = data[0].lat;

                document.getElementById(
                    'longitude'
                ).value = data[0].lon;

                map.setView(
                    [
                        data[0].lat,
                        data[0].lon
                    ],
                    17
                );

                marker
                .setLatLng([
                    data[0].lat,
                    data[0].lon
                ])
                .bindPopup(address)
                .openPopup();
            }
            else
            {
                alert(
                    'Alamat tidak ditemukan'
                );
            }

        })

        .catch(error => {

            console.log(error);

            alert(
                'Terjadi kesalahan saat mencari koordinat'
            );

        });

    });

});

</script>

<style>

#map{
    width:100%;
    height:450px;
    border-radius:10px;
    border:1px solid #ddd;
    margin-top:10px;
    margin-bottom:20px;
}

</style>

<?= $this->endSection() ?>