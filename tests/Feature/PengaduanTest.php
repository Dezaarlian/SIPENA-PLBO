<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;
use App\Models\User;
use App\Models\Pengaduan;

class PengaduanTest extends TestCase
{
    use RefreshDatabase;

    // 1. Tes Halaman Utama
    public function test_landing_page_can_be_rendered()
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    // 2. Tes Warga Belum Login
    public function test_unauthenticated_user_cannot_submit_pengaduan()
    {
        // Menggunakan route name yang sama persis dengan di form HTML kamu
        $response = $this->post(route('pengaduan.store'), [
            'judul_laporan' => 'Jalan Rusak',
            'isi_laporan' => 'Jalan berlubang di desa A',
        ]);

        // Ekspektasi: Laravel akan melempar user kembali ke halaman login
        $response->assertRedirect('/login');
    }

    // 3. Tes Warga Sudah Login & Upload Sukses
    public function test_authenticated_user_can_submit_pengaduan()
    {
        // Mengaktifkan penyimpanan bohongan (fake storage) agar folder aslimu tidak penuh file tes
        Storage::fake('public');
        
        // Membuat gambar bohongan ukuran 100x100px
        $file = UploadedFile::fake()->create('bukti_laporan.jpg', 100, 'image/jpeg');

        // Simulasi membuat user warga
        $user = User::factory()->create(['role' => 'user']);

        // Simulasi login dan kirim data lengkap dengan foto
        $response = $this->actingAs($user)->post(route('pengaduan.store'), [
            'judul_laporan' => 'Lampu Jalan Mati',
            'isi_laporan' => 'Sudah 3 hari mati di jalan utama',
            'latitude' => '-6.2088',
            'longitude' => '106.8456',
            'foto' => $file, // MENGIRIMKAN FOTO BOHONGAN
        ]);

        // Memastikan status redirect setelah sukses (kode 302)
        $response->assertStatus(302); 

        // Memastikan data benar-benar tersimpan di database
        $this->assertDatabaseHas('pengaduans', [
            'judul_laporan' => 'Lampu Jalan Mati',
            'isi_laporan' => 'Sudah 3 hari mati di jalan utama'
        ]);
    }
}