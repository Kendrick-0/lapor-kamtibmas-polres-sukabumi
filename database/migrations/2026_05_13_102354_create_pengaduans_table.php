<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            // Foreign Key ke tabel users (bawaan Laravel)
            $table->foreignId('pelapor_id')->constrained('users')->onDelete('cascade');
            // Foreign Key ke tabel kategori
            $table->foreignId('kategori_id')->constrained('kategori_pengaduans')->onDelete('cascade');
            
            $table->string('judul', 150);
            $table->text('deskripsi');
            $table->string('foto_bukti', 255)->nullable();
            $table->string('latitude', 50)->nullable();
            $table->string('longitude', 50)->nullable();
            $table->enum('status', ['Terkirim', 'Diproses', 'Selesai', 'Ditolak'])->default('Terkirim');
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
