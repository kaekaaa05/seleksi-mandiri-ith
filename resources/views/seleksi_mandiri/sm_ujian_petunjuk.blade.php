<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Petunjuk dan Tata Tertib Ujian</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .header-blue {
            background-color: #003060; /* Biru gelap ITH */
            color: white;
            padding: 40px 0;
            margin-bottom: 30px;
        }
        .content-card {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            max-width: 900px;
            margin: auto;
        }
        .section-title {
            color: #003060;
            font-weight: bold;
            margin-top: 20px;
            border-bottom: 2px solid #e9ecef;
            padding-bottom: 5px;
        }
    </style>
</head>
<body>

<div class="header-blue">
    <div class="container">
        <h1 class="display-5 fw-bold">Petunjuk dan Tata Tertib Peserta Ujian</h1>
    </div>
</div>

<div class="container pb-5">
    <div class="content-card">

        <h3 class="section-title">Petunjuk Pengerjaan Ujian</h3>
        <ul class="list-group list-group-flush mb-4 small">
            <li class="list-group-item">1. Penalaran Umum - 20 Soal - 25 Menit</li>
            <li class="list-group-item">2. Pemahaman Bacaan dan Menulis - 20 Soal - 20 Menit</li>
            <li class="list-group-item">3. Pengetahuan Kuantitatif - 15 Soal - 15 Menit</li>
            <li class="list-group-item">4. Pengetahuan dan Pemahaman Umum - 20 Soal - 15 Menit</li>
            <li class="list-group-item">5. Pengetahuan Bahasa Indonesia/Inggris - 20 Soal - 15 Menit</li>
        </ul>

        <h3 class="section-title">Tata Tertib Peserta Ujian</h3>
        <ul class="list-group list-group-flush mb-5 small">
            <li class="list-group-item">1. Peserta wajib mengisi data dengan benar sebelum memulai ujian.</li>
            <li class="list-group-item">2. Dilarang membuka tab/jendela lain selama ujian berlangsung.</li>
            <li class="list-group-item">3. Dilarang menggunakan kalkulator, buku, atau catatan.</li>
            <li class="list-group-item">4. Dilarang berkomunikasi dengan peserta lain selama ujian berlangsung.</li>
            <li class="list-group-item">5. Sistem akan otomatis menghentikan ujian saat waktu habis.</li>
            <li class="list-group-item">6. Setiap pelanggaran tata tertib dapat menyebabkan diskualifikasi.</li>
        </ul>

        <div class="d-flex justify-content-center gap-4 pt-3">

            <a href="{{ route('sm.pra_test') }}" class="btn btn-info btn-lg fw-bold px-5">
                MULAI PRA-TEST
            </a>

            <a href="{{ route('sm.verifikasi_ujian') }}" class="btn btn-primary btn-lg fw-bold px-5">
                MULAI UJIAN
            </a>

        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
