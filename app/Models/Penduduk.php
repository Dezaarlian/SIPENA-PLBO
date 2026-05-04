<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Penduduk extends Model
{
    use HasFactory;

    // Menentukan nama tabel (opsional, tapi bagus untuk memastikan)
    protected $table = 'penduduks';

    // Kolom apa saja yang boleh diisi
    protected $fillable = [
        'nik',
        'nama',
    ];
}