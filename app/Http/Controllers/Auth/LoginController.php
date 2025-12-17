<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index() {
        return view('pages.auth.login.index');
    }

    public function authentication(Request $request) {
        $validatedData = $request->validate([
            'email' => ['required', 'email'],
            'password' => 'required'
        ]);

        $remember_me = $request->has('remember_me') ? true : false; 

        if(Auth::attempt($validatedData, $remember_me)) {
            if(Auth::user()->role == 'admin') {
                dd("This user is login and he is an admin!");
            } else if(Auth::user()->role == 'op_jm') {
                dd("This user is login and he is an operator jalur mandiri!");
            } else if(Auth::user()->role == 'op_jn') {
                dd("This user is login and he is an operator jalur nasional!");
            } else if(Auth::user()->role == 'std_jm') {
                dd("This user is login and he is an mahasiswa jalur mandiri!");
            } else if(Auth::user()->role == 'std_jn') {
                dd("This user is login and he is an mahasiswa jalur nasional!");
            } else if(Auth::user()->role == 'leader') {
                dd("This user is login and he is an pimpinan!");
            }
        } else {
            return back()->with('loginError', 'Email atau password anda salah, silahkan cek kembali!!');
        }
    }

    public function logout() {
        Auth::logout();
        return redirect()->route('common.homepage');
    }
}
