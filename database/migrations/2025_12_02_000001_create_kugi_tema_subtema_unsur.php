<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kugi_tema', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->unique();
            $table->string('kode')->unique();
            $table->timestamps();
        });

        Schema::create('kugi_subtema', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kugi_tema_id')->constrained('kugi_tema')->cascadeOnDelete();
            $table->string('nama');
            $table->string('kode')->nullable();
            $table->timestamps();
        });

        Schema::create('kugi_unsur', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kugi_subtema_id')->constrained('kugi_subtema')->cascadeOnDelete();
            $table->string('nama');
            $table->string('kode')->unique();
            $table->string('tipe_data')->nullable();
            $table->json('atribut_standar')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kugi_unsur');
        Schema::dropIfExists('kugi_subtema');
        Schema::dropIfExists('kugi_tema');
    }
};
