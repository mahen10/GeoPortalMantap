<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_spasial_histories', function (Blueprint $table) {
            $table->id();

            // FIX → explicit table name reference
            $table->foreignId('data_spasial_id')
                ->constrained('data_spasial')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->tinyInteger('status_verifikasi')->nullable();
            $table->tinyInteger('status_validasi')->nullable();
            $table->tinyInteger('status_publish')->nullable();

            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('data_spasial_histories');
    }
};
