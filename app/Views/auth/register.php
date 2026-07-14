<!DOCTYPE html>

<html lang="id">
<head>

<meta charset="UTF-8">

<title>Register Sentoliner</title>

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

    .register-card{
        width:100%;
        max-width:500px;
        border:none;
        border-radius:20px;
        overflow:hidden;
        box-shadow:0 10px 30px rgba(0,0,0,.15);
    }

    .register-header{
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

    .btn-register{
        background:#FFC107;
        border:none;
        color:black;
        font-weight:600;
    }

    .btn-register:hover{
        background:#e0aa00;
        color:black;
    }

</style>

</head>
<body>

<div class="card register-card">

<div class="register-header">

    <div class="brand">

        🍜 SENTOLINER

    </div>

    <p class="mb-0 mt-2">

        Buat akun baru

    </p>

</div>

<div class="card-body p-4">

    <form action="/register/save"
          method="post">

        <div class="mb-3">

            <label class="form-label">

                <i class="bi bi-person-vcard"></i>
                Nama Lengkap

            </label>

            <input
                type="text"
                name="fullname"
                class="form-control"
                placeholder="Masukkan nama lengkap">

        </div>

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

        <div class="mb-3">

            <label class="form-label">

                <i class="bi bi-envelope"></i>
                Email

            </label>

            <input
                type="email"
                name="email"
                class="form-control"
                placeholder="Masukkan email">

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
            class="btn btn-register w-100">

            <i class="bi bi-person-plus"></i>
            Register

        </button>

    </form>

    <hr>

    <div class="text-center">

        Sudah punya akun?

        <a href="/login">

            Login

        </a>

    </div>

</div>

</div>

</body>
</html>
