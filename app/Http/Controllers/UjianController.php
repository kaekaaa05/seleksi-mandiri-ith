<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log; // Jika Anda perlu logging

class UjianController extends Controller
{
    /**
     * Menampilkan halaman Petunjuk dan Tata Tertib Ujian.
     * Route: sm.petunjuk_ujian (/ujian/petunjuk)
     */
    public function petunjuk()
    {
        return view('seleksi_mandiri.sm_ujian_petunjuk');
    }

    /**
     * Menampilkan halaman Soal Pra-Test.
     * Route: sm.pra_test (/ujian/pra-test)
     */
    public function praTest()
    {
        // Logika untuk memuat data soal Pra-Test di sini
        return view('seleksi_mandiri.sm_soal_pra_test');
    }

    /**
     * Menampilkan halaman Verifikasi/Gerbang PIN Ujian Utama.
     * Untuk sementara, ini dialihkan langsung ke ujian utama.
     * Route: sm.verifikasi_ujian (/ujian/verifikasi)
     */
    public function verifikasiUjian()
    {
        // Langsung redirect ke rute ujian utama untuk melewati halaman verifikasi
        return redirect()->route('sm.ujian_utama');
    }

    /**
     * Menampilkan halaman Soal Ujian Utama.
     * Route: sm.ujian_utama (/ujian/utama)
     */
    public function ujianUtama()
    {
        // Logika memuat data soal, subtes, dan jawaban peserta di sini
        return view('seleksi_mandiri.sm_soal_utama');
    }

    /**
     * Menangani proses akhir ujian dan menampilkan halaman selesai/hasil.
     * Ini mengatasi BadMethodCallException.
     * Route: sm.ujian_selesai (/ujian/selesai)
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\View\View
     */
    public function ujianSelesai(Request $request)
    {
        // --- LOGIKA PENTING AKHIR UJIAN ---

        // 1. Simpan semua jawaban akhir dari peserta ke database.
        // if ($request->isMethod('POST')) {
        //     // $jawaban = $request->input('jawaban');
        //     // Lakukan validasi dan penyimpanan
        // }

        // 2. Set status ujian peserta menjadi 'Selesai'.

        // 3. Hapus sesi atau token terkait ujian aktif.

        // 4. Hitung skor awal (Opsional: skor akhir dihitung oleh sistem terpisah).

        // Tampilkan halaman konfirmasi selesai atau hasil awal
        return view('seleksi_mandiri.sm_ujian_selesai');
    }
}
