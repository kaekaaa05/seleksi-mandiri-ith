<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class SeleksiMandiriController extends Controller
{
    /**
     * Menampilkan halaman depan pengumuman (Gerbang Hasil)
     */
    public function showGerbangHasil()
    {
        return view('seleksi_mandiri.sm_hasil_seleksi');
    }

    /**
     * Memproses pengecekan nomor peserta
     */
    public function prosesHasil(Request $request)
    {
    // 1. Validasi input
    $request->validate([
        'nomor_peserta' => 'required',
        'password' => 'required',
    ]);

    // 2. Simulasi Data (Nanti hubungkan ke Database)
    // Kita buat contoh jika nomornya 2025001 maka LULUS
    if ($request->nomor_peserta == '2025001') {
        return view('seleksi_mandiri.sm_hasil_pengumuman', [
            'status'         => 'LULUS',
            'nama'           => 'Nama Peserta Contoh',
            'nomor_peserta'  => $request->nomor_peserta,
            'prodi_diterima' => 'Teknologi Informasi' // Variabel yang tadinya hilang
        ]);
    } else {
        return view('seleksi_mandiri.sm_hasil_pengumuman', [
            'status'         => 'GAGAL',
            'nama'           => 'Nama Peserta Contoh',
            'nomor_peserta'  => $request->nomor_peserta,
            'prodi_diterima' => null // Tetap kirim meskipun null agar tidak error
        ]);
    }
    }
public function index()
{
    // Menambahkan backslash \ sebelum Auth
    $user = \Auth::user();
    return view('seleksi_mandiri.sm_dashboard', compact('user'));
}
}
