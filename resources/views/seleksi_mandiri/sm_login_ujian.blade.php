<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Peserta Ujian - ITH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa; /* Latar belakang abu-abu muda */
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .login-box {
            background-color: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            width: 100%;
        }
        .logo-container {
            text-align: center;
            margin-bottom: 25px;
        }
        .logo-text {
            font-size: 1.1rem;
            font-weight: 500;
            color: #343a40;
        }
        .form-control {
            padding: 12px;
            border-radius: 6px;
        }
        .btn-login {
            background-color: #007bff; /* Biru Bootstrap standar */
            border-color: #007bff;
            padding: 10px 0;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        .btn-login:hover {
            background-color: #0056b3;
            border-color: #0056b3;
        }
    </style>
</head>
<body>

<div class="login-box">

    <div class="logo-container">
        <img src="path/to/ith_logo.png" alt="ITH Logo" width="50" class="mb-2">
        <p class="logo-text mb-4">
            Institut Teknologi Bacharuddin Jusuf Habibie
        </p>
    </div>

    <h2 class="text-center mb-4 fw-bold">LOGIN PESERTA UJIAN</h2>
    <p class="text-center text-muted mb-4">Masukkan nomor peserta UTBK-Mandiri dan password Anda.</p>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="nomor_peserta" class="form-label fw-bold">Nomor peserta UTBK-Mandiri</label>
            <input type="text"
                   class="form-control"
                   id="nomor_peserta"
                   name="nomor_peserta"
                   placeholder="Masukkan nomor peserta UTBK-MANDIRI Anda"
                   required autofocus>
        </div>

        <div class="mb-4">
            <label for="password" class="form-label fw-bold">Password</label>
            <input type="password"
                   class="form-control"
                   id="password"
                   name="password"
                   required>
        </div>

        <button type="submit" class="btn btn-primary btn-login w-100">
            LOGIN
        </button>
    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
