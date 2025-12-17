<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kartu Ujian Jalur SM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="{{ public_path('css/exam-card.css') }}">
</head>
<body>
    <img class="float-start" src="{{ public_path('apple-touch-icon.png') }}" width="120px" alt="...">
    <h2 class="header">Institut Teknologi Bacharuddin Jusuf Habibie</h2>
    <p class="header text-small mb-0">Jl. Balaikota No.1, Bumi Harapan, Kec. Bacukiki Barat, Kota Parepare,</p>
    <p class="header text-small mb-1 mt-0"> Sulawesi Selatan 91122</p>
    <p class="header text-small m-0 pb-1">Email: rektorat@ith.ac.id</p>
    <p class="header text-small m-0">Website: https://ith.ac.id</p>

    <h2 class="header mt-5 mb-3">KARTU UJIAN Seleksi Mandiri UTBK (SM-UTBK) Institut Teknologi B.J. Habibie Parepare 2025</h2>
    <img height="270px" class="float-end w-25 me-3" src="{{ public_path('images/'.$picture) }}" alt="...">
    <table class="table text-small w-75 ms-3">
        <tbody>
            <tr>
                <td class="p-2" style="width: 200px" >Nomor Peserta</td>
                <td class="p-2" style="width: 10px">:</td>
                <td class="p-2">{{ $reg_number }}</td>
            </tr>
            <tr>
                <td class="p-2" >Nomor Induk Kependudukan </td>
                <td class="p-2">:</td>
                <td class="p-2">{{ $id_number }}</td>
            </tr>
            <tr>
                <td class="p-2" >Nama</td>
                <td class="p-2">:</td>
                <td class="p-2">{{ $name }}</td>
            </tr>
            <tr>
                <td class="p-2" >Kontak</td>
                <td class="p-2">:</td>
                <td class="p-2">{{ $phone_number }}</td>
            </tr>
            <!-- <tr> 
                <td class="p-2" >Ruangan Ujian</td>
                <td class="p-2">:</td>
                <td class="p-2">{{ $exam_room }}</td>
            </tr>
            <tr>
                <td class="p-2" >Tanggal Ujian</td>
                <td class="p-2">:</td>
                <td class="p-2">{{ $exam_date }}</td>
            </tr>
            <tr>
                <td class="p-2" >Waktu Ujian</td>
                <td class="p-2">:</td>
                <td class="p-2">{{ $exam_start_time }} - {{ $exam_end_time }}</td>
            </tr>-->
            <tr>
                <td class="p-2" >Pilihan Program Studi 1</td>
                <td class="p-2">:</td>
                <td class="p-2">{{ $study_program_1 }}</td>
            </tr>
            <tr>
                <td class="p-2" >Pilihan Program Studi 2</td>
                <td class="p-2">:</td>
                <td class="p-2">{{ $study_program_2 }}</td>
            </tr>
            <tr>
                <td class="p-2" >Pilihan Program Studi 3</td>
                <td class="p-2">:</td>
                <td class="p-2">{{ $study_program_3 }}</td>
            </tr>
            <tr>
                <td class="p-2" >Pilihan Program Studi 4</td>
                <td class="p-2">:</td>
                <td class="p-2">{{ $study_program_4 }}</td>
            </tr>
        </tbody>
    </table>

    <h3 class="header mt-4">Tata Tertib Ujian</h3>

    <ol class="ms-4 text-rule lh-lg">
        <li class="mb-1">Peserta wajib hadir paling lambat 60 (enam puluh) menit sebelum waktu ujian dimulai, untuk proses registrasi dan pemeriksaan kelengkapan dokumen persyaratan peserta</li>
        <li class="mb-1">Peserta yang datang saat ujian telah dimulai, tidak diperkenankan untuk mengikuti ujian, dan dianggap gugur</li>
        <li>
            Peserta wajib membawa:
            <ul>
                <li>Kartu Tanda Penduduk (KTP) atau fotocopy Salinan Kartu Keluarga</li>
                <li>Kartu Ujian SM-UTBK ITH Tahun 2025 yang telah dicetak 2 rangkap (kertas A4) melalui laman https://admission.ith.ac.id</li>
                <li>Pensil kayu</li>
            </ul>
        </li>
        <li>Peserta wajib berpakaian sopan dan rapi, dengan ketentuan:
            <ul>
                <li>Pria: baju kemeja putih polos berkerah, celana panjang berbahan kain warna hitam polos, dan tidak diperkenankan menggunakan sandal/sepatu sandal.</li>
                <li>Wanita: baju kemeja putih polos berkerah, celana panjang/rok berbahan kain warna hitam polos, kerudung warna hitam polos (bagi yang berhijab) dan tidak diperkenankan menggunakan sandal/sepatu sandal.</li>
            </ul>
        </li>
        <li>Peserta wajib melakukan penitipan barang secara mandiri di tempat penitipan yang disiapkan</li>
        <li>Dilarang membawa buku-buku dan catatan lainnya, jam tangan, perhiasan, kalkulator, peralatan elektronik seperti laptop, tablet, flashdisk, telepon seluler atau alat komunikasi lainnya, serta kamera dalam bentuk apapun</li>
        <li>Peserta wajib mendengarkan pengarahan Panitia sebelum pelaksanaan ujian dimulai</li>
        <li>Soal ujian meliputi: Tes Potensi Skolastik dan Tes Literasi</li>
    </ol>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>