<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Tampilkan Form Login
    public function login()
    {
        return view('auth.login');
    }

    // Proses Login
    public function postLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // ✅ Pengalihan sesuai peran (sesuai rute yang sudah kita buat)
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }
            // ✅ Sesuai nama rute user.dashboard di web.php
            return redirect()->route('user.dashboard');
        }

        return back()->with('error', 'Email atau Password salah');
    }

    // Dashboard Admin
    public function adminDashboard()
    {
        return view('admin.dashboard');
    }

    // Dashboard Pengguna Biasa
    public function userDashboard()
    {
        // ✅ Bisa juga pakai fungsi beranda dari MediaController, atau tampilan sendiri
        return view('user.dashboard');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        // ✅ Kembali ke halaman utama
        return redirect()->route('beranda');
    }
}