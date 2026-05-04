<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        \App\Models\Penduduk::create([
        'nik' => '1601234567890001', 
        'nama' => 'Budi Santoso'
    ]);

    \App\Models\Penduduk::create([
        'nik' => '12345', 
        'nama' => 'Deza Arlian'
    ]);

    \App\Models\Penduduk::create([
        'nik' => '1601000000000001', 
        'nama' => 'Dira Agista'
    ]);
        // 1. Akun ADMIN DINAS
        User::firstOrCreate(
            ['email' => 'admin@dinas.com'], // Cek email ini dulu
            [
                'name' => 'Admin Dinas PU',
                'role' => 'admin',
                'password' => Hash::make('password123'),
            ]
        );

        // 2. Akun KEPALA DINAS
        User::firstOrCreate(
            ['email' => 'kepala@dinas.com'],
            [
                'name' => 'Bapak Kepala Dinas',
                'role' => 'kepala_dinas',
                'password' => Hash::make('password123'),
            ]
        );

        // 3. Akun MASYARAKAT
        User::firstOrCreate(
            ['email' => 'warga@gmail.com'],
            [
                'name' => 'Warga Sipil',
                'role' => 'user',
                'password' => Hash::make('password123'),
            ]
        );
    }
}