<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('katalog_data_histories', function (Blueprint $table) {
            $table->id();

            // FK eksplisit: penting!
            $table->foreignId('katalog_data_id')
                ->constrained('katalog_data')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('aksi')->nullable();
            $table->tinyInteger('status_publish')->nullable();

            $table->json('data_sebelum')->nullable();
            $table->json('data_sesudah')->nullable();

            $table->text('keterangan')->nullable();
            $table->string('ip_address')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('katalog_data_histories');
    }
};
