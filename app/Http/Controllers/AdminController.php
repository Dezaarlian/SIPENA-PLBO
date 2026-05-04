<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    // 1. DASHBOARD ADMIN: Melihat semua daftar laporan masuk
    public function index(Request $request)
    {
        // 1. Ambil Keyword Pencarian (jika ada)
        $keyword = $request->input('search');

        // 2. Mulai Query (Eager Load User agar hemat query)
        $query = Pengaduan::with('user')->latest();

        // 3. Jika ada pencarian, filter berdasarkan Judul, Isi, atau Nama Pelapor
        if ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('judul_laporan', 'like', "%$keyword%")
                  ->orWhere('isi_laporan', 'like', "%$keyword%")
                  ->orWhereHas('user', function ($u) use ($keyword) {
                      $u->where('name', 'like', "%$keyword%");
                  });
            });
        }

        // 4. Ambil Semua Data
        $data = $query->get();

        // 5. Pisahkan Data Berdasarkan Status (Filtering di Collection)
        $pending = $data->where('status', '0');
        $proses  = $data->where('status', 'proses');
        $selesai = $data->where('status', 'selesai');
        $ditolak = $data->where('status', 'ditolak');

        return view('admin.dashboard', compact('pending', 'proses', 'selesai', 'ditolak'));
    }

    // 2. HALAMAN VERIFIKASI: Form untuk Admin membalas laporan
    public function edit($id)
    {
        $pengaduan = Pengaduan::with('user')->findOrFail($id);
        return view('admin.tanggapan', compact('pengaduan'));
    }

    // 3. PROSES SIMPAN: Admin mengupload bukti & ganti status
  public function update(Request $request, $id)
    {
        // 1. Validasi
        $request->validate([
            'status' => 'required', // Pastikan status dipilih
            'tanggapan' => 'required',
            'foto_tanggapan' => 'nullable|image|max:2048',
        ]);

        $pengaduan = Pengaduan::findOrFail($id);
        $pathFoto = $pengaduan->foto_tanggapan;

        // 2. Cek Upload Foto Baru
        if ($request->hasFile('foto_tanggapan')) {
            $pathFoto = $request->file('foto_tanggapan')->store('tanggapan', 'public');
        }

        // 3. UPDATE DATA (PENTING: Gunakan $request->status)
        $pengaduan->update([
            'status' => $request->status, // <--- JANGAN TULIS 'selesai', TAPI AMBIL DARI FORM
            'tanggapan' => $request->tanggapan,
            'foto_tanggapan' => $pathFoto
        ]);

        return redirect()->route('admin.dashboard')->with('success', 'Status laporan berhasil diperbarui!');
    }
}