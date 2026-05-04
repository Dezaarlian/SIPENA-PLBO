<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaduan extends Model
{
    use HasFactory;

    protected $table = 'pengaduans';

    protected $fillable = [
        'user_id',          // Foreign Key
        'judul_laporan',
        'isi_laporan',
        'tgl_pengaduan',
        'foto',
        'status',
        'tanggapan',
        'foto_tanggapan',
        'latitude',
    'longitude',
    ];

    // --- TAMBAHKAN FUNGSI INI (PENTING) ---
    // Fungsi ini menghubungkan Tabel Pengaduan ke Tabel User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}