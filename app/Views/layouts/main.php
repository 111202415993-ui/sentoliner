<!DOCTYPE html>

<html lang="id">
<head>


<meta charset="UTF-8">

<title><?= $title ?? 'Sentoliner' ?></title>

<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

<style>

    body{
        background:#f5f7fb;
        min-height:100vh;
        display:flex;
        flex-direction:column;
    }

    .navbar-sentoliner{
        background:linear-gradient(
            135deg,
            #1E1E1E,
            #343a40
        );
        box-shadow:0 2px 10px rgba(0,0,0,.15);
    }

    .brand-yellow{
        color:#FFC107 !important;
        font-weight:700;
        font-size:26px;
        letter-spacing:1px;
    }

    .nav-link{
        transition:.3s;
    }

    .nav-link:hover{
        color:#FFC107 !important;
    }

    .btn-sentoliner{
        background:#FFC107;
        border:none;
        color:black;
        font-weight:600;
    }

    .btn-sentoliner:hover{
        background:#e0aa00;
        color:black;
    }

    .content-wrapper{
        flex:1;
    }

    .card{
        border:none;
        border-radius:15px;
    }

    footer{
        background:#1E1E1E;
        color:white;
        padding:25px;
        margin-top:50px;
    }

    .footer-title{
        color:#FFC107;
        font-weight:bold;
        font-size:20px;
    }

</style>


</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-sentoliner">

<div class="container">

<a class="navbar-brand brand-yellow"
href="/">

<i class="bi bi-shop"></i>
SENTOLINER

</a>

<button class="navbar-toggler"
type="button"
data-bs-toggle="collapse"
data-bs-target="#navbarNav">

<span class="navbar-toggler-icon"></span>

</button>

<div class="collapse navbar-collapse"
id="navbarNav">

<ul class="navbar-nav ms-auto align-items-center">

<li class="nav-item">

<a class="nav-link"
href="/">

<i class="bi bi-house"></i>
Beranda

</a>

</li>

<li class="nav-item">

<a class="nav-link"
href="/culinary">

<i class="bi bi-geo-alt"></i>
Kuliner

</a>

</li>

<?php if(!session()->get('isLoggedIn')) : ?>

<li class="nav-item">

<a class="nav-link"
href="/login">

<i class="bi bi-box-arrow-in-right"></i>
Login

</a>

</li>

<li class="nav-item">

<a class="btn btn-sentoliner ms-2"
href="/register">

Register

</a>

</li>

<?php endif ?>

<?php if(session()->get('isLoggedIn')) : ?>

<li class="nav-item">

<a class="nav-link"
href="/favorite">

❤️ Favorit

</a>

</li>

<li class="nav-item">

<span class="nav-link text-warning">

<i class="bi bi-person-circle"></i>

<?= session()->get('fullname') ?>

</span>

</li>

<?php if(session()->get('role_id') == 1) : ?>

<li class="nav-item">

<a class="nav-link"
href="/admin/dashboard">

<i class="bi bi-speedometer2"></i>
Dashboard

</a>

</li>

<?php endif ?>

<li class="nav-item">

<a class="btn btn-danger btn-sm ms-2"
href="/logout">

Logout

</a>

</li>

<?php endif ?>

</ul>

</div>

</div>

</nav>

<div class="content-wrapper">

<div class="container mt-4">

<?= $this->renderSection('content') ?>

</div>

</div>

<footer>

<div class="container text-center">

<div class="footer-title">

🍜 SENTOLINER

</div>

<p class="mb-1">

Platform Kuliner Kota Semarang

</p>

<small>

© 2026 Sentoliner.
All Rights Reserved.

</small>

</div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
