<!DOCTYPE html>

<html lang="id">
<head>

<meta charset="UTF-8">

<title>Login Sentoliner</title>

<meta name="viewport"
      content="width=device-width, initial-scale=1">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet">

<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
      rel="stylesheet">

<style>

    body{
        background:linear-gradient(
            135deg,
            #FFC107,
            #FFF3CD
        );
        min-height:100vh;
        display:flex;
        justify-content:center;
        align-items:center;
    }

    .login-card{
        width:100%;
        max-width:450px;
        border:none;
        border-radius:20px;
        overflow:hidden;
        box-shadow:0 10px 30px rgba(0,0,0,.15);
    }

    .login-header{
        background:#1E1E1E;
        color:white;
        text-align:center;
        padding:25px;
    }

    .brand{
        color:#FFC107;
        font-size:28px;
        font-weight:bold;
    }

    .btn-login{
        background:#FFC107;
        border:none;
        font-weight:600;
    }

    .btn-login:hover{
        background:#e0aa00;
    }

</style>

</head>
<body>

<div class="card login-card">

<div class="login-header">

    <div class="brand">

        🍜 SENTOLINER

    </div>

    <p class="mb-0 mt-2">

        Login ke akun Anda

    </p>

</div>

<div class="card-body p-4">

    <?php if(session()->getFlashdata('error')) : ?>

    <div class="alert alert-danger">

        <?= session()->getFlashdata('error') ?>

    </div>

    <?php endif ?>

    <form action="/authenticate" method="post">

        <div class="mb-3">

            <label class="form-label">

                <i class="bi bi-person"></i>
                Username

            </label>

            <input
                type="text"
                name="username"
                class="form-control"
                placeholder="Masukkan username">

        </div>

        <div class="mb-4">

            <label class="form-label">

                <i class="bi bi-lock"></i>
                Password

            </label>

            <input
                type="password"
                name="password"
                class="form-control"
                placeholder="Masukkan password">

        </div>

        <button
            class="btn btn-login w-100">

            <i class="bi bi-box-arrow-in-right"></i>
            Login

        </button>

    </form>

    <hr>

    <div class="text-center">

        Belum punya akun?

        <a href="/register">

            Register

        </a>

    </div>

</div>

</div>

</body>
</html>
