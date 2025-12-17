<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gerbang Ujian Mandiri ITH - Proctoring</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #e9ecef; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .login-box { max-width: 500px; width: 100%; }
        .text-ith-primary { color: #003060; }
        .card-proctoring { border: none; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

<div class="login-box p-3">
    <div class="card card-proctoring">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <h3 class="fw-bold text-ith-primary">Gerbang Ujian Mandiri ITH</h3>
                <p class="text-muted small">Verifikasi akhir sebelum memulai tes. Pastikan lingkungan Anda tenang.</p>
                <hr>
            </div>

            <div class="alert alert-light border-start border-4 border-success p-3 mb-4">
                <p class="fw-bold mb-1"><i class="bi bi-check-circle-fill text-success me-2"></i> Pengecekan Sistem (Otomatis)</p>
                <ul class="list-unstyled small mb-0">
                    <li><i class="bi bi-check text-success"></i> Webcam aktif dan terdeteksi.</li>
                    <li><i class="bi bi-check text-success"></i> Koneksi internet stabil.</li>
                    <li><i class="bi bi-check text-success"></i> Browser didukung (Chrome/Firefox/Edge).</li>
                </ul>
            </div>

            <form action="/start-exam" method="POST">
                <div class="mb-3">
                    <label for="username" class="form-label fw-bold">Username Peserta</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-person"></i></span>
                        <input type="text" class="form-control" id="username" name="username" placeholder="Nomor Pendaftaran" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label fw-bold">PIN Ujian</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-key"></i></span>
                        <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan PIN Ujian Anda" required>
                    </div>
                    <div class="form-text mt-2 text-danger">PIN Ujian hanya berlaku untuk 1 kali akses. Jangan berikan kepada siapapun.</div>
                </div>

                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" id="pernyataan" required>
                    <label class="form-check-label small" for="pernyataan">
                        Saya menyetujui peraturan ujian, termasuk aktivasi pengawasan (proctoring) kamera & mikrofon, dan siap memulai ujian sekarang.
                    </label>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100 rounded-pill fw-bold">
                    <i class="bi bi-play-circle-fill me-2"></i> Mulai Ujian Sekarang
                </button>
            </form>

            <div class="text-center mt-4">
                <a href="/sm/beranda" class="text-muted small">Kembali ke Dashboard</a>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
