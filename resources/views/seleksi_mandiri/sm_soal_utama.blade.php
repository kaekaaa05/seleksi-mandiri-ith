<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ujian Mandiri ITH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .header-ujian {
            background-color: #003060;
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
        .subtes-active { background-color: #e0f7fa; font-weight: bold; border-left: 4px solid #00bcd4; }
        .active-soal { border: 2px solid #007bff; } /* Menandai soal yang aktif */
    </style>
</head>
<body>

<?php
// Data Simulasi Subtes sesuai Petunjuk
$subtes = [
    1 => ['nama' => 'Penalaran Umum', 'jumlah' => 20, 'waktu' => 25 * 60],
    2 => ['nama' => 'Pemahaman Bacaan dan Menulis', 'jumlah' => 20, 'waktu' => 20 * 60],
    3 => ['nama' => 'Pengetahuan Kuantitatif', 'jumlah' => 15, 'waktu' => 15 * 60],
    4 => ['nama' => 'Pengetahuan dan Pemahaman Umum', 'jumlah' => 20, 'waktu' => 15 * 60],
    5 => ['nama' => 'Pengetahuan Bahasa Indonesia/Inggris', 'jumlah' => 20, 'waktu' => 15 * 60],
];
$activeSubtesId = 1; // Mulai dari subtes 1
$totalSoal = $subtes[$activeSubtesId]['jumlah'];
?>

<header class="header-ujian sticky-top">
    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-4 text-start ps-4">
                <h5 class="mb-0 fw-bold">Ujian Mandiri ITH</h5>
            </div>
            <div class="col-4 text-center">
                <h5 class="mb-0 fw-bold text-warning" id="subtes-nama">SUBTES 1: {{ $subtes[$activeSubtesId]['nama'] }}</h5>
            </div>
            <div class="col-4 text-end pe-4">
                <p class="mb-0 small">Sisa Waktu:
                    <span id="timer" class="badge bg-warning text-dark fw-bold fs-6">
                        <?php
                            $waktuAwal = $subtes[$activeSubtesId]['waktu'];
                            echo floor($waktuAwal / 3600) . ' Jam ' . floor(($waktuAwal % 3600) / 60) . ' Menit ' . ($waktuAwal % 60) . ' Detik';
                        ?>
                    </span>
                </p>
            </div>
        </div>
    </div>
</header>

<div class="container-fluid main-content">
    <div class="row g-4">

        <div class="col-md-9">
            <div class="panel-soal">

                <h4 class="mb-4">SOAL NO <span id="current-soal-display">1</span>/<span id="total-soal-display">{{ $totalSoal }}</span></h4>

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
                        <i class="bi bi-box-arrow-in-right me-2"></i> AKHIRI UJIAN MANDIRI
                    </button>

                </form>
            </div>
        </div>

        <div class="col-md-3">
            <div class="panel-navigasi">
                <h5 class="fw-bold mb-3">Navigasi Subtes</h5>

                <div class="list-group mb-4 small">
                    @foreach($subtes as $id => $data)
                        <button type="button" class="list-group-item list-group-item-action {{ $id == $activeSubtesId ? 'subtes-active' : '' }}" data-subtes-id="{{ $id }}" data-total-soal="{{ $data['jumlah'] }}">
                            Subtes {{ $id }}: {{ $data['nama'] }} ({{ $data['jumlah'] }} Soal)
                        </button>
                    @endforeach
                </div>

                <h5 class="fw-bold mb-3">Nomor Soal</h5>

                <div class="mb-3 small">
                    <div class="d-flex justify-content-between mb-1"><span>Belum Dijawab:</span><span class="badge bg-secondary status-belum-jawab" id="count-belum">0</span></div>
                    <div class="d-flex justify-content-between mb-1"><span>Sudah Dijawab:</span><span class="badge bg-success status-sudah-jawab" id="count-sudah">0</span></div>
                    <div class="d-flex justify-content-between"><span>Ragu-ragu:</span><span class="badge bg-warning text-dark status-ragu" id="count-ragu">0</span></div>
                </div>

                <hr>

                <div id="nav-soal-list" class="nav-soal-list-grid">
                    </div>

            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalSelesaiUjian" tabindex="-1" aria-labelledby="modalSelesaiUjianLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="modalSelesaiUjianLabel">Konfirmasi Selesai Ujian</h5>
            </div>
            <div class="modal-body">
                Anda yakin ingin mengakhiri **Ujian Mandiri**? Anda tidak dapat kembali setelah mengakhirinya. Pastikan semua subtes sudah selesai.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger fw-bold" id="confirm-selesai-ujian">Ya, Akhiri Ujian</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // --- JAVASCRIPT LOGIKA UJIAN UTAMA ---

    // ======================================================================
    // SIMULASI DATA SOAL PER SUBTES (untuk mengatasi "Soal Sama Semua")
    // ======================================================================
    const simSoal = {
        1: [ // Subtes 1: Penalaran Umum (20 soal)
            { pertanyaan: "Subtes 1 - Soal 1: Manakah yang merupakan contoh penalaran deduktif?", opsi: ["A. Contoh A", "B. Contoh B", "C. Contoh C", "D. Contoh D"] },
            { pertanyaan: "Subtes 1 - Soal 2: Pernyataan Logika...", opsi: ["A. Opsi A", "B. Opsi B", "C. Opsi C", "D. Opsi D"] },
            // ... Tambahkan 18 soal lagi ...
        ],
        2: [ // Subtes 2: Pemahaman Bacaan dan Menulis (20 soal)
            { pertanyaan: "Subtes 2 - Soal 1: Teks Bacaan Panjang... Apa ide pokok paragraf 1?", opsi: ["A. Ide A", "B. Ide B", "C. Ide C", "D. Ide D"] },
            { pertanyaan: "Subtes 2 - Soal 2: Perbaikan tata bahasa yang tepat...", opsi: ["A. Perbaikan A", "B. Perbaikan B", "C. Perbaikan C", "D. Perbaikan D"] },
            // ... Tambahkan 18 soal lagi ...
        ],
        // ... Lanjutkan untuk Subtes 3, 4, 5. Pastikan jumlah soal sesuai (15 atau 20)
    };

    // Fungsi helper untuk mengisi soal simulasi jika kurang
    function fillSimSoal(subtesId, targetCount) {
        if (!simSoal[subtesId]) {
            simSoal[subtesId] = [];
        }
        while (simSoal[subtesId].length < targetCount) {
            simSoal[subtesId].push({
                pertanyaan: `Subtes ${subtesId} - Soal ${simSoal[subtesId].length + 1}: Ini adalah soal simulasi untuk ${subtesData[subtesId].nama}.`,
                opsi: ["Opsi A", "Opsi B", "Opsi C", "Opsi D"]
            });
        }
    }


    // ======================================================================
    // VARIABEL GLOBAL & STATE (MENGATASI JAWABAN TIDAK TERSIMPAN)
    // ======================================================================

    const subtesData = <?php echo json_encode($subtes); ?>;
    const totalSubtes = Object.keys(subtesData).length;
    let activeSubtesId = {{ $activeSubtesId }};
    let currentSoal = 1;
    let timerSeconds = subtesData[activeSubtesId].waktu;
    let timerInterval;

    // Struktur Global State:
    let ujianState = {};

    // Inisialisasi State (Jawaban & Status) untuk SEMUA subtes
    Object.keys(subtesData).forEach(id => {
        const total = subtesData[id].jumlah;
        // Simpan jawaban (null, 'A', 'B', 'C', 'D')
        const jawabanArray = Array(total).fill(null);
        // Simpan status ('belum_jawab', 'sudah_jawab', 'ragu')
        const statusArray = Array(total).fill('belum_jawab');

        ujianState[id] = {
            jawaban: jawabanArray,
            status: statusArray
        };
        // Isi soal simulasi jika belum lengkap
        fillSimSoal(parseInt(id), total);
    });


    // Elemen DOM
    const timerElement = document.getElementById('timer');
    const subtesNamaElement = document.getElementById('subtes-nama');
    const currentSoalDisplay = document.getElementById('current-soal-display');
    const totalSoalDisplay = document.getElementById('total-soal-display');
    const navSoalList = document.getElementById('nav-soal-list');
    const btnBerikutnya = document.getElementById('btn-berikutnya');
    const btnSebelumnya = document.getElementById('btn-sebelumnya');
    const btnSelesai = document.getElementById('btn-selesai-ujian');
    const subtesButtons = document.querySelectorAll('.list-group-item-action');
    const confirmSelesaiButton = document.getElementById('confirm-selesai-ujian');
    const soalContainer = document.getElementById('soal-container');
    const raguRaguCheckbox = document.getElementById('ragu-ragu');
    const countBelumJawab = document.getElementById('count-belum');
    const countSudahJawab = document.getElementById('count-sudah');
    const countRaguRagu = document.getElementById('count-ragu');


    // ======================================================================
    // FUNGSI UTAMA UJIAN
    // ======================================================================

    // 1. Timer (Sama seperti sebelumnya, tapi memanggil handleSubtesChange)
    function updateTimer() {
        // ... (Kode updateTimer Anda)
        const h = Math.floor(timerSeconds / 3600);
        const m = Math.floor((timerSeconds % 3600) / 60);
        const s = timerSeconds % 60;

        timerElement.textContent =
            `${String(h).padStart(2, '0')} Jam ${String(m).padStart(2, '0')} Menit ${String(s).padStart(2, '0')} Detik`;

        if (timerSeconds <= 0) {
            clearInterval(timerInterval);
            alert(`Waktu subtes ${subtesData[activeSubtesId].nama} habis! Otomatis pindah subtes/selesai.`);
            // Waktu habis, pindah ke subtes berikutnya
            handleSubtesChange(activeSubtesId + 1);
            return;
        }
        timerSeconds--;
    }

    // 2. Muat Konten Soal (Memperbaiki "Soal Sama Semua")
    function loadSoalContent(subtesId, soalIndex) {
        const data = simSoal[subtesId][soalIndex - 1];
        const opsiLabels = ['A', 'B', 'C', 'D'];

        let html = `<p class="fs-5 fw-normal">${data.pertanyaan}</p>`;

        // Ambil jawaban yang tersimpan
        const jawabanTersimpan = ujianState[subtesId].jawaban[soalIndex - 1];

        // Buat opsi jawaban
        data.opsi.forEach((teks, index) => {
            const opsiValue = opsiLabels[index];
            const isChecked = jawabanTersimpan === opsiValue ? 'checked' : '';

            html += `
                <div class="form-check my-3">
                    <input class="form-check-input jawaban-option" type="radio" name="jawaban_soal" id="opsi_${soalIndex}_${opsiValue}" value="${opsiValue}" ${isChecked}>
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

    // 3. Tangani Perubahan Jawaban (Memperbaiki "Jawaban Tidak Tersimpan")
    function handleJawabanChange(e) {
        const soalIndex = currentSoal - 1;

        // Simpan jawaban
        ujianState[activeSubtesId].jawaban[soalIndex] = e.target.value;

        // Perbarui Status (jika dijawab, dan tidak ragu-ragu)
        if (!raguRaguCheckbox.checked) {
            ujianState[activeSubtesId].status[soalIndex] = 'sudah_jawab';
        }

        updateStatistik();
        // Terapkan status ke tombol navigasi soal saat ini
        const currentButton = navSoalList.querySelector(`.soal-nomor-btn[data-soal="${currentSoal}"]`);
        if (currentButton) {
            applyStatusToButton(currentButton, ujianState[activeSubtesId].status[soalIndex]);
        }
    }

    // 4. Tangani Ragu-ragu
    raguRaguCheckbox.addEventListener('change', () => {
        const soalIndex = currentSoal - 1;
        const state = ujianState[activeSubtesId];

        if (raguRaguCheckbox.checked) {
            state.status[soalIndex] = 'ragu';
        } else {
            // Jika uncheck, kembalikan ke 'sudah_jawab' atau 'belum_jawab'
            if (state.jawaban[soalIndex] !== null) {
                state.status[soalIndex] = 'sudah_jawab';
            } else {
                state.status[soalIndex] = 'belum_jawab';
            }
        }

        updateStatistik();
        // Terapkan status ke tombol navigasi soal saat ini
        const currentButton = navSoalList.querySelector(`.soal-nomor-btn[data-soal="${currentSoal}"]`);
        if (currentButton) {
            applyStatusToButton(currentButton, state.status[soalIndex]);
        }
    });

    // 5. Update UI Status dan Navigasi (Memperbaiki "Status Jawaban Tidak Berubah")
    function updateStatistik() {
        const state = ujianState[activeSubtesId];
        const status = state.status;
        const jawaban = state.jawaban;

        // Hitung berdasarkan status
        const countJawab = status.filter((s, i) => s === 'sudah_jawab').length;
        const countRagu = status.filter(s => s === 'ragu').length;
        const countBelum = status.filter(s => s === 'belum_jawab').length;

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

    // 6. Muat Tombol Nomor Soal
    function loadSoalButtons() {
        navSoalList.innerHTML = '';
        const currentTotalSoal = subtesData[activeSubtesId].jumlah;
        const status = ujianState[activeSubtesId].status;

        for (let i = 1; i <= currentTotalSoal; i++) {
            const button = document.createElement('button');
            const currentStatus = status[i - 1];

            button.className = `btn soal-nomor-btn`;
            applyStatusToButton(button, currentStatus); // Terapkan status dari state

            button.setAttribute('data-soal', i);
            button.textContent = i;

            navSoalList.appendChild(button);
        }

        // Tambahkan event listener ke tombol yang baru dibuat
        document.querySelectorAll('.soal-nomor-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const soalTarget = parseInt(e.target.getAttribute('data-soal'));
                updateCurrentSoal(soalTarget);
            });
        });
    }

    // 7. Update Tampilan Soal & Tombol Navigasi
    function updateCurrentSoal(newSoal) {
        // Hapus kelas aktif dari tombol lama (jika ada)
        document.querySelectorAll('.soal-nomor-btn').forEach(btn => btn.classList.remove('active-soal'));

        currentSoal = newSoal;

        // Tambahkan kelas aktif ke tombol baru
        const newActiveButton = navSoalList.querySelector(`.soal-nomor-btn[data-soal="${currentSoal}"]`);
        if (newActiveButton) {
            newActiveButton.classList.add('active-soal');
        }

        currentSoalDisplay.textContent = currentSoal;

        // Muat konten soal baru & atur radio button
        loadSoalContent(activeSubtesId, currentSoal);

        // Atur status ragu-ragu
        raguRaguCheckbox.checked = (ujianState[activeSubtesId].status[currentSoal - 1] === 'ragu');

        // Non-aktifkan tombol sebelumnya jika di soal 1
        btnSebelumnya.disabled = (currentSoal === 1);

        const currentTotalSoal = subtesData[activeSubtesId].jumlah;

        // Logika Tombol Berikutnya / Selesai
        if (currentSoal === currentTotalSoal) {
            if (activeSubtesId < totalSubtes) {
                // Jika soal terakhir, ganti tombol menjadi Pindah Subtes
                btnBerikutnya.textContent = `Lanjut ke Subtes ${activeSubtesId + 1}`;
                btnBerikutnya.classList.add('btn-warning');
                btnBerikutnya.classList.remove('btn-primary');
                btnBerikutnya.style.display = 'block';
                btnSelesai.style.display = 'none';
            } else {
                // Jika soal terakhir dari subtes terakhir
                btnBerikutnya.style.display = 'none';
                btnSelesai.style.display = 'block';
            }
        } else {
            // Soal di tengah subtes
            btnBerikutnya.textContent = 'Berikutnya';
            btnBerikutnya.classList.add('btn-primary');
            btnBerikutnya.classList.remove('btn-warning');
            btnBerikutnya.style.display = 'block';
            btnSelesai.style.display = 'none';
        }
    }

    // 8. Ganti Subtes
    function handleSubtesChange(newSubtesId) {
        // Lakukan pengiriman/penyimpanan jawaban subtes sebelumnya di sini (AJAX)
        // console.log(`Menyimpan jawaban subtes ${activeSubtesId}...`);

        if (newSubtesId > totalSubtes) {
            // Jika mencoba pindah melebihi subtes terakhir
            handleUjianSelesai();
            return;
        }

        activeSubtesId = newSubtesId;
        currentSoal = 1; // Selalu mulai dari soal 1 saat pindah subtes

        // Update Header
        subtesNamaElement.textContent = `SUBTES ${activeSubtesId}: ${subtesData[activeSubtesId].nama}`;
        totalSoalDisplay.textContent = subtesData[activeSubtesId].jumlah;

        // Reset/Start Timer untuk subtes baru
        clearInterval(timerInterval);
        timerSeconds = subtesData[activeSubtesId].waktu;
        timerInterval = setInterval(updateTimer, 1000);

        // Update Navigasi Subtes (Active Button)
        subtesButtons.forEach(btn => btn.classList.remove('subtes-active'));
        document.querySelector(`.list-group-item-action[data-subtes-id="${newSubtesId}"]`).classList.add('subtes-active');

        // Muat Ulang Soal & Navigasi
        loadSoalButtons();
        updateCurrentSoal(1);
        updateStatistik(); // Muat ulang statistik untuk subtes baru
    }

    // 9. Fungsi Penanganan Ujian Selesai (REDIRECT KE HALAMAN sm_ujian_selesai.blade.php)
    function handleUjianSelesai() {
        // Hentikan semua timer
        clearInterval(timerInterval);

        // Lakukan pengiriman/penyimpanan jawaban subtes terakhir
        // console.log("Mengirimkan semua jawaban ujian akhir...");

        // Redirect ke halaman selesai ujian
        window.location.href = "{{ route('sm.ujian_selesai') }}";
    }

    // ======================================================================
    // EVENT LISTENERS
    // ======================================================================

    subtesButtons.forEach(button => {
        button.addEventListener('click', (e) => {
            const newSubtesId = parseInt(e.target.getAttribute('data-subtes-id'));
            handleSubtesChange(newSubtesId);
        });
    });

    btnBerikutnya.addEventListener('click', () => {
        const currentTotalSoal = subtesData[activeSubtesId].jumlah;

        if (currentSoal < currentTotalSoal) {
            updateCurrentSoal(currentSoal + 1);
        } else if (activeSubtesId < totalSubtes) {
            // Pindah ke subtes berikutnya jika sudah di soal terakhir
            handleSubtesChange(activeSubtesId + 1);
        }
    });

    btnSebelumnya.addEventListener('click', () => {
        if (currentSoal > 1) {
            updateCurrentSoal(currentSoal - 1);
        } else if (activeSubtesId > 1) {
            // Opsional: Kembali ke soal terakhir subtes sebelumnya
            const prevSubtesId = activeSubtesId - 1;
            const prevTotalSoal = subtesData[prevSubtesId].jumlah;
            handleSubtesChange(prevSubtesId);
            updateCurrentSoal(prevTotalSoal); // Pindah ke soal terakhir subtes sebelumnya
        }
    });

    confirmSelesaiButton.addEventListener('click', handleUjianSelesai);


    // Inisialisasi Ujian saat halaman dimuat
    handleSubtesChange(activeSubtesId);
</script>
</body>
</html>
