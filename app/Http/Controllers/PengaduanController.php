<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth; // WAJIB: Tambahkan ini untuk akses data user login

class PengaduanController extends Controller
{
    // Menampilkan Form & Riwayat (Difilter per User)
    public function index()
    {
        // LOGIKA BARU:
        // Ambil data hanya milik user yang sedang login (Auth::id())
        $data = Pengaduan::where('user_id', Auth::id())
                         ->latest()
                         ->get();

        return view('pengaduan.index', compact('data'));
    }

    // Proses Simpan Data & Foto
    public function store(Request $request)
    {
        // 1. Validasi Input
        $request->validate([
            'judul_laporan' => 'required|max:255',
            'isi_laporan'   => 'required',
            'foto'          => 'required|image|mimes:jpeg,png,jpg|max:2048', // Max 2MB
            'latitude'      => 'required',
            'longitude'     => 'required',
        ]);

        // 2. Proses Upload Foto
        $imageName = null;
        if ($request->hasFile('foto')) {
            // Upload ke folder 'public/aduan-images'
            $imageName = $request->file('foto')->store('aduan-images', 'public');
        }

        // 3. Simpan ke Database
        Pengaduan::create([
            'user_id'       => Auth::id(), // PENTING: Simpan ID User yang login
            'tgl_pengaduan' => now(),
            'judul_laporan' => $request->judul_laporan,
            'isi_laporan'   => $request->isi_laporan,
            'foto'          => $imageName,
            'latitude'      => $request->latitude,
            'longitude'     => $request->longitude,
            'status'        => '0',
        ]);

        return redirect()->back()->with('success', 'Laporan berhasil dikirim!');
    }
}