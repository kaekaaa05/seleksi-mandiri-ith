<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerbang Pengumuman Hasil Seleksi ITH 2025</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .bg-custom-blue { background-color: #2a819b; }
        .container-box {
            background-color: #007bff;
            color: white;
            padding: 50px;
            border-radius: 5px;
            max-width: 800px;
            width: 100%;
        }
        .btn-purple {
            background-color: #6c5ce7;
            border-color: #6c5ce7;
            color: white;
        }
        .btn-purple:hover {
            background-color: #5b4dd6;
            border-color: #5b4dd6;
        }
        /* Style untuk menyesuaikan input di dalam box biru */
        .form-control-lg {
            background-color: rgba(255, 255, 255, 0.9);
            border: none;
        }
    </style>
</head>
<body class="bg-custom-blue d-flex align-items-center justify-content-center" style="min-height: 100vh;">

<div class="container-box shadow-lg">
    <h1 class="text-uppercase fw-bold mb-5" style="font-size: 1.8rem;">PENGUMUMAN HASIL SELEKSI UJIAN MANDIRI 2025</h1>

    <p class="mb-4">Masukkan nomor peserta UTBK-Mandiri dan password Anda.</p>

    @if(session('error'))
        <div class="alert alert-danger" role="alert">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('sm.proses.hasil') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label for="nomor_peserta" class="form-label fw-bold">Nomor peserta UTBK-Mandiri</label>
            <input type="text" class="form-control form-control-lg" id="nomor_peserta" name="nomor_peserta" required>
            <div class="form-text text-white-50">Masukkan nomor peserta UTBK-MANDIRI Anda</div>
        </div>

        <div class="mb-4">
            <label for="password" class="form-label fw-bold">Password</label>
            <input type="password" class="form-control form-control-lg" id="password" name="password" required>
        </div>

        <div class="form-check mb-5">
            <input class="form-check-input" type="checkbox" id="pernyataan" required>
            <label class="form-check-label small" for="pernyataan">
                Dengan ini saya menyatakan bahwa apabila di kemudian hari ditemukan kecurangan yang saya lakukan dalam UTBK-Mandiri 2025, maka status penerimaan saya dibatalkan.
            </label>
        </div>

        <button type="submit" class="btn btn-purple btn-lg fw-bold">
            Lihat Hasil
        </button>
    </form>
    </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
