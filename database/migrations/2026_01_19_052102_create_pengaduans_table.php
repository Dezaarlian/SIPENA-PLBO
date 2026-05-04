<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('pengaduans', function (Blueprint $table) {
        $table->id();
        // TAMBAHKAN BARIS INI 👇
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
        
        $table->string('judul_laporan');
        $table->text('isi_laporan');
        $table->date('tgl_pengaduan');
        $table->string('foto')->nullable();
        $table->enum('status', ['0', 'proses', 'selesai', 'ditolak'])->default('0');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};
