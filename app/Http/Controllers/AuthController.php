<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Penduduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ====================================================
    // FITUR CEK NIK (Dipanggil via AJAX)
    // ====================================================
    public function checkNik(Request $request)
    {
        $nik = $request->query('nik');

        // 1. Cari NIK di database penduduk dummy
        $penduduk = Penduduk::where('nik', $nik)->first();

        if ($penduduk) {
            // 2. Pastikan NIK belum terdaftar di tabel users
            $userExist = User::where('nik', $nik)->exists();
            
            if ($userExist) {
                return response()->json([
                    'status' => 'error', 
                    'message' => 'NIK ini sudah memiliki akun!'
                ]);
            }

            return response()->json([
                'status' => 'success', 
                'nama' => $penduduk->nama
            ]);
        }

        return response()->json([
            'status' => 'error', 
            'message' => 'NIK tidak ditemukan di data kependudukan.'
        ]);
    }

    // ====================================================
    // FITUR REGISTER
    // ====================================================
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // 1. Validasi Input (Tambahkan aturan untuk NIK)
        $request->validate([
            'nik'      => 'required|exists:penduduks,nik|unique:users,nik',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ]);

        // 2. Ambil nama dari tabel Penduduk untuk keamanan 
        // (Jangan percaya input 'name' dari frontend agar tidak dimanipulasi)
        $dataPenduduk = Penduduk::where('nik', $request->nik)->first();

        // 3. Buat User Baru
        User::create([
            'nik'      => $request->nik,
            'name'     => $dataPenduduk->nama, // Otomatis sesuai NIK
            'email'    => $request->email,
            'password' => Hash::make($request->password), 
            'role'     => 'user', // Default role masyarakat
        ]);

        // 4. Arahkan ke halaman Login
        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login dengan akun baru Anda.');
    }

    // ====================================================
    // FITUR LOGIN
    // ====================================================
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // 1. Validasi
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // 2. Cek Credentials
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $request->session()->regenerate();

            $role = auth()->user()->role;

            // Arahkan sesuai Role
            if ($role === 'admin') {
                return redirect()->route('admin.dashboard');
            } 
            
            if ($role === 'kepala_dinas') {
                return redirect()->route('kepala.dashboard');
            }

            return redirect()->route('pengaduan.index'); 
        }

        // 3. Jika Gagal
        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->onlyInput('email');
    }

    // ====================================================
    // FITUR LOGOUT
    // ====================================================
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        
        return redirect()->route('login');
    }
}