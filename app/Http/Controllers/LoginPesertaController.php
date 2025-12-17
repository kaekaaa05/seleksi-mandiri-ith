<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginPesertaController extends Controller
{
    /**
     * Menampilkan halaman login.
     */
    public function showLoginForm()
    {
        return view('pages.auth.login.index');
    }

    /**
     * Proses Autentikasi.
     */
    public function authenticate(Request $request)
    {
        // 1. Validasi input dari form (name="login")
        $credentials = $request->validate([
            'login'    => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        // 2. Coba Login menggunakan 'nomor_peserta' sesuai database Anda
        if (Auth::attempt([
            'nomor_peserta' => $credentials['login'],
            'password'      => $credentials['password']
        ], $request->remember)) {

            $request->session()->regenerate();

            // 3. PENGALIHAN: Masuk ke Home Admission dulu (Sesuai permintaan Anda)
            return redirect()->route('common.homepage');
        }

        // 4. Jika Gagal Login
        return back()->withErrors([
            'login' => 'Nomor Peserta atau password yang Anda masukkan salah.',
        ])->onlyInput('login');
    }

    /**
     * Proses Logout.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('common.homepage');
    }

    /**
     * Handler untuk SSO.
     */
    public function ssoHandler()
    {
        return "Fitur SSO sedang dalam pengembangan.";
    }
}
