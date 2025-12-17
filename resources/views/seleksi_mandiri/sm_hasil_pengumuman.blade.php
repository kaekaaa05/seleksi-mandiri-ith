<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman Hasil Seleksi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .card-result {
            max-width: 600px;
            margin-top: 50px;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body style="background-color: #f8f9fa;">

<div class="container d-flex justify-content-center">
    <div class="card card-result">

        @php
            // Menentukan kelas berdasarkan status
            $isLulus = (strtoupper($status) === 'LULUS');
            $headerClass = $isLulus ? 'bg-success text-white' : 'bg-danger text-white';
            $icon = $isLulus ? 'bi-check-circle-fill' : 'bi-x-octagon-fill';
        @endphp

        <div class="p-3 mb-4 rounded {!! $headerClass !!}">
            <h5 class="mb-0">
                <i class="bi {!! $icon !!} me-2"></i> PENGUMUMAN HASIL SELEKSI
            </h5>
            <small class="text-white-50">Ujian Mandiri ITH Tahun 2025</small>
        </div>

        <h1 class="fw-light text-center mb-4" style="font-size: 1.8rem;">
            Selamat, Anda Dinyatakan
            <span class="fw-bold" style="color: {!! $isLulus ? '#198754' : '#dc3545' !!}">
                @if ($isLulus)
                    **LULUS**
                @else
                    **TIDAK LULUS**
                @endif
            </span>
        </h1>

        <table class="table table-sm mb-4">
            <tr>
                <td class="fw-bold" style="width: 40%;">Nama Peserta</td>
                <td>: {!! $nama ?? 'Data Tidak Tersedia' !!}</td>
            </tr>
            <tr>
                <td class="fw-bold">Nomor Peserta</td>
                <td>: {!! $nomor_peserta ?? 'N/A' !!}</td>
            </tr>
        </table>

        @if ($isLulus)
            {{-- KONTEN UNTUK LULUS --}}
            <div class="alert alert-success p-4">
                <h5 class="alert-heading">
                    <i class="bi bi-mortarboard-fill me-2"></i> KELULUSAN DITERIMA
                </h5>
                <p>Anda diterima sebagai calon mahasiswa baru Institut Teknologi Bacharuddin Jusuf Habibie pada program studi:</p>
                <h4 class="fw-bold text-success">{!! $prodi_diterima !!}</h4>
                <hr>
                <p class="mb-0 small">Selanjutnya, Anda wajib melakukan **"Daftar Ulang"** pada tanggal yang telah ditentukan. Silakan cetak surat ini dan ikuti petunjuk yang ada.</p>
            </div>

        @else
            {{-- KONTEN UNTUK TIDAK LULUS --}}
            <div class="alert alert-danger p-4">
                <h5 class="alert-heading">
                    <i class="bi bi-info-circle-fill me-2"></i> INFORMASI
                </h5>
                <p>Mohon maaf, berdasarkan hasil seleksi Ujian Mandiri ITH Tahun 2025, Anda dinyatakan **TIDAK LULUS**.</p>
                <p class="mb-0 small">Terima kasih atas partisipasi Anda. Anda dapat mencoba kembali pada periode penerimaan mahasiswa baru selanjutnya.</p>
            </div>
        @endif

        <div class="d-flex justify-content-center mt-4">
            @if ($isLulus)
                <button class="btn btn-primary me-3 fw-bold">
                    <i class="bi bi-printer-fill me-1"></i> Cetak Surat Kelulusan
                </button>
            @endif

            <a href="/" class="btn btn-outline-secondary fw-bold">
                Kembali ke Beranda
            </a>
        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
