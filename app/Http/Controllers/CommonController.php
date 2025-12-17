<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CommonController extends Controller
{
    /**
     * Menampilkan halaman utama (homepage).
     */
    public function homepage()
    {
        // GANTI 'welcome' dengan nama view homepage Anda yang sebenarnya
        return view('index');
    }
}
