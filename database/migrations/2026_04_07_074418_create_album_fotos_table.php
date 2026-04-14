<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('album_foto', function (Blueprint $table) {
            $table->id();
            // Menyambung ke tabel kategori_album_foto yang sudah ada
            $table->foreignId('kategori_id')->constrained('kategori_album_foto')->cascadeOnDelete();
            $table->string('judul');
            $table->string('gambar'); // Untuk menyimpan nama file foto
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('album_foto');
    }
};