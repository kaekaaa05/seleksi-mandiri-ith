<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Peserta SM - ITH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        /* Warna utama ITH: #003060 */
        body { background-color: #f8f9fa; }

        /* Modifikasi Sidebar */
        .sidebar {
            background-color: #003060;
            color: white;
            min-height: 100vh;
            padding-top: 20px;
            display: flex;
            flex-direction: column;
        }
        .sidebar .nav-link { color: rgba(255, 255, 255, 0.7); padding: 10px 15px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: white; background-color: #004080; border-radius: 5px; }

        /* Style untuk Konten Utama */
        .header-ith {
            background: linear-gradient(90deg, #003060, #004080);
            color: white;
            border-radius: 0.5rem;
        }
        .card-ujian { transition: transform 0.3s; }
        .card-ujian:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
        .text-ith-primary { color: #003060 !important; }
        .bg-step-success { background-color: #d1e7dd; border-color: #badbcc; }
    </style>
</head>
<body>

<div class="d-flex">
    <div class="sidebar p-3 d-none d-md-flex flex-column" style="width: 250px;">

        <h4 class="text-white mb-4">SM ITH 2025</h4>

        <nav class="nav flex-column flex-grow-1">
            <a class="nav-link active" href="{{ route('sm.dashboard') }}"><i class="bi bi-house-door me-2"></i> Beranda</a>
            <a class="nav-link" href="#"><i class="bi bi-credit-card me-2"></i> Pembayaran</a>
            <a class="nav-link" href="#"><i class="bi bi-file-earmark-check me-2"></i> Verifikasi Data</a>

            {{-- LINK RUANG UJIAN: Menggunakan rute yang benar sm.petunjuk_ujian --}}
            <a class="nav-link" href="{{ route('sm.petunjuk_ujian') }}"><i class="bi bi-laptop me-2"></i> Ruang Ujian</a>

            <a class="nav-link" href="{{ route('sm.gerbang.hasil') }}"><i class="bi bi-clipboard-data me-2"></i> Hasil Seleksi</a>
        </nav>

        <div class="mt-auto border-top border-secondary pt-3">
            <div class="d-flex align-items-center">
                <span class="bg-primary rounded-circle text-white d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px; font-size: 14px;">
                    MA {{-- Anda bisa mengganti ini dengan substr(Auth::user()->name, 0, 2) --}}
                </span>

                <span class="small fw-bold text-white me-auto">
                    Peserta 12345 {{-- Anda bisa mengganti ini dengan Auth::user()->nomor_peserta --}}
                </span>

                {{-- LOGOUT: Menggunakan Form POST dan rute 'logout' Laravel untuk mengakhiri sesi --}}
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="nav-link p-0 text-danger ms-2 border-0 bg-transparent" title="Logout">
                        <i class="bi bi-box-arrow-right fs-5"></i>
                    </button>
                </form>
            </div>
        </div>
    </div>
    <div class="flex-grow-1 p-4">

        <div class="header-ith p-4 mb-4 shadow-sm">
            <h2 class="fw-bold mb-1">Selamat Datang, Peserta #12345!</h2>
            <p class="mb-0 small">Portal Seleksi Mandiri Institut Teknologi Habibie (ITH) 2025</p>
        </div>

        <h3 class="h5 mb-2 fw-normal">Progress Pendaftaran</h3>
        <?php $progress = 75; // Contoh progres: 75% ?>
        <div class="progress mb-4" style="height: 15px;">
            <div class="progress-bar" role="progressbar" style="width: <?php echo $progress; ?>%; background-color: #003060;" aria-valuenow="<?php echo $progress; ?>" aria-valuemin="0" aria-valuemax="100">
                <span class="small fw-bold"><?php echo $progress; ?>% Selesai</span>
            </div>
        </div>

        <div class="row mb-4 g-3">
            <div class="col-md-4">
                <div class="card p-3 shadow-sm h-100 border-start border-4 border-success">
                    <p class="mb-0 small text-uppercase text-muted">Status Biodata</p>
                    <h5 class="fw-bold text-success">Lengkap</h5>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 shadow-sm h-100 border-start border-4 border-success">
                <p class="mb-0 small text-uppercase text-muted">Status Dokumen</p>
                <h5 class="fw-bold text-success">Terverifikasi</h5>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card p-3 shadow-sm h-100 border-start border-4 border-warning">
                <p class="mb-0 small text-uppercase text-muted">Status Pembayaran</p>
                <h5 class="fw-bold text-warning">Lunas & Verifikasi</h5>
                </div>
            </div>
        </div>

        <div class="row mb-5">
            <div class="col-lg-12">
                <div class="card shadow-lg border-0 rounded-4 p-4 card-ujian bg-white">
                    <div class="card-body">
                        <div class="d-flex align-items-center flex-column flex-md-row">
                            <i class="bi bi-laptop text-ith-primary display-4 me-md-4 mb-3 mb-md-0"></i>
                            <div>
                                <h3 class="card-title fw-bold text-ith-primary">Ujian Seleksi Mandiri ITH</h3>
                                <p class="mb-2">Pastikan semua langkah (Pembayaran & Verifikasi Data) selesai sebelum memulai ujian.</p>

                                <?php $status_ujian = 'READY'; // Contoh status: READY, BELUM_LENGKAP, JADWAL_BELUM ?>

                                <?php if ($status_ujian == 'BELUM_LENGKAP'): ?>
                                    <div class="alert alert-warning d-flex align-items-center mt-3" role="alert">
                                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                        <div>**TIDAK DAPAT DIAKSES:** Harap selesaikan Pembayaran dan Verifikasi Data Anda.</div>
                                    </div>
                                    <button class="btn btn-secondary btn-lg rounded-pill mt-3" disabled>Ruang Ujian Terkunci</button>

                                <?php elseif ($status_ujian == 'JADWAL_BELUM'): ?>
                                    <div class="alert alert-info d-flex align-items-center mt-3" role="alert">
                                        <i class="bi bi-clock-fill me-2"></i>
                                        <div>Ujian akan dimulai pada: <strong class="ms-1">20 Desember 2025</strong></div>
                                    </div>
                                    <button class="btn btn-secondary btn-lg rounded-pill mt-3" disabled>Tunggu Jadwal Ujian</button>

                                <?php else: // Status READY ?>
                                    <div class="alert alert-success d-flex align-items-center mt-3" role="alert">
                                        <i class="bi bi-check-circle-fill me-2"></i>
                                        <div>**SIAP UJIAN!** Ujian Mandiri Batch 1 sedang berlangsung (Pukul 09:00 - 11:00 WITA).</div>
                                    </div>

                                    {{-- TOMBOL UTAMA: Menggunakan rute sm.petunjuk_ujian yang sudah kita definisikan --}}
                                    <a href="{{ route('sm.petunjuk_ujian') }}" class="btn btn-primary btn-lg rounded-pill px-5 fw-bold mt-3" style="background-color: #003060; border-color: #003060;">Masuk Ruang Ujian <i class="bi bi-arrow-right-short ms-2"></i></a>

                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <h2 class="h4 mt-4 mb-3 text-ith-primary">Akses Cepat</h2>
        <div class="row g-4 mb-5">
            <div class="col-md-3">
                <div class="card h-100 text-center card-progress p-3">
                    <i class="bi bi-person-badge display-6 text-success"></i>
                    <h6 class="fw-bold mt-2">Biodata</h6>
                    <p class="small text-muted mb-0">Lengkapi data diri</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card h-100 text-center card-progress p-3">
                    <i class="bi bi-file-earmark-arrow-up display-6 text-success"></i>
                    <h6 class="fw-bold mt-2">Dokumen</h6>
                    <p class="small text-muted mb-0">Upload dokumen</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card h-100 text-center card-progress p-3">
                    <i class="bi bi-credit-card display-6 text-warning"></i>
                    <h6 class="fw-bold mt-2">Pembayaran</h6>
                    <p class="small text-muted mb-0">Konfirmasi bayar</p>
                </div>
            </div>
            <div class="col-md-3">
                <a href="{{ route('sm.gerbang.hasil') }}" class="text-decoration-none text-dark">
                    <div class="card h-100 text-center card-progress p-3">
                    <i class="bi bi-award display-6 text-info"></i>
                    <h6 class="fw-bold mt-2">Hasil Seleksi</h6>
                    <p class="small text-muted mb-0">Lihat Pengumuman</p>
                </div>
                </a>
            </div>

            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card h-100 shadow-sm border-0 p-4">
                        <h5 class="fw-bold text-ith-primary mb-3">Langkah Pendaftaran</h5>
                        <ul class="list-group list-group-flush small">
                            <li class="list-group-item ps-0 border-0"><i class="bi bi-check-circle-fill text-success me-2"></i> 1. Lengkapi biodata pribadi</li>
                            <li class="list-group-item ps-0 border-0"><i class="bi bi-check-circle-fill text-success me-2"></i> 2. Upload dokumen yang diperlukan</li>
                            <li class="list-group-item ps-0 border-0"><i class="bi bi-check-circle-fill text-success me-2"></i> 3. Lakukan pembayaran pendaftaran</li>
                            <li class="list-group-item ps-0 border-0"><i class="bi bi-circle-fill text-primary me-2"></i> 4. Ikuti ujian mandiri online</li>
                            <li class="list-group-item ps-0 border-0"><i class="bi bi-circle-fill text-warning me-2"></i> 5. Tunggu pengumuman hasil seleksi</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card h-100 shadow-sm border-0 p-4 bg-light border-start border-warning border-3">
                        <h5 class="fw-bold text-warning mb-3"><i class="bi bi-exclamation-triangle-fill me-2"></i> Catatan Penting</h5>
                        <ul class="list-unstyled small mb-0">
                            <li class="mb-2"><i class="bi bi-caret-right-fill me-2 text-warning"></i> Pastikan data yang diisi benar dan valid.</li>
                            <li class="mb-2"><i class="bi bi-caret-right-fill me-2 text-warning"></i> Dokumen harus jelas dan terbaca.</li>
                            <li class="mb-2"><i class="bi bi-caret-right-fill me-2 text-warning"></i> Simpan bukti pembayaran asli.</li>
                            <li><i class="bi bi-caret-right-fill me-2 text-warning"></i> Ujian hanya bisa diikuti **satu kali**.</li>
                        </ul>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
