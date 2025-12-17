<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujian Mandiri Selesai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Styling untuk latar belakang biru penuh dan centering konten */
        body, html {
            height: 100%;
            margin: 0;
            background-color: #008cba; /* Biru cerah, mirip dengan background ITH */
        }
        .selesai-container {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            color: white;
            text-align: center;
        }
        .content-box {
            background: rgba(0, 0, 0, 0.2); /* Sedikit transparansi di belakang teks */
            padding: 40px 60px;
            border-radius: 15px;
            max-width: 800px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.3);
        }
        .btn-kembali {
            /* Styling tombol yang menonjol */
            background-color: #f8f9fa; /* Latar putih */
            color: #003060; /* Teks biru gelap ITH */
            border: none;
            padding: 10px 25px;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .btn-kembali:hover {
            background-color: #e9ecef;
            color: #003060;
            transform: scale(1.05);
        }
    </style>
</head>
<body>

<div class="selesai-container">
    <div class="content-box">
        <h1 class="display-3 fw-bold mb-5 text-uppercase">UJIAN MANDIRI SELESAI</h1>

        <p class="fs-5 mb-4">
            Terima Kasih, Jawaban kamu telah berhasil dikirim dan tidak bisa diubah kembali.
        </p>

        <div class="alert alert-info border-0 mt-5 mb-5 p-3 text-dark bg-light bg-opacity-75">
            <p class="mb-0 small fw-bold">
                Info lanjutan: "Hasil seleksi akan diumumkan pada 15 Juli 2025 melalui Admission ITH."
            </p>
        </div>

        <a href="{{ url('/') }}" class="btn btn-kembali mt-4 shadow-lg">
            Kembali ke Halaman Utama
        </a>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
