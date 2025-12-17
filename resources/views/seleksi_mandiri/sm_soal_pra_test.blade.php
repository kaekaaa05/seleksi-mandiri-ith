<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pra-Test Ujian Mandiri ITH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .header-ujian {
            background-color: #003060; /* Biru Gelap ITH */
            color: white;
            padding: 10px 0;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .main-content {
            padding-top: 20px;
        }
        .panel-soal {
            background-color: white;
            border-radius: 8px;
            padding: 25px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            min-height: 70vh;
        }
        .panel-navigasi {
            background-color: #fff;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            position: sticky;
            top: 70px;
        }

        .soal-nomor-btn {
            width: 45px;
            height: 45px;
            margin: 4px;
            font-size: 0.9rem;
            border-radius: 5px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
        }
        .nav-soal-list-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }
        /* Warna Status Soal */
        .status-belum-jawab { background-color: #f0f0f0; color: #333; }
        .status-sudah-jawab { background-color: #28a745; color: white; }
        .status-ragu { background-color: #ffc107; color: #333; border: 2px solid #ffc107; background-color: #fff3cd; }

        /* Gaya untuk area selesai ujian (Membuat Konten di Tengah Vertikal & Horizontal) */
        #ujian-selesai-area {
            display: none; /* Awalnya sembunyikan */
            padding: 50px;
            /* Gunakan Flexbox untuk pemusatan */
            display: flex;
            flex-direction: column;
            justify-content: center; /* Memusatkan Vertikal */
            align-items: center; /* Memusatkan Horizontal */
            text-align: center;
            min-height: 70vh;
        }
    </style>
</head>
<body>

<header class="header-ujian sticky-top">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-6 col-md-4 text-start ps-4">
                <h5 class="mb-0 fw-bold">Pra-Test Ujian Mandiri</h5>
            </div>
            <div class="col-6 col-md-4 text-center d-none d-md-block">
            </div>
            <div class="col-6 col-md-4 text-end pe-4">
                <p class="mb-0 small">Sisa Waktu:
                    <span id="timer" class="badge bg-warning text-dark fw-bold fs-6">00 Jam 58 Menit 58 Detik</span>
                </p>
            </div>
        </div>
    </div>
</header>

<div class="container-fluid main-content">
    <div class="row g-4">

        {{-- KOLOM UTAMA SOAL/HASIL (Akan diubah ukurannya oleh JS saat selesai) --}}
        <div class="col-md-9" id="soal-kolom">
            <div class="panel-soal" id="ujian-soal-area">

                <h4 class="mb-4">SOAL NO <span id="current-soal-display">1</span>/15</h4>

                <form id="form-ujian">
                    @csrf

                    <div class="soal-area mb-5" id="soal-container">
                        </div>

                    <div class="d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary" id="btn-sebelumnya" disabled><i class="bi bi-arrow-left me-1"></i> Sebelumnya</button>

                        <div class="form-check pt-2">
                            <input class="form-check-input" type="checkbox" value="" id="ragu-ragu">
                            <label class="form-check-label text-warning fw-bold" for="ragu-ragu">Ragu-ragu</label>
                        </div>

                        <button type="button" class="btn btn-primary" id="btn-berikutnya">Berikutnya <i class="bi bi-arrow-right ms-1"></i></button>
                    </div>

                    <button type="button" class="btn btn-danger btn-lg mt-4 w-100" data-bs-toggle="modal" data-bs-target="#modalSelesaiUjian" style="display:none;" id="btn-selesai-ujian">
                        <i class="bi bi-box-arrow-in-right me-2"></i> SELESAI PRA-TEST
                    </button>

                </form>
            </div>

            {{-- AREA YANG MUNCUL SETELAH UJIAN SELESAI --}}
            <div class="panel-soal" id="ujian-selesai-area">
                <h2 class="text-success mb-4"><i class="bi bi-check-circle-fill"></i> Pra-Test Selesai!</h2>
                <p class="fs-5">Anda telah menyelesaikan Soal Pra-Test. Sekarang Anda dapat kembali ke halaman petunjuk untuk bersiap menghadapi Ujian Utama.</p>
                <hr>
                <a href="{{ route('sm.petunjuk_ujian') }}" class="btn btn-success fw-bold mt-3">
                    <i class="bi bi-arrow-left me-2"></i> KEMBALI KE PETUNJUK UJIAN
                </a>
            </div>

        </div>

        {{-- NAVIGASI (SIDEBAR) --}}
        <div class="col-md-3" id="navigasi-kolom">
            <div class="panel-navigasi" id="navigasi-area">
                <h5 class="fw-bold mb-3">Navigasi Soal</h5>

                <div class="mb-3 small">
                    <div class="d-flex justify-content-between mb-1">
                        <span>Belum Dijawab:</span>
                        <span class="badge bg-secondary status-belum-jawab" id="count-belum-jawab">15</span>
                    </div>
                    <div class="d-flex justify-content-between mb-1">
                        <span>Sudah Dijawab:</span>
                        <span class="badge bg-success status-sudah-jawab" id="count-sudah-jawab">0</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span>Ragu-ragu:</span>
                        <span class="badge bg-warning text-dark status-ragu" id="count-ragu-ragu">0</span>
                    </div>
                </div>

                <hr>

                <div id="nav-soal-list" class="nav-soal-list-grid">
                    @for ($i = 1; $i <= 15; $i++)
                        <button class="btn btn-light soal-nomor-btn status-belum-jawab" data-soal="{{ $i }}">
                            {{ $i }}
                        </button>
                    @endfor
                </div>

            </div>
        </div>
    </div>
</div>


{{-- MODAL KONFIRMASI --}}
<div class="modal fade" id="modalSelesaiUjian" tabindex="-1" aria-labelledby="modalSelesaiUjianLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="modalSelesaiUjianLabel">Konfirmasi Selesai Pra-Test</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Anda yakin ingin mengakhiri **Pra-Test**? Setelah ini, Anda akan kembali ke halaman Petunjuk Ujian.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" id="confirm-selesai-pra-test" class="btn btn-danger fw-bold">Ya, Akhiri Pra-Test</button>
            </div>
        </div>
    </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // --- JAVASCRIPT SIMULASI DASAR ---

    // ======================================================================
    // SIMULASI DATA SOAL (UNTUK MENGATASI MASALAH "SOAL SAMA SEMUA")
    // ======================================================================
    const soalData = [
        // Soal 1: Contoh Kuantitatif
        {
            pertanyaan: "Seorang pedagang membeli 50 kg beras dengan harga total Rp 500.000,00. Jika pedagang tersebut ingin mendapatkan keuntungan 10%, berapa harga jual per kilogram beras?",
            opsi: ["Rp 10.000,00", "Rp 11.000,00", "Rp 12.000,00", "Rp 15.000,00"],
            jawaban_benar: "B" // Hanya untuk referensi
        },
        // Soal 2: Contoh Penalaran Verbal
        {
            pertanyaan: "Manakah pasangan kata berikut yang memiliki hubungan analogi paling serupa dengan kata 'MAWAR : BUNGA'?",
            opsi: ["Emas : Logam", "Meja : Kursi", "Buku : Kertas", "Anjing : Kucing"],
            jawaban_benar: "A"
        },
        // Soal 3: Contoh Logika
        {
            pertanyaan: "Semua siswa kelas A pandai berenang. Sebagian siswa kelas A menyukai sepak bola. Kesimpulan yang tepat adalah...",
            opsi: ["Semua siswa kelas A yang menyukai sepak bola pandai berenang.", "Semua siswa kelas A tidak pandai berenang.", "Hanya siswa yang tidak menyukai sepak bola yang pandai berenang.", "Tidak ada kesimpulan yang valid."],
            jawaban_benar: "A"
        },
        // ... Tambahkan 12 soal simulasi lainnya di sini jika diperlukan
        { pertanyaan: "Ini adalah Soal ke-4.", opsi: ["Opsi A", "Opsi B", "Opsi C", "Opsi D"] },
        { pertanyaan: "Ini adalah Soal ke-5.", opsi: ["Opsi A", "Opsi B", "Opsi C", "Opsi D"] },
        { pertanyaan: "Ini adalah Soal ke-6.", opsi: ["Opsi A", "Opsi B", "Opsi C", "Opsi D"] },
        { pertanyaan: "Ini adalah Soal ke-7.", opsi: ["Opsi A", "Opsi B", "Opsi C", "Opsi D"] },
        { pertanyaan: "Ini adalah Soal ke-8.", opsi: ["Opsi A", "Opsi B", "Opsi C", "Opsi D"] },
        { pertanyaan: "Ini adalah Soal ke-9.", opsi: ["Opsi A", "Opsi B", "Opsi C", "Opsi D"] },
        { pertanyaan: "Ini adalah Soal ke-10.", opsi: ["Opsi A", "Opsi B", "Opsi C", "Opsi D"] },
        { pertanyaan: "Ini adalah Soal ke-11.", opsi: ["Opsi A", "Opsi B", "Opsi C", "Opsi D"] },
        { pertanyaan: "Ini adalah Soal ke-12.", opsi: ["Opsi A", "Opsi B", "Opsi C", "Opsi D"] },
        { pertanyaan: "Ini adalah Soal ke-13.", opsi: ["Opsi A", "Opsi B", "Opsi C", "Opsi D"] },
        { pertanyaan: "Ini adalah Soal ke-14.", opsi: ["Opsi A", "Opsi B", "Opsi C", "Opsi D"] },
        { pertanyaan: "Ini adalah Soal ke-15 (Soal Terakhir!).", opsi: ["Opsi A", "Opsi B", "Opsi C", "Opsi D"] }
    ];

    // ======================================================================
    // VARIABEL GLOBAL & STATE
    // ======================================================================

    // Status jawaban (State)
    let currentSoal = 1;
    const totalSoal = soalData.length;
    // Menyimpan status: 'belum_jawab', 'sudah_jawab', 'ragu'
    let jawabanStatus = Array(totalSoal).fill('belum_jawab');
    // Menyimpan pilihan jawaban: null, 'A', 'B', 'C', 'D'
    let pilihanJawaban = Array(totalSoal).fill(null);

    // Variabel Timer
    let seconds = 3600; // 1 jam (initial state)
    let timerInterval;


    // ======================================================================
    // ELEMEN DOM
    // ======================================================================

    const timerElement = document.getElementById('timer');
    const btnBerikutnya = document.getElementById('btn-berikutnya');
    const btnSebelumnya = document.getElementById('btn-sebelumnya');
    const btnSelesai = document.getElementById('btn-selesai-ujian');
    const currentSoalDisplay = document.getElementById('current-soal-display');
    const soalButtons = document.querySelectorAll('.soal-nomor-btn');
    const soalContainer = document.getElementById('soal-container');
    const raguRaguCheckbox = document.getElementById('ragu-ragu');

    const soalKolom = document.getElementById('soal-kolom');
    const navigasiKolom = document.getElementById('navigasi-kolom');
    const ujianSoalArea = document.getElementById('ujian-soal-area');
    const ujianSelesaiArea = document.getElementById('ujian-selesai-area');

    const countBelumJawab = document.getElementById('count-belum-jawab');
    const countSudahJawab = document.getElementById('count-sudah-jawab');
    const countRaguRagu = document.getElementById('count-ragu-ragu');
    const confirmSelesaiButton = document.getElementById('confirm-selesai-pra-test');


    // ======================================================================
    // FUNGSI UTAMA
    // ======================================================================

    // 1. Timer
    function updateTimer() {
        if (seconds <= 0) {
            clearInterval(timerInterval);
            handleUjianSelesai();
            alert("Waktu ujian habis! Jawaban Anda otomatis disimpan.");
            return;
        }

        const h = Math.floor(seconds / 3600);
        const m = Math.floor((seconds % 3600) / 60);
        const s = seconds % 60;

        timerElement.textContent =
            `${String(h).padStart(2, '0')} Jam ${String(m).padStart(2, '0')} Menit ${String(s).padStart(2, '0')} Detik`;

        seconds--;
    }

    // 2. Memuat Soal (Mengatasi "Soal Sama Semua")
    function loadSoalContent(soalIndex) {
        const data = soalData[soalIndex - 1];
        const opsiLabels = ['A', 'B', 'C', 'D'];
        let html = `<p class="fs-5 fw-normal">${data.pertanyaan}</p>`;

        // Buat opsi jawaban
        data.opsi.forEach((teks, index) => {
            const opsiValue = opsiLabels[index];
            const isChecked = pilihanJawaban[soalIndex - 1] === opsiValue ? 'checked' : '';

            html += `
                <div class="form-check my-3">
                    <input class="form-check-input jawaban-option" type="radio" name="jawaban_soal_${soalIndex}" id="opsi_${soalIndex}_${opsiValue}" value="${opsiValue}" ${isChecked}>
                    <label class="form-check-label" for="opsi_${soalIndex}_${opsiValue}">${opsiValue}. ${teks}</label>
                </div>
            `;
        });

        soalContainer.innerHTML = html;

        // Tambahkan Event Listener ke opsi radio baru
        document.querySelectorAll('.jawaban-option').forEach(radio => {
            radio.addEventListener('change', handleJawabanChange);
        });
    }

    // 3. Menangani Perubahan Jawaban (Mengatasi "Jawaban Tidak Tersimpan")
    function handleJawabanChange(e) {
        const soalIndex = currentSoal - 1;
        pilihanJawaban[soalIndex] = e.target.value;

        // Jika dijawab, hapus status ragu-ragu (kecuali jika ragu-ragu dicentang)
        if (!raguRaguCheckbox.checked) {
            jawabanStatus[soalIndex] = 'sudah_jawab';
        }

        updateStatistik();
        applyStatusToButton(soalButtons[soalIndex], jawabanStatus[soalIndex]);
    }

    // 4. Menangani Ragu-ragu
    raguRaguCheckbox.addEventListener('change', () => {
        const soalIndex = currentSoal - 1;

        if (raguRaguCheckbox.checked) {
            jawabanStatus[soalIndex] = 'ragu';
        } else {
            // Jika uncheck, kembalikan ke 'sudah_jawab' atau 'belum_jawab'
            if (pilihanJawaban[soalIndex] !== null) {
                jawabanStatus[soalIndex] = 'sudah_jawab';
            } else {
                jawabanStatus[soalIndex] = 'belum_jawab';
            }
        }

        updateStatistik();
        applyStatusToButton(soalButtons[soalIndex], jawabanStatus[soalIndex]);
    });

    // 5. Update UI Statistik dan Navigasi (Mengatasi "Status Jawaban Tidak Berubah")
    function updateStatistik() {
        const countJawab = pilihanJawaban.filter((p, i) => p !== null && jawabanStatus[i] !== 'ragu').length;
        const countRagu = jawabanStatus.filter(s => s === 'ragu').length;
        const countBelum = totalSoal - countJawab - countRagu;

        countSudahJawab.textContent = countJawab;
        countRaguRagu.textContent = countRagu;
        countBelumJawab.textContent = countBelum;
    }

    function applyStatusToButton(button, status) {
        button.classList.remove('status-belum-jawab', 'status-sudah-jawab', 'status-ragu');
        if (status === 'sudah_jawab') {
            button.classList.add('status-sudah-jawab');
        } else if (status === 'ragu') {
            button.classList.add('status-ragu');
        } else {
            button.classList.add('status-belum-jawab');
        }
    }

    // 6. Pindah Soal (Fungsi Inti)
    function updateCurrentSoal(newSoal) {
        // --- Langkah 1: Simpan status soal yang ditinggalkan (Sudah dilakukan oleh listener di atas) ---

        // --- Langkah 2: Perbarui Status Soal yang Aktif (Visual) ---
        // Hapus kelas aktif dari tombol lama (jika ada)
        soalButtons.forEach(btn => btn.classList.remove('active-soal'));

        currentSoal = newSoal;

        // Tambahkan kelas aktif ke tombol baru
        soalButtons[currentSoal - 1].classList.add('active-soal');

        // --- Langkah 3: Perbarui Tampilan Konten & Tombol ---
        currentSoalDisplay.textContent = currentSoal;

        // Muat konten soal yang baru
        loadSoalContent(currentSoal);

        // Terapkan status ragu-ragu ke checkbox
        raguRaguCheckbox.checked = (jawabanStatus[currentSoal - 1] === 'ragu');

        // Tampilkan/Sembunyikan tombol navigasi
        btnSebelumnya.disabled = (currentSoal === 1);

        if (currentSoal === totalSoal) {
            btnBerikutnya.style.display = 'none';
            btnSelesai.style.display = 'block';
        } else {
            btnBerikutnya.style.display = 'block';
            btnSelesai.style.display = 'none';
        }
    }

    // 7. Logika Selesai Ujian
    function handleUjianSelesai() {
        // 1. Hentikan timer
        clearInterval(timerInterval);

        // 2. Sembunyikan area soal
        ujianSoalArea.style.display = 'none';

        // 3. Sembunyikan kolom navigasi
        navigasiKolom.style.display = 'none';

        // 4. Ubah kelas kolom kontainer utama (membuat kotak putih mengecil & terpusat)
        soalKolom.classList.remove('col-md-9');
        soalKolom.classList.add('col-md-6', 'offset-md-3');

        // 5. Tampilkan area selesai
        ujianSelesaiArea.style.display = 'flex';

        // 6. Tutup modal jika terbuka
        const modalElement = document.getElementById('modalSelesaiUjian');
        const modalInstance = bootstrap.Modal.getInstance(modalElement);
        if (modalInstance) {
            modalInstance.hide();
        }

        console.log("Pra-Test Selesai. Kolom terpusat. Siap kembali ke petunjuk.");
    }

    // ======================================================================
    // EVENT LISTENERS
    // ======================================================================

    btnBerikutnya.addEventListener('click', () => {
        if (currentSoal < totalSoal) {
            updateCurrentSoal(currentSoal + 1);
        }
    });

    btnSebelumnya.addEventListener('click', () => {
        if (currentSoal > 1) {
            updateCurrentSoal(currentSoal - 1);
        }
    });

    soalButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            const soalTarget = parseInt(e.target.getAttribute('data-soal'));
            updateCurrentSoal(soalTarget);
        });
    });

    confirmSelesaiButton.addEventListener('click', handleUjianSelesai);


    // ======================================================================
    // INISIALISASI
    // ======================================================================

    // Set waktu awal yang benar (jika 1 jam)
    seconds = 60 * 60; // 3600 detik

    // Mulai timer dan muat soal pertama
    timerInterval = setInterval(updateTimer, 1000);
    updateCurrentSoal(1);
    updateStatistik(); // Pastikan statistik awal benar
</script>
</body>
</html>
