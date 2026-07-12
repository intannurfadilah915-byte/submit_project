<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // 1. Validasi input - Ganti 'username' jadi 'name' agar sesuai dengan input di form
        $request->validate([
            'name'     => 'required', 
            'password' => 'required',
            'role'     => 'required',
        ]);

        // 2. Mencoba login
        $credentials = [
            'name'     => strtolower($request->name), // Sesuaikan dengan request->name
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            // 3. Cek apakah role cocok
            if ($user->role !== $request->role) {
                Auth::logout();
                return back()->withErrors(['name' => 'Akun ini bukan terdaftar sebagai ' . $request->role]);
            }

            $request->session()->regenerate();

            // 4. Redirect
            return ($user->role === 'guru') ? redirect('/guru/dashboard') : redirect('/siswa/dashboard');
        }

        // 5. Jika gagal
        return back()->withErrors(['name' => 'Nama pengguna atau kata sandi salah.']);
    }
}