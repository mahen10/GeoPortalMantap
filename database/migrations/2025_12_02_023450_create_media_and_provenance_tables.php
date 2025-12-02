<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        /**
         * TABLE: media_files
         */
        Schema::create('media_files', function (Blueprint $table) {
            $table->id();

            // FK eksplisit — WAJIB supaya tidak error data_spasials
            $table->foreignId('data_spasial_id')
                ->nullable()
                ->constrained('data_spasial')
                ->nullOnDelete();

            $table->string('file_name');
            $table->string('file_type')->nullable();
            $table->string('file_path');
            $table->bigInteger('file_size')->nullable();

            $table->json('attributes')->nullable();
            $table->timestamps();
        });

        /**
         * TABLE: provenance_logs
         */
        Schema::create('provenance_logs', function (Blueprint $table) {
            $table->id();

            // FK eksplisit
            $table->foreignId('data_spasial_id')
                ->nullable()
                ->constrained('data_spasial')
                ->nullOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('aksi')->nullable(); // created, updated, deleted
            $table->json('data_sebelum')->nullable();
            $table->json('data_sesudah')->nullable();

            $table->string('ip_address')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('provenance_logs');
        Schema::dropIfExists('media_files');
    }
};
