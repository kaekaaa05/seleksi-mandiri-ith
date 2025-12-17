<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admission ITH - Beranda</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .text-ith-primary { color: #1E5E6B; }
        .bg-ith-primary { background-color: #1E5E6B; }
        .text-ith-highlight { color: #ff8c00; font-weight: 800; }
        .section-title { font-weight: 700; color: #1E5E6B; text-align: center; margin-bottom: 3rem; }

        /* Navbar */
        .navbar { background-color: white !important; transition: all 0.3s; }
        .navbar-top-content { display: flex; justify-content: space-between; align-items: center; padding: 1rem 0; }
        .navbar-top-inner { padding-left: 80px; padding-right: 80px; }

        /* Navbar bottom */
        .navbar-bottom-wrapper {
            background-color: white; padding: 0.4rem 0; border-radius: 50px;
            box-shadow: 0px 4px 20px rgba(0,0,0,0.05); margin-top: 8px;
        }

        .nav-link-bottom { padding: 8px 18px; border-radius: 50px; transition: 0.3s; font-weight: 600; color: #1E5E6B !important; }
        .nav-link-bottom:hover, .nav-link-bottom.active { background-color: #1E5E6B; color: white !important; }
        .navbar-nav .nav-item { margin: 0 18px; }

        /* Buttons */
        .btn-primary, .btn-registrasi, .btn-daftar, .btn-submit, .btn-login-custom {
            background-color: #1E5E6B !important; border-color: #1E5E6B !important; color: #fff !important;
        }
        .btn-primary:hover { background-color: #184d59 !important; }

        /* User Profile Dropdown Style */
        .dropdown-menu-user { border-radius: 15px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1); padding: 10px; }
        .dropdown-item-user { border-radius: 10px; padding: 10px 15px; color: #1E5E6B; font-weight: 500; }
        .dropdown-item-user:hover { background-color: #f0f7f8; color: #1E5E6B; }

        /* Hero */
        .hero-ith {
            position: relative;
            background: linear-gradient(rgba(0,48,96,0.7), rgba(0,48,96,0.7)), url("{{ asset('images/gedung-ith.jpg') }}");
            background-size: cover; background-position: center; height: 650px;
            display: flex; align-items: center; text-align: center; color: white;
        }
        .floating-enrollment { margin-top: -50px; position: relative; z-index: 20; }
        .card-custom:hover { transform: translateY(-5px); transition: 0.3s; }
    </style>
</head>

<body>

<nav class="navbar navbar-expand-lg py-0 sticky-top shadow-sm">
    <div class="container-fluid d-block px-0">

        <div class="bg-white border-bottom">
            <div class="container-fluid">
                <div class="navbar-top-content navbar-top-inner">

                    <a class="navbar-brand d-flex align-items-center p-0 m-0" href="/">
                        <img src="{{ asset('images/logo-ith.png') }}" alt="Logo ITH" style="height: 70px;" class="me-3">
                        <div class="d-flex flex-column align-items-start me-4">
                            <span class="fw-bold text-ith-primary" style="font-size: 1.4rem;">ADMISSION ITH</span>
                            <span class="text-ith-highlight fw-bold small text-uppercase d-none d-sm-block">Portal Penerimaan Mahasiswa Baru</span>
                            <span class="text-ith-highlight fw-bold small text-uppercase d-none d-sm-block">Institut Teknologi B.J. Habibie</span>
                        </div>
                    </a>

                    <div class="d-none d-lg-block">
                        @auth
                            {{-- Tampilan JIKA SUDAH LOGIN --}}
                            <div class="dropdown">
                                <button class="btn btn-primary rounded-pill px-4 fw-bold dropdown-toggle" type="button" id="userDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="bi bi-person-circle me-2"></i> {{ Auth::user()->name }}
                                </button>
                                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-user" aria-labelledby="userDropdown">
                                    <li><div class="px-3 py-2 small text-muted">No. Peserta: <br><strong class="text-ith-primary">{{ Auth::user()->nomor_peserta }}</strong></div></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item dropdown-item-user" href="{{ route('sm.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i> Dashboard Seleksi</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form action="{{ route('logout') }}" method="POST">
                                            @csrf
                                            <button type="submit" class="dropdown-item dropdown-item-user text-danger w-full"><i class="bi bi-box-arrow-right me-2"></i> Keluar</button>
                                        </form>
                                    </li>
                                </ul>
                            </div>
                        @else
                            {{-- Tampilan JIKA BELUM LOGIN --}}
                            <a class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" href="{{ route('login') }}">
                                <i class="bi bi-box-arrow-in-right me-1"></i> Login Peserta
                            </a>
                        @endauth
                    </div>

                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarLinks">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                </div>
            </div>
        </div>

        <div class="container mt-2 px-3">
            <div class="navbar-bottom-wrapper collapse navbar-collapse" id="navbarLinks">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                    <li class="nav-item"><a class="nav-link nav-link-bottom active" href="/">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-bottom" href="#prodi">Program Studi</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-bottom" href="#">Info Pendaftaran</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-bottom" href="/sm/gerbang-hasil">Hasil Seleksi</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-bottom" href="#faq">FAQ</a></li>
                    <li class="nav-item"><a class="nav-link nav-link-bottom" href="#kontak">Kontak</a></li>

                    @auth
                        <li class="nav-item d-lg-none mt-2">
                             <a class="nav-link nav-link-bottom fw-bold text-primary" href="{{ route('sm.dashboard') }}">Dashboard ({{ Auth::user()->name }})</a>
                        </li>
                    @else
                        <li class="nav-item d-lg-none text-center mt-2">
                            <a class="btn btn-primary rounded-pill px-4 fw-bold w-100" href="{{ route('login') }}">Login Peserta</a>
                        </li>
                    @endauth
                </ul>
            </div>
        </div>
    </div>
</nav>

<section id="beranda" class="hero-ith">
    <div class="container">
        <h1 class="display-3 fw-bold mb-3">Penerimaan Mahasiswa Baru</h1>
        <p class="fs-4">Institut Teknologi Bacharuddin Jusuf Habibie</p>
    </div>
</section>

<div class="container floating-enrollment">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card border-0 shadow-lg text-center p-4 p-md-5 rounded-4 bg-white">
                <div class="card-body">
                    <h2 class="fw-bold text-ith-primary mb-3">Jalur Seleksi Mandiri ITH 2025</h2>
                    <p class="text-muted fs-5 mb-4">Ayo bergabung menjadi mahasiswa teknik pertama di Parepare!</p>

                    @auth
                        <a href="{{ route('sm.dashboard') }}" class="btn btn-primary btn-lg rounded-pill mt-4 fw-bold">
                            Masuk ke Dashboard Saya <i class="bi bi-arrow-right-circle ms-2"></i>
                        </a>
                    @else
                        <a href="#pilih-jalur" class="btn btn-primary btn-lg rounded-pill mt-4 fw-bold">
                            Registrasi <i class="bi bi-arrow-down-circle-fill ms-2"></i>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>

<section id="pilih-jalur" class="py-5">
    <div class="container mt-5">
        <h2 class="section-title">Pilih Jalur Pendaftaran Anda</h2>
        <div class="row g-4 justify-content-center">
            <div class="col-md-5">
                <div class="card card-custom p-4 text-center h-100 shadow-sm">
                    <div class="card-body">
                        <i class="bi bi-person-check fs-1 text-primary"></i>
                        <h4 class="fw-bold mt-3">Seleksi Mandiri ITH</h4>
                        <p class="text-muted small">Jalur seleksi mandiri tertulis oleh ITH.</p>
                        <a href="{{ route('register') }}?jalur=mandiri" class="btn btn-primary rounded-pill px-4 fw-bold">Daftar Mandiri</a>
                    </div>
                </div>
            </div>
            <div class="col-md-5">
                <div class="card card-custom p-4 text-center h-100 shadow-sm">
                    <div class="card-body">
                        <i class="bi bi-file-earmark-text fs-1 text-success"></i>
                        <h4 class="fw-bold mt-3">Registrasi SNBP/SNBT</h4>
                        <p class="text-muted small">Verifikasi data kelulusan jalur Nasional.</p>
                        <a href="{{ route('register') }}?jalur=nasional" class="btn btn-success rounded-pill px-4 fw-bold">Registrasi Ulang</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<footer id="kontak" class="bg-ith-primary text-white mt-5">
    <div class="container py-5">
        <div class="row g-4 text-center text-md-start">
            <div class="col-md-6">
                <h4 class="fw-bold mb-4">Admission ITH</h4>
                <p class="small opacity-75">Institut Teknologi Bacharuddin Jusuf Habibie (ITH) menyediakan sistem seleksi mahasiswa baru yang terintegrasi dan transparan.</p>
            </div>
            <div class="col-md-6 text-md-end">
                <p class="small opacity-50 mb-0">© 2025 Admission Institut Teknologi B.J. Habibie. Seluruh Hak Cipta Dilindungi.</p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
