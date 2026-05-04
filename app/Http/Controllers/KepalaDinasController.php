<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;

class KepalaDinasController extends Controller
{
    public function index()
    {
        // 1. Hitung Statistik (Update: Tambah Ditolak)
        $total      = Pengaduan::count();
        $pending    = Pengaduan::where('status', '0')->count();
        $proses     = Pengaduan::where('status', 'proses')->count();
        $selesai    = Pengaduan::where('status', 'selesai')->count();
        $ditolak    = Pengaduan::where('status', 'ditolak')->count(); // <-- Tambahan

        // 2. Ambil Data Terbaru
        $laporanTerbaru = Pengaduan::with('user')->latest()->limit(5)->get();

        // Jangan lupa kirim variabel $ditolak ke view
        return view('kepala_dinas.dashboard', compact('total', 'pending', 'proses', 'selesai', 'ditolak', 'laporanTerbaru'));
    }
}