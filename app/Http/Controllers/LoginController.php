<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi input (email & password wajib diisi)
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
        
        // 2. Coba autentikasi user
        if (! Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password yang Anda masukkan salah.',
            ]);
        }

        // 4. Jika berhasil, regenerasi session
        $request->session()->regenerate();

        // 5. Redirect ke halaman yang dituju (misal: /dashboard)
        return redirect()->intended('dashboard');
    }

    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect kembali ke halaman utama
        return redirect('/');
    }
}
